<?php
/**
 * GILT EDGE ARCHITECTS — ADMIN TESTIMONIALS MANAGEMENT
 * Complete dynamic management for Client Reviews, Spotlight Feature, and Page Hero.
 */

require_once __DIR__ . '/auth_check.php';

$database = new Database();
$db = $database->getConnection();
$contentRepo = new ContentRepository();
$adminFeedback = null;

// Handle CRUD & Settings Actions (PRG Pattern)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        $_SESSION['testimonials_feedback'] = ['type' => 'danger', 'msg' => 'Security token expired or invalid request. Please reload and try again.'];
        header("Location: testimonials.php");
        exit();
    }
    if (isset($_POST['action_create_testimonial'])) {
        $created = $contentRepo->createTestimonial($_POST, $_FILES);
        $_SESSION['testimonials_feedback'] = $created
            ? ['type' => 'success', 'msg' => 'New client testimonial added successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to create testimonial. Please check fields or database connection.'];
    } elseif (isset($_POST['action_update_testimonial'])) {
        $updated = $contentRepo->updateTestimonial($_POST['testimonial_id'], $_POST, $_FILES);
        $_SESSION['testimonials_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Client testimonial updated successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to update testimonial.'];
    } elseif (isset($_POST['action_delete_testimonial'])) {
        $deleted = $contentRepo->deleteTestimonial($_POST['testimonial_id']);
        $_SESSION['testimonials_feedback'] = $deleted
            ? ['type' => 'success', 'msg' => 'Client testimonial permanently deleted.']
            : ['type' => 'danger', 'msg' => 'Failed to delete testimonial.'];
    } elseif (isset($_POST['action_toggle_status'])) {
        $updated = $contentRepo->toggleTestimonialStatus($_POST['testimonial_id'], $_POST['status']);
        $_SESSION['testimonials_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Testimonial visibility status updated.']
            : ['type' => 'danger', 'msg' => 'Failed to update status.'];
    } elseif (isset($_POST['action_set_spotlight'])) {
        $updated = $contentRepo->setTestimonialSpotlight($_POST['testimonial_id']);
        $_SESSION['testimonials_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Featured spotlight case study updated!']
            : ['type' => 'danger', 'msg' => 'Failed to set spotlight review.'];
    } elseif (isset($_POST['action_toggle_verified'])) {
        $updated = $contentRepo->toggleTestimonialVerified($_POST['testimonial_id'], $_POST['status']);
        $_SESSION['testimonials_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Verified client badge updated.']
            : ['type' => 'danger', 'msg' => 'Failed to update verified badge.'];
    } elseif (isset($_POST['action_update_hero'])) {
        $updated = $contentRepo->updateTestimonialsHero($_POST, $_FILES);
        $_SESSION['testimonials_feedback'] = $updated
            ? ['type' => 'success', 'msg' => 'Testimonials page hero banner and trust stats updated successfully!']
            : ['type' => 'danger', 'msg' => 'Failed to update hero settings.'];
    }

    header("Location: testimonials.php");
    exit();
}

// Consume flash message
if (isset($_SESSION['testimonials_feedback'])) {
    $adminFeedback = $_SESSION['testimonials_feedback'];
    unset($_SESSION['testimonials_feedback']);
}

// Fetch all testimonials (active + inactive) and hero settings
$allTestimonials = $contentRepo->getExtendedTestimonials(false);
$heroData        = $contentRepo->getTestimonialsPageHero();

// Compute KPIs
$totalTestimonials = count($allTestimonials);
$activeTestimonials = count(array_filter($allTestimonials, fn($t) => !empty($t['is_active'])));
$fiveStarCount = count(array_filter($allTestimonials, fn($t) => ($t['rating'] ?? 5) == 5));
$spotlightTestimonial = null;
foreach ($allTestimonials as $t) {
    if (!empty($t['is_spotlight'])) {
        $spotlightTestimonial = $t;
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testimonials Management — GILT EDGE ARCHITECTS Admin</title>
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
        .font-serif {
            font-family: 'Cormorant Garamond', Georgia, serif;
        }
        .stat-card {
            background: #FFFFFF;
            border-radius: 16px;
            border: 1px solid var(--border-subtle);
            padding: 22px 24px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-3px);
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
            box-shadow: 0 4px 24px rgba(0,0,0,0.02);
        }
        .testimonial-row-card {
            background: #FFFFFF;
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            padding: 20px;
            transition: all 0.25s ease;
        }
        .testimonial-row-card:hover {
            border-color: rgba(194, 109, 71, 0.35);
            box-shadow: 0 6px 20px rgba(0,0,0,0.04);
        }
        .testimonial-row-card.spotlight-active {
            border-left: 5px solid var(--accent-terracotta);
            background: #FFFDF9;
        }
        .author-thumb {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #F4F1EA;
            color: var(--accent-terracotta);
            font-weight: 700;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border-subtle);
        }
        .btn-terracotta {
            background-color: var(--accent-terracotta);
            color: #FFFFFF;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: opacity 0.2s ease;
        }
        .btn-terracotta:hover {
            opacity: 0.9;
            color: #FFFFFF;
        }
        .nav-tabs .nav-link {
            font-weight: 600;
            color: #686663;
            border: none;
            padding: 12px 24px;
            border-bottom: 3px solid transparent;
            font-size: 0.95rem;
        }
        .nav-tabs .nav-link.active {
            color: var(--accent-terracotta);
            border-bottom: 3px solid var(--accent-terracotta);
            background: transparent;
        }
        .category-filter-chip {
            padding: 6px 16px;
            border-radius: 30px;
            border: 1px solid var(--border-subtle);
            background: #FFFFFF;
            font-size: 0.8rem;
            font-weight: 600;
            color: #555;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .category-filter-chip.active, .category-filter-chip:hover {
            background: var(--bg-dark);
            color: #FFFFFF;
            border-color: var(--bg-dark);
        }
        .star-gold {
            color: #E5A83B;
        }
        .preview-img-box {
            width: 70px;
            height: 50px;
            border-radius: 8px;
            object-fit: cover;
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

            <!-- Feedback Alert -->
            <?php if (!empty($adminFeedback)): ?>
                <div class="alert alert-<?= $adminFeedback['type']; ?> alert-dismissible fade show mb-4 rounded-3" role="alert">
                    <i class="fa-solid fa-circle-info me-2"></i> <?= htmlspecialchars($adminFeedback['msg']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Page Header -->
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                <div>
                    <span class="badge bg-warning text-dark px-3 py-1.5 rounded-pill fw-semibold mb-2">DYNAMIC CONTENT CONTROL</span>
                    <h1 class="h2 font-serif fw-bold mb-1">Client Testimonials & Stories</h1>
                    <p class="text-muted mb-0">Control client reviews, verified endorsements, spotlight showcase, and page hero.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-terracotta" data-bs-toggle="modal" data-bs-target="#addTestimonialModal">
                        <i class="fa-solid fa-plus me-1"></i> Add New Testimonial
                    </button>
                    <a href="../testimonials" target="_blank" class="btn btn-outline-dark px-3">
                        <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Live Page
                    </a>
                </div>
            </div>

            <!-- Summary KPI Cards -->
            <div class="row g-4 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $totalTestimonials; ?></div>
                        <div class="stat-label">Total Testimonials</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number text-success"><?= $activeTestimonials; ?></div>
                        <div class="stat-label">Active on Site</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number text-warning"><?= $fiveStarCount; ?></div>
                        <div class="stat-label">5-Star Reviews</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-number text-dark" style="font-size: 1.4rem; line-height: 1.2; padding-top: 6px;">
                            <?= htmlspecialchars($spotlightTestimonial['author'] ?? 'None'); ?>
                        </div>
                        <div class="stat-label text-truncate">Spotlight Case Study</div>
                    </div>
                </div>
            </div>

            <!-- Tabbed Navigation -->
            <ul class="nav nav-tabs mb-4" id="testimonialTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="list-tab" data-bs-toggle="tab" data-bs-target="#tab-list" type="button" role="tab">
                        <i class="fa-solid fa-list-check me-2"></i> All Reviews (<?= $totalTestimonials; ?>)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="hero-tab" data-bs-toggle="tab" data-bs-target="#tab-hero" type="button" role="tab">
                        <i class="fa-solid fa-sliders me-2"></i> Page Hero & Trust Stats
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="testimonialTabsContent">
                
                <!-- TAB 1: ALL TESTIMONIALS LIST -->
                <div class="tab-pane fade show active" id="tab-list" role="tabpanel">
                    <div class="management-card">
                        
                        <!-- Search and Filter Bar -->
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                            <div class="d-flex flex-wrap gap-2" id="categoryFilterContainer">
                                <button type="button" class="category-filter-chip active" data-filter="all">All (<?= $totalTestimonials; ?>)</button>
                                <button type="button" class="category-filter-chip" data-filter="architecture">Architecture</button>
                                <button type="button" class="category-filter-chip" data-filter="interior">Luxury Interiors</button>
                                <button type="button" class="category-filter-chip" data-filter="commercial">Commercial</button>
                                <button type="button" class="category-filter-chip" data-filter="joinery">Joinery</button>
                                <button type="button" class="category-filter-chip" data-filter="inactive">Inactive</button>
                            </div>
                            <div style="min-width: 260px;">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                                    <input type="text" id="testimonialSearchInput" class="form-control" placeholder="Search author, project, quote...">
                                </div>
                            </div>
                        </div>

                        <!-- Testimonials List Container -->
                        <div class="d-flex flex-column gap-3" id="testimonialsListWrapper">
                            <?php if (empty($allTestimonials)): ?>
                                <div class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-comments display-4 opacity-50 mb-3"></i>
                                    <p class="mb-0">No testimonials found. Click "Add New Testimonial" to create one.</p>
                                </div>
                            <?php else: ?>
                                <?php foreach ($allTestimonials as $t): ?>
                                    <div class="testimonial-row-card <?= !empty($t['is_spotlight']) ? 'spotlight-active' : ''; ?>"
                                         data-category="<?= htmlspecialchars($t['category'] ?? 'architecture'); ?>"
                                         data-status="<?= !empty($t['is_active']) ? 'active' : 'inactive'; ?>"
                                         data-search="<?= strtolower(htmlspecialchars($t['author'] . ' ' . $t['title'] . ' ' . $t['project_type'] . ' ' . $t['location'] . ' ' . $t['quote'])); ?>">
                                        
                                        <div class="row align-items-center g-3">
                                            
                                            <!-- Col 1: Avatar / Thumb / Spotlight -->
                                            <div class="col-auto">
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="author-thumb">
                                                        <?= strtoupper(substr($t['author'], 0, 1)); ?>
                                                    </div>
                                                    <?php if (!empty($t['project_image'])): ?>
                                                        <img src="../<?= htmlspecialchars($t['project_image']); ?>" alt="Project Thumbnail" class="preview-img-box d-none d-sm-block" onerror="this.src='../assets/images/gallery/gallery_2.jpg';">
                                                    <?php endif; ?>
                                                </div>
                                            </div>

                                            <!-- Col 2: Author, Project & Details -->
                                            <div class="col">
                                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                                    <h5 class="h6 fw-bold mb-0 text-dark"><?= htmlspecialchars($t['author']); ?></h5>
                                                    <span class="text-muted small">• <?= htmlspecialchars($t['title']); ?></span>
                                                    
                                                    <!-- Category Badge -->
                                                    <span class="badge bg-light text-dark border px-2 py-1 small">
                                                        <?= htmlspecialchars($t['category_label'] ?? ucfirst($t['category'] ?? 'Architecture')); ?>
                                                    </span>

                                                    <!-- Star Rating -->
                                                    <span class="star-gold small">
                                                        <?php for ($i = 0; $i < ($t['rating'] ?? 5); $i++): ?>
                                                            <i class="fa-solid fa-star"></i>
                                                        <?php endfor; ?>
                                                    </span>

                                                    <!-- Badges -->
                                                    <?php if (!empty($t['is_spotlight'])): ?>
                                                        <span class="badge bg-warning text-dark px-2 py-1"><i class="fa-solid fa-crown me-1"></i> Featured Spotlight</span>
                                                    <?php endif; ?>

                                                    <?php if (!empty($t['is_verified'])): ?>
                                                        <span class="badge bg-success-subtle text-success px-2 py-1"><i class="fa-solid fa-check me-1"></i> Verified</span>
                                                    <?php endif; ?>

                                                    <?php if (empty($t['is_active'])): ?>
                                                        <span class="badge bg-secondary px-2 py-1">Inactive</span>
                                                    <?php endif; ?>
                                                </div>

                                                <div class="text-muted small mb-2">
                                                    <strong class="text-dark"><?= htmlspecialchars($t['project_type']); ?></strong>
                                                    <span class="mx-1">|</span>
                                                    <i class="fa-solid fa-location-dot text-danger me-1"></i> <?= htmlspecialchars($t['location'] ?? 'Jaipur, India'); ?>
                                                    <span class="mx-1">|</span>
                                                    <span>Year: <?= htmlspecialchars($t['year'] ?? '2025'); ?></span>
                                                    <span class="mx-1">|</span>
                                                    <span>Order: <?= intval($t['display_order'] ?? 0); ?></span>
                                                </div>

                                                <p class="mb-0 text-secondary font-serif fst-italic small line-clamp-2">
                                                    "<?= htmlspecialchars($t['quote']); ?>"
                                                </p>
                                            </div>

                                            <!-- Col 3: Quick Action Buttons -->
                                            <div class="col-auto text-end">
                                                <div class="btn-group btn-group-sm">
                                                    
                                                    <!-- Set as Spotlight -->
                                                    <?php if (empty($t['is_spotlight'])): ?>
                                                        <form method="POST" class="d-inline" title="Set as Featured Spotlight on Testimonials Page">
                                                            <?= csrfField(); ?>
                                                            <input type="hidden" name="action_set_spotlight" value="1">
                                                            <input type="hidden" name="testimonial_id" value="<?= $t['id']; ?>">
                                                            <button type="submit" class="btn btn-outline-warning text-dark" onclick="return confirm('Set <?= htmlspecialchars(addslashes($t['author'])); ?> as the primary spotlight testimonial?');">
                                                                <i class="fa-solid fa-crown"></i>
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>

                                                    <!-- Toggle Active -->
                                                    <form method="POST" class="d-inline">
                                                        <?= csrfField(); ?>
                                                        <input type="hidden" name="action_toggle_status" value="1">
                                                        <input type="hidden" name="testimonial_id" value="<?= $t['id']; ?>">
                                                        <input type="hidden" name="status" value="<?= empty($t['is_active']) ? 1 : 0; ?>">
                                                        <button type="submit" class="btn btn-outline-secondary" title="<?= empty($t['is_active']) ? 'Activate on Site' : 'Deactivate from Site'; ?>">
                                                            <i class="fa-solid <?= empty($t['is_active']) ? 'fa-eye text-success' : 'fa-eye-slash text-muted'; ?>"></i>
                                                        </button>
                                                    </form>

                                                    <!-- Edit Button -->
                                                    <button type="button" class="btn btn-outline-dark edit-testimonial-btn"
                                                            data-id="<?= $t['id']; ?>"
                                                            data-author="<?= htmlspecialchars($t['author']); ?>"
                                                            data-title="<?= htmlspecialchars($t['title']); ?>"
                                                            data-project_type="<?= htmlspecialchars($t['project_type']); ?>"
                                                            data-category="<?= htmlspecialchars($t['category'] ?? 'architecture'); ?>"
                                                            data-category_label="<?= htmlspecialchars($t['category_label'] ?? ''); ?>"
                                                            data-location="<?= htmlspecialchars($t['location'] ?? ''); ?>"
                                                            data-year="<?= htmlspecialchars($t['year'] ?? ''); ?>"
                                                            data-rating="<?= intval($t['rating'] ?? 5); ?>"
                                                            data-display_order="<?= intval($t['display_order'] ?? 0); ?>"
                                                            data-is_verified="<?= !empty($t['is_verified']) ? 1 : 0; ?>"
                                                            data-is_spotlight="<?= !empty($t['is_spotlight']) ? 1 : 0; ?>"
                                                            data-is_active="<?= !empty($t['is_active']) ? 1 : 0; ?>"
                                                            data-project_image="<?= htmlspecialchars($t['project_image'] ?? ''); ?>"
                                                            data-image_alt="<?= htmlspecialchars($t['image_alt'] ?? ''); ?>"
                                                            data-quote="<?= htmlspecialchars($t['quote']); ?>"
                                                            title="Edit Testimonial">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </button>

                                                    <!-- Delete Button -->
                                                    <form method="POST" class="d-inline">
                                                        <?= csrfField(); ?>
                                                        <input type="hidden" name="action_delete_testimonial" value="1">
                                                        <input type="hidden" name="testimonial_id" value="<?= $t['id']; ?>">
                                                        <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Permanently delete this testimonial by <?= htmlspecialchars(addslashes($t['author'])); ?>?');" title="Delete Testimonial">
                                                            <i class="fa-solid fa-trash"></i>
                                                        </button>
                                                    </form>

                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>

                <!-- TAB 2: PAGE HERO & TRUST METRICS CONFIGURATION -->
                <div class="tab-pane fade" id="tab-hero" role="tabpanel">
                    <div class="management-card">
                        <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
                            <div>
                                <h4 class="h5 font-serif fw-bold mb-1">Testimonials Page Hero & Header Configuration</h4>
                                <p class="text-muted small mb-0">Control the top banner title, description, background image, and 4 trust stat metrics displayed on <code>/testimonials</code>.</p>
                            </div>
                        </div>

                        <form method="POST" enctype="multipart/form-data">
                            <?= csrfField(); ?>
                            <input type="hidden" name="action_update_hero" value="1">

                            <div class="row g-4 mb-4">
                                <div class="col-12">
                                    <label class="form-label fw-semibold small text-uppercase tracking-wider">Hero Eyebrow Label</label>
                                    <input type="text" name="eyebrow" class="form-control" value="<?= htmlspecialchars($heroData['eyebrow'] ?? ''); ?>" required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-uppercase tracking-wider">Headline Line 1</label>
                                    <input type="text" name="headline_line1" class="form-control" value="<?= htmlspecialchars($heroData['headline_line1'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-uppercase tracking-wider">Headline Line 2</label>
                                    <input type="text" name="headline_line2" class="form-control" value="<?= htmlspecialchars($heroData['headline_line2'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small text-uppercase tracking-wider">Headline Accent (Terracotta/Italic)</label>
                                    <input type="text" name="headline_accent" class="form-control" value="<?= htmlspecialchars($heroData['headline_accent'] ?? ''); ?>" required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold small text-uppercase tracking-wider">Introductory Description</label>
                                    <textarea name="description" rows="3" class="form-control" required><?= htmlspecialchars($heroData['description'] ?? ''); ?></textarea>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small text-uppercase tracking-wider">CTA Button Text</label>
                                    <input type="text" name="cta_text" class="form-control" value="<?= htmlspecialchars($heroData['cta_text'] ?? 'EXPLORE CLIENT STORIES'); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small text-uppercase tracking-wider">CTA Button Target Link</label>
                                    <input type="text" name="cta_link" class="form-control" value="<?= htmlspecialchars($heroData['cta_link'] ?? '#testimonials-grid'); ?>">
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold small text-uppercase tracking-wider">Hero Feature Image</label>
                                    <div class="row align-items-center g-3">
                                        <div class="col-auto">
                                            <img src="../<?= htmlspecialchars($heroData['image_path'] ?? 'assets/images/gallery/gallery_2.jpg'); ?>" alt="<?= htmlspecialchars($heroData['image_alt'] ?? 'Hero Preview'); ?>" class="rounded border" style="width: 140px; height: 90px; object-fit: cover;">
                                        </div>
                                        <div class="col">
                                            <input type="file" name="hero_image" class="form-control mb-1" accept="image/*">
                                            <small class="text-muted d-block">Or keep current image: <code><?= htmlspecialchars($heroData['image_path'] ?? ''); ?></code></small>
                                            <input type="hidden" name="image_path" value="<?= htmlspecialchars($heroData['image_path'] ?? 'assets/images/gallery/gallery_2.jpg'); ?>">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold small text-uppercase tracking-wider"><i class="fa-solid fa-magnifying-glass text-success me-1"></i> Hero Image Alt Tag (Google SEO)</label>
                                    <input type="text" name="image_alt" class="form-control" value="<?= htmlspecialchars($heroData['image_alt'] ?? ''); ?>" placeholder="e.g. Client Stories & Reviews — Gilt Edge Architects">
                                    <div class="form-text small">Crucial for Google Image search ranking and accessibility.</div>
                                </div>
                            </div>

                            <!-- 4 Key Trust Metrics -->
                            <div class="p-4 bg-light rounded-3 border mb-4">
                                <h5 class="h6 font-serif fw-bold text-dark mb-3">
                                    <i class="fa-solid fa-chart-simple text-danger me-2"></i> 4 Trust & Credibility Metrics Strip
                                </h5>
                                <div class="row g-3">
                                    <?php 
                                    $stats = $heroData['stats'] ?? [
                                        ['value' => '100%', 'label' => 'Client Satisfaction'],
                                        ['value' => '250+', 'label' => 'Estates Delivered'],
                                        ['value' => '4.9/5', 'label' => 'Average Rating'],
                                        ['value' => '36 Yrs', 'label' => 'Combined Practice']
                                    ];
                                    ?>
                                    <?php for ($i = 1; $i <= 4; $i++): 
                                        $s = $stats[$i - 1] ?? ['value' => '', 'label' => ''];
                                    ?>
                                        <div class="col-md-3 col-6">
                                            <div class="p-3 bg-white rounded border">
                                                <span class="badge bg-secondary mb-2">Metric 0<?= $i; ?></span>
                                                <div class="mb-2">
                                                    <label class="form-label x-small text-muted mb-1">Value (e.g. 100%)</label>
                                                    <input type="text" name="stat_<?= $i; ?>_value" class="form-control form-control-sm fw-bold" value="<?= htmlspecialchars($s['value']); ?>">
                                                </div>
                                                <div>
                                                    <label class="form-label x-small text-muted mb-1">Label</label>
                                                    <input type="text" name="stat_<?= $i; ?>_label" class="form-control form-control-sm" value="<?= htmlspecialchars($s['label']); ?>">
                                                </div>
                                            </div>
                                        </div>
                                    <?php endfor; ?>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-terracotta px-4 py-2">
                                <i class="fa-solid fa-floppy-disk me-1"></i> Save Hero & Trust Settings
                            </button>
                        </form>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

<!-- ==============================================================================
     MODAL: ADD NEW TESTIMONIAL
     ============================================================================== -->
<div class="modal fade" id="addTestimonialModal" tabindex="-1" aria-labelledby="addTestimonialModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom p-4">
                <h5 class="modal-title font-serif fw-bold" id="addTestimonialModalLabel">
                    <i class="fa-solid fa-plus-circle text-danger me-2"></i> Add New Client Endorsement
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <?= csrfField(); ?>
                <input type="hidden" name="action_create_testimonial" value="1">
                
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Author / Client Name *</label>
                            <input type="text" name="author" class="form-control" placeholder="e.g. Marcus Vance" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Title / Company Designation *</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. Founder, Vance Global Holdings" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Project Scope / Estate Name *</label>
                            <input type="text" name="project_type" class="form-control" placeholder="e.g. Private Cliffside Estate" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Practice Category *</label>
                            <select name="category" class="form-select" id="addCategorySelect" required>
                                <option value="architecture">Residential Architecture</option>
                                <option value="interior">Luxury Interiors</option>
                                <option value="commercial">Hospitality & Commercial</option>
                                <option value="joinery">Bespoke Joinery</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Project Location</label>
                            <input type="text" name="location" class="form-control" placeholder="e.g. Malibu, California">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Completion Year</label>
                            <input type="text" name="year" class="form-control" placeholder="e.g. 2025" value="<?= date('Y'); ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Star Rating (1 - 5)</label>
                            <select name="rating" class="form-select">
                                <option value="5" selected>★★★★★ (5 Stars)</option>
                                <option value="4">★★★★☆ (4 Stars)</option>
                                <option value="3">★★★☆☆ (3 Stars)</option>
                                <option value="2">★★☆☆☆ (2 Stars)</option>
                                <option value="1">★☆☆☆☆ (1 Star)</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold small">Client Quote / Testimonial Text *</label>
                            <textarea name="quote" rows="4" class="form-control" placeholder="Write client's endorsement text..." required></textarea>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label fw-semibold small">Upload Project Image / Thumbnail</label>
                            <input type="file" name="project_image" class="form-control" accept="image/*">
                            <small class="text-muted">Optional. Used in the Spotlight Case Study showcase.</small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Display Order</label>
                            <input type="number" name="display_order" class="form-control" value="0">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold small"><i class="fa-solid fa-magnifying-glass text-success me-1"></i> Spotlight Image Alt Tag (Google SEO)</label>
                            <input type="text" name="image_alt" class="form-control" placeholder="e.g. Modern Villa Architecture Client Spotlight — Gilt Edge Architects">
                            <div class="form-text small">Required if this client review is featured as Spotlight. If empty, auto-generates from project type & client name.</div>
                        </div>

                        <div class="col-12 pt-2 border-top">
                            <div class="d-flex flex-wrap gap-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_verified" value="1" id="addVerifiedCheck" checked>
                                    <label class="form-check-label fw-semibold small" for="addVerifiedCheck">Verified Client Badge</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_spotlight" value="1" id="addSpotlightCheck">
                                    <label class="form-check-label fw-semibold small text-danger" for="addSpotlightCheck">Set as Featured Spotlight Case Study</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="addActiveCheck" checked>
                                    <label class="form-check-label fw-semibold small" for="addActiveCheck">Active on Site</label>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-terracotta">Publish Testimonial</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ==============================================================================
     MODAL: EDIT TESTIMONIAL
     ============================================================================== -->
<div class="modal fade" id="editTestimonialModal" tabindex="-1" aria-labelledby="editTestimonialModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom p-4">
                <h5 class="modal-title font-serif fw-bold" id="editTestimonialModalLabel">
                    <i class="fa-solid fa-pen-to-square text-danger me-2"></i> Edit Client Endorsement
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <?= csrfField(); ?>
                <input type="hidden" name="action_update_testimonial" value="1">
                <input type="hidden" name="testimonial_id" id="editTestimonialId">
                <input type="hidden" name="project_image" id="editExistingImage">
                
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Author / Client Name *</label>
                            <input type="text" name="author" id="editAuthor" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Title / Company Designation *</label>
                            <input type="text" name="title" id="editTitle" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Project Scope / Estate Name *</label>
                            <input type="text" name="project_type" id="editProjectType" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Practice Category *</label>
                            <select name="category" id="editCategory" class="form-select" required>
                                <option value="architecture">Residential Architecture</option>
                                <option value="interior">Luxury Interiors</option>
                                <option value="commercial">Hospitality & Commercial</option>
                                <option value="joinery">Bespoke Joinery</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Project Location</label>
                            <input type="text" name="location" id="editLocation" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Completion Year</label>
                            <input type="text" name="year" id="editYear" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Star Rating (1 - 5)</label>
                            <select name="rating" id="editRating" class="form-select">
                                <option value="5">★★★★★ (5 Stars)</option>
                                <option value="4">★★★★☆ (4 Stars)</option>
                                <option value="3">★★★☆☆ (3 Stars)</option>
                                <option value="2">★★☆☆☆ (2 Stars)</option>
                                <option value="1">★☆☆☆☆ (1 Star)</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold small">Client Quote / Testimonial Text *</label>
                            <textarea name="quote" id="editQuote" rows="4" class="form-control" required></textarea>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label fw-semibold small">Replace Project Image / Thumbnail</label>
                            <input type="file" name="project_image" class="form-control" accept="image/*">
                            <small class="text-muted d-block" id="editImageNotice"></small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Display Order</label>
                            <input type="number" name="display_order" id="editDisplayOrder" class="form-control">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold small"><i class="fa-solid fa-magnifying-glass text-success me-1"></i> Spotlight Image Alt Tag (Google SEO)</label>
                            <input type="text" name="image_alt" id="editImageAlt" class="form-control" placeholder="e.g. Modern Villa Architecture Client Spotlight — Gilt Edge Architects">
                            <div class="form-text small">Required if this client review is featured as Spotlight. If empty, auto-generates from project type & client name.</div>
                        </div>

                        <div class="col-12 pt-2 border-top">
                            <div class="d-flex flex-wrap gap-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_verified" value="1" id="editVerifiedCheck">
                                    <label class="form-check-label fw-semibold small" for="editVerifiedCheck">Verified Client Badge</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_spotlight" value="1" id="editSpotlightCheck">
                                    <label class="form-check-label fw-semibold small text-danger" for="editSpotlightCheck">Set as Featured Spotlight Case Study</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="editActiveCheck">
                                    <label class="form-check-label fw-semibold small" for="editActiveCheck">Active on Site</label>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-terracotta">Update Testimonial</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Edit Modal pre-population
    const editBtns = document.querySelectorAll('.edit-testimonial-btn');
    const editModal = new bootstrap.Modal(document.getElementById('editTestimonialModal'));

    editBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('editTestimonialId').value = this.dataset.id;
            document.getElementById('editAuthor').value = this.dataset.author;
            document.getElementById('editTitle').value = this.dataset.title;
            document.getElementById('editProjectType').value = this.dataset.project_type;
            document.getElementById('editCategory').value = this.dataset.category;
            document.getElementById('editLocation').value = this.dataset.location;
            document.getElementById('editYear').value = this.dataset.year;
            document.getElementById('editRating').value = this.dataset.rating;
            document.getElementById('editDisplayOrder').value = this.dataset.display_order;
            document.getElementById('editQuote').value = this.dataset.quote;
            document.getElementById('editExistingImage').value = this.dataset.project_image;
            document.getElementById('editImageAlt').value = this.dataset.image_alt || '';
            document.getElementById('editImageNotice').textContent = 'Current Image: ' + (this.dataset.project_image || 'Default');

            document.getElementById('editVerifiedCheck').checked = (this.dataset.is_verified === '1');
            document.getElementById('editSpotlightCheck').checked = (this.dataset.is_spotlight === '1');
            document.getElementById('editActiveCheck').checked = (this.dataset.is_active === '1');

            editModal.show();
        });
    });

    // Client-side search and category filtering
    const filterChips = document.querySelectorAll('.category-filter-chip');
    const searchInput = document.getElementById('testimonialSearchInput');
    const cards = document.querySelectorAll('.testimonial-row-card');

    function applyFilters() {
        const activeChip = document.querySelector('.category-filter-chip.active');
        const filterVal = activeChip ? activeChip.dataset.filter : 'all';
        const query = searchInput ? searchInput.value.toLowerCase().trim() : '';

        cards.forEach(card => {
            const cat = card.dataset.category || '';
            const status = card.dataset.status || '';
            const searchData = card.dataset.search || '';

            let matchesCategory = false;
            if (filterVal === 'all') matchesCategory = true;
            else if (filterVal === 'inactive') matchesCategory = (status === 'inactive');
            else matchesCategory = (cat === filterVal);

            let matchesSearch = (!query || searchData.includes(query));

            if (matchesCategory && matchesSearch) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }

    filterChips.forEach(chip => {
        chip.addEventListener('click', function() {
            filterChips.forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            applyFilters();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }
});
</script>

</body>
</html>
