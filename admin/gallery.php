<?php
/**
 * GILT EDGE ARCHITECTS — ADMIN GALLERY MANAGEMENT
 * Complete dynamic management for Gallery Projects, Multi-Faceted Filters, and Page Hero.
 */

require_once __DIR__ . '/auth_check.php';

$database = new Database();
$db = $database->getConnection();
$contentRepo = new ContentRepository();
$adminFeedback = null;

// Handle CRUD & Settings Actions (PRG Pattern)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        $_SESSION['gallery_feedback'] = ['type' => 'danger', 'msg' => 'Security token expired or invalid request. Please reload and try again.'];
        header("Location: gallery.php");
        exit();
    }
    if (isset($_POST['action_create_project'])) {
        $created = $contentRepo->createGalleryProject($_POST, $_FILES);
        $_SESSION['gallery_feedback'] = $created
            ? ['type' => 'success', 'msg' => 'New gallery project created successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to create gallery project. Please verify inputs or database connection.'];
    } elseif (isset($_POST['action_update_project'])) {
        $updated = $contentRepo->updateGalleryProject($_POST['project_id'], $_POST, $_FILES);
        $_SESSION['gallery_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Gallery project updated successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to update gallery project.'];
    } elseif (isset($_POST['action_delete_project'])) {
        $deleted = $contentRepo->deleteGalleryProject($_POST['project_id']);
        $_SESSION['gallery_feedback'] = $deleted
            ? ['type' => 'success', 'msg' => 'Gallery project deleted permanently.']
            : ['type' => 'danger', 'msg' => 'Failed to delete gallery project.'];
    } elseif (isset($_POST['action_toggle_status'])) {
        $updated = $contentRepo->toggleGalleryProjectStatus($_POST['project_id'], $_POST['status']);
        $_SESSION['gallery_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Project visibility status updated.']
            : ['type' => 'danger', 'msg' => 'Failed to update visibility status.'];
    } elseif (isset($_POST['action_update_hero'])) {
        $updated = $contentRepo->updateGalleryHero($_POST, $_FILES);
        $_SESSION['gallery_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Gallery page hero settings and studio metrics updated successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to update hero settings.'];
    }

    header("Location: gallery.php");
    exit();
}

// Consume flash message
if (isset($_SESSION['gallery_feedback'])) {
    $adminFeedback = $_SESSION['gallery_feedback'];
    unset($_SESSION['gallery_feedback']);
}

// Fetch all projects (active + inactive) and hero settings
$allProjects   = $contentRepo->getGalleryProjects(false);
$heroData      = $contentRepo->getGalleryPageHero();
$filterOptions = $contentRepo->getGalleryFilterOptions();

// Compute KPIs
$totalProjects  = count($allProjects);
$activeProjects = count(array_filter($allProjects, fn($p) => !empty($p['is_active'])));
$inactiveProjects = $totalProjects - $activeProjects;
$categoriesCount = count($filterOptions['categories']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery Management — GILT EDGE ARCHITECTS Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-ivory: #FBF9F5;
            --bg-dark: #141413;
            --accent-terracotta: #C26D47;
            --accent-gold: #D4AF37;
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
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-4px);
        }
        .stat-number {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.3rem;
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
        .project-thumb {
            width: 80px;
            height: 56px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid var(--border-subtle);
        }
        .badge-cat {
            background-color: rgba(194, 109, 71, 0.12);
            color: var(--accent-terracotta);
            font-size: 0.75rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 50px;
        }
        .badge-service {
            background-color: rgba(20, 20, 19, 0.08);
            color: #141413;
            font-size: 0.72rem;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 50px;
        }
        .table-card {
            background: #FFFFFF;
            border-radius: 16px;
            border: 1px solid var(--border-subtle);
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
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
                <div class="alert alert-<?= $adminFeedback['type']; ?> alert-dismissible fade show mb-4 rounded-3" role="alert">
                    <i class="fa-solid fa-info-circle me-2"></i> <?= htmlspecialchars($adminFeedback['msg']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Page Title Bar -->
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                <div>
                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-semibold mb-2">DYNAMIC PORTFOLIO MODULE</span>
                    <h1 class="h2 font-serif fw-bold mb-1">Gallery Projects Management</h1>
                    <p class="text-muted mb-0">Full CRUD control for projects, multi-faceted filtering metadata, and hero banner settings.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-primary rounded-3 px-3 py-2 small fw-semibold" data-bs-toggle="modal" data-bs-target="#modalAddProject">
                        <i class="fa-solid fa-plus me-1"></i> Add New Project
                    </button>
                    <button type="button" class="btn btn-outline-dark rounded-3 px-3 py-2 small fw-semibold" data-bs-toggle="collapse" data-bs-target="#heroSettingsCard" aria-expanded="false">
                        <i class="fa-solid fa-sliders me-1"></i> Page Hero Settings
                    </button>
                    <a href="../gallery.php" target="_blank" class="btn btn-dark rounded-3 px-3 py-2 small fw-semibold">
                        <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Live Gallery
                    </a>
                </div>
            </div>

            <!-- KPIs Overview -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $totalProjects; ?></div>
                        <div class="stat-label">Total Projects</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number text-success"><?= $activeProjects; ?></div>
                        <div class="stat-label">Active in Gallery</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number text-secondary"><?= $inactiveProjects; ?></div>
                        <div class="stat-label">Inactive / Drafts</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $categoriesCount; ?></div>
                        <div class="stat-label">Categories Filterable</div>
                    </div>
                </div>
            </div>

            <!-- Collapsible Hero Settings Card -->
            <div class="collapse mb-4" id="heroSettingsCard">
                <div class="card border border-subtle shadow-sm p-4 rounded-4 bg-white">
                    <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom">
                        <h4 class="font-serif fw-bold mb-0"><i class="fa-solid fa-heading me-2 text-accent"></i> Gallery Page Hero Settings</h4>
                        <span class="badge bg-light text-muted border px-3 py-1">Synced to `tbl_page_heroes`</span>
                    </div>
                    <form action="gallery.php" method="POST" enctype="multipart/form-data">
                        <?= csrfField(); ?>
                        <input type="hidden" name="action_update_hero" value="1">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label small fw-bold text-muted">Eyebrow Label</label>
                                <input type="text" name="eyebrow" class="form-control" value="<?= htmlspecialchars($heroData['eyebrow'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted">Headline Line 1</label>
                                <input type="text" name="headline_line1" class="form-control" value="<?= htmlspecialchars($heroData['headline_line1'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted">Headline Line 2</label>
                                <input type="text" name="headline_line2" class="form-control" value="<?= htmlspecialchars($heroData['headline_line2'] ?? ''); ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted">Headline Accent (Italic)</label>
                                <input type="text" name="headline_accent" class="form-control" value="<?= htmlspecialchars($heroData['headline_accent'] ?? ''); ?>">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label small fw-bold text-muted">Hero Description Paragraph</label>
                                <textarea name="description" class="form-control" rows="2" required><?= htmlspecialchars($heroData['description'] ?? ''); ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Hero Feature Image Upload</label>
                                <input type="file" name="hero_image" class="form-control" accept="image/*">
                                <small class="text-muted">Current: <?= htmlspecialchars($heroData['image_path'] ?? ''); ?></small>
                                <input type="hidden" name="image_path" value="<?= htmlspecialchars($heroData['image_path'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted"><i class="fa-solid fa-magnifying-glass text-success me-1"></i> Hero Image Alt Tag (Google SEO)</label>
                                <input type="text" name="image_alt" class="form-control" value="<?= htmlspecialchars($heroData['image_alt'] ?? ''); ?>" placeholder="e.g. Curated Architectural Portfolio — Gilt Edge Architects">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">CTA Text</label>
                                <input type="text" name="cta_text" class="form-control" value="<?= htmlspecialchars($heroData['cta_text'] ?? 'FILTER PORTFOLIO'); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">CTA Target Link</label>
                                <input type="text" name="cta_link" class="form-control" value="<?= htmlspecialchars($heroData['cta_link'] ?? '#gallery-filters'); ?>">
                            </div>

                            <!-- Studio Metrics / Stats Strip -->
                            <div class="col-12 mt-3 pt-3 border-top">
                                <label class="form-label small fw-bold text-muted d-block">Studio Metrics Counters (4 Stats)</label>
                                <div class="row g-2">
                                    <?php 
                                    $stats = $heroData['stats'] ?? [
                                        ['value' => '250+', 'label' => 'Bespoke Projects'],
                                        ['value' => '28', 'label' => 'International Awards'],
                                        ['value' => '16', 'label' => 'Global Countries'],
                                        ['value' => '100%', 'label' => 'Bespoke Precision']
                                    ];
                                    foreach ($stats as $idx => $st): 
                                    ?>
                                        <div class="col-md-3">
                                            <div class="p-2 border rounded bg-light">
                                                <input type="text" name="stat_val[]" class="form-control form-control-sm mb-1 fw-bold" placeholder="Value (e.g. 250+)" value="<?= htmlspecialchars($st['value']); ?>">
                                                <input type="text" name="stat_lbl[]" class="form-control form-control-sm" placeholder="Label" value="<?= htmlspecialchars($st['label']); ?>">
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="col-12 text-end mt-3">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fa-solid fa-save me-1"></i> Save Hero Changes
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Projects Table & Filter Toolbar -->
            <div class="table-card p-4">
                <div class="row g-3 align-items-center justify-content-between mb-4">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                            <input type="text" id="adminTableSearch" class="form-control bg-light border-start-0" placeholder="Filter projects by title or location...">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <select id="adminCategoryFilter" class="form-select bg-light">
                            <option value="all">All Categories (<?= $totalProjects; ?>)</option>
                            <?php foreach ($filterOptions['categories'] as $cat): ?>
                                <option value="<?= htmlspecialchars($cat); ?>"><?= htmlspecialchars($cat); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddProject">
                            <i class="fa-solid fa-plus me-1"></i> Add Project
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="projectsTable">
                        <thead class="table-light">
                            <tr class="x-small text-uppercase tracking-wider text-muted">
                                <th style="width: 50px;">#</th>
                                <th style="width: 100px;">Photo</th>
                                <th>Project & Location</th>
                                <th>Category & Service</th>
                                <th>Product / Element</th>
                                <th>Year & Area</th>
                                <th style="width: 80px;">Status</th>
                                <th style="width: 120px;" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($allProjects)): ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <i class="fa-solid fa-folder-open display-6 mb-2 d-block"></i>
                                        No gallery projects found. Click "Add New Project" to get started.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($allProjects as $project): ?>
                                    <tr class="project-row" 
                                        data-title="<?= htmlspecialchars(strtolower($project['title'] . ' ' . $project['location'])); ?>"
                                        data-category="<?= htmlspecialchars($project['category']); ?>">
                                        <td class="fw-bold font-serif text-accent"><?= htmlspecialchars($project['number']); ?></td>
                                        <td>
                                            <img src="../<?= htmlspecialchars($project['image_path']); ?>" alt="<?= htmlspecialchars($project['title']); ?>" class="project-thumb">
                                        </td>
                                        <td>
                                            <div class="fw-bold text-heading font-serif h6 mb-0"><?= htmlspecialchars($project['title']); ?></div>
                                            <small class="text-muted"><i class="fa-solid fa-location-dot me-1 text-accent"></i> <?= htmlspecialchars($project['location']); ?></small>
                                        </td>
                                        <td>
                                            <span class="badge-cat mb-1 d-inline-block"><?= htmlspecialchars($project['category']); ?></span>
                                            <div><span class="badge-service"><?= htmlspecialchars($project['service'] ?? 'Residential Architecture'); ?></span></div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border small"><?= htmlspecialchars($project['product_type'] ?? 'Glass Monoliths'); ?></span>
                                        </td>
                                        <td>
                                            <span class="small fw-semibold d-block"><?= htmlspecialchars($project['year'] ?? '2025'); ?></span>
                                            <small class="text-muted"><?= htmlspecialchars($project['area'] ?? '5,000 sq ft'); ?></small>
                                        </td>
                                        <td>
                                            <form action="gallery.php" method="POST" class="d-inline">
                                                <?= csrfField(); ?>
                                                <input type="hidden" name="action_toggle_status" value="1">
                                                <input type="hidden" name="project_id" value="<?= $project['id']; ?>">
                                                <input type="hidden" name="status" value="<?= !empty($project['is_active']) ? 0 : 1; ?>">
                                                <button type="submit" class="btn btn-sm <?= !empty($project['is_active']) ? 'btn-success' : 'btn-outline-secondary'; ?> rounded-pill px-2 py-0" style="font-size: 0.72rem;">
                                                    <?= !empty($project['is_active']) ? 'Active' : 'Draft'; ?>
                                                </button>
                                            </form>
                                        </td>
                                        <td class="text-end">
                                            <button type="button" class="btn btn-sm btn-outline-dark me-1 edit-project-btn"
                                                    data-id="<?= $project['id']; ?>"
                                                    data-number="<?= htmlspecialchars($project['number']); ?>"
                                                    data-title="<?= htmlspecialchars($project['title']); ?>"
                                                    data-category="<?= htmlspecialchars($project['category']); ?>"
                                                    data-service="<?= htmlspecialchars($project['service'] ?? 'Residential Architecture'); ?>"
                                                    data-product="<?= htmlspecialchars($project['product_type'] ?? 'Glass Monoliths'); ?>"
                                                    data-location="<?= htmlspecialchars($project['location']); ?>"
                                                    data-year="<?= htmlspecialchars($project['year'] ?? '2025'); ?>"
                                                    data-area="<?= htmlspecialchars($project['area'] ?? '5,000 sq ft'); ?>"
                                                    data-image="<?= htmlspecialchars($project['image_path']); ?>"
                                                    data-size-class="<?= htmlspecialchars($project['size_class'] ?? 'col-lg-6 col-md-6'); ?>"
                                                    data-description="<?= htmlspecialchars($project['description'] ?? ''); ?>"
                                                    data-order="<?= htmlspecialchars($project['display_order'] ?? 0); ?>"
                                                    data-alt="<?= htmlspecialchars($project['image_alt'] ?? ''); ?>"
                                                    data-active="<?= !empty($project['is_active']) ? 1 : 0; ?>"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalEditProject">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger delete-project-btn"
                                                    data-id="<?= $project['id']; ?>"
                                                    data-title="<?= htmlspecialchars($project['title']); ?>"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalDeleteProject">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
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

<!-- Modal: Add New Project -->
<div class="modal fade" id="modalAddProject" tabindex="-1" aria-labelledby="modalAddProjectLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <form action="gallery.php" method="POST" enctype="multipart/form-data">
                <?= csrfField(); ?>
                <input type="hidden" name="action_create_project" value="1">
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title font-serif fw-bold" id="modalAddProjectLabel">
                        <i class="fa-solid fa-plus-circle me-2 text-accent"></i> Add New Gallery Project
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Project Number</label>
                            <input type="text" name="number" class="form-control" placeholder="e.g. 08">
                        </div>
                        <div class="col-md-9">
                            <label class="form-label small fw-bold text-muted">Project Title</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. THE GLASS MONOLITH" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Category</label>
                            <input type="text" name="category" class="form-control" list="categoryOptions" placeholder="Architecture / Interior Design" required>
                            <datalist id="categoryOptions">
                                <option value="Architecture">
                                <option value="Interior Design">
                                <option value="Bespoke Spaces">
                                <option value="Landscape Architecture">
                            </datalist>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Service</label>
                            <input type="text" name="service" class="form-control" list="serviceOptions" placeholder="e.g. Residential Architecture" required>
                            <datalist id="serviceOptions">
                                <option value="Residential Architecture">
                                <option value="Commercial Architecture">
                                <option value="Custom Furniture & Joinery">
                                <option value="Material & Art Curation">
                                <option value="Hospitality Interiors">
                            </datalist>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Product / Element</label>
                            <input type="text" name="product_type" class="form-control" list="productOptions" placeholder="e.g. Glass Monoliths" required>
                            <datalist id="productOptions">
                                <option value="Glass Monoliths">
                                <option value="Travertine & Stone">
                                <option value="Custom Joinery">
                                <option value="Sculptural Stairways">
                                <option value="Steel & Metalwork">
                            </datalist>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Location</label>
                            <input type="text" name="location" class="form-control" placeholder="e.g. Malibu, USA or Jaipur, India" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Completion Year</label>
                            <input type="text" name="year" class="form-control" placeholder="2025" value="2025">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Total Area</label>
                            <input type="text" name="area" class="form-control" placeholder="e.g. 10,500 sq ft">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Upload High-Res Photo</label>
                            <input type="file" name="image_file" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Or Asset Image Path</label>
                            <input type="text" name="image_path" class="form-control" placeholder="assets/images/gallery/gallery_2.jpg" value="assets/images/gallery/gallery_2.jpg">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted"><i class="fa-solid fa-magnifying-glass text-success me-1"></i> Image Alt Tag (Google SEO)</label>
                            <input type="text" name="image_alt" class="form-control" placeholder="e.g. The Glass Pavilion — Architectural Villa Facade in Malibu">
                            <div class="form-text">Describe the project photo clearly for Google image indexing and SEO accessibility. If blank, auto-generates from title & category.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Grid Column Width</label>
                            <select name="size_class" class="form-select">
                                <option value="col-lg-8 col-md-12">Wide Feature (2/3 width) — col-lg-8 col-md-12</option>
                                <option value="col-lg-4 col-md-6" selected>Standard (1/3 width) — col-lg-4 col-md-6</option>
                                <option value="col-lg-6 col-md-6">Half Width (1/2 width) — col-lg-6 col-md-6</option>
                                <option value="col-lg-12 col-md-12">Full Panorama (100% width) — col-lg-12 col-md-12</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Display Order</label>
                            <input type="number" name="display_order" class="form-control" value="0">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Architectural / Interior Concept Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Describe the structural massing, materials used, natural illumination and client requirements..." required></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="addActiveCheck" checked>
                                <label class="form-check-label small" for="addActiveCheck">
                                    Publish directly to Live Portfolio Gallery
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Create Project</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Edit Project -->
<div class="modal fade" id="modalEditProject" tabindex="-1" aria-labelledby="modalEditProjectLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <form action="gallery.php" method="POST" enctype="multipart/form-data">
                <?= csrfField(); ?>
                <input type="hidden" name="action_update_project" value="1">
                <input type="hidden" name="project_id" id="editProjectId">
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title font-serif fw-bold" id="modalEditProjectLabel">
                        <i class="fa-solid fa-pen-to-square me-2 text-accent"></i> Edit Gallery Project
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Project Number</label>
                            <input type="text" name="number" id="editNumber" class="form-control" required>
                        </div>
                        <div class="col-md-9">
                            <label class="form-label small fw-bold text-muted">Project Title</label>
                            <input type="text" name="title" id="editTitle" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Category</label>
                            <input type="text" name="category" id="editCategory" class="form-control" list="categoryOptions" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Service</label>
                            <input type="text" name="service" id="editService" class="form-control" list="serviceOptions" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">Product / Element</label>
                            <input type="text" name="product_type" id="editProduct" class="form-control" list="productOptions" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Location</label>
                            <input type="text" name="location" id="editLocation" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Completion Year</label>
                            <input type="text" name="year" id="editYear" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Total Area</label>
                            <input type="text" name="area" id="editArea" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Replace Photo (Optional)</label>
                            <input type="file" name="image_file" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Or Current Image Path</label>
                            <input type="text" name="image_path" id="editImagePath" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted"><i class="fa-solid fa-magnifying-glass text-success me-1"></i> Image Alt Tag (Google SEO)</label>
                            <input type="text" name="image_alt" id="editImageAlt" class="form-control" placeholder="e.g. The Glass Pavilion — Architectural Villa Facade in Malibu">
                            <div class="form-text">Describe the project photo clearly for Google image indexing and SEO accessibility. If blank, auto-generates from title & category.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Grid Column Width</label>
                            <select name="size_class" id="editSizeClass" class="form-select">
                                <option value="col-lg-8 col-md-12">Wide Feature (2/3 width) — col-lg-8 col-md-12</option>
                                <option value="col-lg-4 col-md-6">Standard (1/3 width) — col-lg-4 col-md-6</option>
                                <option value="col-lg-6 col-md-6">Half Width (1/2 width) — col-lg-6 col-md-6</option>
                                <option value="col-lg-12 col-md-12">Full Panorama (100% width) — col-lg-12 col-md-12</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Display Order</label>
                            <input type="number" name="display_order" id="editOrder" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Architectural / Interior Concept Description</label>
                            <textarea name="description" id="editDescription" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="editActiveCheck">
                                <label class="form-check-label small" for="editActiveCheck">
                                    Active / Visible in Live Portfolio
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Update Project</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Delete Project Confirmation -->
<div class="modal fade" id="modalDeleteProject" tabindex="-1" aria-labelledby="modalDeleteProjectLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form action="gallery.php" method="POST">
                <?= csrfField(); ?>
                <input type="hidden" name="action_delete_project" value="1">
                <input type="hidden" name="project_id" id="deleteProjectId">
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title font-serif fw-bold text-danger" id="modalDeleteProjectLabel">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i> Confirm Permanent Deletion
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="mb-2">Are you sure you want to permanently delete project <strong id="deleteProjectTitle"></strong>?</p>
                    <p class="small text-muted mb-0">This action cannot be undone. The project will be removed from all front-end gallery listings.</p>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger px-4">Delete Project</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Edit Modal Populator
    document.querySelectorAll('.edit-project-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('editProjectId').value   = btn.getAttribute('data-id') || '';
            document.getElementById('editNumber').value      = btn.getAttribute('data-number') || '';
            document.getElementById('editTitle').value       = btn.getAttribute('data-title') || '';
            document.getElementById('editCategory').value    = btn.getAttribute('data-category') || '';
            document.getElementById('editService').value     = btn.getAttribute('data-service') || '';
            document.getElementById('editProduct').value     = btn.getAttribute('data-product') || '';
            document.getElementById('editLocation').value    = btn.getAttribute('data-location') || '';
            document.getElementById('editYear').value        = btn.getAttribute('data-year') || '';
            document.getElementById('editArea').value        = btn.getAttribute('data-area') || '';
            document.getElementById('editImagePath').value   = btn.getAttribute('data-image') || '';
            document.getElementById('editImageAlt').value    = btn.getAttribute('data-alt') || '';
            document.getElementById('editSizeClass').value   = btn.getAttribute('data-size-class') || 'col-lg-4 col-md-6';
            document.getElementById('editDescription').value = btn.getAttribute('data-description') || '';
            document.getElementById('editOrder').value       = btn.getAttribute('data-order') || 0;
            document.getElementById('editActiveCheck').checked = btn.getAttribute('data-active') === '1';
        });
    });

    // Delete Modal Populator
    document.querySelectorAll('.delete-project-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('deleteProjectId').value = btn.getAttribute('data-id') || '';
            document.getElementById('deleteProjectTitle').textContent = btn.getAttribute('data-title') || 'this project';
        });
    });

    // Table Search and Category Filter
    const searchInput = document.getElementById('adminTableSearch');
    const catFilter   = document.getElementById('adminCategoryFilter');
    const rows        = document.querySelectorAll('.project-row');

    const filterTable = () => {
        const query = searchInput ? searchInput.value.trim().toLowerCase() : '';
        const cat   = catFilter ? catFilter.value : 'all';

        rows.forEach(row => {
            const title = row.getAttribute('data-title') || '';
            const rowCat = row.getAttribute('data-category') || '';

            const matchesQuery = !query || title.includes(query);
            const matchesCat   = (cat === 'all') || (rowCat === cat);

            if (matchesQuery && matchesCat) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    };

    if (searchInput) searchInput.addEventListener('input', filterTable);
    if (catFilter) catFilter.addEventListener('change', filterTable);
});
</script>
</body>
</html>
