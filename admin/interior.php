<?php
/**
 * GILT EDGE ARCHITECTS — ADMIN INTERIOR MANAGEMENT PAGE
 * Dynamic management for Interior Page Hero, Services/Disciplines, Philosophy, and 4-Phase Process Methodology.
 */

require_once __DIR__ . '/auth_check.php';

$database = new Database();
$db = $database->getConnection();
$contentRepo = new ContentRepository();
$adminFeedback = null;

// Handle CRUD & Settings Actions (Post/Redirect/Get pattern)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        $_SESSION['interior_feedback'] = ['type' => 'danger', 'msg' => 'Security token expired or invalid request. Please reload and try again.'];
        header("Location: interior.php");
        exit();
    }
    // 1. Update Page Hero
    if (isset($_POST['action_update_hero'])) {
        $updated = $contentRepo->updateInteriorHero($_POST, $_FILES);
        $_SESSION['interior_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Interior Page Hero banner and trust metrics updated successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to update Interior Page Hero.'];
    }
    // 2. Services CRUD
    elseif (isset($_POST['action_create_service'])) {
        $created = $contentRepo->createInteriorService($_POST);
        $_SESSION['interior_feedback'] = $created
            ? ['type' => 'success', 'msg' => 'New Interior Service discipline added successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to create Interior Service.'];
    } elseif (isset($_POST['action_update_service'])) {
        $updated = $contentRepo->updateInteriorService($_POST['service_id'], $_POST);
        $_SESSION['interior_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Interior Service discipline updated successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to update Interior Service.'];
    } elseif (isset($_POST['action_delete_service'])) {
        $deleted = $contentRepo->deleteInteriorService($_POST['service_id']);
        $_SESSION['interior_feedback'] = $deleted
            ? ['type' => 'success', 'msg' => 'Interior Service permanently deleted.']
            : ['type' => 'danger', 'msg' => 'Failed to delete Interior Service.'];
    } elseif (isset($_POST['action_toggle_service_status'])) {
        $updated = $contentRepo->toggleInteriorServiceStatus($_POST['service_id'], $_POST['status']);
        $_SESSION['interior_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Service visibility status updated.']
            : ['type' => 'danger', 'msg' => 'Failed to update service status.'];
    }
    // 3. Philosophy CRUD
    elseif (isset($_POST['action_create_philosophy'])) {
        $created = $contentRepo->createInteriorPhilosophy($_POST);
        $_SESSION['interior_feedback'] = $created
            ? ['type' => 'success', 'msg' => 'New Interior Philosophy principle added!']
            : ['type' => 'danger', 'msg' => 'Failed to add philosophy principle.'];
    } elseif (isset($_POST['action_update_philosophy'])) {
        $updated = $contentRepo->updateInteriorPhilosophy($_POST['philosophy_id'], $_POST);
        $_SESSION['interior_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Interior Philosophy principle updated!']
            : ['type' => 'danger', 'msg' => 'Failed to update philosophy principle.'];
    } elseif (isset($_POST['action_delete_philosophy'])) {
        $deleted = $contentRepo->deleteInteriorPhilosophy($_POST['philosophy_id']);
        $_SESSION['interior_feedback'] = $deleted
            ? ['type' => 'success', 'msg' => 'Philosophy principle deleted.']
            : ['type' => 'danger', 'msg' => 'Failed to delete philosophy principle.'];
    } elseif (isset($_POST['action_toggle_philosophy_status'])) {
        $updated = $contentRepo->toggleInteriorPhilosophyStatus($_POST['philosophy_id'], $_POST['status']);
        $_SESSION['interior_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Philosophy visibility status updated.']
            : ['type' => 'danger', 'msg' => 'Failed to update philosophy status.'];
    }
    // 4. Process Methodology CRUD
    elseif (isset($_POST['action_create_process'])) {
        $created = $contentRepo->createInteriorProcess($_POST);
        $_SESSION['interior_feedback'] = $created
            ? ['type' => 'success', 'msg' => 'New Interior Process step added!']
            : ['type' => 'danger', 'msg' => 'Failed to add process step.'];
    } elseif (isset($_POST['action_update_process'])) {
        $updated = $contentRepo->updateInteriorProcess($_POST['process_id'], $_POST);
        $_SESSION['interior_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Interior Process step updated!']
            : ['type' => 'danger', 'msg' => 'Failed to update process step.'];
    } elseif (isset($_POST['action_delete_process'])) {
        $deleted = $contentRepo->deleteInteriorProcess($_POST['process_id']);
        $_SESSION['interior_feedback'] = $deleted
            ? ['type' => 'success', 'msg' => 'Process step deleted.']
            : ['type' => 'danger', 'msg' => 'Failed to delete process step.'];
    } elseif (isset($_POST['action_toggle_process_status'])) {
        $updated = $contentRepo->toggleInteriorProcessStatus($_POST['process_id'], $_POST['status']);
        $_SESSION['interior_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Process step status updated.']
            : ['type' => 'danger', 'msg' => 'Failed to update process step status.'];
    }
    // 5. Selected Interior Works (tbl_gallery) CRUD
    elseif (isset($_POST['action_create_project'])) {
        if (empty($_POST['category'])) {
            $_POST['category'] = 'Interior Design';
        }
        $created = $contentRepo->createGalleryProject($_POST, $_FILES);
        $_SESSION['interior_feedback'] = $created
            ? ['type' => 'success', 'msg' => 'New interior portfolio project added successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to add interior project.'];
    } elseif (isset($_POST['action_update_project'])) {
        $updated = $contentRepo->updateGalleryProject($_POST['project_id'], $_POST, $_FILES);
        $_SESSION['interior_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Interior portfolio project updated successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to update interior project.'];
    } elseif (isset($_POST['action_delete_project'])) {
        $deleted = $contentRepo->deleteGalleryProject($_POST['project_id']);
        $_SESSION['interior_feedback'] = $deleted
            ? ['type' => 'success', 'msg' => 'Interior portfolio project deleted permanently.']
            : ['type' => 'danger', 'msg' => 'Failed to delete interior project.'];
    } elseif (isset($_POST['action_toggle_project_status'])) {
        $updated = $contentRepo->toggleGalleryProjectStatus($_POST['project_id'], $_POST['status']);
        $_SESSION['interior_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Project visibility status updated.']
            : ['type' => 'danger', 'msg' => 'Failed to update visibility status.'];
    }

    header("Location: interior.php");
    exit();
}

// Read flash message
if (isset($_SESSION['interior_feedback'])) {
    $adminFeedback = $_SESSION['interior_feedback'];
    unset($_SESSION['interior_feedback']);
}

// Fetch datasets
$heroData                  = $contentRepo->getInteriorPageHero();
$allServices               = $contentRepo->getInteriorServices(false);
$allPhilosophy             = $contentRepo->getInteriorPhilosophy(false);
$allProcess                = $contentRepo->getInteriorProcess(false);
$interiorPortfolioProjects = array_values(array_filter($contentRepo->getGalleryProjects(false), function($p) {
    return stripos($p['category'], 'Interior') !== false;
}));

// Stats counts
$totalServices         = count($allServices);
$activeServices        = count(array_filter($allServices, fn($s) => !empty($s['is_active'])));
$totalPhilosophy       = count($allPhilosophy);
$totalSteps            = count($allProcess);
$totalInteriorProjects  = count($interiorPortfolioProjects);
$activeInteriorProjects = count(array_filter($interiorPortfolioProjects, fn($p) => !empty($p['is_active'])));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interior Page Management — GILT EDGE ARCHITECTS Admin</title>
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
        .font-serif {
            font-family: 'Cormorant Garamond', Georgia, serif;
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
        .nav-tabs-custom .nav-link {
            color: #686663;
            font-weight: 600;
            border: none;
            border-bottom: 3px solid transparent;
            padding: 12px 20px;
            border-radius: 0;
        }
        .nav-tabs-custom .nav-link.active {
            color: var(--accent-terracotta);
            border-bottom-color: var(--accent-terracotta);
            background: transparent;
        }
        .management-card {
            background: #FFFFFF;
            border-radius: 16px;
            border: 1px solid var(--border-subtle);
            padding: 28px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.02);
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
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                <div>
                    <span class="badge bg-secondary text-white px-3 py-2 rounded-pill fw-semibold mb-2">INTERIOR CONTENT MODULE</span>
                    <h1 class="h2 font-serif fw-bold mb-1">Interior Page Management</h1>
                    <p class="text-muted mb-0">Control hero banner, stats, disciplines, philosophy principles, and 4-phase methodology.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex gap-2">
                    <a href="../interior.php" target="_blank" class="btn btn-outline-dark rounded-3 px-3 py-2 small fw-semibold">
                        <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Live Page
                    </a>
                </div>
            </div>

            <!-- Summary KPI Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $activeServices; ?> / <?= $totalServices; ?></div>
                        <div class="stat-label">Active Disciplines</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $totalPhilosophy; ?></div>
                        <div class="stat-label">Philosophy Principles</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $totalSteps; ?></div>
                        <div class="stat-label">Process Steps</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $totalInteriorProjects; ?></div>
                        <div class="stat-label">Selected Works (<?= $activeInteriorProjects; ?> Active)</div>
                    </div>
                </div>
            </div>

            <!-- Navigation Tabs -->
            <ul class="nav nav-tabs nav-tabs-custom mb-4" id="interiorTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="hero-tab" data-bs-toggle="tab" data-bs-target="#hero-panel" type="button" role="tab">
                        <i class="fa-solid fa-film me-2"></i> Page Hero & Metrics
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="services-tab" data-bs-toggle="tab" data-bs-target="#services-panel" type="button" role="tab">
                        <i class="fa-solid fa-list-check me-2"></i> Disciplines (<?= $totalServices; ?>)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="philosophy-tab" data-bs-toggle="tab" data-bs-target="#philosophy-panel" type="button" role="tab">
                        <i class="fa-solid fa-lightbulb me-2"></i> Philosophy (<?= $totalPhilosophy; ?>)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="process-tab" data-bs-toggle="tab" data-bs-target="#process-panel" type="button" role="tab">
                        <i class="fa-solid fa-diagram-project me-2"></i> 4-Phase Process (<?= $totalSteps; ?>)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="portfolio-tab" data-bs-toggle="tab" data-bs-target="#portfolio-panel" type="button" role="tab">
                        <i class="fa-solid fa-images me-2"></i> Selected Works (<?= $totalInteriorProjects; ?>)
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="interiorTabContent">
                
                <!-- TAB 1: HERO & METRICS -->
                <div class="tab-pane fade show active" id="hero-panel" role="tabpanel">
                    <div class="management-card">
                        <h4 class="font-serif fw-bold mb-4">Interior Page Hero Banner & Stat Cards</h4>
                        <form action="interior.php" method="POST" enctype="multipart/form-data">
                                <?= csrfField(); ?>
                            <input type="hidden" name="action_update_hero" value="1">
                            
                            <div class="row g-3 mb-3">
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Eyebrow Label</label>
                                    <input type="text" name="eyebrow" class="form-control" value="<?= htmlspecialchars($heroData['eyebrow'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Headline Line 1</label>
                                    <input type="text" name="headline_line1" class="form-control" value="<?= htmlspecialchars($heroData['headline_line1'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Headline Line 2</label>
                                    <input type="text" name="headline_line2" class="form-control" value="<?= htmlspecialchars($heroData['headline_line2'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Headline Accent</label>
                                    <input type="text" name="headline_accent" class="form-control" value="<?= htmlspecialchars($heroData['headline_accent'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Hero Description</label>
                                    <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($heroData['description'] ?? ''); ?></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">CTA Text</label>
                                    <input type="text" name="cta_text" class="form-control" value="<?= htmlspecialchars($heroData['cta_text'] ?? ''); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">CTA Target Link</label>
                                    <input type="text" name="cta_link" class="form-control" value="<?= htmlspecialchars($heroData['cta_link'] ?? '#interior-portfolio'); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Hero Image Path</label>
                                    <input type="text" name="image_path" class="form-control mb-2" value="<?= htmlspecialchars($heroData['image_path'] ?? ''); ?>">
                                    <span class="form-text small">Or Upload New Image:</span>
                                    <input type="file" name="hero_image" class="form-control mb-2" accept="image/*">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Current Preview</label>
                                    <div>
                                        <img src="../<?= htmlspecialchars($heroData['image_path'] ?? ''); ?>" class="img-fluid rounded border shadow-sm mb-2" style="max-height: 120px;" alt="<?= htmlspecialchars($heroData['image_alt'] ?? 'Hero Preview'); ?>">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold"><i class="fa-solid fa-magnifying-glass text-success me-1"></i> Hero Image Alt Tag (Google SEO)</label>
                                    <input type="text" name="image_alt" class="form-control" value="<?= htmlspecialchars($heroData['image_alt'] ?? ''); ?>" placeholder="e.g. Bespoke Luxury Interior Architecture — Gilt Edge">
                                    <div class="form-text small">Recommended for Google Image indexing and accessibility.</div>
                                </div>
                            </div>

                            <hr class="my-4">
                            <h5 class="font-serif fw-bold mb-3">Studio Metrics Strip (4 Stat Cards)</h5>
                            <div class="row g-3 mb-4">
                                <?php 
                                $stats = $heroData['stats'] ?? [];
                                for ($i = 0; $i < 4; $i++): 
                                    $st = $stats[$i] ?? ['value' => '', 'label' => ''];
                                ?>
                                    <div class="col-md-3">
                                        <div class="p-3 bg-light rounded border">
                                            <label class="form-label small fw-bold">Stat <?= $i + 1; ?> Value</label>
                                            <input type="text" name="stat_<?= $i + 1; ?>_value" class="form-control mb-2" value="<?= htmlspecialchars($st['value']); ?>" placeholder="e.g. 200+">
                                            <label class="form-label small fw-bold">Stat <?= $i + 1; ?> Label</label>
                                            <input type="text" name="stat_<?= $i + 1; ?>_label" class="form-control" value="<?= htmlspecialchars($st['label']); ?>" placeholder="e.g. Residences Curated">
                                        </div>
                                    </div>
                                <?php endfor; ?>
                            </div>

                            <button type="submit" class="btn btn-dark rounded-3 px-4">
                                <i class="fa-solid fa-floppy-disk me-2"></i> Save Hero & Metrics Settings
                            </button>
                        </form>
                    </div>
                </div>

                <!-- TAB 2: INTERIOR SERVICES / DISCIPLINES -->
                <div class="tab-pane fade" id="services-panel" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="font-serif fw-bold mb-0">Interior Disciplines / Services Grid</h4>
                        <button class="btn btn-dark rounded-3 px-3" data-bs-toggle="modal" data-bs-target="#createServiceModal">
                            <i class="fa-solid fa-plus me-1"></i> Add New Discipline
                        </button>
                    </div>

                    <div class="management-card p-0 overflow-hidden">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Icon</th>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Order</th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($allServices as $s): ?>
                                        <tr>
                                            <td><span class="badge bg-secondary"><?= htmlspecialchars($s['number']); ?></span></td>
                                            <td><i class="fa-solid <?= htmlspecialchars($s['icon'] ?? 'fa-couch'); ?> fs-4 text-terracotta"></i></td>
                                            <td class="fw-bold"><?= htmlspecialchars($s['title']); ?></td>
                                            <td class="small text-muted" style="max-width: 320px;"><?= htmlspecialchars($s['description']); ?></td>
                                            <td><?= intval($s['display_order']); ?></td>
                                            <td>
                                                <form action="interior.php" method="POST" class="d-inline">
                                <?= csrfField(); ?>
                                                    <input type="hidden" name="action_toggle_service_status" value="1">
                                                    <input type="hidden" name="service_id" value="<?= $s['id']; ?>">
                                                    <input type="hidden" name="status" value="<?= !empty($s['is_active']) ? 0 : 1; ?>">
                                                    <button type="submit" class="btn btn-sm <?= !empty($s['is_active']) ? 'btn-success' : 'btn-outline-secondary'; ?> rounded-pill">
                                                        <?= !empty($s['is_active']) ? 'Active' : 'Hidden'; ?>
                                                    </button>
                                                </form>
                                            </td>
                                            <td class="text-end">
                                                <button class="btn btn-sm btn-outline-dark rounded-2 me-1" data-bs-toggle="modal" data-bs-target="#editServiceModal<?= $s['id']; ?>">
                                                    <i class="fa-solid fa-pen"></i> Edit
                                                </button>
                                                <form action="interior.php" method="POST" class="d-inline" onsubmit="return confirm('Permanently delete this service discipline?');">
                                <?= csrfField(); ?>
                                                    <input type="hidden" name="action_delete_service" value="1">
                                                    <input type="hidden" name="service_id" value="<?= $s['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-2">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>

                                        <!-- Edit Modal -->
                                        <div class="modal fade" id="editServiceModal<?= $s['id']; ?>" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form action="interior.php" method="POST">
                                <?= csrfField(); ?>
                                                        <input type="hidden" name="action_update_service" value="1">
                                                        <input type="hidden" name="service_id" value="<?= $s['id']; ?>">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title font-serif">Edit Discipline: <?= htmlspecialchars($s['title']); ?></h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label class="form-label">Number Code</label>
                                                                <input type="text" name="number" class="form-control" value="<?= htmlspecialchars($s['number']); ?>" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Title</label>
                                                                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($s['title']); ?>" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">FontAwesome Icon Class</label>
                                                                <input type="text" name="icon" class="form-control" value="<?= htmlspecialchars($s['icon'] ?? 'fa-couch'); ?>" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Description</label>
                                                                <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($s['description']); ?></textarea>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Display Order</label>
                                                                <input type="number" name="display_order" class="form-control" value="<?= intval($s['display_order']); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-dark">Update Discipline</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- TAB 3: PHILOSOPHY -->
                <div class="tab-pane fade" id="philosophy-panel" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="font-serif fw-bold mb-0">Core Interior Philosophy Principles</h4>
                        <button class="btn btn-dark rounded-3 px-3" data-bs-toggle="modal" data-bs-target="#createPhilModal">
                            <i class="fa-solid fa-plus me-1"></i> Add Principle
                        </button>
                    </div>

                    <div class="management-card p-0 overflow-hidden">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Icon</th>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Order</th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($allPhilosophy as $p): ?>
                                        <tr>
                                            <td><i class="fa-solid <?= htmlspecialchars($p['icon']); ?> fs-4 text-accent"></i></td>
                                            <td class="fw-bold"><?= htmlspecialchars($p['title']); ?></td>
                                            <td class="small text-muted" style="max-width: 340px;"><?= htmlspecialchars($p['description']); ?></td>
                                            <td><?= intval($p['display_order']); ?></td>
                                            <td>
                                                <form action="interior.php" method="POST" class="d-inline">
                                <?= csrfField(); ?>
                                                    <input type="hidden" name="action_toggle_philosophy_status" value="1">
                                                    <input type="hidden" name="philosophy_id" value="<?= $p['id']; ?>">
                                                    <input type="hidden" name="status" value="<?= !empty($p['is_active']) ? 0 : 1; ?>">
                                                    <button type="submit" class="btn btn-sm <?= !empty($p['is_active']) ? 'btn-success' : 'btn-outline-secondary'; ?> rounded-pill">
                                                        <?= !empty($p['is_active']) ? 'Active' : 'Hidden'; ?>
                                                    </button>
                                                </form>
                                            </td>
                                            <td class="text-end">
                                                <button class="btn btn-sm btn-outline-dark rounded-2 me-1" data-bs-toggle="modal" data-bs-target="#editPhilModal<?= $p['id']; ?>">
                                                    <i class="fa-solid fa-pen"></i> Edit
                                                </button>
                                                <form action="interior.php" method="POST" class="d-inline" onsubmit="return confirm('Delete this philosophy principle?');">
                                <?= csrfField(); ?>
                                                    <input type="hidden" name="action_delete_philosophy" value="1">
                                                    <input type="hidden" name="philosophy_id" value="<?= $p['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-2">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>

                                        <!-- Edit Modal -->
                                        <div class="modal fade" id="editPhilModal<?= $p['id']; ?>" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form action="interior.php" method="POST">
                                <?= csrfField(); ?>
                                                        <input type="hidden" name="action_update_philosophy" value="1">
                                                        <input type="hidden" name="philosophy_id" value="<?= $p['id']; ?>">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title font-serif">Edit Philosophy: <?= htmlspecialchars($p['title']); ?></h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label class="form-label">FontAwesome Icon</label>
                                                                <input type="text" name="icon" class="form-control" value="<?= htmlspecialchars($p['icon']); ?>" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Title</label>
                                                                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($p['title']); ?>" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Description</label>
                                                                <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($p['description']); ?></textarea>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Display Order</label>
                                                                <input type="number" name="display_order" class="form-control" value="<?= intval($p['display_order']); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-dark">Update Principle</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- TAB 4: PROCESS -->
                <div class="tab-pane fade" id="process-panel" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="font-serif fw-bold mb-0">4-Phase Interior Process Steps</h4>
                        <button class="btn btn-dark rounded-3 px-3" data-bs-toggle="modal" data-bs-target="#createProcessModal">
                            <i class="fa-solid fa-plus me-1"></i> Add Step
                        </button>
                    </div>

                    <div class="management-card p-0 overflow-hidden">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Step</th>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Order</th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($allProcess as $proc): ?>
                                        <tr>
                                            <td><span class="badge bg-dark font-serif fs-6"><?= htmlspecialchars($proc['step']); ?></span></td>
                                            <td class="fw-bold"><?= htmlspecialchars($proc['title']); ?></td>
                                            <td class="small text-muted" style="max-width: 340px;"><?= htmlspecialchars($proc['description']); ?></td>
                                            <td><?= intval($proc['display_order']); ?></td>
                                            <td>
                                                <form action="interior.php" method="POST" class="d-inline">
                                <?= csrfField(); ?>
                                                    <input type="hidden" name="action_toggle_process_status" value="1">
                                                    <input type="hidden" name="process_id" value="<?= $proc['id']; ?>">
                                                    <input type="hidden" name="status" value="<?= !empty($proc['is_active']) ? 0 : 1; ?>">
                                                    <button type="submit" class="btn btn-sm <?= !empty($proc['is_active']) ? 'btn-success' : 'btn-outline-secondary'; ?> rounded-pill">
                                                        <?= !empty($proc['is_active']) ? 'Active' : 'Hidden'; ?>
                                                    </button>
                                                </form>
                                            </td>
                                            <td class="text-end">
                                                <button class="btn btn-sm btn-outline-dark rounded-2 me-1" data-bs-toggle="modal" data-bs-target="#editProcessModal<?= $proc['id']; ?>">
                                                    <i class="fa-solid fa-pen"></i> Edit
                                                </button>
                                                <form action="interior.php" method="POST" class="d-inline" onsubmit="return confirm('Delete this process step?');">
                                <?= csrfField(); ?>
                                                    <input type="hidden" name="action_delete_process" value="1">
                                                    <input type="hidden" name="process_id" value="<?= $proc['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-2">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>

                                        <!-- Edit Modal -->
                                        <div class="modal fade" id="editProcessModal<?= $proc['id']; ?>" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form action="interior.php" method="POST">
                                <?= csrfField(); ?>
                                                        <input type="hidden" name="action_update_process" value="1">
                                                        <input type="hidden" name="process_id" value="<?= $proc['id']; ?>">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title font-serif">Edit Process Step: <?= htmlspecialchars($proc['step']); ?></h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label class="form-label">Step Number (e.g. 01, 02)</label>
                                                                <input type="text" name="step" class="form-control" value="<?= htmlspecialchars($proc['step']); ?>" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Title</label>
                                                                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($proc['title']); ?>" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Description</label>
                                                                <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($proc['description']); ?></textarea>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Display Order</label>
                                                                <input type="number" name="display_order" class="form-control" value="<?= intval($proc['display_order']); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-dark">Update Step</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ================= TAB 5: SELECTED INTERIOR WORKS ================= -->
                <div class="tab-pane fade" id="portfolio-panel" role="tabpanel">
                    <div class="management-card">
                        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
                            <div>
                                <h4 class="font-serif fw-bold mb-1">Selected Interior Works (Portfolio Grid)</h4>
                                <p class="text-muted small mb-0">Projects showcased on the live <a href="../interior.php#portfolio" target="_blank" class="text-decoration-none fw-semibold text-accent">Interior Design Page</a> with interactive Quick-View Pop-up Modals. Synced to <code>tbl_gallery</code>.</p>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-primary rounded-3 px-3 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalAddInteriorProject">
                                    <i class="fa-solid fa-plus me-1"></i> Add Interior Project
                                </button>
                            </div>
                        </div>

                        <!-- Search Filter -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6 col-lg-4">
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                                    <input type="text" id="interiorProjectSearch" class="form-control bg-light border-start-0" placeholder="Filter interior projects...">
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="interiorProjectsTable">
                                <thead class="table-light">
                                    <tr class="small text-uppercase tracking-wider text-muted">
                                        <th style="width: 50px;">#</th>
                                        <th style="width: 90px;">Photo</th>
                                        <th>Project & Location</th>
                                        <th>Discipline & Product</th>
                                        <th>Year & Area</th>
                                        <th style="width: 100px;">Status</th>
                                        <th style="width: 140px;" class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($interiorPortfolioProjects)): ?>
                                        <?php foreach ($interiorPortfolioProjects as $idx => $proj): ?>
                                            <tr class="interior-project-row" data-title="<?= htmlspecialchars(strtolower($proj['title'] . ' ' . $proj['location'] . ' ' . ($proj['service'] ?? ''))); ?>">
                                                <td class="text-muted small"><?= htmlspecialchars($proj['number'] ?: str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT)); ?></td>
                                                <td>
                                                    <?php $thumb = !empty($proj['image_path']) ? htmlspecialchars($proj['image_path']) : 'assets/images/gallery/gallery_2.jpg'; ?>
                                                    <img src="../<?= $thumb; ?>" alt="<?= htmlspecialchars($proj['image_alt'] ?? $proj['title']); ?>" class="rounded-2 object-fit-cover border" style="width: 68px; height: 50px;">
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-dark font-serif"><?= htmlspecialchars($proj['title']); ?></div>
                                                    <div class="small text-muted"><i class="fa-solid fa-location-dot me-1 text-danger"></i> <?= htmlspecialchars($proj['location']); ?></div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark border"><?= htmlspecialchars($proj['service'] ?? 'Interior Design'); ?></span>
                                                    <div class="x-small text-muted mt-1"><?= htmlspecialchars($proj['product_type'] ?? 'Interior Spaces'); ?></div>
                                                </td>
                                                <td>
                                                    <div class="small fw-semibold"><?= htmlspecialchars($proj['year'] ?? '2025'); ?></div>
                                                    <div class="x-small text-muted"><?= htmlspecialchars($proj['area'] ?? 'N/A'); ?></div>
                                                </td>
                                                <td>
                                                    <form method="POST" action="interior.php" class="d-inline">
                                                        <?= csrfField(); ?>
                                                        <input type="hidden" name="action_toggle_project_status" value="1">
                                                        <input type="hidden" name="project_id" value="<?= (int)$proj['id']; ?>">
                                                        <input type="hidden" name="status" value="<?= empty($proj['is_active']) ? 1 : 0; ?>">
                                                        <button type="submit" class="badge rounded-pill border-0 px-2 py-1 <?= !empty($proj['is_active']) ? 'bg-success text-white' : 'bg-secondary text-white'; ?>" style="cursor: pointer;" title="Click to toggle visibility">
                                                            <?= !empty($proj['is_active']) ? '<i class="fa-solid fa-eye me-1"></i> Active' : '<i class="fa-solid fa-eye-slash me-1"></i> Hidden'; ?>
                                                        </button>
                                                    </form>
                                                </td>
                                                <td class="text-end">
                                                    <div class="btn-group">
                                                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-2 me-1 edit-interior-btn"
                                                            data-id="<?= (int)$proj['id']; ?>"
                                                            data-number="<?= htmlspecialchars($proj['number'] ?? ''); ?>"
                                                            data-title="<?= htmlspecialchars($proj['title']); ?>"
                                                            data-category="<?= htmlspecialchars($proj['category'] ?? 'Interior Design'); ?>"
                                                            data-service="<?= htmlspecialchars($proj['service'] ?? ''); ?>"
                                                            data-product="<?= htmlspecialchars($proj['product_type'] ?? ''); ?>"
                                                            data-location="<?= htmlspecialchars($proj['location'] ?? ''); ?>"
                                                            data-year="<?= htmlspecialchars($proj['year'] ?? ''); ?>"
                                                            data-area="<?= htmlspecialchars($proj['area'] ?? ''); ?>"
                                                            data-image="<?= htmlspecialchars($proj['image_path'] ?? ''); ?>"
                                                            data-alt="<?= htmlspecialchars($proj['image_alt'] ?? ''); ?>"
                                                            data-size-class="<?= htmlspecialchars($proj['size_class'] ?? 'col-lg-4 col-md-6'); ?>"
                                                            data-description="<?= htmlspecialchars($proj['description'] ?? ''); ?>"
                                                            data-order="<?= (int)($proj['display_order'] ?? 0); ?>"
                                                            data-active="<?= !empty($proj['is_active']) ? '1' : '0'; ?>"
                                                            data-bs-toggle="modal" data-bs-target="#modalEditInteriorProject"
                                                            title="Edit Project Details">
                                                            <i class="fa-solid fa-pen"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-outline-danger rounded-2 delete-interior-btn"
                                                            data-id="<?= (int)$proj['id']; ?>"
                                                            data-title="<?= htmlspecialchars($proj['title']); ?>"
                                                            data-bs-toggle="modal" data-bs-target="#modalDeleteInteriorProject"
                                                            title="Delete Project Permanently">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center py-5 text-muted">
                                                <i class="fa-solid fa-folder-open display-6 mb-2 d-block"></i>
                                                No interior portfolio projects found. Click "+ Add Interior Project" to showcase your work.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Modal: Create Service -->
<div class="modal fade" id="createServiceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="interior.php" method="POST">
                                <?= csrfField(); ?>
                <input type="hidden" name="action_create_service" value="1">
                <div class="modal-header">
                    <h5 class="modal-title font-serif">Add New Interior Discipline</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Number Code</label>
                        <input type="text" name="number" class="form-control" placeholder="e.g. 06" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Discipline Title</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Bespoke Lighting Curation" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">FontAwesome Icon Class</label>
                        <input type="text" name="icon" class="form-control" placeholder="fa-couch" value="fa-couch" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Enter discipline details..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Display Order</label>
                        <input type="number" name="display_order" class="form-control" value="<?= $totalServices + 1; ?>">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark">Create Discipline</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Create Philosophy -->
<div class="modal fade" id="createPhilModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="interior.php" method="POST">
                                <?= csrfField(); ?>
                <input type="hidden" name="action_create_philosophy" value="1">
                <div class="modal-header">
                    <h5 class="modal-title font-serif">Add Interior Philosophy Principle</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">FontAwesome Icon Class</label>
                        <input type="text" name="icon" class="form-control" placeholder="fa-gem" value="fa-gem" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Organic Texture Curation" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Enter principle details..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Display Order</label>
                        <input type="number" name="display_order" class="form-control" value="<?= $totalPhilosophy + 1; ?>">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark">Create Principle</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Create Process -->
<div class="modal fade" id="createProcessModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="interior.php" method="POST">
                                <?= csrfField(); ?>
                <input type="hidden" name="action_create_process" value="1">
                <div class="modal-header">
                    <h5 class="modal-title font-serif">Add Interior Process Step</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Step Code (e.g. 05)</label>
                        <input type="text" name="step" class="form-control" placeholder="05" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Post-Handover White-Glove Care" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Enter step details..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Display Order</label>
                        <input type="number" name="display_order" class="form-control" value="<?= $totalSteps + 1; ?>">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark">Create Step</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= INTERIOR PORTFOLIO MODALS ================= -->

<!-- Modal: Add Interior Project -->
<div class="modal fade" id="modalAddInteriorProject" tabindex="-1" aria-labelledby="modalAddInteriorProjectLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <form action="interior.php" method="POST" enctype="multipart/form-data">
                <?= csrfField(); ?>
                <input type="hidden" name="action_create_project" value="1">
                <input type="hidden" name="category" value="Interior Design">
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title font-serif fw-bold" id="modalAddInteriorProjectLabel">
                        <i class="fa-solid fa-plus-circle me-2 text-accent"></i> Add Selected Interior Work
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Project Number</label>
                            <input type="text" name="number" class="form-control" placeholder="e.g. 06" value="<?= str_pad((string)($totalInteriorProjects + 1), 2, '0', STR_PAD_LEFT); ?>">
                        </div>
                        <div class="col-md-9">
                            <label class="form-label small fw-bold text-muted">Project Title</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. TRAVERTINE HAVEN" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Discipline / Service</label>
                            <input type="text" name="service" class="form-control" placeholder="e.g. Penthouse Living Salons" value="Custom Furniture & Joinery" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Product / Interior Element</label>
                            <input type="text" name="product_type" class="form-control" placeholder="e.g. Travertine & Stone" value="Travertine & Stone" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Location</label>
                            <input type="text" name="location" class="form-control" placeholder="e.g. Beverly Hills, CA" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Completion Year</label>
                            <input type="text" name="year" class="form-control" placeholder="2025" value="2025">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Total Area</label>
                            <input type="text" name="area" class="form-control" placeholder="e.g. 7,800 sq ft">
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
                            <input type="text" name="image_alt" class="form-control" placeholder="e.g. Travertine Haven — Minimalist Interior Living Salon in Beverly Hills">
                            <div class="form-text">Describe the project photo clearly for Google image indexing. If blank, auto-generates from title &amp; category.</div>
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
                            <input type="number" name="display_order" class="form-control" value="<?= $totalInteriorProjects + 1; ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Interior Concept Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Describe the materials palette, bespoke millwork, atmospheric lighting and acoustic details..." required></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="addIntActiveCheck" checked>
                                <label class="form-check-label small" for="addIntActiveCheck">
                                    Publish directly to Live Portfolio
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Create Interior Project</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Edit Interior Project -->
<div class="modal fade" id="modalEditInteriorProject" tabindex="-1" aria-labelledby="modalEditInteriorProjectLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <form action="interior.php" method="POST" enctype="multipart/form-data">
                <?= csrfField(); ?>
                <input type="hidden" name="action_update_project" value="1">
                <input type="hidden" name="project_id" id="editIntProjectId">
                <input type="hidden" name="category" id="editIntCategory" value="Interior Design">
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title font-serif fw-bold" id="modalEditInteriorProjectLabel">
                        <i class="fa-solid fa-pen-to-square me-2 text-accent"></i> Edit Interior Work
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Project Number</label>
                            <input type="text" name="number" id="editIntNumber" class="form-control" required>
                        </div>
                        <div class="col-md-9">
                            <label class="form-label small fw-bold text-muted">Project Title</label>
                            <input type="text" name="title" id="editIntTitle" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Discipline / Service</label>
                            <input type="text" name="service" id="editIntService" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Product / Interior Element</label>
                            <input type="text" name="product_type" id="editIntProduct" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Location</label>
                            <input type="text" name="location" id="editIntLocation" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Completion Year</label>
                            <input type="text" name="year" id="editIntYear" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Total Area</label>
                            <input type="text" name="area" id="editIntArea" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Replace Photo (Optional)</label>
                            <input type="file" name="image_file" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Or Current Image Path</label>
                            <input type="text" name="image_path" id="editIntImagePath" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted"><i class="fa-solid fa-magnifying-glass text-success me-1"></i> Image Alt Tag (Google SEO)</label>
                            <input type="text" name="image_alt" id="editIntImageAlt" class="form-control" placeholder="e.g. Travertine Haven — Minimalist Interior Living Salon in Beverly Hills">
                            <div class="form-text">Describe the project photo clearly for Google image indexing. If blank, auto-generates from title &amp; category.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Grid Column Width</label>
                            <select name="size_class" id="editIntSizeClass" class="form-select">
                                <option value="col-lg-8 col-md-12">Wide Feature (2/3 width) — col-lg-8 col-md-12</option>
                                <option value="col-lg-4 col-md-6">Standard (1/3 width) — col-lg-4 col-md-6</option>
                                <option value="col-lg-6 col-md-6">Half Width (1/2 width) — col-lg-6 col-md-6</option>
                                <option value="col-lg-12 col-md-12">Full Panorama (100% width) — col-lg-12 col-md-12</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Display Order</label>
                            <input type="number" name="display_order" id="editIntOrder" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Interior Concept Description</label>
                            <textarea name="description" id="editIntDescription" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="editIntActiveCheck">
                                <label class="form-check-label small" for="editIntActiveCheck">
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

<!-- Modal: Delete Interior Project Confirmation -->
<div class="modal fade" id="modalDeleteInteriorProject" tabindex="-1" aria-labelledby="modalDeleteInteriorProjectLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form action="interior.php" method="POST">
                <?= csrfField(); ?>
                <input type="hidden" name="action_delete_project" value="1">
                <input type="hidden" name="project_id" id="deleteIntProjectId">
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title font-serif fw-bold text-danger" id="modalDeleteInteriorProjectLabel">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i> Confirm Permanent Deletion
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="mb-2">Are you sure you want to permanently delete project <strong id="deleteIntProjectTitle"></strong>?</p>
                    <p class="small text-muted mb-0">This action cannot be undone. The project will be removed from all interior listings.</p>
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
    // Edit Interior Project Modal Populator
    document.querySelectorAll('.edit-interior-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('editIntProjectId').value   = btn.getAttribute('data-id') || '';
            document.getElementById('editIntNumber').value      = btn.getAttribute('data-number') || '';
            document.getElementById('editIntTitle').value       = btn.getAttribute('data-title') || '';
            document.getElementById('editIntCategory').value    = btn.getAttribute('data-category') || 'Interior Design';
            document.getElementById('editIntService').value     = btn.getAttribute('data-service') || '';
            document.getElementById('editIntProduct').value     = btn.getAttribute('data-product') || '';
            document.getElementById('editIntLocation').value    = btn.getAttribute('data-location') || '';
            document.getElementById('editIntYear').value        = btn.getAttribute('data-year') || '';
            document.getElementById('editIntArea').value        = btn.getAttribute('data-area') || '';
            document.getElementById('editIntImagePath').value   = btn.getAttribute('data-image') || '';
            document.getElementById('editIntImageAlt').value    = btn.getAttribute('data-alt') || '';
            document.getElementById('editIntSizeClass').value   = btn.getAttribute('data-size-class') || 'col-lg-4 col-md-6';
            document.getElementById('editIntDescription').value = btn.getAttribute('data-description') || '';
            document.getElementById('editIntOrder').value       = btn.getAttribute('data-order') || 0;
            document.getElementById('editIntActiveCheck').checked = btn.getAttribute('data-active') === '1';
        });
    });

    // Delete Interior Project Modal Populator
    document.querySelectorAll('.delete-interior-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('deleteIntProjectId').value = btn.getAttribute('data-id') || '';
            document.getElementById('deleteIntProjectTitle').textContent = btn.getAttribute('data-title') || 'this project';
        });
    });

    // Search Filter for Interior Works
    const searchInput = document.getElementById('interiorProjectSearch');
    const rows = document.querySelectorAll('.interior-project-row');
    if (searchInput && rows.length > 0) {
        searchInput.addEventListener('input', () => {
            const query = searchInput.value.trim().toLowerCase();
            rows.forEach(row => {
                const text = row.getAttribute('data-title') || '';
                row.style.display = (!query || text.includes(query)) ? '' : 'none';
            });
        });
    }
});
</script>
</body>
</html>
