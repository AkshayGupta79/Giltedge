<?php
/**
 * GILT EDGE ARCHITECTS — ADMIN PANEL DASHBOARD
 */

require_once __DIR__ . '/auth_check.php';

$database = new Database();
$db = $database->getConnection();

$counts = [
    'hero' => 0,
    'architecture' => 0,
    'interior' => 0,
    'gallery' => 0,
    'partners' => 0,
    'testimonials' => 0,
    'job_postings' => 0,
    'job_enquiries' => 0,
    'faqs' => 0
];

$contentRepo = new ContentRepository();

// Handle Admin Actions for Job Postings, Page Heroes, Job Enquiries, and FAQs (PRG Pattern)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        $_SESSION['admin_dashboard_feedback'] = ['type' => 'danger', 'msg' => 'Security token expired or invalid request. Please reload and try again.'];
        header("Location: index.php");
        exit();
    }

    if (isset($_POST['action_create_job'])) {
        $created = $contentRepo->createJobPosting($_POST);
        $_SESSION['admin_dashboard_feedback'] = $created ? ['type' => 'success', 'msg' => 'New job posting created successfully.'] : ['type' => 'danger', 'msg' => 'Failed to create job posting.'];
    } elseif (isset($_POST['action_update_job'])) {
        $updated = $contentRepo->updateJobPosting($_POST['job_id'], $_POST);
        $_SESSION['admin_dashboard_feedback'] = $updated ? ['type' => 'success', 'msg' => 'Job posting updated successfully.'] : ['type' => 'danger', 'msg' => 'Failed to update job posting.'];
    } elseif (isset($_POST['action_toggle_job_status'])) {
        $updated = $contentRepo->updateJobPostingStatus($_POST['job_id'], $_POST['status']);
        $_SESSION['admin_dashboard_feedback'] = $updated ? ['type' => 'success', 'msg' => 'Job posting status updated.'] : ['type' => 'danger', 'msg' => 'Failed to update job status.'];
    } elseif (isset($_POST['action_delete_job'])) {
        $deleted = $contentRepo->deleteJobPosting($_POST['job_id']);
        $_SESSION['admin_dashboard_feedback'] = $deleted ? ['type' => 'success', 'msg' => 'Job posting deleted.'] : ['type' => 'danger', 'msg' => 'Failed to delete job posting.'];
    } elseif (isset($_POST['action_update_page_hero'])) {
        $updated = $contentRepo->updatePageHero($_POST['page_slug'], $_POST);
        $_SESSION['admin_dashboard_feedback'] = $updated ? ['type' => 'success', 'msg' => 'Page Hero updated successfully for /' . htmlspecialchars($_POST['page_slug']) . '.'] : ['type' => 'danger', 'msg' => 'Failed to update Page Hero.'];
    } elseif (isset($_POST['action_update_enquiry_status'])) {
        $updated = $contentRepo->updateJobEnquiryStatus($_POST['enquiry_id'], $_POST['status']);
        $_SESSION['admin_dashboard_feedback'] = $updated ? ['type' => 'success', 'msg' => 'Job enquiry status updated.'] : ['type' => 'danger', 'msg' => 'Failed to update enquiry status.'];
    } elseif (isset($_POST['action_delete_enquiry'])) {
        $deleted = $contentRepo->deleteJobEnquiry($_POST['enquiry_id']);
        $_SESSION['admin_dashboard_feedback'] = $deleted ? ['type' => 'success', 'msg' => 'Job enquiry deleted.'] : ['type' => 'danger', 'msg' => 'Failed to delete job enquiry.'];
    } elseif (isset($_POST['action_create_faq'])) {
        $created = $contentRepo->createFaq($_POST);
        $_SESSION['admin_dashboard_feedback'] = $created ? ['type' => 'success', 'msg' => 'New FAQ item created successfully.'] : ['type' => 'danger', 'msg' => 'Failed to create FAQ item.'];
    }

    header("Location: index.php");
    exit();
}

$adminFeedback = $_SESSION['admin_dashboard_feedback'] ?? null;
unset($_SESSION['admin_dashboard_feedback']);

if ($db) {
    $tableCounts = [
        'hero' => 'tbl_hero',
        'architecture' => 'tbl_architecture_services',
        'interior' => 'tbl_interior_services',
        'gallery' => 'tbl_gallery',
        'partners' => 'tbl_partners',
        'testimonials' => 'tbl_testimonials',
        'job_postings' => 'tbl_job_postings',
        'job_enquiries' => 'tbl_job_enquiries',
        'inquiries' => 'tbl_contact_inquiries',
        'faqs' => 'tbl_faqs'
    ];
    foreach ($tableCounts as $key => $tableName) {
        try {
            $stmt = $db->query("SELECT COUNT(*) FROM `{$tableName}`");
            if ($stmt) {
                $counts[$key] = (int)$stmt->fetchColumn();
            }
        } catch (Exception $e) {
            $counts[$key] = 0;
        }
    }
}

$allJobPostings  = $contentRepo->getJobPostings(false);
$allJobEnquiries = $contentRepo->getJobEnquiries();
$allInquiries    = $contentRepo->getContactInquiries();
$allPageHeroes   = $contentRepo->getAllPageHeroes();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GILT EDGE ARCHITECTS — Admin Dashboard</title>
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
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-4px);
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
        .management-card {
            background: #FFFFFF;
            border-radius: 16px;
            border: 1px solid var(--border-subtle);
            padding: 28px;
            height: 100%;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar Navigation -->
        <?php require_once __DIR__ . '/includes/sidebar.php'; ?>

        <!-- Main Content -->
        <div class="col-lg-10 p-4 p-md-5">
            <?php if (!empty($adminFeedback)): ?>
                <div class="alert alert-<?= $adminFeedback['type']; ?> alert-dismissible fade show mb-4 rounded-3" role="alert">
                    <i class="fa-solid fa-info-circle me-2"></i> <?= htmlspecialchars($adminFeedback['msg']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Header Row -->
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-5">
                <div>
                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-semibold mb-2">ADMINISTRATION CONTROL PANEL</span>
                    <h1 class="h2 font-serif fw-bold mb-1">Studio Admin Dashboard</h1>
                    <p class="text-muted mb-0">Logged in as <strong><?= htmlspecialchars($_SESSION['admin_username']); ?></strong> (<?= htmlspecialchars($_SESSION['admin_email']); ?>)</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex flex-wrap gap-2">
                    <a href="architecture.php" class="btn btn-outline-dark rounded-3 px-3 py-2 small fw-semibold">
                        <i class="fa-solid fa-compass-drafting me-1"></i> Architecture Practice
                    </a>
                    <a href="../careers" target="_blank" class="btn btn-dark rounded-3 px-3 py-2 small fw-semibold">
                        <i class="fa-solid fa-briefcase me-1"></i> Careers Page
                    </a>
                    <a href="../job-enquiry" target="_blank" class="btn btn-outline-dark rounded-3 px-3 py-2 small fw-semibold">
                        <i class="fa-solid fa-paper-plane me-1"></i> Job Enquiry Page
                    </a>
                    <a href="logout.php" class="btn btn-danger rounded-3 px-3 py-2 small fw-semibold">
                        <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                    </a>
                </div>
            </div>

            <!-- Stats Overview Cards -->
            <div class="row g-3 mb-5">
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="stat-card">
                        <div class="stat-number"><?= $counts['hero']; ?></div>
                        <div class="stat-label">Hero Banners</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <a href="architecture.php" class="text-decoration-none">
                        <div class="stat-card">
                            <div class="stat-number"><?= $counts['architecture']; ?></div>
                            <div class="stat-label">Architecture <i class="fa-solid fa-arrow-up-right-from-square ms-1" style="font-size: 0.65rem;"></i></div>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="stat-card">
                        <div class="stat-number"><?= $counts['interior']; ?></div>
                        <div class="stat-label">Interiors</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="stat-card">
                        <div class="stat-number"><?= $counts['gallery']; ?></div>
                        <div class="stat-label">Gallery</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="stat-card">
                        <div class="stat-number"><?= $counts['job_postings']; ?></div>
                        <div class="stat-label">Job Postings</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="stat-card">
                        <div class="stat-number"><?= $counts['testimonials']; ?></div>
                        <div class="stat-label">Testimonials</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="stat-card">
                        <div class="stat-number"><?= $counts['faqs']; ?></div>
                        <div class="stat-label">Home FAQs</div>
                    </div>
                </div>
            </div>

            <!-- Content Modules Overview -->
            <h3 class="h4 font-serif fw-bold mb-4">Studio Content Modules</h3>
            <div class="row g-4 mb-5">
                <div class="col-md-6 col-lg-3">
                    <div class="management-card">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="bg-light p-3 rounded-3 text-success fs-4"><i class="fa-solid fa-compass-drafting"></i></div>
                            <div>
                                <h5 class="fw-bold mb-1">Architecture Studio</h5>
                                <span class="small text-muted">Hero, Disciplines &amp; Process</span>
                            </div>
                        </div>
                        <p class="small text-muted mb-3">Manage architecture hero banner, disciplines, philosophy pillars, and methodology phases.</p>
                        <a href="architecture.php" class="btn btn-sm btn-outline-dark w-100">Manage Architecture</a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="management-card">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="bg-light p-3 rounded-3 text-primary fs-4"><i class="fa-solid fa-images"></i></div>
                            <div>
                                <h5 class="fw-bold mb-1">Portfolio Gallery</h5>
                                <span class="small text-muted">Projects & Filters</span>
                            </div>
                        </div>
                        <p class="small text-muted mb-3">Manage dynamic portfolio projects, multi-faceted filtering tags, and hero settings.</p>
                        <a href="gallery.php" class="btn btn-sm btn-outline-dark w-100">Manage Gallery</a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="management-card">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="bg-light p-3 rounded-3 text-warning fs-4"><i class="fa-solid fa-briefcase"></i></div>
                            <div>
                                <h5 class="fw-bold mb-1">Job Postings Module</h5>
                                <span class="small text-muted">Career Openings</span>
                            </div>
                        </div>
                        <p class="small text-muted mb-3">Create and manage architectural career postings published to the `/careers` page.</p>
                        <a href="job_postings.php" class="btn btn-sm btn-outline-dark w-100">Manage Openings</a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="management-card">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="bg-light p-3 rounded-3 text-danger fs-4"><i class="fa-solid fa-envelope-open-text"></i></div>
                            <div>
                                <h5 class="fw-bold mb-1">Job Enquiries Module</h5>
                                <span class="small text-muted">Candidate Applications</span>
                            </div>
                        </div>
                        <p class="small text-muted mb-3">Review candidate resumes, portfolios, experience, and update application statuses.</p>
                        <a href="job_enquiries.php" class="btn btn-sm btn-outline-dark w-100">Review Applications</a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="management-card">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="bg-light p-3 rounded-3 text-dark fs-4"><i class="fa-solid fa-comments"></i></div>
                            <div>
                                <h5 class="fw-bold mb-1">Client Testimonials</h5>
                                <span class="small text-muted">Reviews & Spotlight</span>
                            </div>
                        </div>
                        <p class="small text-muted mb-3">Manage verified client reviews, star ratings, category filters, and featured spotlight.</p>
                        <a href="testimonials.php" class="btn btn-sm btn-outline-dark w-100">Manage Testimonials</a>
                    </div>
                </div>
            </div>

            <!-- SECTION 1: JOB POSTINGS MANAGEMENT -->
            <div class="card border border-subtle shadow-sm p-4 mb-5 rounded-4" id="section-jobs">
                <div class="d-flex flex-wrap align-items-center justify-content-between pb-3 mb-4 border-bottom">
                    <div>
                        <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill font-sans mb-1">CAREER OPENINGS</span>
                        <h3 class="font-serif fw-bold h4 mb-0">Job Postings Management</h3>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm rounded-3 px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalAddJob">
                        <i class="fa-solid fa-plus me-1"></i> Add New Job Posting
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Code</th>
                                <th>Position Title</th>
                                <th>Department</th>
                                <th>Location & Type</th>
                                <th>Experience</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($allJobPostings)): ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">No job postings found. Click 'Add New Job Posting' above to create one.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($allJobPostings as $job): ?>
                                    <tr>
                                        <td><span class="badge bg-dark"><?= htmlspecialchars($job['job_code']); ?></span></td>
                                        <td class="fw-bold"><?= htmlspecialchars($job['title']); ?></td>
                                        <td><span class="badge bg-secondary-subtle text-dark"><?= htmlspecialchars($job['department']); ?></span></td>
                                        <td><small><?= htmlspecialchars($job['location']); ?> (<?= htmlspecialchars($job['job_type']); ?>)</small></td>
                                        <td><small><?= htmlspecialchars($job['experience']); ?></small></td>
                                        <td>
                                            <?php if ($job['is_active']): ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <button type="button" class="btn btn-outline-primary btn-sm me-1" data-bs-toggle="modal" data-bs-target="#modalEditJob<?= $job['id']; ?>" title="Edit Job Posting">
                                                <i class="fa-solid fa-pen-to-square"></i> Edit
                                            </button>

                                            <form action="index.php#section-jobs" method="POST" class="d-inline">
                                <?= csrfField(); ?>
                                                <input type="hidden" name="job_id" value="<?= $job['id']; ?>">
                                                <input type="hidden" name="status" value="<?= $job['is_active'] ? 0 : 1; ?>">
                                                <button type="submit" name="action_toggle_job_status" class="btn btn-outline-<?= $job['is_active'] ? 'warning' : 'success'; ?> btn-sm me-1" title="Toggle Status">
                                                    <?= $job['is_active'] ? '<i class="fa-solid fa-eye-slash"></i> Disable' : '<i class="fa-solid fa-eye"></i> Enable'; ?>
                                                </button>
                                            </form>

                                            <form action="index.php#section-jobs" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this job posting?');">
                                <?= csrfField(); ?>
                                                <input type="hidden" name="job_id" value="<?= $job['id']; ?>">
                                                <button type="submit" name="action_delete_job" class="btn btn-outline-danger btn-sm">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>

                                            <!-- Modal: Edit Job Posting -->
                                            <div class="modal fade text-start" id="modalEditJob<?= $job['id']; ?>" tabindex="-1" aria-labelledby="modalEditJobLabel<?= $job['id']; ?>" aria-hidden="true">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <form action="index.php#section-jobs" method="POST">
                                <?= csrfField(); ?>
                                                            <input type="hidden" name="action_update_job" value="1">
                                                            <input type="hidden" name="job_id" value="<?= $job['id']; ?>">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title font-serif fw-bold" id="modalEditJobLabel<?= $job['id']; ?>">Edit Job Posting — [<?= htmlspecialchars($job['job_code']); ?>]</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="row g-3">
                                                                    <div class="col-md-4">
                                                                        <label class="form-label small fw-bold">Job Code</label>
                                                                        <input type="text" name="job_code" class="form-control" value="<?= htmlspecialchars($job['job_code']); ?>" required>
                                                                    </div>
                                                                    <div class="col-md-8">
                                                                        <label class="form-label small fw-bold">Job Title</label>
                                                                        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($job['title']); ?>" required>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <label class="form-label small fw-bold">Department</label>
                                                                        <input type="text" name="department" class="form-control" value="<?= htmlspecialchars($job['department']); ?>" required>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <label class="form-label small fw-bold">Location</label>
                                                                        <input type="text" name="location" class="form-control" value="<?= htmlspecialchars($job['location']); ?>" required>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <label class="form-label small fw-bold">Job Type</label>
                                                                        <select name="job_type" class="form-select">
                                                                            <option value="Full-time" <?= ($job['job_type'] === 'Full-time') ? 'selected' : ''; ?>>Full-time</option>
                                                                            <option value="Part-time" <?= ($job['job_type'] === 'Part-time') ? 'selected' : ''; ?>>Part-time</option>
                                                                            <option value="Hybrid" <?= ($job['job_type'] === 'Hybrid') ? 'selected' : ''; ?>>Hybrid</option>
                                                                            <option value="Remote" <?= ($job['job_type'] === 'Remote') ? 'selected' : ''; ?>>Remote</option>
                                                                            <option value="Contract" <?= ($job['job_type'] === 'Contract') ? 'selected' : ''; ?>>Contract</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <label class="form-label small fw-bold">Experience Needed</label>
                                                                        <input type="text" name="experience" class="form-control" value="<?= htmlspecialchars($job['experience']); ?>" required>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <label class="form-label small fw-bold">Display Order</label>
                                                                        <input type="number" name="display_order" class="form-control" value="<?= intval($job['display_order']); ?>" required>
                                                                    </div>
                                                                    <div class="col-12">
                                                                        <label class="form-label small fw-bold">Overview / Summary</label>
                                                                        <textarea name="overview" class="form-control" rows="2" required><?= htmlspecialchars($job['overview']); ?></textarea>
                                                                    </div>
                                                                    <div class="col-12">
                                                                        <label class="form-label small fw-bold">Responsibilities (One per line)</label>
                                                                        <textarea name="responsibilities" class="form-control" rows="4" required><?= htmlspecialchars($job['responsibilities']); ?></textarea>
                                                                    </div>
                                                                    <div class="col-12">
                                                                        <label class="form-label small fw-bold">Requirements (One per line)</label>
                                                                        <textarea name="requirements" class="form-control" rows="4" required><?= htmlspecialchars($job['requirements']); ?></textarea>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" class="btn btn-primary">Save Changes</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- SECTION 2: CANDIDATE JOB ENQUIRIES REVIEW -->
            <div class="card border border-subtle shadow-sm p-4 mb-5 rounded-4" id="section-enquiries">
                <div class="d-flex flex-wrap align-items-center justify-content-between pb-3 mb-4 border-bottom">
                    <div>
                        <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill font-sans mb-1">CANDIDATE APPLICATIONS</span>
                        <h3 class="font-serif fw-bold h4 mb-0">Received Job Enquiries</h3>
                    </div>
                    <span class="badge bg-dark text-white px-3 py-2">Total Received: <?= count($allJobEnquiries); ?></span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Applicant</th>
                                <th>Contact info</th>
                                <th>Position Applied</th>
                                <th>Exp</th>
                                <th>Portfolio / CV</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($allJobEnquiries)): ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">No job enquiries received yet. Form submissions from `/job-enquiry` will appear here.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($allJobEnquiries as $enquiry): ?>
                                    <tr>
                                        <td><small class="text-muted"><?= date('M d, Y', strtotime($enquiry['created_at'] ?? 'now')); ?></small></td>
                                        <td class="fw-bold"><?= htmlspecialchars($enquiry['applicant_name']); ?></td>
                                        <td>
                                            <small class="d-block"><i class="fa-solid fa-envelope me-1 text-muted"></i> <?= htmlspecialchars($enquiry['email']); ?></small>
                                            <small class="d-block"><i class="fa-solid fa-phone me-1 text-muted"></i> <?= htmlspecialchars($enquiry['phone']); ?></small>
                                        </td>
                                        <td><span class="badge bg-info-subtle text-info-emphasis border"><?= htmlspecialchars($enquiry['position_applied']); ?></span></td>
                                        <td><small><?= htmlspecialchars($enquiry['experience_years']); ?></small></td>
                                        <td>
                                            <?php if (!empty($enquiry['portfolio_url'])): ?>
                                                <a href="<?= htmlspecialchars($enquiry['portfolio_url']); ?>" target="_blank" class="btn btn-xs btn-outline-primary py-1 px-2 small">
                                                    <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Open Portfolio
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted small">N/A</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <form action="index.php#section-enquiries" method="POST" class="d-inline">
                                <?= csrfField(); ?>
                                                <input type="hidden" name="enquiry_id" value="<?= $enquiry['id']; ?>">
                                                <input type="hidden" name="action_update_enquiry_status" value="1">
                                                <select name="status" class="form-select form-select-sm d-inline-block w-auto" onchange="this.form.submit()">
                                                    <option value="New" <?= ($enquiry['status'] === 'New') ? 'selected' : ''; ?>>New</option>
                                                    <option value="Under Review" <?= ($enquiry['status'] === 'Under Review') ? 'selected' : ''; ?>>Under Review</option>
                                                    <option value="Shortlisted" <?= ($enquiry['status'] === 'Shortlisted') ? 'selected' : ''; ?>>Shortlisted</option>
                                                    <option value="Rejected" <?= ($enquiry['status'] === 'Rejected') ? 'selected' : ''; ?>>Rejected</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td class="text-end">
                                            <form action="index.php#section-enquiries" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this enquiry record?');">
                                <?= csrfField(); ?>
                                                <input type="hidden" name="enquiry_id" value="<?= $enquiry['id']; ?>">
                                                <button type="submit" name="action_delete_enquiry" class="btn btn-outline-danger btn-sm">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="8" class="bg-light-subtle py-2 px-3">
                                            <small class="text-secondary"><strong class="text-dark">Cover Statement:</strong> <?= nl2br(htmlspecialchars($enquiry['message'])); ?></small>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
            </div>

            <!-- SECTION 3: DYNAMIC PAGE HEROES MANAGEMENT -->
            <div class="card border border-subtle shadow-sm p-4 mb-5 rounded-4" id="section-page-heroes">
                <div class="d-flex flex-wrap align-items-center justify-content-between pb-3 mb-4 border-bottom">
                    <div>
                        <span class="badge bg-warning-subtle text-dark px-3 py-2 rounded-pill font-sans mb-1">PAGE HERO BANNERS</span>
                        <h3 class="font-serif fw-bold h4 mb-0">Dynamic Page Hero Headers</h3>
                    </div>
                    <span class="badge bg-dark text-white px-3 py-2">Total Page Heroes: <?= count($allPageHeroes); ?></span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Page Slug</th>
                                <th>Eyebrow Label</th>
                                <th>Headline (Line 1 & 2 + Accent)</th>
                                <th>Hero Image Path</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($allPageHeroes)): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">No page heroes configured in DB yet. Default fallback headers are active.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($allPageHeroes as $hero): ?>
                                    <tr>
                                        <td><span class="badge bg-dark">/<?= htmlspecialchars($hero['page_slug']); ?></span></td>
                                        <td><small class="fw-bold text-accent"><?= htmlspecialchars($hero['eyebrow']); ?></small></td>
                                        <td>
                                            <small class="d-block text-dark fw-bold"><?= htmlspecialchars($hero['headline_line1']); ?> <?= htmlspecialchars($hero['headline_line2']); ?></small>
                                            <small class="d-block text-muted font-serif-italic"><?= htmlspecialchars($hero['headline_accent']); ?></small>
                                        </td>
                                        <td><small class="text-muted"><?= htmlspecialchars($hero['image_path']); ?></small></td>
                                        <td>
                                            <?php if ($hero['is_active']): ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditHero<?= $hero['id']; ?>">
                                                <i class="fa-solid fa-pen-to-square"></i> Edit Hero
                                            </button>

                                            <!-- Modal: Edit Page Hero -->
                                            <div class="modal fade text-start" id="modalEditHero<?= $hero['id']; ?>" tabindex="-1" aria-labelledby="modalEditHeroLabel<?= $hero['id']; ?>" aria-hidden="true">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <form action="index.php#section-page-heroes" method="POST">
                                <?= csrfField(); ?>
                                                            <input type="hidden" name="action_update_page_hero" value="1">
                                                            <input type="hidden" name="page_slug" value="<?= htmlspecialchars($hero['page_slug']); ?>">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title font-serif fw-bold" id="modalEditHeroLabel<?= $hero['id']; ?>">Edit Page Hero Banner — /<?= htmlspecialchars($hero['page_slug']); ?></h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="row g-3">
                                                                    <div class="col-md-12">
                                                                        <label class="form-label small fw-bold">Eyebrow / Category Tag</label>
                                                                        <input type="text" name="eyebrow" class="form-control" value="<?= htmlspecialchars($hero['eyebrow']); ?>" required>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <label class="form-label small fw-bold">Headline Line 1</label>
                                                                        <input type="text" name="headline_line1" class="form-control" value="<?= htmlspecialchars($hero['headline_line1']); ?>" required>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <label class="form-label small fw-bold">Headline Line 2</label>
                                                                        <input type="text" name="headline_line2" class="form-control" value="<?= htmlspecialchars($hero['headline_line2']); ?>" required>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <label class="form-label small fw-bold">Headline Accent (Italic)</label>
                                                                        <input type="text" name="headline_accent" class="form-control" value="<?= htmlspecialchars($hero['headline_accent']); ?>" required>
                                                                    </div>
                                                                    <div class="col-12">
                                                                        <label class="form-label small fw-bold">Hero Description Paragraph</label>
                                                                        <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($hero['description']); ?></textarea>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <label class="form-label small fw-bold">Primary CTA Text</label>
                                                                        <input type="text" name="cta_text" class="form-control" value="<?= htmlspecialchars($hero['cta_text'] ?? ''); ?>">
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <label class="form-label small fw-bold">Primary CTA Link</label>
                                                                        <input type="text" name="cta_link" class="form-control" value="<?= htmlspecialchars($hero['cta_link'] ?? ''); ?>">
                                                                    </div>
                                                                    <div class="col-12">
                                                                        <label class="form-label small fw-bold">Background / Feature Image Path</label>
                                                                        <input type="text" name="image_path" class="form-control" value="<?= htmlspecialchars($hero['image_path']); ?>" required>
                                                                    </div>
                                                                    <div class="col-12">
                                                                        <label class="form-label small fw-bold">Stats JSON (Optional)</label>
                                                                        <textarea name="stats_json" class="form-control font-monospace x-small" rows="3"><?= htmlspecialchars($hero['stats_json'] ?? ''); ?></textarea>
                                                                        <div class="form-text x-small">Format: [{"value":"BESPOKE","label":"CREATIVE AUTONOMY"},{"value":"GLOBAL","label":"LUXURY PORTFOLIO"}]</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" class="btn btn-primary">Save Hero Header</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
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
</div>

<!-- Modal: Add New Job Posting -->
<div class="modal fade" id="modalAddJob" tabindex="-1" aria-labelledby="modalAddJobLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="index.php#section-jobs" method="POST">
                                <?= csrfField(); ?>
                <input type="hidden" name="action_create_job" value="1">
                <div class="modal-header">
                    <h5 class="modal-title font-serif fw-bold" id="modalAddJobLabel">Create New Job Posting</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Job Code</label>
                            <input type="text" name="job_code" class="form-control" placeholder="GEA-ARCH-05" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-bold">Job Title</label>
                            <input type="text" name="title" class="form-control" placeholder="Lead Landscape Architect" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Department</label>
                            <input type="text" name="department" class="form-control" placeholder="Architecture / Interior" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Location</label>
                            <input type="text" name="location" class="form-control" placeholder="Jaipur Studio / Hybrid" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Experience Needed</label>
                            <input type="text" name="experience" class="form-control" placeholder="4 - 7 Years" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Overview / Summary</label>
                            <textarea name="overview" class="form-control" rows="2" placeholder="Brief summary of role..." required></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Responsibilities (One per line)</label>
                            <textarea name="responsibilities" class="form-control" rows="4" placeholder="Lead architectural master planning...&#10;Manage client reviews..." required></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Requirements (One per line)</label>
                            <textarea name="requirements" class="form-control" rows="4" placeholder="Bachelor or Master degree in Architecture...&#10;Proficient in Revit and Rhino..." required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Posting</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Add New FAQ -->
<div class="modal fade" id="modalAddFaq" tabindex="-1" aria-labelledby="modalAddFaqLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="index.php#section-faqs" method="POST">
                                <?= csrfField(); ?>
                <input type="hidden" name="action_create_faq" value="1">
                <div class="modal-header">
                    <h5 class="modal-title font-serif fw-bold" id="modalAddFaqLabel">Create New FAQ Item</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label small fw-bold">Question</label>
                            <input type="text" name="question" class="form-control" placeholder="What architectural approvals do you manage?" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Category</label>
                            <input type="text" name="category" class="form-control" placeholder="Consultation / Execution / Turnkey" value="General" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Display Order</label>
                            <input type="number" name="display_order" class="form-control" value="0" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Detailed Answer</label>
                            <textarea name="answer" class="form-control" rows="4" placeholder="Provide a detailed, clear answer..." required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save FAQ Item</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

