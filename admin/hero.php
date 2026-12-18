<?php
/**
 * GILT EDGE ARCHITECTS — ADMIN HERO BANNER & VIDEO MANAGEMENT
 * Dynamic management for Home Page Hero Video, Poster Image, Headlines & CTAs.
 */

require_once __DIR__ . '/auth_check.php';

$database = new Database();
$db = $database->getConnection();
$contentRepo = new ContentRepository();
$adminFeedback = null;

// Handle Hero Settings Update (PRG Pattern)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_update_hero'])) {
    if (!verifyCsrfToken()) {
        $_SESSION['hero_feedback'] = ['type' => 'danger', 'msg' => 'Security token expired or invalid request. Please reload and try again.'];
        header("Location: hero.php");
        exit();
    }
    $updated = $contentRepo->updateHeroData($_POST, $_FILES);
    $_SESSION['hero_feedback'] = $updated
        ? ['type' => 'success', 'msg' => 'Hero Banner settings updated successfully! Changes are live on the website.']
        : ['type' => 'danger', 'msg' => 'Failed to update Hero Banner settings. Please check directory write permissions or database connection.'];

    header("Location: hero.php");
    exit();
}

// Read flash feedback
if (isset($_SESSION['hero_feedback'])) {
    $adminFeedback = $_SESSION['hero_feedback'];
    unset($_SESSION['hero_feedback']);
}

// Fetch current hero data
$heroData = $contentRepo->getHeroData();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hero Banner & Video Management — Gilt Edge Architects Admin</title>
    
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
        .settings-card {
            background: #FFFFFF;
            border-radius: 16px;
            border: 1px solid var(--border-subtle);
            padding: 28px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            margin-bottom: 24px;
        }
        .preview-media-wrapper {
            background: #141413;
            border-radius: 12px;
            overflow: hidden;
            position: relative;
            max-height: 260px;
        }
        .preview-media-wrapper video,
        .preview-media-wrapper img {
            width: 100%;
            max-height: 260px;
            object-fit: cover;
        }
        .btn-terracotta {
            background-color: var(--accent-terracotta);
            color: #FFFFFF;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 600;
            transition: opacity 0.2s ease;
        }
        .btn-terracotta:hover {
            opacity: 0.9;
            color: #FFFFFF;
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

            <!-- Feedback Alert -->
            <?php if (!empty($adminFeedback)): ?>
                <div class="alert alert-<?= $adminFeedback['type']; ?> alert-dismissible fade show mb-4 rounded-3" role="alert">
                    <i class="fa-solid fa-info-circle me-2"></i> <?= htmlspecialchars($adminFeedback['msg']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="font-serif fw-bold mb-1">Hero Banner & Video Controls</h2>
                    <p class="text-muted small mb-0">Manage background video, poster image, editorial headlines, and call-to-action details.</p>
                </div>
                <a href="../#hero" target="_blank" class="btn btn-outline-dark btn-sm rounded-pill px-3">
                    <i class="fa-solid fa-eye me-1"></i> Preview Live Hero
                </a>
            </div>

            <form action="hero.php" method="POST" enctype="multipart/form-data">
                <?= csrfField(); ?>
                <input type="hidden" name="action_update_hero" value="1">

                <div class="row">
                    <!-- Left Column: Video & Media Controls -->
                    <div class="col-lg-6">
                        <div class="settings-card">
                            <h5 class="font-serif fw-bold mb-3"><i class="fa-solid fa-video text-danger me-2"></i> Background Video</h5>
                            
                            <!-- Video Live Preview -->
                            <div class="preview-media-wrapper mb-3">
                                <?php $videoSrc = '../' . ltrim($heroData['video_path'], '/'); ?>
                                <video autoplay loop muted playsinline controls class="w-100">
                                    <source src="<?= htmlspecialchars($videoSrc); ?>" type="video/mp4">
                                    Your browser does not support HTML5 video preview.
                                </video>
                            </div>
                            <div class="small text-muted mb-3">Current path: <code><?= htmlspecialchars($heroData['video_path']); ?></code></div>

                            <!-- Upload New Video File -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Upload New MP4 Video File</label>
                                <input type="file" name="video_file" class="form-control" accept="video/mp4,video/webm,video/mov">
                                <div class="form-text">Upload `.mp4` or `.webm` video files. Max recommended size 50MB.</div>
                            </div>

                            <!-- Manual Video Path Input -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Or Custom Video File Path / URL</label>
                                <input type="text" name="video_path_input" class="form-control" value="<?= htmlspecialchars($heroData['video_path']); ?>" placeholder="assets/video/banner.mp4">
                            </div>
                        </div>

                        <div class="settings-card">
                            <h5 class="font-serif fw-bold mb-3"><i class="fa-solid fa-image text-primary me-2"></i> Poster / Fallback Background Image</h5>
                            
                            <!-- Image Live Preview -->
                            <div class="preview-media-wrapper mb-3">
                                <?php $imgSrc = '../' . ltrim($heroData['image_path'], '/'); ?>
                                <img src="<?= htmlspecialchars($imgSrc); ?>" alt="<?= htmlspecialchars($heroData['image_alt'] ?? 'Poster Image Preview'); ?>">
                            </div>
                            <div class="small text-muted mb-3">Current path: <code><?= htmlspecialchars($heroData['image_path']); ?></code></div>

                            <!-- Upload New Poster Image -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Upload New Poster Image</label>
                                <input type="file" name="image_file" class="form-control" accept="image/jpeg,image/png,image/webp">
                                <div class="form-text">Upload `.jpg`, `.png`, or `.webp` poster images.</div>
                            </div>

                            <!-- Manual Image Path Input -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Or Custom Image Path</label>
                                <input type="text" name="image_path_input" class="form-control" value="<?= htmlspecialchars($heroData['image_path']); ?>" placeholder="assets/images/hero/hero_banner.jpg">
                            </div>

                            <!-- Image Alt Tag (SEO) -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold"><i class="fa-solid fa-magnifying-glass text-success me-1"></i> Image Alt Tag (Google SEO)</label>
                                <input type="text" name="image_alt" class="form-control" value="<?= htmlspecialchars($heroData['image_alt'] ?? ''); ?>" placeholder="e.g., Gilt Edge Architects — Bespoke Luxury Villa Architecture">
                                <div class="form-text">Crucial for Google Image search and SEO accessibility. Describe the poster visual accurately.</div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Editorial Text & CTAs -->
                    <div class="col-lg-6">
                        <div class="settings-card">
                            <h5 class="font-serif fw-bold mb-3"><i class="fa-solid fa-font text-warning me-2"></i> Headlines & Content</h5>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Eyebrow Category Badge</label>
                                <input type="text" name="eyebrow" class="form-control" value="<?= htmlspecialchars($heroData['eyebrow']); ?>" required>
                                <div class="form-text">e.g., ARCHITECTURE • INTERIOR • BESPOKE SPACES</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Headline Line 1</label>
                                <input type="text" name="headline_line1" class="form-control" value="<?= htmlspecialchars($heroData['headline_line1']); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Headline Line 2</label>
                                <input type="text" name="headline_line2" class="form-control" value="<?= htmlspecialchars($heroData['headline_line2']); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Headline Accent Word (Highlighted in Terracotta/Gold)</label>
                                <input type="text" name="headline_accent" class="form-control" value="<?= htmlspecialchars($heroData['headline_accent']); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Hero Description Paragraph</label>
                                <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($heroData['description']); ?></textarea>
                            </div>
                        </div>

                        <div class="settings-card">
                            <h5 class="font-serif fw-bold mb-3"><i class="fa-solid fa-link text-success me-2"></i> Call to Action Button</h5>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">CTA Button Text</label>
                                <input type="text" name="cta_text" class="form-control" value="<?= htmlspecialchars($heroData['cta_text']); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">CTA Button Target Link</label>
                                <input type="text" name="cta_link" class="form-control" value="<?= htmlspecialchars($heroData['cta_link']); ?>" required>
                                <div class="form-text">e.g., `#gallery` or `contact.php`</div>
                            </div>
                        </div>

                        <!-- Save Submit Button -->
                        <div class="d-grid gap-2 mb-4">
                            <button type="submit" class="btn btn-terracotta btn-lg shadow-sm">
                                <i class="fa-solid fa-floppy-disk me-2"></i> Save & Publish Hero Banner
                            </button>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
