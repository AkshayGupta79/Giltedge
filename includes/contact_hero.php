<?php
/**
 * Contact Us Page Hero Section
 * Gilt Edge Architects — Premium Architecture & Interior Design
 */
$contactHero    = $repository->getContactPageHero();
$companyDetails = isset($companyDetails) ? $companyDetails : $repository->getCompanyDetails();
?>
<!-- Contact Page Hero Section -->
<section class="contact-hero-section py-5 pt-lg-7 pb-lg-6" id="contact-hero">
    <div class="container">
        <!-- Breadcrumb Navigation -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb arch-breadcrumb text-uppercase">
                <li class="breadcrumb-item"><a href="./">HOME</a></li>
                <li class="breadcrumb-item active" aria-current="page">CONTACT US</li>
            </ol>
        </nav>

        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="section-label"><?= htmlspecialchars($contactHero['eyebrow']); ?></div>
                
                <h1 class="contact-hero-title section-title mb-4">
                    <span class="d-block"><?= htmlspecialchars($contactHero['headline_line1']); ?></span>
                    <span class="d-block text-muted"><?= htmlspecialchars($contactHero['headline_line2']); ?></span>
                    <span class="d-block text-accent font-serif-italic"><?= htmlspecialchars($contactHero['headline_accent']); ?></span>
                </h1>

                <p class="section-desc mb-4 lead pe-lg-4">
                    <?= htmlspecialchars($contactHero['description']); ?>
                </p>

                <p class="text-muted mb-5 pe-lg-4 lh-lg">
                    Have a new project inquiry, master plan proposal, or architectural consultation? Get in touch with our principal architects <strong>Ar. Abhishek Malhotra</strong> and <strong>Ar. Sunil Sharma</strong> at our Jaipur corporate studio or send us a direct message below.
                </p>

                <div class="d-flex flex-wrap align-items-center gap-3">
                    <a href="#contact-inquiry-form" class="btn-premium btn-accent">
                        SEND INQUIRY <i class="fa-solid fa-paper-plane btn-icon-arrow ms-2"></i>
                    </a>
                    <a href="#company-official-detail" class="btn-premium btn-outline-dark">
                        VIEW COMPANY DETAILS <i class="fa-solid fa-building btn-icon-arrow ms-2"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="arch-hero-image-container position-relative rounded-lg overflow-hidden shadow-md">
                    <?php 
                    $contactHeroAlt = !empty($contactHero['image_alt']) 
                        ? $contactHero['image_alt'] 
                        : ('Gilt Edge Architects — ' . trim(($contactHero['headline_line1'] ?? 'Architectural Studio Consultation') . ' ' . ($contactHero['headline_line2'] ?? '')));
                    ?>
                    <img src="<?= htmlspecialchars($contactHero['image_path']); ?>" alt="<?= htmlspecialchars($contactHeroAlt); ?>" class="img-fluid w-100 object-fit-cover arch-hero-img">
                    <div class="arch-hero-image-badge position-absolute bottom-0 start-0 p-4 w-100 bg-white-glass d-flex justify-content-between align-items-center border-top border-subtle">
                        <div>
                            <span class="d-block text-accent text-uppercase tracking-wider x-small fw-bold">JAIPUR HEADQUARTERS</span>
                            <span class="text-heading font-serif h5 mb-0"><?= htmlspecialchars(explode(',', $companyDetails['corporate_address'] ?? 'D-8 Kalwar Scheme')[0]); ?></span>
                        </div>
                        <a href="tel:<?= htmlspecialchars(preg_replace('/[^0-9+]/', '', $companyDetails['phone_numbers'][0] ?? '+919001991271')); ?>" class="badge bg-terracotta-subtle text-accent font-sans px-3 py-2 text-decoration-none">
                            <i class="fa-solid fa-phone me-1"></i> CALL STUDIO
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Studio Metrics / Responsiveness Strip -->
        <div class="arch-stats-strip mt-5 pt-5 border-top border-subtle">
            <div class="row g-4 text-center text-md-start">
                <?php foreach ($contactHero['stats'] as $stat): ?>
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
