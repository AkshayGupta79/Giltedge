<?php
/**
 * GILT EDGE ARCHITECTS — ADMIN CANDIDATE JOB ENQUIRIES MANAGEMENT
 * Standalone dedicated admin page for reviewing candidate job applications, portfolio submissions, and status workflows.
 */

require_once __DIR__ . '/auth_check.php';

$database = new Database();
$db = $database->getConnection();
$contentRepo = new ContentRepository();
$adminFeedback = $_SESSION['job_enquiries_feedback'] ?? null;
unset($_SESSION['job_enquiries_feedback']);

// Handle Admin Actions (PRG Pattern)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        $_SESSION['job_enquiries_feedback'] = ['type' => 'danger', 'msg' => 'Security token expired or invalid request. Please reload and try again.'];
        header("Location: job_enquiries.php");
        exit();
    }
    if (isset($_POST['action_update_enquiry_status'])) {
        $updated = $contentRepo->updateJobEnquiryStatus($_POST['enquiry_id'], $_POST['status']);
        $_SESSION['job_enquiries_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Candidate application status updated successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to update candidate status.'];
    } elseif (isset($_POST['action_delete_enquiry'])) {
        $deleted = $contentRepo->deleteJobEnquiry($_POST['enquiry_id']);
        $_SESSION['job_enquiries_feedback'] = $deleted
            ? ['type' => 'success', 'msg' => 'Candidate enquiry record permanently deleted.']
            : ['type' => 'danger', 'msg' => 'Failed to delete enquiry record.'];
    } elseif (isset($_POST['action_update_hero'])) {
        $updated = $contentRepo->updatePageHero('job-enquiry', $_POST);
        $_SESSION['job_enquiries_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Job Enquiry Page Hero header updated successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to update Job Enquiry Hero header.'];
    }

    header("Location: job_enquiries.php");
    exit();
}

// Fetch All Candidate Enquiries & Hero Data
$allJobEnquiries = $contentRepo->getJobEnquiries();
$jobEnquiryHero  = $contentRepo->getJobEnquiryHeroData();

// Filter Applications by Status Parameter if passed (?status=New, ?status=Shortlisted, etc.)
$currentFilter = isset($_GET['status']) ? trim($_GET['status']) : 'all';
$filteredEnquiries = $allJobEnquiries;
if ($currentFilter !== 'all' && !empty($currentFilter)) {
    $filteredEnquiries = array_filter($allJobEnquiries, function($item) use ($currentFilter) {
        return strtolower(trim($item['status'])) === strtolower($currentFilter);
    });
}

// Calculate Statistics
$totalEnquiries     = count($allJobEnquiries);
$newCount           = count(array_filter($allJobEnquiries, fn($e) => strtolower($e['status']) === 'new'));
$underReviewCount   = count(array_filter($allJobEnquiries, fn($e) => strtolower($e['status']) === 'under review'));
$shortlistedCount   = count(array_filter($allJobEnquiries, fn($e) => strtolower($e['status']) === 'shortlisted'));
$rejectedCount      = count(array_filter($allJobEnquiries, fn($e) => strtolower($e['status']) === 'rejected'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GILT EDGE ARCHITECTS — Candidate Job Enquiries</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-ivory: #FBF9F5;
            --bg-dark: #141413;
            --accent-terracotta: #C26D47;
            --border-subtle: rgba(26, 25, 24, 0.1);
        }
        body {
            background-color: var(--bg-ivory);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1A1918;
        }
        .admin-sidebar {
            background: var(--bg-dark);
            color: #FFFFFF;
            min-height: 100vh;
            padding: 32px 24px;
        }
        .admin-brand {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: 1.8rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            color: #FFFFFF;
            margin-bottom: 2rem;
            display: block;
            text-decoration: none;
        }
        .admin-nav-link {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            padding: 12px 16px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.9rem;
            margin-bottom: 8px;
            transition: all 0.3s ease;
        }
        .admin-nav-link:hover, .admin-nav-link.active {
            background: rgba(255, 255, 255, 0.1);
            color: #FFFFFF;
        }
        .stat-card {
            background: #FFFFFF;
            border-radius: 16px;
            border: 1px solid var(--border-subtle);
            padding: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        }
        .stat-number {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--accent-terracotta);
            line-height: 1;
            margin-bottom: 4px;
        }
        .stat-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: #686663;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
                <!-- Sidebar Navigation -->
        <?php require_once __DIR__ . '/includes/sidebar.php'; ?>

        <!-- Main Content Area -->
        <div class="col-lg-10 p-4 p-md-5">
            <?php if (!empty($adminFeedback)): ?>
                <div class="alert alert-<?= $adminFeedback['type']; ?> alert-dismissible fade show mb-4 rounded-3 shadow-sm" role="alert">
                    <i class="fa-solid fa-circle-info me-2"></i> <?= htmlspecialchars($adminFeedback['msg']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Header Row -->
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-5">
                <div>
                    <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill fw-semibold mb-2">CANDIDATE APPLICATIONS PORTAL</span>
                    <h1 class="h2 font-serif fw-bold mb-1">Received Job Enquiries</h1>
                    <p class="text-muted mb-0">Review candidate resumes, portfolios, cover statements, and manage hiring statuses.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-outline-dark rounded-3 px-3 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalEditHero">
                        <i class="fa-solid fa-pen-to-square me-1"></i> Edit Job Enquiry Page Hero
                    </button>
                    <a href="../job-enquiry" target="_blank" class="btn btn-dark rounded-3 px-3 py-2 fw-semibold">
                        <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Public Application Form
                    </a>
                </div>
            </div>

            <!-- Stats Overview Row -->
            <div class="row g-3 mb-5">
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="stat-card">
                        <div class="stat-number"><?= $totalEnquiries; ?></div>
                        <div class="stat-label">Total Applications</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="stat-card">
                        <div class="stat-number text-primary"><?= $newCount; ?></div>
                        <div class="stat-label">New Applications</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="stat-card">
                        <div class="stat-number text-warning"><?= $underReviewCount; ?></div>
                        <div class="stat-label">Under Review</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="stat-card">
                        <div class="stat-number text-success"><?= $shortlistedCount; ?></div>
                        <div class="stat-label">Shortlisted</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="stat-card">
                        <div class="stat-number text-danger"><?= $rejectedCount; ?></div>
                        <div class="stat-label">Rejected</div>
                    </div>
                </div>
            </div>

            <!-- Filter Pills -->
            <div class="mb-4">
                <div class="nav nav-pills gap-2">
                    <a href="job_enquiries.php" class="nav-link <?= ($currentFilter === 'all') ? 'active bg-dark' : 'bg-white border text-dark'; ?> px-4 py-2 rounded-pill small fw-semibold">
                        All Applications (<?= $totalEnquiries; ?>)
                    </a>
                    <a href="job_enquiries.php?status=New" class="nav-link <?= ($currentFilter === 'new') ? 'active bg-primary' : 'bg-white border text-dark'; ?> px-4 py-2 rounded-pill small fw-semibold">
                        New (<?= $newCount; ?>)
                    </a>
                    <a href="job_enquiries.php?status=Under Review" class="nav-link <?= ($currentFilter === 'under review') ? 'active bg-warning text-dark' : 'bg-white border text-dark'; ?> px-4 py-2 rounded-pill small fw-semibold">
                        Under Review (<?= $underReviewCount; ?>)
                    </a>
                    <a href="job_enquiries.php?status=Shortlisted" class="nav-link <?= ($currentFilter === 'shortlisted') ? 'active bg-success' : 'bg-white border text-dark'; ?> px-4 py-2 rounded-pill small fw-semibold">
                        Shortlisted (<?= $shortlistedCount; ?>)
                    </a>
                    <a href="job_enquiries.php?status=Rejected" class="nav-link <?= ($currentFilter === 'rejected') ? 'active bg-danger' : 'bg-white border text-dark'; ?> px-4 py-2 rounded-pill small fw-semibold">
                        Rejected (<?= $rejectedCount; ?>)
                    </a>
                </div>
            </div>

            <!-- Main Applications Table -->
            <div class="card border border-subtle shadow-sm p-4 mb-5 rounded-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between pb-3 mb-4 border-bottom">
                    <div>
                        <h3 class="font-serif fw-bold h4 mb-0">Candidate Submissions</h3>
                        <span class="text-muted small">Review credentials, contact candidates, and manage application progress.</span>
                    </div>
                    <span class="badge bg-dark text-white px-3 py-2">Showing <?= count($filteredEnquiries); ?> Record(s)</span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Applicant Name</th>
                                <th>Contact Information</th>
                                <th>Position Applied</th>
                                <th>Experience Level</th>
                                <th>Portfolio / Resume</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($filteredEnquiries)): ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-5">
                                        <i class="fa-solid fa-envelope-open-text fs-1 text-muted mb-3 d-block"></i>
                                        No job enquiries found for filter: <strong><?= htmlspecialchars($currentFilter); ?></strong>. Submissions from `/job-enquiry` will appear here.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($filteredEnquiries as $enquiry): ?>
                                    <tr>
                                        <td><small class="text-muted"><?= date('M d, Y', strtotime($enquiry['created_at'] ?? 'now')); ?></small></td>
                                        <td class="fw-bold text-dark"><?= htmlspecialchars($enquiry['applicant_name']); ?></td>
                                        <td>
                                            <small class="d-block text-dark"><i class="fa-solid fa-envelope me-1 text-muted"></i> <?= htmlspecialchars($enquiry['email']); ?></small>
                                            <small class="d-block text-muted"><i class="fa-solid fa-phone me-1 text-muted"></i> <?= htmlspecialchars($enquiry['phone']); ?></small>
                                        </td>
                                        <td><span class="badge bg-info-subtle text-info-emphasis border"><?= htmlspecialchars($enquiry['position_applied']); ?></span></td>
                                        <td><small class="fw-semibold"><?= htmlspecialchars($enquiry['experience_years']); ?></small></td>
                                        <td>
                                            <?php if (!empty($enquiry['portfolio_url'])): ?>
                                                <a href="<?= htmlspecialchars($enquiry['portfolio_url']); ?>" target="_blank" class="btn btn-sm btn-outline-primary py-1 px-3 small rounded-pill">
                                                    <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Open Link
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted small">N/A</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <form action="job_enquiries.php" method="POST" class="d-inline">
                                                <?= csrfField(); ?>
                                                <input type="hidden" name="action_update_enquiry_status" value="1">
                                                <input type="hidden" name="enquiry_id" value="<?= $enquiry['id']; ?>">
                                                <select name="status" class="form-select form-select-sm d-inline-block w-auto" onchange="this.form.submit()">
                                                    <option value="New" <?= ($enquiry['status'] === 'New') ? 'selected' : ''; ?>>New</option>
                                                    <option value="Under Review" <?= ($enquiry['status'] === 'Under Review') ? 'selected' : ''; ?>>Under Review</option>
                                                    <option value="Shortlisted" <?= ($enquiry['status'] === 'Shortlisted') ? 'selected' : ''; ?>>Shortlisted</option>
                                                    <option value="Rejected" <?= ($enquiry['status'] === 'Rejected') ? 'selected' : ''; ?>>Rejected</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td class="text-end">
                                            <form action="job_enquiries.php" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this enquiry record permanently?');">
                                                <?= csrfField(); ?>
                                                <input type="hidden" name="action_delete_enquiry" value="1">
                                                <input type="hidden" name="enquiry_id" value="<?= $enquiry['id']; ?>">
                                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Delete Record">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="8" class="bg-light-subtle py-3 px-4 border-bottom">
                                            <small class="text-secondary"><strong class="text-dark"><i class="fa-solid fa-comment-dots me-1 text-accent"></i> Cover Statement / Statement of Purpose:</strong> <?= nl2br(htmlspecialchars($enquiry['message'])); ?></small>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Modal: Edit Job Enquiry Page Hero Banner -->
<div class="modal fade" id="modalEditHero" tabindex="-1" aria-labelledby="modalEditHeroLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="job_enquiries.php" method="POST">
                <?= csrfField(); ?>
                <input type="hidden" name="action_update_hero" value="1">
                <div class="modal-header">
                    <h5 class="modal-title font-serif fw-bold" id="modalEditHeroLabel">Edit Job Enquiry Page Hero Header</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-bold">Eyebrow Tagline</label>
                            <input type="text" name="eyebrow" class="form-control" value="<?= htmlspecialchars($jobEnquiryHero['eyebrow'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Headline Line 1</label>
                            <input type="text" name="headline_line1" class="form-control" value="<?= htmlspecialchars($jobEnquiryHero['headline_line1'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Headline Line 2</label>
                            <input type="text" name="headline_line2" class="form-control" value="<?= htmlspecialchars($jobEnquiryHero['headline_line2'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Headline Accent (Italic)</label>
                            <input type="text" name="headline_accent" class="form-control" value="<?= htmlspecialchars($jobEnquiryHero['headline_accent'] ?? ''); ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Description Paragraph</label>
                            <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($jobEnquiryHero['description'] ?? ''); ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">CTA Button Text</label>
                            <input type="text" name="cta_text" class="form-control" value="<?= htmlspecialchars($jobEnquiryHero['cta_text'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">CTA Link</label>
                            <input type="text" name="cta_link" class="form-control" value="<?= htmlspecialchars($jobEnquiryHero['cta_link'] ?? ''); ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Feature Image Path</label>
                            <input type="text" name="image_path" class="form-control" value="<?= htmlspecialchars($jobEnquiryHero['image_path'] ?? ''); ?>" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Hero Banner</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
