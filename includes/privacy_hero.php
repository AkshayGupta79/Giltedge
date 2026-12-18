<?php
/**
 * Privacy Policy Page Hero Section
 * Gilt Edge Architects — Premium Architecture & Interior Design
 */
$privacyHero = $repository->getPrivacyPageHero();
?>
<!-- Privacy Policy Page Hero Section -->
<section class="privacy-hero-section py-5 pt-lg-7 pb-lg-6" id="privacy-hero">
    <div class="container">
        <!-- Breadcrumb Navigation -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb arch-breadcrumb text-uppercase">
                <li class="breadcrumb-item"><a href="./">HOME</a></li>
                <li class="breadcrumb-item active" aria-current="page">PRIVACY POLICY</li>
            </ol>
        </nav>

        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="section-label"><?= htmlspecialchars($privacyHero['eyebrow']); ?></div>
                
                <h1 class="privacy-hero-title section-title mb-4">
                    <span class="d-block"><?= htmlspecialchars($privacyHero['headline_line1']); ?></span>
                    <span class="d-block text-muted"><?= htmlspecialchars($privacyHero['headline_line2']); ?></span>
                    <span class="d-block text-accent font-serif-italic"><?= htmlspecialchars($privacyHero['headline_accent']); ?></span>
                </h1>

                <p class="section-desc mb-4 lead pe-lg-4">
                    <?= htmlspecialchars($privacyHero['description']); ?>
                </p>

                <p class="text-muted mb-4 pe-lg-4 lh-lg">
                    At <strong>Gilt Edge Architects</strong>, we value the trust of our clients, collaborators, and digital visitors. This policy outlines how personal data, architectural project details, drawings, and online inquiries are gathered, stored, protected, and handled in strict accordance with legal regulations and professional confidentiality.
                </p>

                <div class="d-flex flex-wrap align-items-center gap-3">
                    <a href="#privacy-overview" class="btn-premium btn-accent">
                        READ POLICY CLAUSES <i class="fa-solid fa-shield-halved btn-icon-arrow ms-2"></i>
                    </a>
                    <a href="contact" class="btn-premium btn-outline-dark">
                        PRIVACY INQUIRIES <i class="fa-solid fa-envelope btn-icon-arrow ms-2"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="arch-hero-image-container position-relative rounded-lg overflow-hidden shadow-md">
                    <?php 
                    $privacyHeroAlt = !empty($privacyHero['image_alt']) 
                        ? $privacyHero['image_alt'] 
                        : ('Gilt Edge Architects — ' . trim(($privacyHero['headline_line1'] ?? 'Data Governance & Privacy') . ' ' . ($privacyHero['headline_line2'] ?? '')));
                    ?>
                    <img src="<?= htmlspecialchars($privacyHero['image_path']); ?>" alt="<?= htmlspecialchars($privacyHeroAlt); ?>" class="img-fluid w-100 object-fit-cover arch-hero-img">
                    <div class="arch-hero-image-badge position-absolute bottom-0 start-0 p-4 w-100 bg-white-glass d-flex justify-content-between align-items-center border-top border-subtle">
                        <div>
                            <span class="d-block text-accent text-uppercase tracking-wider x-small fw-bold">EFFECTIVE REVISION</span>
                            <span class="text-heading font-serif h5 mb-0"><?= htmlspecialchars($privacyHero['last_updated'] ?? 'August 2026'); ?></span>
                        </div>
                        <span class="badge bg-terracotta-subtle text-accent font-sans px-3 py-2 text-decoration-none">
                            <i class="fa-solid fa-lock me-1"></i> SECURE & PROTECTED
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Privacy Governance Metrics Strip -->
        <div class="arch-stats-strip mt-5 pt-5 border-top border-subtle">
            <div class="row g-4 text-center text-md-start">
                <?php foreach ($privacyHero['stats'] as $stat): ?>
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
