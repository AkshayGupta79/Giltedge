<?php
/**
 * GILT EDGE ARCHITECTS — ADMIN JOB POSTINGS MANAGEMENT
 * Standalone dedicated admin page for creating, editing, and managing architectural career openings & Careers Page Hero.
 */

require_once __DIR__ . '/auth_check.php';

$database = new Database();
$db = $database->getConnection();
$contentRepo = new ContentRepository();
$adminFeedback = $_SESSION['job_postings_feedback'] ?? null;
unset($_SESSION['job_postings_feedback']);

// Handle Admin Actions (PRG Pattern)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        $_SESSION['job_postings_feedback'] = ['type' => 'danger', 'msg' => 'Security token expired or invalid request. Please reload and try again.'];
        header("Location: job_postings.php");
        exit();
    }
    if (isset($_POST['action_create_job'])) {
        $created = $contentRepo->createJobPosting($_POST);
        $_SESSION['job_postings_feedback'] = $created
            ? ['type' => 'success', 'msg' => 'New job posting created successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to create job posting. Please check database fields.'];
    } elseif (isset($_POST['action_update_job'])) {
        $updated = $contentRepo->updateJobPosting($_POST['job_id'], $_POST);
        $_SESSION['job_postings_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Job posting updated successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to update job posting.'];
    } elseif (isset($_POST['action_toggle_job_status'])) {
        $updated = $contentRepo->updateJobPostingStatus($_POST['job_id'], $_POST['status']);
        $_SESSION['job_postings_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Job posting status updated successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to update job posting status.'];
    } elseif (isset($_POST['action_delete_job'])) {
        $deleted = $contentRepo->deleteJobPosting($_POST['job_id']);
        $_SESSION['job_postings_feedback'] = $deleted
            ? ['type' => 'success', 'msg' => 'Job posting deleted permanently.']
            : ['type' => 'danger', 'msg' => 'Failed to delete job posting.'];
    } elseif (isset($_POST['action_update_hero'])) {
        $updated = $contentRepo->updatePageHero('careers', $_POST);
        $_SESSION['job_postings_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Careers Page Hero header updated successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to update Careers Page Hero header.'];
    }

    header("Location: job_postings.php");
    exit();
}

// Fetch All Job Postings & Careers Hero Data
$allJobPostings = $contentRepo->getJobPostings(false);
$careersHero    = $contentRepo->getCareersHeroData();

// Calculate Statistics
$totalJobs    = count($allJobPostings);
$activeJobs   = count(array_filter($allJobPostings, fn($j) => $j['is_active'] == 1));
$inactiveJobs = $totalJobs - $activeJobs;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GILT EDGE ARCHITECTS — Job Postings Management</title>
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
                    <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill fw-semibold mb-2">TALENT & CAREERS MODULE</span>
                    <h1 class="h2 font-serif fw-bold mb-1">Job Postings Management</h1>
                    <p class="text-muted mb-0">Create, edit, and publish architectural job openings displayed on the public <code>/careers</code> page.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-primary rounded-3 px-3 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalAddJob">
                        <i class="fa-solid fa-plus me-1"></i> Add New Job Posting
                    </button>
                    <button type="button" class="btn btn-outline-dark rounded-3 px-3 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalEditHero">
                        <i class="fa-solid fa-pen-to-square me-1"></i> Edit Careers Page Hero
                    </button>
                    <a href="../careers" target="_blank" class="btn btn-dark rounded-3 px-3 py-2 fw-semibold">
                        <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Public Page
                    </a>
                </div>
            </div>

            <!-- Stats Overview Row -->
            <div class="row g-3 mb-5">
                <div class="col-6 col-md-4">
                    <div class="stat-card">
                        <div class="stat-number"><?= $totalJobs; ?></div>
                        <div class="stat-label">Total Job Postings</div>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="stat-card">
                        <div class="stat-number text-success"><?= $activeJobs; ?></div>
                        <div class="stat-label">Active & Published</div>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="stat-card">
                        <div class="stat-number text-muted"><?= $inactiveJobs; ?></div>
                        <div class="stat-label">Inactive / Hidden</div>
                    </div>
                </div>
            </div>

            <!-- Job Postings Main Management Table -->
            <div class="card border border-subtle shadow-sm p-4 mb-5 rounded-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between pb-3 mb-4 border-bottom">
                    <div>
                        <h3 class="font-serif fw-bold h4 mb-0">Architectural Openings List</h3>
                        <span class="text-muted small">Manage role descriptions, locations, experience, and requirements.</span>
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
                                <th>Experience Needed</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($allJobPostings)): ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-5">
                                        <i class="fa-solid fa-briefcase fs-1 text-muted mb-3 d-block"></i>
                                        No job postings found in database. Click 'Add New Job Posting' above to create one.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($allJobPostings as $job): ?>
                                    <tr>
                                        <td><span class="badge bg-dark font-monospace"><?= htmlspecialchars($job['job_code']); ?></span></td>
                                        <td class="fw-bold text-dark"><?= htmlspecialchars($job['title']); ?></td>
                                        <td><span class="badge bg-secondary-subtle text-dark border"><?= htmlspecialchars($job['department']); ?></span></td>
                                        <td><small class="text-muted"><?= htmlspecialchars($job['location']); ?> (<?= htmlspecialchars($job['job_type']); ?>)</small></td>
                                        <td><small class="fw-semibold"><?= htmlspecialchars($job['experience']); ?></small></td>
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

                                            <form action="job_postings.php" method="POST" class="d-inline">
                                                <?= csrfField(); ?>
                                                <input type="hidden" name="job_id" value="<?= $job['id']; ?>">
                                                <input type="hidden" name="status" value="<?= $job['is_active'] ? 0 : 1; ?>">
                                                <button type="submit" name="action_toggle_job_status" class="btn btn-outline-<?= $job['is_active'] ? 'warning' : 'success'; ?> btn-sm me-1" title="Toggle Active Status">
                                                    <?= $job['is_active'] ? '<i class="fa-solid fa-eye-slash"></i> Disable' : '<i class="fa-solid fa-eye"></i> Enable'; ?>
                                                </button>
                                            </form>

                                            <form action="job_postings.php" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this job posting permanently?');">
                                                <?= csrfField(); ?>
                                                <input type="hidden" name="job_id" value="<?= $job['id']; ?>">
                                                <button type="submit" name="action_delete_job" class="btn btn-outline-danger btn-sm" title="Delete Job Posting">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>

                                            <!-- Modal: Edit Job Posting -->
                                            <div class="modal fade text-start" id="modalEditJob<?= $job['id']; ?>" tabindex="-1" aria-labelledby="modalEditJobLabel<?= $job['id']; ?>" aria-hidden="true">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <form action="job_postings.php" method="POST">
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

        </div>
    </div>
</div>

<!-- Modal: Add New Job Posting -->
<div class="modal fade" id="modalAddJob" tabindex="-1" aria-labelledby="modalAddJobLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="job_postings.php" method="POST">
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
                            <textarea name="responsibilities" class="form-control" rows="4" placeholder="Lead conceptual design...&#10;Manage BIM models..." required></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Requirements (One per line)</label>
                            <textarea name="requirements" class="form-control" rows="4" placeholder="Degree in Architecture...&#10;Proficiency in Revit and Rhino..." required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Job Posting</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Edit Careers Page Hero Banner -->
<div class="modal fade" id="modalEditHero" tabindex="-1" aria-labelledby="modalEditHeroLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="job_postings.php" method="POST">
                <?= csrfField(); ?>
                <input type="hidden" name="action_update_hero" value="1">
                <div class="modal-header">
                    <h5 class="modal-title font-serif fw-bold" id="modalEditHeroLabel">Edit Careers Page Hero Header</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-bold">Eyebrow Tagline</label>
                            <input type="text" name="eyebrow" class="form-control" value="<?= htmlspecialchars($careersHero['eyebrow'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Headline Line 1</label>
                            <input type="text" name="headline_line1" class="form-control" value="<?= htmlspecialchars($careersHero['headline_line1'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Headline Line 2</label>
                            <input type="text" name="headline_line2" class="form-control" value="<?= htmlspecialchars($careersHero['headline_line2'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Headline Accent (Italic)</label>
                            <input type="text" name="headline_accent" class="form-control" value="<?= htmlspecialchars($careersHero['headline_accent'] ?? ''); ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Description Paragraph</label>
                            <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($careersHero['description'] ?? ''); ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">CTA Button Text</label>
                            <input type="text" name="cta_text" class="form-control" value="<?= htmlspecialchars($careersHero['cta_text'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">CTA Link</label>
                            <input type="text" name="cta_link" class="form-control" value="<?= htmlspecialchars($careersHero['cta_link'] ?? ''); ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Feature Image Path</label>
                            <input type="text" name="image_path" class="form-control" value="<?= htmlspecialchars($careersHero['image_path'] ?? ''); ?>" required>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
