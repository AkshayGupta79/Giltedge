<?php
/**
 * GILT EDGE ARCHITECTS — ADMIN ABOUT US & CONTACT US MANAGEMENT
 * Unified single administration page to update all About Us and Contact Us information.
 */

require_once __DIR__ . '/auth_check.php';

$database = new Database();
$db = $database->getConnection();
$contentRepo = new ContentRepository();
$contentRepo->ensureAboutContactSchema();
$adminFeedback = null;

// Determine active tab
$activeTab = $_SESSION['about_contact_tab'] ?? 'tab-about';

// Handle POST actions (PRG Pattern)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        $_SESSION['about_contact_feedback'] = ['type' => 'danger', 'msg' => 'Security token expired or invalid request. Please reload and try again.'];
        header("Location: about_contact.php");
        exit();
    }
    $redirectTab = 'tab-about';

    // 1. About Hero
    if (isset($_POST['action_update_about_hero'])) {
        $res = $contentRepo->updateAboutHero($_POST, $_FILES);
        $_SESSION['about_contact_feedback'] = $res
            ? ['type' => 'success', 'msg' => 'About Us Hero section and studio metrics updated successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to update About Us Hero section.'];
        $redirectTab = 'tab-about';
    }
    // 2. Founders CRUD
    elseif (isset($_POST['action_create_founder'])) {
        $res = $contentRepo->createFounder($_POST, $_FILES);
        $_SESSION['about_contact_feedback'] = $res
            ? ['type' => 'success', 'msg' => 'New Founder/Leader profile created successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to create founder profile.'];
        $redirectTab = 'tab-about';
    } elseif (isset($_POST['action_update_founder'])) {
        $res = $contentRepo->updateFounder($_POST['founder_id'], $_POST, $_FILES);
        $_SESSION['about_contact_feedback'] = $res
            ? ['type' => 'success', 'msg' => 'Founder profile updated successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to update founder profile.'];
        $redirectTab = 'tab-about';
    } elseif (isset($_POST['action_delete_founder'])) {
        $res = $contentRepo->deleteFounder($_POST['founder_id']);
        $_SESSION['about_contact_feedback'] = $res
            ? ['type' => 'success', 'msg' => 'Founder profile deleted permanently.']
            : ['type' => 'danger', 'msg' => 'Failed to delete founder profile.'];
        $redirectTab = 'tab-about';
    } elseif (isset($_POST['action_toggle_founder'])) {
        $res = $contentRepo->toggleFounderStatus($_POST['founder_id'], $_POST['status']);
        $_SESSION['about_contact_feedback'] = $res
            ? ['type' => 'success', 'msg' => 'Founder visibility status updated.']
            : ['type' => 'danger', 'msg' => 'Failed to toggle founder status.'];
        $redirectTab = 'tab-about';
    }
    // 3. Studio Origin & Senior Consultant
    elseif (isset($_POST['action_update_narrative'])) {
        $res = $contentRepo->updateAboutNarrative($_POST);
        $_SESSION['about_contact_feedback'] = $res
            ? ['type' => 'success', 'msg' => 'Studio origin story & Senior Consultant information updated!']
            : ['type' => 'danger', 'msg' => 'Failed to update studio origin narrative.'];
        $redirectTab = 'tab-about';
    }
    // 4. Philosophy & Objective
    elseif (isset($_POST['action_update_philosophy'])) {
        $res = $contentRepo->updateAboutPhilosophy($_POST);
        $_SESSION['about_contact_feedback'] = $res
            ? ['type' => 'success', 'msg' => 'Guiding philosophy and core objective statement updated!']
            : ['type' => 'danger', 'msg' => 'Failed to update philosophy.'];
        $redirectTab = 'tab-about';
    }
    // 5. Industry Verticals CRUD
    elseif (isset($_POST['action_create_vertical'])) {
        $res = $contentRepo->createVertical($_POST);
        $_SESSION['about_contact_feedback'] = $res
            ? ['type' => 'success', 'msg' => 'New industry vertical added successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to add vertical.'];
        $redirectTab = 'tab-about';
    } elseif (isset($_POST['action_update_vertical'])) {
        $res = $contentRepo->updateVertical($_POST['vertical_id'], $_POST);
        $_SESSION['about_contact_feedback'] = $res
            ? ['type' => 'success', 'msg' => 'Industry vertical updated successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to update vertical.'];
        $redirectTab = 'tab-about';
    } elseif (isset($_POST['action_delete_vertical'])) {
        $res = $contentRepo->deleteVertical($_POST['vertical_id']);
        $_SESSION['about_contact_feedback'] = $res
            ? ['type' => 'success', 'msg' => 'Industry vertical deleted.']
            : ['type' => 'danger', 'msg' => 'Failed to delete vertical.'];
        $redirectTab = 'tab-about';
    } elseif (isset($_POST['action_toggle_vertical'])) {
        $res = $contentRepo->toggleVerticalStatus($_POST['vertical_id'], $_POST['status']);
        $_SESSION['about_contact_feedback'] = $res
            ? ['type' => 'success', 'msg' => 'Vertical status toggled.']
            : ['type' => 'danger', 'msg' => 'Failed to toggle vertical status.'];
        $redirectTab = 'tab-about';
    }
    // 6. Multidisciplinary Expertise CRUD
    elseif (isset($_POST['action_create_expertise'])) {
        $res = $contentRepo->createExpertise($_POST);
        $_SESSION['about_contact_feedback'] = $res
            ? ['type' => 'success', 'msg' => 'New expertise discipline added!']
            : ['type' => 'danger', 'msg' => 'Failed to add expertise discipline.'];
        $redirectTab = 'tab-about';
    } elseif (isset($_POST['action_update_expertise'])) {
        $res = $contentRepo->updateExpertise($_POST['expertise_id'], $_POST);
        $_SESSION['about_contact_feedback'] = $res
            ? ['type' => 'success', 'msg' => 'Expertise discipline updated!']
            : ['type' => 'danger', 'msg' => 'Failed to update expertise.'];
        $redirectTab = 'tab-about';
    } elseif (isset($_POST['action_delete_expertise'])) {
        $res = $contentRepo->deleteExpertise($_POST['expertise_id']);
        $_SESSION['about_contact_feedback'] = $res
            ? ['type' => 'success', 'msg' => 'Expertise discipline deleted.']
            : ['type' => 'danger', 'msg' => 'Failed to delete expertise.'];
        $redirectTab = 'tab-about';
    } elseif (isset($_POST['action_toggle_expertise'])) {
        $res = $contentRepo->toggleExpertiseStatus($_POST['expertise_id'], $_POST['status']);
        $_SESSION['about_contact_feedback'] = $res
            ? ['type' => 'success', 'msg' => 'Expertise status toggled.']
            : ['type' => 'danger', 'msg' => 'Failed to toggle expertise status.'];
        $redirectTab = 'tab-about';
    }
    // 7. Contact Hero
    elseif (isset($_POST['action_update_contact_hero'])) {
        $res = $contentRepo->updateContactHero($_POST, $_FILES);
        $_SESSION['about_contact_feedback'] = $res
            ? ['type' => 'success', 'msg' => 'Contact Us Hero section and turnaround metrics updated!']
            : ['type' => 'danger', 'msg' => 'Failed to update Contact Us Hero.'];
        $redirectTab = 'tab-contact';
    }
    // 8. Company & Contact Details
    elseif (isset($_POST['action_update_company_details'])) {
        $res = $contentRepo->updateCompanyDetails($_POST);
        $_SESSION['about_contact_feedback'] = $res
            ? ['type' => 'success', 'msg' => 'Company official credentials, contact numbers, and office locations updated!']
            : ['type' => 'danger', 'msg' => 'Failed to update company details.'];
        $redirectTab = 'tab-contact';
    }

    $_SESSION['about_contact_tab'] = $redirectTab;
    header("Location: about_contact.php");
    exit();
}

// Read flash feedback
if (isset($_SESSION['about_contact_feedback'])) {
    $adminFeedback = $_SESSION['about_contact_feedback'];
    unset($_SESSION['about_contact_feedback']);
}

// Fetch all data
$aboutHero      = $contentRepo->getAboutPageHero();
$allFounders    = $contentRepo->getAboutFounders(false);
$seniorTeamData = $contentRepo->getAboutSeniorTeam();
$philosophyData = $contentRepo->getAboutPhilosophy();
$allVerticals   = $contentRepo->getAboutVerticals(false);
$allExpertise   = $contentRepo->getAboutExpertise(false);

$contactHero    = $contentRepo->getContactPageHero();
$companyDetails = $contentRepo->getCompanyDetails();

// Statistics
$totalFounders   = count($allFounders);
$activeFounders  = count(array_filter($allFounders, fn($f) => !empty($f['is_active'])));
$totalVerticals  = count($allVerticals);
$totalExpertise  = count($allExpertise);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About & Contact Info Management — GILT EDGE ARCHITECTS Admin</title>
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
        .nav-tabs-custom {
            border-bottom: 2px solid var(--border-subtle);
        }
        .nav-tabs-custom .nav-link {
            border: none;
            border-bottom: 3px solid transparent;
            color: #686663;
            font-weight: 600;
            padding: 14px 24px;
            font-size: 1rem;
            background: transparent;
            transition: all 0.25s ease;
        }
        .nav-tabs-custom .nav-link.active {
            color: var(--accent-terracotta);
            border-bottom: 3px solid var(--accent-terracotta);
            background: transparent;
        }
        .founder-thumb {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--accent-terracotta);
        }
        .section-header-box {
            background: #FAF8F5;
            border-left: 4px solid var(--accent-terracotta);
            padding: 16px 20px;
            border-radius: 0 10px 10px 0;
            margin-bottom: 24px;
        }
        .badge-terracotta {
            background-color: rgba(194, 109, 71, 0.12);
            color: #A84C22;
            border: 1px solid rgba(194, 109, 71, 0.3);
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

            <!-- Flash Feedback Banner -->
            <?php if (!empty($adminFeedback)): ?>
                <div class="alert alert-<?= $adminFeedback['type']; ?> alert-dismissible fade show mb-4 rounded-3 shadow-sm" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i> <?= htmlspecialchars($adminFeedback['msg']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Page Header -->
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                <div>
                    <nav aria-label="breadcrumb" class="mb-2">
                        <ol class="breadcrumb mb-0 small">
                            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted">Dashboard</a></li>
                            <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">About & Contact Info</li>
                        </ol>
                    </nav>
                    <span class="badge bg-secondary-subtle text-dark px-3 py-2 rounded-pill fw-semibold mb-2">UNIFIED PAGE MANAGEMENT</span>
                    <h1 class="h2 font-serif fw-bold mb-1">About Us & Contact Us Management</h1>
                    <p class="text-muted mb-0">Update all hero sections, leadership profiles, founding story, philosophy, credentials, and contact details from one central console.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex flex-wrap gap-2">
                    <a href="../about.php" target="_blank" class="btn btn-outline-dark rounded-3 px-3 py-2 small fw-semibold">
                        <i class="fa-solid fa-eye me-1"></i> View Live About Us
                    </a>
                    <a href="../contact.php" target="_blank" class="btn btn-outline-dark rounded-3 px-3 py-2 small fw-semibold">
                        <i class="fa-solid fa-eye me-1"></i> View Live Contact Us
                    </a>
                </div>
            </div>

            <!-- KPI Metric Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $totalFounders; ?></div>
                        <div class="stat-label">Principal Founders (<?= $activeFounders; ?> Active)</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $totalVerticals; ?></div>
                        <div class="stat-label">Industry Verticals</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $totalExpertise; ?></div>
                        <div class="stat-label">Practice Disciplines</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number">100%</div>
                        <div class="stat-label">Dynamic DB Sync</div>
                    </div>
                </div>
            </div>

            <!-- Navigation Tabs for Switching Between About and Contact -->
            <ul class="nav nav-tabs nav-tabs-custom mb-4" id="aboutContactTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?= $activeTab === 'tab-about' ? 'active' : ''; ?>" id="about-tab" data-bs-toggle="tab" data-bs-target="#tabAbout" type="button" role="tab" aria-controls="tabAbout" aria-selected="<?= $activeTab === 'tab-about' ? 'true' : 'false'; ?>">
                        <i class="fa-solid fa-landmark me-2"></i> About Us Page Content
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?= $activeTab === 'tab-contact' ? 'active' : ''; ?>" id="contact-tab" data-bs-toggle="tab" data-bs-target="#tabContact" type="button" role="tab" aria-controls="tabContact" aria-selected="<?= $activeTab === 'tab-contact' ? 'true' : 'false'; ?>">
                        <i class="fa-solid fa-phone-volume me-2"></i> Contact Us & Official Details
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="aboutContactTabContent">

                <!-- =========================================================
                     TAB 1: ABOUT US MANAGEMENT
                     ========================================================= -->
                <div class="tab-pane fade <?= $activeTab === 'tab-about' ? 'show active' : ''; ?>" id="tabAbout" role="tabpanel" aria-labelledby="about-tab">

                    <!-- SECTION 1: ABOUT HERO -->
                    <div class="card border border-subtle shadow-sm p-4 mb-5 rounded-4 bg-white">
                        <div class="section-header-box d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="font-serif fw-bold h4 mb-1">1. About Us Hero Section & Studio Stats</h3>
                                <p class="text-muted small mb-0">Control the top banner title, editorial text, image, and 4 metric cards on about.php.</p>
                            </div>
                            <span class="badge bg-dark text-white px-3 py-2">SECTION: HERO</span>
                        </div>

                        <form method="POST" action="about_contact.php" enctype="multipart/form-data">
                                <?= csrfField(); ?>
                            <input type="hidden" name="action_update_about_hero" value="1">
                            <div class="row g-3 mb-4">
                                <div class="col-md-12">
                                    <label class="form-label fw-bold small text-muted">EYEBROW LABEL</label>
                                    <input type="text" name="eyebrow" class="form-control" value="<?= htmlspecialchars($aboutHero['eyebrow'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold small text-muted">HEADLINE LINE 1</label>
                                    <input type="text" name="headline_line1" class="form-control" value="<?= htmlspecialchars($aboutHero['headline_line1'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold small text-muted">HEADLINE LINE 2 (MUTED)</label>
                                    <input type="text" name="headline_line2" class="form-control" value="<?= htmlspecialchars($aboutHero['headline_line2'] ?? ''); ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold small text-muted">HEADLINE ACCENT (ITALIC)</label>
                                    <input type="text" name="headline_accent" class="form-control" value="<?= htmlspecialchars($aboutHero['headline_accent'] ?? ''); ?>">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-bold small text-muted">INTRODUCTORY PARAGRAPH</label>
                                    <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($aboutHero['description'] ?? ''); ?></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted">HERO IMAGE FILE (OPTIONAL REPLACE)</label>
                                    <input type="file" name="hero_image" class="form-control" accept="image/*">
                                    <input type="hidden" name="image_path" value="<?= htmlspecialchars($aboutHero['image_path'] ?? 'assets/images/hero/hero_banner.jpg'); ?>">
                                    <div class="form-text small">Current: <code><?= htmlspecialchars($aboutHero['image_path'] ?? ''); ?></code></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted"><i class="fa-solid fa-magnifying-glass text-success me-1"></i> HERO IMAGE ALT TAG (GOOGLE SEO)</label>
                                    <input type="text" name="image_alt" class="form-control" value="<?= htmlspecialchars($aboutHero['image_alt'] ?? ''); ?>" placeholder="e.g. Gilt Edge Architects Studio & Philosophy">
                                    <div class="form-text small">Optimizes Google Image search ranking and accessibility.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted">CTA BUTTON TEXT</label>
                                    <input type="text" name="cta_text" class="form-control" value="<?= htmlspecialchars($aboutHero['cta_text'] ?? 'OUR EXPERTISE'); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted">CTA BUTTON LINK</label>
                                    <input type="text" name="cta_link" class="form-control" value="<?= htmlspecialchars($aboutHero['cta_link'] ?? '#about-expertise'); ?>">
                                </div>
                            </div>

                            <h5 class="font-serif fw-bold text-dark border-top pt-4 mb-3">Studio Metrics Strip (4 Stat Cards)</h5>
                            <div class="row g-3 mb-4">
                                <?php 
                                $stats = $aboutHero['stats'] ?? [];
                                for ($i = 1; $i <= 4; $i++): 
                                    $val = $stats[$i-1]['value'] ?? '';
                                    $lbl = $stats[$i-1]['label'] ?? '';
                                ?>
                                    <div class="col-6 col-md-3">
                                        <div class="p-3 bg-light rounded-3 border border-subtle">
                                            <span class="badge bg-secondary mb-2">Metric #<?= $i; ?></span>
                                            <div class="mb-2">
                                                <label class="form-label small fw-semibold mb-1">Value (e.g. 20+)</label>
                                                <input type="text" name="stat_<?= $i; ?>_value" class="form-control form-control-sm" value="<?= htmlspecialchars($val); ?>" required>
                                            </div>
                                            <div>
                                                <label class="form-label small fw-semibold mb-1">Label (e.g. Years Experience)</label>
                                                <input type="text" name="stat_<?= $i; ?>_label" class="form-control form-control-sm" value="<?= htmlspecialchars($lbl); ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                <?php endfor; ?>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-dark px-4 py-2 rounded-3 fw-semibold">
                                    <i class="fa-solid fa-floppy-disk me-2"></i> Save About Hero Settings
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- SECTION 2: FOUNDERS & LEADERSHIP -->
                    <div class="card border border-subtle shadow-sm p-4 mb-5 rounded-4 bg-white">
                        <div class="section-header-box d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="font-serif fw-bold h4 mb-1">2. Founders & Principal Leadership</h3>
                                <p class="text-muted small mb-0">Manage portraits, credentials, B.Arch qualifications, and bios for Ar. Sunil Sharma, Ar. Abhishek Malhotra, and principals.</p>
                            </div>
                            <button type="button" class="btn btn-dark btn-sm rounded-3 px-3 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalAddFounder">
                                <i class="fa-solid fa-plus me-1"></i> Add New Founder
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 70px;">Photo</th>
                                        <th>Name & Designation</th>
                                        <th>Credentials & Experience</th>
                                        <th>Bio Summary</th>
                                        <th style="width: 80px;">Order</th>
                                        <th style="width: 90px;">Status</th>
                                        <th style="width: 170px;" class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($allFounders)): ?>
                                        <tr>
                                            <td colspan="7" class="text-center py-4 text-muted">No founder profiles found in database.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($allFounders as $founder): ?>
                                            <tr>
                                                <td>
                                                    <img src="../<?= htmlspecialchars($founder['image_path']); ?>" alt="Founder" class="founder-thumb">
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-dark"><?= htmlspecialchars($founder['name']); ?></div>
                                                    <div class="small text-muted"><?= htmlspecialchars($founder['designation']); ?></div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark border me-1 small"><?= htmlspecialchars($founder['education']); ?></span>
                                                    <span class="badge badge-terracotta small"><?= htmlspecialchars($founder['experience']); ?></span>
                                                </td>
                                                <td class="small text-muted" style="max-width: 320px;">
                                                    <?= htmlspecialchars(mb_strimwidth($founder['bio'], 0, 100, '...')); ?>
                                                </td>
                                                <td>
                                                    <span class="badge bg-secondary-subtle text-dark"><?= intval($founder['display_order'] ?? 0); ?></span>
                                                </td>
                                                <td>
                                                    <?php if (!empty($founder['is_active'])): ?>
                                                        <span class="badge bg-success-subtle text-success">Active</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger-subtle text-danger">Inactive</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-end">
                                                    <!-- Toggle Status -->
                                                    <form method="POST" action="about_contact.php" class="d-inline">
                                <?= csrfField(); ?>
                                                        <input type="hidden" name="action_toggle_founder" value="1">
                                                        <input type="hidden" name="founder_id" value="<?= $founder['id']; ?>">
                                                        <input type="hidden" name="status" value="<?= !empty($founder['is_active']) ? 0 : 1; ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-secondary me-1" title="<?= !empty($founder['is_active']) ? 'Deactivate' : 'Activate'; ?>">
                                                            <i class="fa-solid fa-power-off"></i>
                                                        </button>
                                                    </form>
                                                    <!-- Edit Modal Trigger -->
                                                    <button type="button" class="btn btn-sm btn-outline-dark me-1" data-bs-toggle="modal" data-bs-target="#modalEditFounder<?= $founder['id']; ?>">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </button>
                                                    <!-- Delete -->
                                                    <form method="POST" action="about_contact.php" class="d-inline" onsubmit="return confirm('Permanently delete this founder profile?');">
                                <?= csrfField(); ?>
                                                        <input type="hidden" name="action_delete_founder" value="1">
                                                        <input type="hidden" name="founder_id" value="<?= $founder['id']; ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>

                                            <!-- Modal Edit Founder -->
                                            <div class="modal fade" id="modalEditFounder<?= $founder['id']; ?>" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content rounded-4 border-0 shadow">
                                                        <form method="POST" action="about_contact.php" enctype="multipart/form-data">
                                <?= csrfField(); ?>
                                                            <input type="hidden" name="action_update_founder" value="1">
                                                            <input type="hidden" name="founder_id" value="<?= $founder['id']; ?>">
                                                            <div class="modal-header border-bottom">
                                                                <h5 class="modal-title font-serif fw-bold">Edit Founder: <?= htmlspecialchars($founder['name']); ?></h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body p-4">
                                                                <div class="row g-3">
                                                                    <div class="col-md-6">
                                                                        <label class="form-label small fw-bold text-muted">FULL NAME</label>
                                                                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($founder['name']); ?>" required>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <label class="form-label small fw-bold text-muted">DESIGNATION</label>
                                                                        <input type="text" name="designation" class="form-control" value="<?= htmlspecialchars($founder['designation']); ?>" required>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <label class="form-label small fw-bold text-muted">EDUCATION CREDENTIALS</label>
                                                                        <input type="text" name="education" class="form-control" value="<?= htmlspecialchars($founder['education']); ?>" required>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <label class="form-label small fw-bold text-muted">EXPERIENCE BADGE</label>
                                                                        <input type="text" name="experience" class="form-control" value="<?= htmlspecialchars($founder['experience']); ?>" required>
                                                                    </div>
                                                                    <div class="col-md-8">
                                                                        <label class="form-label small fw-bold text-muted">UPDATE PORTRAIT IMAGE (LEAVE BLANK TO KEEP)</label>
                                                                        <input type="file" name="founder_image" class="form-control" accept="image/*">
                                                                        <input type="hidden" name="image_path" value="<?= htmlspecialchars($founder['image_path']); ?>">
                                                                        <div class="form-text small">Current: <code><?= htmlspecialchars($founder['image_path']); ?></code></div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <label class="form-label small fw-bold text-muted">DISPLAY ORDER</label>
                                                                        <input type="number" name="display_order" class="form-control" value="<?= intval($founder['display_order'] ?? 0); ?>">
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <label class="form-label small fw-bold text-muted"><i class="fa-solid fa-magnifying-glass text-success me-1"></i> PORTRAIT IMAGE ALT TAG (GOOGLE SEO)</label>
                                                                        <input type="text" name="image_alt" class="form-control" value="<?= htmlspecialchars($founder['image_alt'] ?? ''); ?>" placeholder="e.g. Ar. <?= htmlspecialchars($founder['name']); ?> — <?= htmlspecialchars($founder['designation']); ?>">
                                                                        <div class="form-text small">Crucial for Google Image search and accessibility. If left empty, name and designation will be used.</div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <label class="form-label small fw-bold text-muted">BIOGRAPHY / PROFILE TEXT</label>
                                                                        <textarea name="bio" class="form-control" rows="4" required><?= htmlspecialchars($founder['bio']); ?></textarea>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer border-top">
                                                                <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" class="btn btn-dark rounded-3 px-4">Update Profile</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- SECTION 3: ORIGIN STORY & SENIOR CONSULTANT -->
                    <div class="card border border-subtle shadow-sm p-4 mb-5 rounded-4 bg-white">
                        <div class="section-header-box d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="font-serif fw-bold h4 mb-1">3. Founding Story & Senior Consultant Spotlight</h3>
                                <p class="text-muted small mb-0">Manage the 2003 garage-to-prominent brand narrative, team headcount badge, and Senior Consultant Shyam spotlight.</p>
                            </div>
                            <span class="badge bg-dark text-white px-3 py-2">SECTION: STORY & TEAM</span>
                        </div>

                        <form method="POST" action="about_contact.php">
                                <?= csrfField(); ?>
                            <input type="hidden" name="action_update_narrative" value="1">
                            <div class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-muted">INTRODUCTION HEADING</label>
                                    <input type="text" name="intro_heading" class="form-control" value="<?= htmlspecialchars($seniorTeamData['intro_heading'] ?? 'INTRODUCTION.'); ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-muted">STORY BADGE</label>
                                    <input type="text" name="intro_badge" class="form-control" value="<?= htmlspecialchars($seniorTeamData['intro_badge'] ?? 'FOUNDING STORY • EST. 2003'); ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-muted">STORY TITLE</label>
                                    <input type="text" name="story_title" class="form-control" value="<?= htmlspecialchars($seniorTeamData['story_title'] ?? 'From Garage Vision to Industry Icon'); ?>" required>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-muted">ORIGIN PARAGRAPH 1 (MNIT JAIPUR & GARAGE INCEPTION)</label>
                                    <textarea name="story_p1" class="form-control" rows="3" required><?= htmlspecialchars($seniorTeamData['intro_text'] ?? ''); ?></textarea>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-muted">ORIGIN PARAGRAPH 2 (TEAM EXPANSION & REPUTATION)</label>
                                    <textarea name="story_p2" class="form-control" rows="3" required><?= htmlspecialchars($seniorTeamData['story_p2'] ?? ''); ?></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">TEAM METRIC COUNTER</label>
                                    <input type="text" name="team_count" class="form-control" value="<?= htmlspecialchars($seniorTeamData['team_count'] ?? '15+'); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">TEAM METRIC LABEL</label>
                                    <input type="text" name="team_label" class="form-control" value="<?= htmlspecialchars($seniorTeamData['team_label'] ?? 'Consultants & Designers'); ?>" required>
                                </div>
                            </div>

                            <h5 class="font-serif fw-bold text-dark border-top pt-4 mb-3">Senior Consultant Spotlight (Shyam)</h5>
                            <?php $sc = $seniorTeamData['senior_consultant'] ?? []; ?>
                            <div class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-muted">CONSULTANT NAME</label>
                                    <input type="text" name="senior_name" class="form-control" value="<?= htmlspecialchars($sc['name'] ?? 'Shyam'); ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-muted">TITLE / ROLE</label>
                                    <input type="text" name="senior_title" class="form-control" value="<?= htmlspecialchars($sc['title'] ?? 'Senior Consultant'); ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-muted">ASSOCIATION BADGE</label>
                                    <input type="text" name="senior_badge" class="form-control" value="<?= htmlspecialchars($sc['badge'] ?? 'ASSOCIATED SINCE INCEPTION (2003)'); ?>" required>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-muted">CONSULTANT PROFILE & TRACK RECORD</label>
                                    <textarea name="senior_bio" class="form-control" rows="3" required><?= htmlspecialchars($sc['bio'] ?? ''); ?></textarea>
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-dark px-4 py-2 rounded-3 fw-semibold">
                                    <i class="fa-solid fa-floppy-disk me-2"></i> Save Story & Team Info
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- SECTION 4: PHILOSOPHY & OBJECTIVE -->
                    <div class="card border border-subtle shadow-sm p-4 mb-5 rounded-4 bg-white">
                        <div class="section-header-box d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="font-serif fw-bold h4 mb-1">4. Guiding Philosophy & Simple Objective</h3>
                                <p class="text-muted small mb-0">Edit the core design belief, objective quote, exterior remodelling facelift note, and personal design commitment.</p>
                            </div>
                            <span class="badge bg-dark text-white px-3 py-2">SECTION: PHILOSOPHY</span>
                        </div>

                        <form method="POST" action="about_contact.php">
                                <?= csrfField(); ?>
                            <input type="hidden" name="action_update_philosophy" value="1">
                            <div class="row g-3 mb-4">
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-muted">CORE PHILOSOPHY QUOTE</label>
                                    <textarea name="philosophy_quote" class="form-control" rows="2" required><?= htmlspecialchars($philosophyData['core_belief'] ?? ''); ?></textarea>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-muted">OUR OBJECTIVE IS SIMPLE (SIGNATURE STATEMENT)</label>
                                    <textarea name="objective_text" class="form-control" rows="2" required><?= htmlspecialchars($philosophyData['objective'] ?? ''); ?></textarea>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-muted">CONSULTANCY CORE PRACTICE NOTE</label>
                                    <textarea name="consultancy_note" class="form-control" rows="2"><?= htmlspecialchars($philosophyData['consultancy_note'] ?? ''); ?></textarea>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-muted">EXTERIOR REMODELLING & FACELIFT EXPERTISE</label>
                                    <textarea name="transform_note" class="form-control" rows="2"><?= htmlspecialchars($philosophyData['transform_note'] ?? ''); ?></textarea>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-muted">DESIGN IS DEEPLY PERSONAL COMMITMENT</label>
                                    <textarea name="personal_note" class="form-control" rows="2"><?= htmlspecialchars($philosophyData['personal_note'] ?? ''); ?></textarea>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-dark px-4 py-2 rounded-3 fw-semibold">
                                    <i class="fa-solid fa-floppy-disk me-2"></i> Save Philosophy & Objectives
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- SECTION 5: INDUSTRY VERTICALS -->
                    <div class="card border border-subtle shadow-sm p-4 mb-5 rounded-4 bg-white">
                        <div class="section-header-box d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="font-serif fw-bold h4 mb-1">5. Diverse Industry Verticals</h3>
                                <p class="text-muted small mb-0">Control the 8 industry sectors served (Hospitality, Telecom, Education, Manufacturing, Real Estate, Finance, NGOs, HNIs).</p>
                            </div>
                            <button type="button" class="btn btn-dark btn-sm rounded-3 px-3 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalAddVertical">
                                <i class="fa-solid fa-plus me-1"></i> Add Vertical
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 60px;">Icon</th>
                                        <th>Sector Title</th>
                                        <th>Description</th>
                                        <th style="width: 80px;">Order</th>
                                        <th style="width: 90px;">Status</th>
                                        <th style="width: 170px;" class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($allVerticals as $v): ?>
                                        <tr>
                                            <td>
                                                <div class="p-2 bg-light rounded text-center" style="width: 40px; height: 40px;">
                                                    <i class="fa-solid <?= htmlspecialchars($v['icon'] ?? 'fa-building'); ?> text-accent fs-5"></i>
                                                </div>
                                            </td>
                                            <td class="fw-bold text-dark"><?= htmlspecialchars($v['title']); ?></td>
                                            <td class="small text-muted" style="max-width: 320px;"><?= htmlspecialchars($v['description']); ?></td>
                                            <td><span class="badge bg-secondary-subtle text-dark"><?= intval($v['display_order'] ?? 0); ?></span></td>
                                            <td>
                                                <?php if (!empty($v['is_active'])): ?>
                                                    <span class="badge bg-success-subtle text-success">Active</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger-subtle text-danger">Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end">
                                                <form method="POST" action="about_contact.php" class="d-inline">
                                <?= csrfField(); ?>
                                                    <input type="hidden" name="action_toggle_vertical" value="1">
                                                    <input type="hidden" name="vertical_id" value="<?= $v['id']; ?>">
                                                    <input type="hidden" name="status" value="<?= !empty($v['is_active']) ? 0 : 1; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary me-1">
                                                        <i class="fa-solid fa-power-off"></i>
                                                    </button>
                                                </form>
                                                <button type="button" class="btn btn-sm btn-outline-dark me-1" data-bs-toggle="modal" data-bs-target="#modalEditVertical<?= $v['id']; ?>">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                                <form method="POST" action="about_contact.php" class="d-inline" onsubmit="return confirm('Delete this vertical?');">
                                <?= csrfField(); ?>
                                                    <input type="hidden" name="action_delete_vertical" value="1">
                                                    <input type="hidden" name="vertical_id" value="<?= $v['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>

                                        <!-- Modal Edit Vertical -->
                                        <div class="modal fade" id="modalEditVertical<?= $v['id']; ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content rounded-4 border-0 shadow">
                                                    <form method="POST" action="about_contact.php">
                                <?= csrfField(); ?>
                                                        <input type="hidden" name="action_update_vertical" value="1">
                                                        <input type="hidden" name="vertical_id" value="<?= $v['id']; ?>">
                                                        <div class="modal-header border-bottom">
                                                            <h5 class="modal-title font-serif fw-bold">Edit Vertical: <?= htmlspecialchars($v['title']); ?></h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body p-4">
                                                            <div class="mb-3">
                                                                <label class="form-label small fw-bold text-muted">FONT AWESOME ICON CLASS (e.g. fa-hotel)</label>
                                                                <input type="text" name="icon" class="form-control" value="<?= htmlspecialchars($v['icon'] ?? 'fa-building'); ?>" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label small fw-bold text-muted">SECTOR TITLE</label>
                                                                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($v['title']); ?>" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label small fw-bold text-muted">DISPLAY ORDER</label>
                                                                <input type="number" name="display_order" class="form-control" value="<?= intval($v['display_order'] ?? 0); ?>">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label small fw-bold text-muted">DESCRIPTION</label>
                                                                <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($v['description']); ?></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer border-top">
                                                            <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-dark rounded-3 px-4">Update Vertical</button>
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

                    <!-- SECTION 6: MULTIDISCIPLINARY EXPERTISE -->
                    <div class="card border border-subtle shadow-sm p-4 mb-5 rounded-4 bg-white">
                        <div class="section-header-box d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="font-serif fw-bold h4 mb-1">6. Multidisciplinary Practice Disciplines</h3>
                                <p class="text-muted small mb-0">Project types including residential estates, corporate headquarters, factories, hospitality, campuses, and civic works.</p>
                            </div>
                            <button type="button" class="btn btn-dark btn-sm rounded-3 px-3 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalAddExpertise">
                                <i class="fa-solid fa-plus me-1"></i> Add Discipline
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Discipline Title</th>
                                        <th>Tag / Focus Area</th>
                                        <th>Description</th>
                                        <th style="width: 80px;">Order</th>
                                        <th style="width: 90px;">Status</th>
                                        <th style="width: 170px;" class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($allExpertise as $exp): ?>
                                        <tr>
                                            <td class="fw-bold text-dark"><?= htmlspecialchars($exp['title']); ?></td>
                                            <td><span class="badge bg-light text-muted border small"><?= htmlspecialchars($exp['tag']); ?></span></td>
                                            <td class="small text-muted" style="max-width: 320px;"><?= htmlspecialchars($exp['description']); ?></td>
                                            <td><span class="badge bg-secondary-subtle text-dark"><?= intval($exp['display_order'] ?? 0); ?></span></td>
                                            <td>
                                                <?php if (!empty($exp['is_active'])): ?>
                                                    <span class="badge bg-success-subtle text-success">Active</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger-subtle text-danger">Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end">
                                                <form method="POST" action="about_contact.php" class="d-inline">
                                <?= csrfField(); ?>
                                                    <input type="hidden" name="action_toggle_expertise" value="1">
                                                    <input type="hidden" name="expertise_id" value="<?= $exp['id']; ?>">
                                                    <input type="hidden" name="status" value="<?= !empty($exp['is_active']) ? 0 : 1; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary me-1">
                                                        <i class="fa-solid fa-power-off"></i>
                                                    </button>
                                                </form>
                                                <button type="button" class="btn btn-sm btn-outline-dark me-1" data-bs-toggle="modal" data-bs-target="#modalEditExpertise<?= $exp['id']; ?>">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                                <form method="POST" action="about_contact.php" class="d-inline" onsubmit="return confirm('Delete this discipline?');">
                                <?= csrfField(); ?>
                                                    <input type="hidden" name="action_delete_expertise" value="1">
                                                    <input type="hidden" name="expertise_id" value="<?= $exp['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>

                                        <!-- Modal Edit Expertise -->
                                        <div class="modal fade" id="modalEditExpertise<?= $exp['id']; ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content rounded-4 border-0 shadow">
                                                    <form method="POST" action="about_contact.php">
                                <?= csrfField(); ?>
                                                        <input type="hidden" name="action_update_expertise" value="1">
                                                        <input type="hidden" name="expertise_id" value="<?= $exp['id']; ?>">
                                                        <div class="modal-header border-bottom">
                                                            <h5 class="modal-title font-serif fw-bold">Edit Discipline: <?= htmlspecialchars($exp['title']); ?></h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body p-4">
                                                            <div class="mb-3">
                                                                <label class="form-label small fw-bold text-muted">DISCIPLINE TITLE</label>
                                                                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($exp['title']); ?>" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label small fw-bold text-muted">TAG / FOCUS BADGE (e.g. ARCHITECTURE & INTERIORS)</label>
                                                                <input type="text" name="tag" class="form-control" value="<?= htmlspecialchars($exp['tag']); ?>" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label small fw-bold text-muted">DISPLAY ORDER</label>
                                                                <input type="number" name="display_order" class="form-control" value="<?= intval($exp['display_order'] ?? 0); ?>">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label small fw-bold text-muted">DESCRIPTION</label>
                                                                <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($exp['description']); ?></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer border-top">
                                                            <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-dark rounded-3 px-4">Update Discipline</button>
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

                <!-- =========================================================
                     TAB 2: CONTACT US & OFFICIAL DETAILS MANAGEMENT
                     ========================================================= -->
                <div class="tab-pane fade <?= $activeTab === 'tab-contact' ? 'show active' : ''; ?>" id="tabContact" role="tabpanel" aria-labelledby="contact-tab">

                    <!-- SECTION 1: CONTACT HERO -->
                    <div class="card border border-subtle shadow-sm p-4 mb-5 rounded-4 bg-white">
                        <div class="section-header-box d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="font-serif fw-bold h4 mb-1">1. Contact Us Hero Section & Turnaround Stats</h3>
                                <p class="text-muted small mb-0">Control the top hero title, inquiry introduction, background image, and 4 turnaround metrics on contact.php.</p>
                            </div>
                            <span class="badge bg-dark text-white px-3 py-2">SECTION: CONTACT HERO</span>
                        </div>

                        <form method="POST" action="about_contact.php" enctype="multipart/form-data">
                                <?= csrfField(); ?>
                            <input type="hidden" name="action_update_contact_hero" value="1">
                            <div class="row g-3 mb-4">
                                <div class="col-md-12">
                                    <label class="form-label fw-bold small text-muted">EYEBROW LABEL</label>
                                    <input type="text" name="eyebrow" class="form-control" value="<?= htmlspecialchars($contactHero['eyebrow'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold small text-muted">HEADLINE LINE 1</label>
                                    <input type="text" name="headline_line1" class="form-control" value="<?= htmlspecialchars($contactHero['headline_line1'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold small text-muted">HEADLINE LINE 2 (MUTED)</label>
                                    <input type="text" name="headline_line2" class="form-control" value="<?= htmlspecialchars($contactHero['headline_line2'] ?? ''); ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold small text-muted">HEADLINE ACCENT (ITALIC)</label>
                                    <input type="text" name="headline_accent" class="form-control" value="<?= htmlspecialchars($contactHero['headline_accent'] ?? ''); ?>">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-bold small text-muted">INTRODUCTORY PARAGRAPH</label>
                                    <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($contactHero['description'] ?? ''); ?></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted">HERO IMAGE (OPTIONAL REPLACE)</label>
                                    <input type="file" name="contact_hero_image" class="form-control" accept="image/*">
                                    <input type="hidden" name="image_path" value="<?= htmlspecialchars($contactHero['image_path'] ?? 'assets/images/hero/hero_banner.jpg'); ?>">
                                    <div class="form-text small">Current: <code><?= htmlspecialchars($contactHero['image_path'] ?? ''); ?></code></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted"><i class="fa-solid fa-magnifying-glass text-success me-1"></i> HERO IMAGE ALT TAG (GOOGLE SEO)</label>
                                    <input type="text" name="image_alt" class="form-control" value="<?= htmlspecialchars($contactHero['image_alt'] ?? ''); ?>" placeholder="e.g. Contact Gilt Edge Architects Studio & Consultation Desk">
                                    <div class="form-text small">Optimizes Google Image search indexing and accessibility.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted">CTA BUTTON TEXT</label>
                                    <input type="text" name="cta_text" class="form-control" value="<?= htmlspecialchars($contactHero['cta_text'] ?? 'INQUIRE PROJECT'); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted">CTA BUTTON LINK</label>
                                    <input type="text" name="cta_link" class="form-control" value="<?= htmlspecialchars($contactHero['cta_link'] ?? '#contact-inquiry-form'); ?>">
                                </div>
                            </div>

                            <h5 class="font-serif fw-bold text-dark border-top pt-4 mb-3">Turnaround & Location Metrics (4 Stat Cards)</h5>
                            <div class="row g-3 mb-4">
                                <?php 
                                $cstats = $contactHero['stats'] ?? [];
                                for ($i = 1; $i <= 4; $i++): 
                                    $val = $cstats[$i-1]['value'] ?? '';
                                    $lbl = $cstats[$i-1]['label'] ?? '';
                                ?>
                                    <div class="col-6 col-md-3">
                                        <div class="p-3 bg-light rounded-3 border border-subtle">
                                            <span class="badge bg-secondary mb-2">Metric #<?= $i; ?></span>
                                            <div class="mb-2">
                                                <label class="form-label small fw-semibold mb-1">Value (e.g. 24-48 Hours)</label>
                                                <input type="text" name="stat_<?= $i; ?>_value" class="form-control form-control-sm" value="<?= htmlspecialchars($val); ?>" required>
                                            </div>
                                            <div>
                                                <label class="form-label small fw-semibold mb-1">Label (e.g. Response Time)</label>
                                                <input type="text" name="stat_<?= $i; ?>_label" class="form-control form-control-sm" value="<?= htmlspecialchars($lbl); ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                <?php endfor; ?>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-dark px-4 py-2 rounded-3 fw-semibold">
                                    <i class="fa-solid fa-floppy-disk me-2"></i> Save Contact Hero Settings
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- SECTION 2: OFFICIAL COMPANY & STATUTORY CREDENTIALS -->
                    <div class="card border border-subtle shadow-sm p-4 mb-5 rounded-4 bg-white">
                        <div class="section-header-box d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="font-serif fw-bold h4 mb-1">2. Official Company & Statutory Details</h3>
                                <p class="text-muted small mb-0">Official company credentials displayed in the credentials verification table on contact.php.</p>
                            </div>
                            <span class="badge bg-dark text-white px-3 py-2">SECTION: STATUTORY</span>
                        </div>

                        <form method="POST" action="about_contact.php">
                                <?= csrfField(); ?>
                            <input type="hidden" name="action_update_company_details" value="1">
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">LEGAL COMPANY NAME</label>
                                    <input type="text" name="company_name" class="form-control" value="<?= htmlspecialchars($companyDetails['company_name'] ?? 'Gilt Edge Architects'); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">OFFICIAL TAGLINE / SCOPE</label>
                                    <input type="text" name="tagline" class="form-control" value="<?= htmlspecialchars($companyDetails['tagline'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-muted">OFFICIAL WEBSITE</label>
                                    <input type="text" name="website" class="form-control" value="<?= htmlspecialchars($companyDetails['website'] ?? 'www.giltedgearchitects.com'); ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-muted">COMPANY STATUS</label>
                                    <input type="text" name="company_status" class="form-control" value="<?= htmlspecialchars($companyDetails['company_status'] ?? 'Partnership'); ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-muted">BANKING / FINANCIAL PARTNER</label>
                                    <input type="text" name="financial_with" class="form-control" value="<?= htmlspecialchars($companyDetails['financial_with'] ?? 'Punjab National Bank'); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">PERMANENT ACCOUNT NUMBER (PAN)</label>
                                    <input type="text" name="pan" class="form-control font-monospace" value="<?= htmlspecialchars($companyDetails['pan'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">GST REGISTRATION NUMBER</label>
                                    <input type="text" name="gst_number" class="form-control font-monospace" value="<?= htmlspecialchars($companyDetails['gst_number'] ?? ''); ?>" required>
                                </div>
                            </div>

                            <h5 class="font-serif fw-bold text-dark border-top pt-4 mb-3">Contact Channels, Numbers & Corporate Address</h5>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">CONTACT PERSON(S) (COMMA SEPARATED)</label>
                                    <input type="text" name="contact_persons" class="form-control" value="<?= htmlspecialchars($companyDetails['contact_persons_raw'] ?? ''); ?>" required>
                                    <div class="form-text small">e.g. Ar. Abhishek Malhotra, Ar. Sunil Sharma</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">PHONE NUMBERS (COMMA SEPARATED)</label>
                                    <input type="text" name="contact_numbers" class="form-control" value="<?= htmlspecialchars($companyDetails['contact_numbers_raw'] ?? ''); ?>" required>
                                    <div class="form-text small">e.g. 9001991271, 9001991272, 91-141-2378558</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-muted">PRIMARY INQUIRY EMAIL</label>
                                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($companyDetails['email'] ?? 'giltdesign@gmail.com'); ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-muted">WHATSAPP NUMBER (FOR CHAT)</label>
                                    <input type="text" name="whatsapp_number" class="form-control" value="<?= htmlspecialchars($companyDetails['whatsapp_number'] ?? '+919001991271'); ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-muted">STUDIO WORKING HOURS</label>
                                    <input type="text" name="working_hours" class="form-control" value="<?= htmlspecialchars($companyDetails['working_hours'] ?? 'Mon - Sat: 10:00 AM - 7:00 PM'); ?>" required>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-muted">CORPORATE HEAD OFFICE ADDRESS</label>
                                    <textarea name="corporate_address" class="form-control" rows="2" required><?= htmlspecialchars($companyDetails['corporate_address'] ?? ''); ?></textarea>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-muted">GOOGLE MAPS EMBED URL (IFRAME SRC)</label>
                                    <input type="text" name="map_embed_url" class="form-control font-monospace small" value="<?= htmlspecialchars($companyDetails['map_embed_url'] ?? ''); ?>">
                                    <div class="form-text small">Paste the embed URL extracted from Google Maps "Share > Embed a map".</div>
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-dark px-4 py-2 rounded-3 fw-semibold">
                                    <i class="fa-solid fa-floppy-disk me-2"></i> Save Company & Contact Details
                                </button>
                            </div>
                        </form>
                    </div>

                </div>

            </div>

        </div>
    </div>
</div>

<!-- =========================================================
     MODALS: ADD FOUNDER, ADD VERTICAL, ADD EXPERTISE
     ========================================================= -->

<!-- Modal Add Founder -->
<div class="modal fade" id="modalAddFounder" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" action="about_contact.php" enctype="multipart/form-data">
                                <?= csrfField(); ?>
                <input type="hidden" name="action_create_founder" value="1">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title font-serif fw-bold">Add New Founder / Principal Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">FULL NAME</label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Ar. Sunil Sharma" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">DESIGNATION</label>
                            <input type="text" name="designation" class="form-control" value="Co-Founder & Principal Architect" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">EDUCATION CREDENTIALS</label>
                            <input type="text" name="education" class="form-control" value="B.Arch — MNIT, Jaipur" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">EXPERIENCE BADGE</label>
                            <input type="text" name="experience" class="form-control" value="20+ Years Experience" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-bold text-muted">PORTRAIT PHOTO</label>
                            <input type="file" name="founder_image" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">DISPLAY ORDER</label>
                            <input type="number" name="display_order" class="form-control" value="0">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-muted"><i class="fa-solid fa-magnifying-glass text-success me-1"></i> PORTRAIT IMAGE ALT TAG (GOOGLE SEO)</label>
                            <input type="text" name="image_alt" class="form-control" placeholder="e.g. Ar. Sunil Sharma — Co-Founder & Principal Architect at Gilt Edge">
                            <div class="form-text small">Crucial for Google Image search and accessibility. If left empty, name and designation will be used.</div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-muted">BIOGRAPHY / PROFILE TEXT</label>
                            <textarea name="bio" class="form-control" rows="4" placeholder="Brief background, philosophy, and architectural career highlights..." required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark rounded-3 px-4">Create Founder Profile</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Add Vertical -->
<div class="modal fade" id="modalAddVertical" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" action="about_contact.php">
                                <?= csrfField(); ?>
                <input type="hidden" name="action_create_vertical" value="1">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title font-serif fw-bold">Add Industry Vertical</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">FONT AWESOME ICON CLASS</label>
                        <input type="text" name="icon" class="form-control" placeholder="e.g. fa-hotel, fa-building, fa-school" value="fa-building" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">SECTOR TITLE</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Hospitality, Manufacturing" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">DISPLAY ORDER</label>
                        <input type="number" name="display_order" class="form-control" value="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">DESCRIPTION</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Overview of architectural capabilities in this industry sector..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark rounded-3 px-4">Add Vertical</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Add Expertise -->
<div class="modal fade" id="modalAddExpertise" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" action="about_contact.php">
                                <?= csrfField(); ?>
                <input type="hidden" name="action_create_expertise" value="1">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title font-serif fw-bold">Add Practice Discipline</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">DISCIPLINE TITLE</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Residential Developments, Corporate Offices" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">TAG / FOCUS BADGE</label>
                        <input type="text" name="tag" class="form-control" value="ARCHITECTURE & INTERIORS" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">DISPLAY ORDER</label>
                        <input type="number" name="display_order" class="form-control" value="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">DESCRIPTION</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Details of this design capability..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark rounded-3 px-4">Add Discipline</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
