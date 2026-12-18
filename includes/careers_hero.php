<?php
/**
 * GILT EDGE ARCHITECTS — CAREERS & JOB POSTINGS HERO SECTION
 */
?>
<!-- Careers Hero Section -->
<section class="arch-hero-section py-5 pt-lg-7 pb-lg-6" id="careers-hero">
    <div class="container">
        <!-- Breadcrumb Navigation -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb arch-breadcrumb text-uppercase">
                <li class="breadcrumb-item"><a href="./">HOME</a></li>
                <li class="breadcrumb-item active" aria-current="page">CAREERS & JOB POSTINGS</li>
            </ol>
        </nav>

        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="section-label"><?= htmlspecialchars($careersHero['eyebrow'] ?? 'CAREERS • JOIN OUR PRACTICE'); ?></div>
                
                <h1 class="arch-hero-title section-title mb-4">
                    <span class="d-block"><?= htmlspecialchars($careersHero['headline_line1'] ?? 'SHAPE THE FUTURE'); ?></span>
                    <span class="d-block text-muted"><?= htmlspecialchars($careersHero['headline_line2'] ?? 'OF BESPOKE'); ?></span>
                    <span class="d-block text-accent font-serif-italic"><?= htmlspecialchars($careersHero['headline_accent'] ?? 'ARCHITECTURE.'); ?></span>
                </h1>

                <p class="section-desc mb-5 lead pe-lg-4">
                    <?= htmlspecialchars($careersHero['description'] ?? 'We are continually seeking exceptional architects, interior designers, CGI artists, and project managers passionate about architectural craftsmanship.'); ?>
                </p>

                <div class="d-flex flex-wrap align-items-center gap-3">
                    <a href="#openings" class="btn-premium btn-accent">
                        <?= htmlspecialchars($careersHero['cta_text'] ?? 'EXPLORE OPENINGS'); ?> <i class="fa-solid fa-arrow-down btn-icon-arrow ms-2"></i>
                    </a>
                    <a href="job-enquiry" class="btn-premium btn-outline-dark">
                        SUBMIT JOB ENQUIRY <i class="fa-solid fa-paper-plane btn-icon-arrow ms-2"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="arch-hero-image-container position-relative rounded-lg overflow-hidden shadow-md">
                    <?php 
                    $careersHeroAlt = !empty($careersHero['image_alt']) 
                        ? $careersHero['image_alt'] 
                        : ('Gilt Edge Architects — ' . trim(($careersHero['headline_line1'] ?? 'Architectural Design Careers') . ' ' . ($careersHero['headline_line2'] ?? '')));
                    ?>
                    <img src="<?= htmlspecialchars(!empty($careersHero['image_path']) ? $careersHero['image_path'] : 'assets/images/architecture/architecture_service.jpg'); ?>" alt="<?= htmlspecialchars($careersHeroAlt); ?>" class="img-fluid w-100 object-fit-cover arch-hero-img">
                    <div class="arch-hero-image-badge position-absolute bottom-0 start-0 p-4 w-100 bg-white-glass d-flex justify-content-between align-items-center border-top border-subtle">
                        <div>
                            <span class="d-block text-accent text-uppercase tracking-wider x-small fw-bold">DESIGN PRACTICE</span>
                            <span class="text-heading font-serif h5 mb-0">Jaipur Studio & Global Projects</span>
                        </div>
                        <span class="badge bg-terracotta-subtle text-accent font-sans px-3 py-2">OPEN POSITIONS</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Studio Culture Highlights Strip -->
        <?php 
            $careersStats = !empty($careersHero['stats']) ? $careersHero['stats'] : [
                ['value' => 'BESPOKE', 'label' => 'CREATIVE AUTONOMY'],
                ['value' => 'GLOBAL', 'label' => 'LUXURY PORTFOLIO'],
                ['value' => 'BIM & CGI', 'label' => 'ADVANCED WORKFLOWS'],
                ['value' => '100%', 'label' => 'CRAFT INTEGRITY']
            ];
        ?>
        <div class="arch-stats-strip mt-5 pt-5 border-top border-subtle">
            <div class="row g-4 text-center text-md-start">
                <?php foreach ($careersStats as $stat): ?>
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
