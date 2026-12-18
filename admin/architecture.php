<?php
/**
 * GILT EDGE ARCHITECTS — ADMIN ARCHITECTURE MANAGEMENT
 * Dynamic control for Architecture Hero, Disciplines, Philosophy, and Process Methodology.
 */

require_once __DIR__ . '/auth_check.php';

$database = new Database();
$db = $database->getConnection();
$contentRepo = new ContentRepository();
$adminFeedback = null;

// Handle CRUD & Settings Actions (PRG Pattern)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        $_SESSION['arch_feedback'] = ['type' => 'danger', 'msg' => 'Security token expired or invalid request. Please reload and try again.'];
        header("Location: architecture.php");
        exit();
    }
    // 1. Hero Update
    if (isset($_POST['action_update_hero'])) {
        $updated = $contentRepo->updateArchitectureHero($_POST, $_FILES);
        $_SESSION['arch_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Architecture page hero banner & metrics updated successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to update hero banner settings.'];
    }
    // 2. Services / Disciplines CRUD
    elseif (isset($_POST['action_create_service'])) {
        $created = $contentRepo->createArchitectureService($_POST);
        $_SESSION['arch_feedback'] = $created
            ? ['type' => 'success', 'msg' => 'New architectural discipline added successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to add discipline.'];
    } elseif (isset($_POST['action_update_service'])) {
        $updated = $contentRepo->updateArchitectureService($_POST['service_id'], $_POST);
        $_SESSION['arch_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Architectural discipline updated successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to update discipline.'];
    } elseif (isset($_POST['action_delete_service'])) {
        $deleted = $contentRepo->deleteArchitectureService($_POST['service_id']);
        $_SESSION['arch_feedback'] = $deleted
            ? ['type' => 'success', 'msg' => 'Discipline removed permanently.']
            : ['type' => 'danger', 'msg' => 'Failed to delete discipline.'];
    } elseif (isset($_POST['action_toggle_service_status'])) {
        $updated = $contentRepo->toggleArchitectureServiceStatus($_POST['service_id'], $_POST['status']);
        $_SESSION['arch_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Discipline visibility status updated.']
            : ['type' => 'danger', 'msg' => 'Failed to update visibility.'];
    }
    // 3. Philosophy CRUD
    elseif (isset($_POST['action_create_philosophy'])) {
        $created = $contentRepo->createArchitecturePhilosophy($_POST);
        $_SESSION['arch_feedback'] = $created
            ? ['type' => 'success', 'msg' => 'New philosophy principle added successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to add philosophy principle.'];
    } elseif (isset($_POST['action_update_philosophy'])) {
        $updated = $contentRepo->updateArchitecturePhilosophy($_POST['philosophy_id'], $_POST);
        $_SESSION['arch_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Philosophy principle updated successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to update principle.'];
    } elseif (isset($_POST['action_delete_philosophy'])) {
        $deleted = $contentRepo->deleteArchitecturePhilosophy($_POST['philosophy_id']);
        $_SESSION['arch_feedback'] = $deleted
            ? ['type' => 'success', 'msg' => 'Philosophy principle removed permanently.']
            : ['type' => 'danger', 'msg' => 'Failed to delete principle.'];
    } elseif (isset($_POST['action_toggle_philosophy_status'])) {
        $updated = $contentRepo->toggleArchitecturePhilosophyStatus($_POST['philosophy_id'], $_POST['status']);
        $_SESSION['arch_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Philosophy visibility updated.']
            : ['type' => 'danger', 'msg' => 'Failed to update visibility.'];
    }
    // 4. Process Methodology CRUD
    elseif (isset($_POST['action_create_process'])) {
        $created = $contentRepo->createArchitectureProcess($_POST);
        $_SESSION['arch_feedback'] = $created
            ? ['type' => 'success', 'msg' => 'New methodology phase added successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to add methodology phase.'];
    } elseif (isset($_POST['action_update_process'])) {
        $updated = $contentRepo->updateArchitectureProcess($_POST['process_id'], $_POST);
        $_SESSION['arch_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Methodology phase updated successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to update phase.'];
    } elseif (isset($_POST['action_delete_process'])) {
        $deleted = $contentRepo->deleteArchitectureProcess($_POST['process_id']);
        $_SESSION['arch_feedback'] = $deleted
            ? ['type' => 'success', 'msg' => 'Methodology phase deleted permanently.']
            : ['type' => 'danger', 'msg' => 'Failed to delete phase.'];
    } elseif (isset($_POST['action_toggle_process_status'])) {
        $updated = $contentRepo->toggleArchitectureProcessStatus($_POST['process_id'], $_POST['status']);
        $_SESSION['arch_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Methodology phase visibility updated.']
            : ['type' => 'danger', 'msg' => 'Failed to update visibility.'];
    }
    // 5. Selected Architectural Works (tbl_gallery) CRUD
    elseif (isset($_POST['action_create_project'])) {
        if (empty($_POST['category'])) {
            $_POST['category'] = 'Architecture';
        }
        $created = $contentRepo->createGalleryProject($_POST, $_FILES);
        $_SESSION['arch_feedback'] = $created
            ? ['type' => 'success', 'msg' => 'New architectural portfolio project added successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to add portfolio project.'];
    } elseif (isset($_POST['action_update_project'])) {
        $updated = $contentRepo->updateGalleryProject($_POST['project_id'], $_POST, $_FILES);
        $_SESSION['arch_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Architectural portfolio project updated successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to update portfolio project.'];
    } elseif (isset($_POST['action_delete_project'])) {
        $deleted = $contentRepo->deleteGalleryProject($_POST['project_id']);
        $_SESSION['arch_feedback'] = $deleted
            ? ['type' => 'success', 'msg' => 'Architectural portfolio project deleted permanently.']
            : ['type' => 'danger', 'msg' => 'Failed to delete portfolio project.'];
    } elseif (isset($_POST['action_toggle_project_status'])) {
        $updated = $contentRepo->toggleGalleryProjectStatus($_POST['project_id'], $_POST['status']);
        $_SESSION['arch_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Project visibility status updated.']
            : ['type' => 'danger', 'msg' => 'Failed to update visibility status.'];
    }

    header("Location: architecture.php");
    exit();
}

// Consume flash message
if (isset($_SESSION['arch_feedback'])) {
    $adminFeedback = $_SESSION['arch_feedback'];
    unset($_SESSION['arch_feedback']);
}

// Fetch all items (active and inactive) for admin
$archHero              = $contentRepo->getArchitecturePageHero();
$allServices           = $contentRepo->getArchitectureServices(false);
$allPhilosophy         = $contentRepo->getArchitecturePhilosophy(false);
$allProcess            = $contentRepo->getArchitectureProcess(false);
$archPortfolioProjects = array_values(array_filter($contentRepo->getGalleryProjects(false), function($p) {
    return stripos($p['category'], 'Architecture') !== false;
}));

// KPI stats
$totalServices      = count($allServices);
$activeServices     = count(array_filter($allServices, fn($s) => !empty($s['is_active'])));
$totalPhilosophy    = count($allPhilosophy);
$totalProcess       = count($allProcess);
$totalArchProjects  = count($archPortfolioProjects);
$activeArchProjects = count(array_filter($archPortfolioProjects, fn($p) => !empty($p['is_active'])));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Architecture Practice Management — GILT EDGE ARCHITECTS Admin</title>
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
        .admin-card {
            background: #FFFFFF;
            border-radius: 16px;
            border: 1px solid var(--border-subtle);
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            margin-bottom: 24px;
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
        .nav-tabs-custom .nav-link {
            border: none;
            color: #686663;
            font-weight: 600;
            padding: 12px 24px;
            border-radius: 10px 10px 0 0;
            transition: all 0.3s ease;
            background: transparent;
        }
        .nav-tabs-custom .nav-link.active {
            color: var(--accent-terracotta);
            background: #FFFFFF;
            border-bottom: 3px solid var(--accent-terracotta);
        }
        .hero-preview-img {
            max-height: 220px;
            object-fit: cover;
            border-radius: 12px;
            width: 100%;
            border: 1px solid var(--border-subtle);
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

            <!-- Title Bar -->
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                <div>
                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-semibold mb-2">DYNAMIC ARCHITECTURE PRACTICE MODULE</span>
                    <h1 class="h2 font-serif fw-bold mb-1">Architecture Studio Management</h1>
                    <p class="text-muted mb-0">Control the Architecture page hero banner, stats, disciplines, design philosophy, and execution methodology.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex flex-wrap gap-2">
                    <a href="../architecture.php" target="_blank" class="btn btn-outline-dark rounded-3 px-3 py-2 small fw-semibold">
                        <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Live Page
                    </a>
                </div>
            </div>

            <!-- KPI Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $totalServices; ?></div>
                        <div class="stat-label">Disciplines (<?= $activeServices; ?> Active)</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $totalPhilosophy; ?></div>
                        <div class="stat-label">Philosophy Points</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $totalProcess; ?></div>
                        <div class="stat-label">Methodology Phases</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $totalArchProjects; ?></div>
                        <div class="stat-label">Selected Works (<?= $activeArchProjects; ?> Active)</div>
                    </div>
                </div>
            </div>

            <!-- Tabs Navigation -->
            <ul class="nav nav-tabs nav-tabs-custom mb-4" id="archTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab-hero-btn" data-bs-toggle="tab" data-bs-target="#tab-hero" type="button" role="tab">
                        <i class="fa-solid fa-image me-2"></i> Hero Banner &amp; Metrics
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-services-btn" data-bs-toggle="tab" data-bs-target="#tab-services" type="button" role="tab">
                        <i class="fa-solid fa-building me-2"></i> Disciplines &amp; Services (<?= $totalServices; ?>)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-philosophy-btn" data-bs-toggle="tab" data-bs-target="#tab-philosophy" type="button" role="tab">
                        <i class="fa-solid fa-lightbulb me-2"></i> Design Philosophy (<?= $totalPhilosophy; ?>)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-process-btn" data-bs-toggle="tab" data-bs-target="#tab-process" type="button" role="tab">
                        <i class="fa-solid fa-timeline me-2"></i> Methodology &amp; Process (<?= $totalProcess; ?>)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-portfolio-btn" data-bs-toggle="tab" data-bs-target="#tab-portfolio" type="button" role="tab">
                        <i class="fa-solid fa-images me-2"></i> Selected Works (<?= $totalArchProjects; ?>)
                    </button>
                </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content" id="archTabsContent">
                
                <!-- ================= TAB 1: HERO & STATS ================= -->
                <div class="tab-pane fade show active" id="tab-hero" role="tabpanel">
                    <div class="admin-card">
                        <h4 class="font-serif fw-bold mb-4">Architecture Page Hero Banner &amp; Trust Stats</h4>
                        <form method="POST" action="architecture.php" enctype="multipart/form-data">
                                <?= csrfField(); ?>
                            <input type="hidden" name="action_update_hero" value="1">
                            
                            <div class="row g-4">
                                <div class="col-lg-7">
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Eyebrow Category Label</label>
                                        <input type="text" name="eyebrow" class="form-control" value="<?= htmlspecialchars($archHero['eyebrow'] ?? ''); ?>" required>
                                    </div>
                                    <div class="row g-2 mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label small fw-bold">Headline Line 1</label>
                                            <input type="text" name="headline_line1" class="form-control" value="<?= htmlspecialchars($archHero['headline_line1'] ?? ''); ?>" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small fw-bold">Headline Line 2</label>
                                            <input type="text" name="headline_line2" class="form-control" value="<?= htmlspecialchars($archHero['headline_line2'] ?? ''); ?>" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small fw-bold">Headline Accent</label>
                                            <input type="text" name="headline_accent" class="form-control" value="<?= htmlspecialchars($archHero['headline_accent'] ?? ''); ?>" required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Editorial Description</label>
                                        <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($archHero['description'] ?? ''); ?></textarea>
                                    </div>
                                    <div class="row g-2 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">CTA Button Text</label>
                                            <input type="text" name="cta_text" class="form-control" value="<?= htmlspecialchars($archHero['cta_text'] ?? 'VIEW ARCHITECTURE PORTFOLIO'); ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">CTA Button Link</label>
                                            <input type="text" name="cta_link" class="form-control" value="<?= htmlspecialchars($archHero['cta_link'] ?? '#architecture-portfolio'); ?>">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-5">
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Hero Showcase Image</label>
                                        <img src="../<?= htmlspecialchars($archHero['image_path']); ?>" alt="<?= htmlspecialchars($archHero['image_alt'] ?? 'Hero Preview'); ?>" class="hero-preview-img mb-3 d-block">
                                        <input type="file" name="hero_image" class="form-control mb-2" accept="image/*">
                                        <input type="text" name="image_path" class="form-control form-control-sm text-muted" value="<?= htmlspecialchars($archHero['image_path']); ?>" placeholder="or enter relative image path">
                                        <div class="form-text small">Recommended resolution: 1200x800 px in JPG, PNG, or WebP.</div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold"><i class="fa-solid fa-magnifying-glass text-success me-1"></i> Hero Image Alt Tag (Google SEO)</label>
                                        <input type="text" name="image_alt" class="form-control" value="<?= htmlspecialchars($archHero['image_alt'] ?? ''); ?>" placeholder="e.g. Modern Architectural Villa Design — Gilt Edge Architects">
                                        <div class="form-text small">Crucial for Google Image search and accessibility.</div>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">
                            <h5 class="font-serif fw-bold mb-3">Studio Trust Metrics (4 Counter Cards)</h5>
                            <div class="row g-3">
                                <?php 
                                    $stats = $archHero['stats'] ?? [];
                                    for ($i = 1; $i <= 4; $i++): 
                                        $sVal = $stats[$i-1]['value'] ?? '';
                                        $sLbl = $stats[$i-1]['label'] ?? '';
                                ?>
                                    <div class="col-md-3">
                                        <div class="p-3 bg-light rounded-3 border">
                                            <span class="badge bg-secondary mb-2">Metric #<?= $i; ?></span>
                                            <div class="mb-2">
                                                <label class="form-label x-small fw-bold mb-1">Value (e.g. 150+)</label>
                                                <input type="text" name="stat_<?= $i; ?>_value" class="form-control" value="<?= htmlspecialchars($sVal); ?>" required>
                                            </div>
                                            <div>
                                                <label class="form-label x-small fw-bold mb-1">Label</label>
                                                <input type="text" name="stat_<?= $i; ?>_label" class="form-control" value="<?= htmlspecialchars($sLbl); ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                <?php endfor; ?>
                            </div>

                            <div class="mt-4 text-end">
                                <button type="submit" class="btn btn-primary rounded-3 px-4 py-2 fw-semibold">
                                    <i class="fa-solid fa-floppy-disk me-1"></i> Save Hero &amp; Metrics
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- ================= TAB 2: DISCIPLINES & SERVICES ================= -->
                <div class="tab-pane fade" id="tab-services" role="tabpanel">
                    <div class="admin-card">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="font-serif fw-bold mb-1">Architectural Disciplines &amp; Services</h4>
                                <p class="text-muted small mb-0">Manage services displayed on the Architecture page disciplines grid.</p>
                            </div>
                            <button type="button" class="btn btn-primary rounded-3 px-3 py-2 small fw-semibold" data-bs-toggle="modal" data-bs-target="#modalAddService">
                                <i class="fa-solid fa-plus me-1"></i> Add Discipline
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 70px;">Num</th>
                                        <th>Discipline Title</th>
                                        <th>Description</th>
                                        <th style="width: 100px;">Order</th>
                                        <th style="width: 100px;">Status</th>
                                        <th style="width: 140px;" class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($allServices)): ?>
                                        <?php foreach ($allServices as $svc): ?>
                                            <tr>
                                                <td><span class="badge bg-light text-dark border font-monospace"><?= htmlspecialchars($svc['number'] ?? '01'); ?></span></td>
                                                <td>
                                                    <strong><?= htmlspecialchars($svc['title']); ?></strong>
                                                    <?php if (!empty($svc['icon'])): ?>
                                                        <span class="text-muted ms-2 small"><i class="fa-solid <?= htmlspecialchars($svc['icon']); ?>"></i></span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="small text-muted" style="max-width: 380px;"><?= htmlspecialchars($svc['description']); ?></td>
                                                <td><?= htmlspecialchars($svc['display_order'] ?? 0); ?></td>
                                                <td>
                                                    <form method="POST" action="architecture.php" class="d-inline">
                                <?= csrfField(); ?>
                                                        <input type="hidden" name="action_toggle_service_status" value="1">
                                                        <input type="hidden" name="service_id" value="<?= $svc['id'] ?? 0; ?>">
                                                        <input type="hidden" name="status" value="<?= !empty($svc['is_active']) ? 0 : 1; ?>">
                                                        <button type="submit" class="btn btn-sm <?= !empty($svc['is_active']) ? 'btn-success' : 'btn-outline-secondary'; ?> rounded-pill px-3 py-1">
                                                            <?= !empty($svc['is_active']) ? 'Active' : 'Disabled'; ?>
                                                        </button>
                                                    </form>
                                                </td>
                                                <td class="text-end">
                                                    <button type="button" class="btn btn-sm btn-outline-dark rounded-2 me-1" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#modalEditService<?= $svc['id'] ?? 0; ?>" title="Edit">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </button>
                                                    <form method="POST" action="architecture.php" class="d-inline" onsubmit="return confirm('Permanently delete this discipline?');">
                                <?= csrfField(); ?>
                                                        <input type="hidden" name="action_delete_service" value="1">
                                                        <input type="hidden" name="service_id" value="<?= $svc['id'] ?? 0; ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-2" title="Delete">
                                                            <i class="fa-solid fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>

                                            <!-- Modal Edit Service -->
                                            <div class="modal fade" id="modalEditService<?= $svc['id'] ?? 0; ?>" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <form method="POST" action="architecture.php">
                                <?= csrfField(); ?>
                                                            <input type="hidden" name="action_update_service" value="1">
                                                            <input type="hidden" name="service_id" value="<?= $svc['id'] ?? 0; ?>">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title font-serif fw-bold">Edit Architectural Discipline</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="row g-2 mb-3">
                                                                    <div class="col-4">
                                                                        <label class="form-label small fw-bold">Number</label>
                                                                        <input type="text" name="number" class="form-control" value="<?= htmlspecialchars($svc['number'] ?? '01'); ?>" required>
                                                                    </div>
                                                                    <div class="col-8">
                                                                        <label class="form-label small fw-bold">Discipline Title</label>
                                                                        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($svc['title']); ?>" required>
                                                                    </div>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label small fw-bold">Description</label>
                                                                    <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($svc['description']); ?></textarea>
                                                                </div>
                                                                <div class="row g-2">
                                                                    <div class="col-6">
                                                                        <label class="form-label small fw-bold">Icon Class</label>
                                                                        <input type="text" name="icon" class="form-control" value="<?= htmlspecialchars($svc['icon'] ?? 'fa-compass-drafting'); ?>">
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <label class="form-label small fw-bold">Display Order</label>
                                                                        <input type="number" name="display_order" class="form-control" value="<?= htmlspecialchars($svc['display_order'] ?? 0); ?>">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" class="btn btn-primary rounded-3">Update Discipline</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">No architectural disciplines found. Click "Add Discipline" to create one.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ================= TAB 3: PHILOSOPHY ================= -->
                <div class="tab-pane fade" id="tab-philosophy" role="tabpanel">
                    <div class="admin-card">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="font-serif fw-bold mb-1">Architectural Philosophy Principles</h4>
                                <p class="text-muted small mb-0">Manage the 4 core architectural philosophy pillars displayed on the page.</p>
                            </div>
                            <button type="button" class="btn btn-primary rounded-3 px-3 py-2 small fw-semibold" data-bs-toggle="modal" data-bs-target="#modalAddPhilosophy">
                                <i class="fa-solid fa-plus me-1"></i> Add Principle
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 60px;">Icon</th>
                                        <th>Principle Title</th>
                                        <th>Description</th>
                                        <th style="width: 90px;">Order</th>
                                        <th style="width: 100px;">Status</th>
                                        <th style="width: 140px;" class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($allPhilosophy)): ?>
                                        <?php foreach ($allPhilosophy as $phil): ?>
                                            <tr>
                                                <td>
                                                    <div class="bg-light p-2 rounded text-center text-primary fs-5" style="width: 42px; height: 42px;">
                                                        <i class="fa-solid <?= htmlspecialchars($phil['icon'] ?? 'fa-compass-drafting'); ?>"></i>
                                                    </div>
                                                </td>
                                                <td><strong><?= htmlspecialchars($phil['title']); ?></strong></td>
                                                <td class="small text-muted" style="max-width: 420px;"><?= htmlspecialchars($phil['description']); ?></td>
                                                <td><?= htmlspecialchars($phil['display_order'] ?? 0); ?></td>
                                                <td>
                                                    <form method="POST" action="architecture.php" class="d-inline">
                                <?= csrfField(); ?>
                                                        <input type="hidden" name="action_toggle_philosophy_status" value="1">
                                                        <input type="hidden" name="philosophy_id" value="<?= $phil['id'] ?? 0; ?>">
                                                        <input type="hidden" name="status" value="<?= !empty($phil['is_active']) ? 0 : 1; ?>">
                                                        <button type="submit" class="btn btn-sm <?= !empty($phil['is_active']) ? 'btn-success' : 'btn-outline-secondary'; ?> rounded-pill px-3 py-1">
                                                            <?= !empty($phil['is_active']) ? 'Active' : 'Disabled'; ?>
                                                        </button>
                                                    </form>
                                                </td>
                                                <td class="text-end">
                                                    <button type="button" class="btn btn-sm btn-outline-dark rounded-2 me-1" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#modalEditPhilosophy<?= $phil['id'] ?? 0; ?>">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </button>
                                                    <form method="POST" action="architecture.php" class="d-inline" onsubmit="return confirm('Permanently delete this philosophy principle?');">
                                <?= csrfField(); ?>
                                                        <input type="hidden" name="action_delete_philosophy" value="1">
                                                        <input type="hidden" name="philosophy_id" value="<?= $phil['id'] ?? 0; ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-2">
                                                            <i class="fa-solid fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>

                                            <!-- Modal Edit Philosophy -->
                                            <div class="modal fade" id="modalEditPhilosophy<?= $phil['id'] ?? 0; ?>" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <form method="POST" action="architecture.php">
                                <?= csrfField(); ?>
                                                            <input type="hidden" name="action_update_philosophy" value="1">
                                                            <input type="hidden" name="philosophy_id" value="<?= $phil['id'] ?? 0; ?>">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title font-serif fw-bold">Edit Philosophy Principle</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label class="form-label small fw-bold">Principle Title</label>
                                                                    <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($phil['title']); ?>" required>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label small fw-bold">Description</label>
                                                                    <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($phil['description']); ?></textarea>
                                                                </div>
                                                                <div class="row g-2">
                                                                    <div class="col-6">
                                                                        <label class="form-label small fw-bold">FontAwesome Icon</label>
                                                                        <input type="text" name="icon" class="form-control" value="<?= htmlspecialchars($phil['icon'] ?? 'fa-compass-drafting'); ?>" required>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <label class="form-label small fw-bold">Display Order</label>
                                                                        <input type="number" name="display_order" class="form-control" value="<?= htmlspecialchars($phil['display_order'] ?? 0); ?>">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" class="btn btn-primary rounded-3">Update Principle</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">No philosophy principles found.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ================= TAB 4: METHODOLOGY / PROCESS ================= -->
                <div class="tab-pane fade" id="tab-process" role="tabpanel">
                    <div class="admin-card">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="font-serif fw-bold mb-1">Execution Methodology &amp; Process Steps</h4>
                                <p class="text-muted small mb-0">Manage the 4-phase step-by-step workflow displayed on the Architecture page.</p>
                            </div>
                            <button type="button" class="btn btn-primary rounded-3 px-3 py-2 small fw-semibold" data-bs-toggle="modal" data-bs-target="#modalAddProcess">
                                <i class="fa-solid fa-plus me-1"></i> Add Process Step
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 70px;">Step</th>
                                        <th>Phase Title</th>
                                        <th>Description</th>
                                        <th style="width: 90px;">Order</th>
                                        <th style="width: 100px;">Status</th>
                                        <th style="width: 140px;" class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($allProcess)): ?>
                                        <?php foreach ($allProcess as $proc): ?>
                                            <tr>
                                                <td><span class="badge bg-light text-dark border font-monospace"><?= htmlspecialchars($proc['step'] ?? '01'); ?></span></td>
                                                <td><strong><?= htmlspecialchars($proc['title']); ?></strong></td>
                                                <td class="small text-muted" style="max-width: 420px;"><?= htmlspecialchars($proc['description']); ?></td>
                                                <td><?= htmlspecialchars($proc['display_order'] ?? 0); ?></td>
                                                <td>
                                                    <form method="POST" action="architecture.php" class="d-inline">
                                <?= csrfField(); ?>
                                                        <input type="hidden" name="action_toggle_process_status" value="1">
                                                        <input type="hidden" name="process_id" value="<?= $proc['id'] ?? 0; ?>">
                                                        <input type="hidden" name="status" value="<?= !empty($proc['is_active']) ? 0 : 1; ?>">
                                                        <button type="submit" class="btn btn-sm <?= !empty($proc['is_active']) ? 'btn-success' : 'btn-outline-secondary'; ?> rounded-pill px-3 py-1">
                                                            <?= !empty($proc['is_active']) ? 'Active' : 'Disabled'; ?>
                                                        </button>
                                                    </form>
                                                </td>
                                                <td class="text-end">
                                                    <button type="button" class="btn btn-sm btn-outline-dark rounded-2 me-1" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#modalEditProcess<?= $proc['id'] ?? 0; ?>">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </button>
                                                    <form method="POST" action="architecture.php" class="d-inline" onsubmit="return confirm('Permanently delete this methodology step?');">
                                <?= csrfField(); ?>
                                                        <input type="hidden" name="action_delete_process" value="1">
                                                        <input type="hidden" name="process_id" value="<?= $proc['id'] ?? 0; ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-2">
                                                            <i class="fa-solid fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>

                                            <!-- Modal Edit Process -->
                                            <div class="modal fade" id="modalEditProcess<?= $proc['id'] ?? 0; ?>" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <form method="POST" action="architecture.php">
                                <?= csrfField(); ?>
                                                            <input type="hidden" name="action_update_process" value="1">
                                                            <input type="hidden" name="process_id" value="<?= $proc['id'] ?? 0; ?>">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title font-serif fw-bold">Edit Methodology Phase</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="row g-2 mb-3">
                                                                    <div class="col-4">
                                                                        <label class="form-label small fw-bold">Step (e.g. 01)</label>
                                                                        <input type="text" name="step" class="form-control" value="<?= htmlspecialchars($proc['step'] ?? '01'); ?>" required>
                                                                    </div>
                                                                    <div class="col-8">
                                                                        <label class="form-label small fw-bold">Phase Title</label>
                                                                        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($proc['title']); ?>" required>
                                                                    </div>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label small fw-bold">Description</label>
                                                                    <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($proc['description']); ?></textarea>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label small fw-bold">Display Order</label>
                                                                    <input type="number" name="display_order" class="form-control" value="<?= htmlspecialchars($proc['display_order'] ?? 0); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" class="btn btn-primary rounded-3">Update Phase</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">No methodology process steps found.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ================= TAB 5: SELECTED ARCHITECTURAL WORKS ================= -->
                <div class="tab-pane fade" id="tab-portfolio" role="tabpanel">
                    <div class="admin-card">
                        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
                            <div>
                                <h4 class="font-serif fw-bold mb-1">Selected Architectural Works (Portfolio Grid)</h4>
                                <p class="text-muted small mb-0">Projects displayed on the live <a href="../architecture.php#portfolio" target="_blank" class="text-decoration-none fw-semibold text-accent">Architecture Page</a> with instant interactive Quick-View Pop-up Modals. Synced to <code>tbl_gallery</code>.</p>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-primary rounded-3 px-3 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalAddArchProject">
                                    <i class="fa-solid fa-plus me-1"></i> Add Architecture Project
                                </button>
                            </div>
                        </div>

                        <!-- Search Filter -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6 col-lg-4">
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                                    <input type="text" id="archProjectSearch" class="form-control bg-light border-start-0" placeholder="Filter architecture projects...">
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="archProjectsTable">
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
                                    <?php if (!empty($archPortfolioProjects)): ?>
                                        <?php foreach ($archPortfolioProjects as $idx => $proj): ?>
                                            <tr class="arch-project-row" data-title="<?= htmlspecialchars(strtolower($proj['title'] . ' ' . $proj['location'] . ' ' . ($proj['service'] ?? ''))); ?>">
                                                <td class="text-muted small"><?= htmlspecialchars($proj['number'] ?: str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT)); ?></td>
                                                <td>
                                                    <?php $thumb = !empty($proj['image_path']) ? htmlspecialchars($proj['image_path']) : 'assets/images/gallery/gallery_1.jpg'; ?>
                                                    <img src="../<?= $thumb; ?>" alt="<?= htmlspecialchars($proj['image_alt'] ?? $proj['title']); ?>" class="rounded-2 object-fit-cover border" style="width: 68px; height: 50px;">
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-dark font-serif"><?= htmlspecialchars($proj['title']); ?></div>
                                                    <div class="small text-muted"><i class="fa-solid fa-location-dot me-1 text-danger"></i> <?= htmlspecialchars($proj['location']); ?></div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark border"><?= htmlspecialchars($proj['service'] ?? 'Architecture'); ?></span>
                                                    <div class="x-small text-muted mt-1"><?= htmlspecialchars($proj['product_type'] ?? 'Structure'); ?></div>
                                                </td>
                                                <td>
                                                    <div class="small fw-semibold"><?= htmlspecialchars($proj['year'] ?? '2025'); ?></div>
                                                    <div class="x-small text-muted"><?= htmlspecialchars($proj['area'] ?? 'N/A'); ?></div>
                                                </td>
                                                <td>
                                                    <form method="POST" action="architecture.php" class="d-inline">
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
                                                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-2 me-1 edit-arch-btn"
                                                            data-id="<?= (int)$proj['id']; ?>"
                                                            data-number="<?= htmlspecialchars($proj['number'] ?? ''); ?>"
                                                            data-title="<?= htmlspecialchars($proj['title']); ?>"
                                                            data-category="<?= htmlspecialchars($proj['category'] ?? 'Architecture'); ?>"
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
                                                            data-bs-toggle="modal" data-bs-target="#modalEditArchProject"
                                                            title="Edit Project Details">
                                                            <i class="fa-solid fa-pen"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-outline-danger rounded-2 delete-arch-btn"
                                                            data-id="<?= (int)$proj['id']; ?>"
                                                            data-title="<?= htmlspecialchars($proj['title']); ?>"
                                                            data-bs-toggle="modal" data-bs-target="#modalDeleteArchProject"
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
                                                No architectural portfolio projects found. Click "+ Add Architecture Project" to showcase your work.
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

<!-- ================= MODALS: ADD ITEMS ================= -->

<!-- Modal Add Service -->
<div class="modal fade" id="modalAddService" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="architecture.php">
                                <?= csrfField(); ?>
                <input type="hidden" name="action_create_service" value="1">
                <div class="modal-header">
                    <h5 class="modal-title font-serif fw-bold">Add Architectural Discipline</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <label class="form-label small fw-bold">Number</label>
                            <input type="text" name="number" class="form-control" placeholder="05" required>
                        </div>
                        <div class="col-8">
                            <label class="form-label small fw-bold">Discipline Title</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. Sustainable Eco-Resorts" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Detailed architectural scope and description..." required></textarea>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Icon Class</label>
                            <input type="text" name="icon" class="form-control" value="fa-compass-drafting">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Display Order</label>
                            <input type="number" name="display_order" class="form-control" value="<?= $totalServices + 1; ?>">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-3">Create Discipline</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Add Philosophy -->
<div class="modal fade" id="modalAddPhilosophy" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="architecture.php">
                                <?= csrfField(); ?>
                <input type="hidden" name="action_create_philosophy" value="1">
                <div class="modal-header">
                    <h5 class="modal-title font-serif fw-bold">Add Philosophy Principle</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Principle Title</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Acoustic & Biophilic Balance" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Explanation of the architectural philosophy..." required></textarea>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label small fw-bold">FontAwesome Icon</label>
                            <input type="text" name="icon" class="form-control" value="fa-compass-drafting" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Display Order</label>
                            <input type="number" name="display_order" class="form-control" value="<?= $totalPhilosophy + 1; ?>">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-3">Create Principle</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Add Process -->
<div class="modal fade" id="modalAddProcess" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="architecture.php">
                                <?= csrfField(); ?>
                <input type="hidden" name="action_create_process" value="1">
                <div class="modal-header">
                    <h5 class="modal-title font-serif fw-bold">Add Methodology Phase</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <label class="form-label small fw-bold">Step (e.g. 05)</label>
                            <input type="text" name="step" class="form-control" placeholder="05" required>
                        </div>
                        <div class="col-8">
                            <label class="form-label small fw-bold">Phase Title</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. Post-Occupancy Analysis" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Phase deliverables, milestones, and details..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Display Order</label>
                        <input type="number" name="display_order" class="form-control" value="<?= $totalProcess + 1; ?>">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-3">Create Phase</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= ARCHITECTURE PORTFOLIO MODALS ================= -->

<!-- Modal: Add Architecture Project -->
<div class="modal fade" id="modalAddArchProject" tabindex="-1" aria-labelledby="modalAddArchProjectLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <form action="architecture.php" method="POST" enctype="multipart/form-data">
                <?= csrfField(); ?>
                <input type="hidden" name="action_create_project" value="1">
                <input type="hidden" name="category" value="Architecture">
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title font-serif fw-bold" id="modalAddArchProjectLabel">
                        <i class="fa-solid fa-plus-circle me-2 text-accent"></i> Add Selected Architectural Work
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Project Number</label>
                            <input type="text" name="number" class="form-control" placeholder="e.g. 05" value="<?= str_pad((string)($totalArchProjects + 1), 2, '0', STR_PAD_LEFT); ?>">
                        </div>
                        <div class="col-md-9">
                            <label class="form-label small fw-bold text-muted">Project Title</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. THE GLASS MONOLITH" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Discipline / Service</label>
                            <input type="text" name="service" class="form-control" placeholder="e.g. Residential Architecture" value="Residential Architecture" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Product / Architectural Element</label>
                            <input type="text" name="product_type" class="form-control" placeholder="e.g. Glass Monoliths" value="Glass Monoliths" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Location</label>
                            <input type="text" name="location" class="form-control" placeholder="e.g. Malibu, USA" required>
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
                            <input type="text" name="image_path" class="form-control" placeholder="assets/images/gallery/gallery_1.jpg" value="assets/images/gallery/gallery_1.jpg">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted"><i class="fa-solid fa-magnifying-glass text-success me-1"></i> Image Alt Tag (Google SEO)</label>
                            <input type="text" name="image_alt" class="form-control" placeholder="e.g. The Glass Pavilion — Architectural Villa Facade in Malibu">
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
                            <input type="number" name="display_order" class="form-control" value="<?= $totalArchProjects + 1; ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Architectural Concept Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Describe the structural massing, materials used, natural illumination and client requirements..." required></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="addArchActiveCheck" checked>
                                <label class="form-check-label small" for="addArchActiveCheck">
                                    Publish directly to Live Portfolio
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Create Architecture Project</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Edit Architecture Project -->
<div class="modal fade" id="modalEditArchProject" tabindex="-1" aria-labelledby="modalEditArchProjectLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <form action="architecture.php" method="POST" enctype="multipart/form-data">
                <?= csrfField(); ?>
                <input type="hidden" name="action_update_project" value="1">
                <input type="hidden" name="project_id" id="editArchProjectId">
                <input type="hidden" name="category" id="editArchCategory" value="Architecture">
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title font-serif fw-bold" id="modalEditArchProjectLabel">
                        <i class="fa-solid fa-pen-to-square me-2 text-accent"></i> Edit Architectural Work
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Project Number</label>
                            <input type="text" name="number" id="editArchNumber" class="form-control" required>
                        </div>
                        <div class="col-md-9">
                            <label class="form-label small fw-bold text-muted">Project Title</label>
                            <input type="text" name="title" id="editArchTitle" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Discipline / Service</label>
                            <input type="text" name="service" id="editArchService" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Product / Architectural Element</label>
                            <input type="text" name="product_type" id="editArchProduct" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Location</label>
                            <input type="text" name="location" id="editArchLocation" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Completion Year</label>
                            <input type="text" name="year" id="editArchYear" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted">Total Area</label>
                            <input type="text" name="area" id="editArchArea" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Replace Photo (Optional)</label>
                            <input type="file" name="image_file" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Or Current Image Path</label>
                            <input type="text" name="image_path" id="editArchImagePath" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted"><i class="fa-solid fa-magnifying-glass text-success me-1"></i> Image Alt Tag (Google SEO)</label>
                            <input type="text" name="image_alt" id="editArchImageAlt" class="form-control" placeholder="e.g. The Glass Pavilion — Architectural Villa Facade in Malibu">
                            <div class="form-text">Describe the project photo clearly for Google image indexing. If blank, auto-generates from title &amp; category.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Grid Column Width</label>
                            <select name="size_class" id="editArchSizeClass" class="form-select">
                                <option value="col-lg-8 col-md-12">Wide Feature (2/3 width) — col-lg-8 col-md-12</option>
                                <option value="col-lg-4 col-md-6">Standard (1/3 width) — col-lg-4 col-md-6</option>
                                <option value="col-lg-6 col-md-6">Half Width (1/2 width) — col-lg-6 col-md-6</option>
                                <option value="col-lg-12 col-md-12">Full Panorama (100% width) — col-lg-12 col-md-12</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Display Order</label>
                            <input type="number" name="display_order" id="editArchOrder" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Architectural Concept Description</label>
                            <textarea name="description" id="editArchDescription" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="editArchActiveCheck">
                                <label class="form-check-label small" for="editArchActiveCheck">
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

<!-- Modal: Delete Architecture Project Confirmation -->
<div class="modal fade" id="modalDeleteArchProject" tabindex="-1" aria-labelledby="modalDeleteArchProjectLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form action="architecture.php" method="POST">
                <?= csrfField(); ?>
                <input type="hidden" name="action_delete_project" value="1">
                <input type="hidden" name="project_id" id="deleteArchProjectId">
                <div class="modal-header border-bottom p-4">
                    <h5 class="modal-title font-serif fw-bold text-danger" id="modalDeleteArchProjectLabel">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i> Confirm Permanent Deletion
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="mb-2">Are you sure you want to permanently delete project <strong id="deleteArchProjectTitle"></strong>?</p>
                    <p class="small text-muted mb-0">This action cannot be undone. The project will be removed from all architectural listings.</p>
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
    // Edit Architecture Project Modal Populator
    document.querySelectorAll('.edit-arch-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('editArchProjectId').value   = btn.getAttribute('data-id') || '';
            document.getElementById('editArchNumber').value      = btn.getAttribute('data-number') || '';
            document.getElementById('editArchTitle').value       = btn.getAttribute('data-title') || '';
            document.getElementById('editArchCategory').value    = btn.getAttribute('data-category') || 'Architecture';
            document.getElementById('editArchService').value     = btn.getAttribute('data-service') || '';
            document.getElementById('editArchProduct').value     = btn.getAttribute('data-product') || '';
            document.getElementById('editArchLocation').value    = btn.getAttribute('data-location') || '';
            document.getElementById('editArchYear').value        = btn.getAttribute('data-year') || '';
            document.getElementById('editArchArea').value        = btn.getAttribute('data-area') || '';
            document.getElementById('editArchImagePath').value   = btn.getAttribute('data-image') || '';
            document.getElementById('editArchImageAlt').value    = btn.getAttribute('data-alt') || '';
            document.getElementById('editArchSizeClass').value   = btn.getAttribute('data-size-class') || 'col-lg-4 col-md-6';
            document.getElementById('editArchDescription').value = btn.getAttribute('data-description') || '';
            document.getElementById('editArchOrder').value       = btn.getAttribute('data-order') || 0;
            document.getElementById('editArchActiveCheck').checked = btn.getAttribute('data-active') === '1';
        });
    });

    // Delete Architecture Project Modal Populator
    document.querySelectorAll('.delete-arch-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('deleteArchProjectId').value = btn.getAttribute('data-id') || '';
            document.getElementById('deleteArchProjectTitle').textContent = btn.getAttribute('data-title') || 'this project';
        });
    });

    // Search Filter for Architectural Works
    const searchInput = document.getElementById('archProjectSearch');
    const rows = document.querySelectorAll('.arch-project-row');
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
