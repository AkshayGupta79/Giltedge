<?php
/**
 * Terms of Service Page Hero Section
 * Gilt Edge Architects — Premium Architecture & Interior Design
 */
$termsHero = $repository->getTermsPageHero();
?>
<!-- Terms of Service Page Hero Section -->
<section class="terms-hero-section py-5 pt-lg-7 pb-lg-6" id="terms-hero">
    <div class="container">
        <!-- Breadcrumb Navigation -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb arch-breadcrumb text-uppercase">
                <li class="breadcrumb-item"><a href="./">HOME</a></li>
                <li class="breadcrumb-item active" aria-current="page">TERMS OF SERVICE</li>
            </ol>
        </nav>

        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="section-label m-0"><?= htmlspecialchars($termsHero['eyebrow']); ?></span>
                    <span class="badge bg-terracotta-subtle text-accent font-sans px-3 py-1 rounded-pill small ms-2">
                        <i class="fa-solid fa-clock-rotate-left me-1"></i> Effective: <?= htmlspecialchars($termsHero['last_updated']); ?>
                    </span>
                </div>
                
                <h1 class="terms-hero-title section-title mb-4">
                    <span class="d-block"><?= htmlspecialchars($termsHero['headline_line1']); ?></span>
                    <span class="d-block text-muted"><?= htmlspecialchars($termsHero['headline_line2']); ?></span>
                    <span class="d-block text-accent font-serif-italic"><?= htmlspecialchars($termsHero['headline_accent']); ?></span>
                </h1>

                <p class="section-desc mb-4 lead pe-lg-4">
                    <?= htmlspecialchars($termsHero['description']); ?>
                </p>

                <p class="text-muted mb-5 pe-lg-4 lh-lg">
                    This document sets out the professional standards, intellectual property governance, client responsibilities, fee structures, and legal framework of <strong>Gilt Edge Architects</strong> (Jaipur Headquarters). Please review these provisions prior to commissioning designs or executing contracts.
                </p>

                <div class="d-flex flex-wrap align-items-center gap-3">
                    <a href="#terms-content" class="btn-premium btn-accent">
                        EXPLORE CLAUSES <i class="fa-solid fa-arrow-down btn-icon-arrow ms-2"></i>
                    </a>
                    <button onclick="window.print();" class="btn-premium btn-outline-dark">
                        <i class="fa-solid fa-print me-2"></i> PRINT / SAVE TERMS
                    </button>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="arch-hero-image-container position-relative rounded-lg overflow-hidden shadow-md">
                    <?php 
                    $termsHeroAlt = !empty($termsHero['image_alt']) 
                        ? $termsHero['image_alt'] 
                        : ('Gilt Edge Architects — ' . trim(($termsHero['headline_line1'] ?? 'Architectural Consultancy Governance') . ' ' . ($termsHero['headline_line2'] ?? '')));
                    ?>
                    <img src="<?= htmlspecialchars($termsHero['image_path']); ?>" alt="<?= htmlspecialchars($termsHeroAlt); ?>" class="img-fluid w-100 object-fit-cover arch-hero-img">
                    <div class="arch-hero-image-badge position-absolute bottom-0 start-0 p-4 w-100 bg-white-glass d-flex justify-content-between align-items-center border-top border-subtle">
                        <div>
                            <span class="d-block text-accent text-uppercase tracking-wider x-small fw-bold">LEGAL & CONSULTANCY PRACTICE</span>
                            <span class="text-heading font-serif h5 mb-0">Council of Architecture Standards</span>
                        </div>
                        <a href="contact" class="badge bg-terracotta-subtle text-accent font-sans px-3 py-2 text-decoration-none">
                            <i class="fa-solid fa-gavel me-1"></i> LEGAL DESK
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Terms Metrics Strip -->
        <div class="arch-stats-strip mt-5 pt-5 border-top border-subtle">
            <div class="row g-4 text-center text-md-start">
                <?php foreach ($termsHero['stats'] as $stat): ?>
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
