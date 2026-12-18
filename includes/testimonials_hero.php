<!-- Testimonials Dedicated Page Hero Section -->
<section class="arch-hero-section py-5 pt-lg-7 pb-lg-6" id="testimonials-hero">
    <div class="container">
        <!-- Breadcrumb Navigation -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb arch-breadcrumb text-uppercase">
                <li class="breadcrumb-item"><a href="./">HOME</a></li>
                <li class="breadcrumb-item active" aria-current="page">CLIENT TESTIMONIALS</li>
            </ol>
        </nav>

        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="section-label"><?= htmlspecialchars($testimonialsHero['eyebrow']); ?></div>
                
                <h1 class="arch-hero-title section-title mb-4">
                    <span class="d-block"><?= htmlspecialchars($testimonialsHero['headline_line1']); ?></span>
                    <span class="d-block text-muted"><?= htmlspecialchars($testimonialsHero['headline_line2']); ?></span>
                    <span class="d-block text-accent font-serif-italic"><?= htmlspecialchars($testimonialsHero['headline_accent']); ?></span>
                </h1>

                <p class="section-desc mb-5 lead pe-lg-4">
                    <?= htmlspecialchars($testimonialsHero['description']); ?>
                </p>

                <div class="d-flex flex-wrap align-items-center gap-3">
                    <a href="#testimonials-grid" class="btn-premium btn-accent">
                        <?= htmlspecialchars($testimonialsHero['cta_text']); ?> <i class="fa-solid fa-arrow-down btn-icon-arrow ms-2"></i>
                    </a>
                    <a href="contact" class="btn-premium btn-outline-dark">
                        COMMISSION PROJECT <i class="fa-solid fa-arrow-right btn-icon-arrow ms-2"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="arch-hero-image-container position-relative rounded-lg overflow-hidden shadow-md">
                    <?php 
                    $testimonialsHeroAlt = !empty($testimonialsHero['image_alt']) 
                        ? $testimonialsHero['image_alt'] 
                        : ('Gilt Edge Architects — ' . trim(($testimonialsHero['headline_line1'] ?? 'Client Stories & Endorsements') . ' ' . ($testimonialsHero['headline_line2'] ?? '')));
                    ?>
                    <img src="<?= htmlspecialchars($testimonialsHero['image_path']); ?>" alt="<?= htmlspecialchars($testimonialsHeroAlt); ?>" class="img-fluid w-100 object-fit-cover arch-hero-img" onerror="this.onerror=null; this.src='assets/images/gallery/gallery_2.jpg';">
                    <div class="arch-hero-image-badge position-absolute bottom-0 start-0 p-4 w-100 bg-white-glass d-flex justify-content-between align-items-center border-top border-subtle">
                        <div>
                            <span class="d-block text-accent text-uppercase tracking-wider x-small fw-bold">SPOTLIGHT RECOGNITION</span>
                            <span class="text-heading font-serif h5 mb-0"><?= htmlspecialchars($extendedTestimonials[0]['project_type'] ?? 'Curated Architectural Commissions'); ?></span>
                        </div>
                        <span class="badge bg-terracotta-subtle text-accent font-sans px-3 py-2">5.0 ★ EXCELLENCE</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Studio Metrics & Trust Strip -->
        <div class="arch-stats-strip mt-5 pt-5 border-top border-subtle">
            <div class="row g-4 text-center text-md-start">
                <?php foreach ($testimonialsHero['stats'] as $stat): ?>
                    <div class="col-6 col-md-3">
                        <div class="arch-stat-card p-4 rounded-md bg-white border border-subtle h-100 shadow-sm">
                            <h2 class="stat-value font-serif text-accent mb-1 display-6 fw-bold"><?= htmlspecialchars($stat['value']); ?></h2>
                            <p class="stat-label text-uppercase text-muted small mb-0 tracking-wider"><?= htmlspecialchars($stat['label']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
