<?php 
$heroVideo = $heroData['video_path'] ?? 'assets/video/banner.mp4'; 
$heroAlt = !empty($heroData['image_alt']) 
    ? $heroData['image_alt'] 
    : ('Gilt Edge Architects — ' . trim(($heroData['headline_line1'] ?? 'Architectural Villa Facade') . ' ' . ($heroData['headline_line2'] ?? '')));
?>
<!-- Hero / Banner Section -->
<section class="hero-section" id="hero">
    <!-- Background Video Container -->
    <div class="hero-bg-wrapper">
        <video id="heroBgVideo" autoplay loop muted playsinline webkit-playsinline disablePictureInPicture disableremoteplayback preload="auto" poster="<?= htmlspecialchars($heroData['image_path']); ?>" class="hero-bg-video">
            <source src="<?= htmlspecialchars($heroVideo); ?>" type="video/mp4">
            <img src="<?= htmlspecialchars($heroData['image_path']); ?>" alt="<?= htmlspecialchars($heroAlt); ?>" class="hero-bg-image" fetchpriority="high" decoding="async">
        </video>
    </div>
    <script>
    (function() {
        var v = document.getElementById('heroBgVideo');
        if (v) {
            v.muted = true;
            v.defaultMuted = true;
            v.playsInline = true;
            var p = v.play();
            if (p && p.catch) { p.catch(function(){}); }
        }
    })();
    </script>
    
    <!-- Dark Gradient Overlay -->
    <div class="hero-overlay"></div>

    <!-- Hero Content Container -->
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-9 col-xl-8">
                <!-- Eyebrow Category -->
                <div class="hero-eyebrow reveal-on-scroll">
                    <?= htmlspecialchars($heroData['eyebrow']); ?>
                </div>

                <!-- Editorial Headline -->
                <h1 class="hero-headline reveal-on-scroll">
                    <?= htmlspecialchars($heroData['headline_line1']); ?><br>
                    <?= htmlspecialchars($heroData['headline_line2']); ?> <span class="text-accent"><?= htmlspecialchars($heroData['headline_accent']); ?></span>
                </h1>

                <!-- Supporting Paragraph -->
                <p class="hero-description reveal-on-scroll">
                    <?= htmlspecialchars($heroData['description']); ?>
                </p>

                <!-- Action Button & Stats -->
                <div class="d-flex flex-wrap align-items-center gap-4 reveal-on-scroll">
                    <a href="<?= htmlspecialchars($heroData['cta_link']); ?>" class="btn-premium btn-accent">
                        <?= htmlspecialchars($heroData['cta_text']); ?> <i class="fa-solid fa-arrow-right btn-icon-arrow"></i>
                    </a>
                    
                    <div class="hero-badge-item">
                        <div class="hero-badge-number">18+</div>
                        <div class="hero-badge-label">Years of<br>Architectural Excellence</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ambient Bottom Bar: Studio Coordinates & Video Play/Pause -->
    <div class="hero-ambient-bar d-none d-sm-block">
        <div class="container">
            <div class="hero-coordinates-tag">
                <span class="coord-dot"></span>
                <span>26.9124° N, 75.7873° E • JAIPUR STUDIO HQ</span>
            </div>
            <button type="button" class="hero-video-toggle-btn" id="heroVideoToggleBtn" aria-label="Toggle Hero Video Playback">
                <i class="fa-solid fa-pause" id="heroVideoToggleIcon"></i>
                <span id="heroVideoToggleText">PAUSE VIDEO</span>
            </button>
        </div>
    </div>
</section>
