<?php
/**
 * GILT EDGE ARCHITECTS — JOB ENQUIRY HERO SECTION
 */
?>
<!-- Job Enquiry Hero Section -->
<section class="arch-hero-section py-5 pt-lg-7 pb-lg-6" id="job-enquiry-hero">
    <div class="container">
        <!-- Breadcrumb Navigation -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb arch-breadcrumb text-uppercase">
                <li class="breadcrumb-item"><a href="./">HOME</a></li>
                <li class="breadcrumb-item"><a href="careers">CAREERS</a></li>
                <li class="breadcrumb-item active" aria-current="page">JOB ENQUIRY & APPLICATION</li>
            </ol>
        </nav>

        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="section-label"><?= htmlspecialchars($jobEnquiryHero['eyebrow'] ?? 'JOB ENQUIRY • CANDIDATE APPLICATION'); ?></div>
                
                <h1 class="arch-hero-title section-title mb-4">
                    <span class="d-block"><?= htmlspecialchars($jobEnquiryHero['headline_line1'] ?? 'SUBMIT YOUR'); ?></span>
                    <span class="d-block text-muted"><?= htmlspecialchars($jobEnquiryHero['headline_line2'] ?? 'CAREER'); ?></span>
                    <span class="d-block text-accent font-serif-italic"><?= htmlspecialchars($jobEnquiryHero['headline_accent'] ?? 'ENQUIRY.'); ?></span>
                </h1>

                <p class="section-desc mb-5 lead pe-lg-4">
                    <?= htmlspecialchars($jobEnquiryHero['description'] ?? 'Share your design portfolio, structural achievements, and professional background with our practice leadership team for immediate evaluation.'); ?>
                </p>

                <div class="d-flex flex-wrap align-items-center gap-3">
                    <a href="#enquiry-form" class="btn-premium btn-accent">
                        FILL ENQUIRY FORM <i class="fa-solid fa-arrow-down btn-icon-arrow ms-2"></i>
                    </a>
                    <a href="careers" class="btn-premium btn-outline-dark">
                        VIEW OPEN POSTINGS <i class="fa-solid fa-briefcase btn-icon-arrow ms-2"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="arch-hero-image-container position-relative rounded-lg overflow-hidden shadow-md">
                    <?php 
                    $jobEnquiryHeroAlt = !empty($jobEnquiryHero['image_alt']) 
                        ? $jobEnquiryHero['image_alt'] 
                        : ('Gilt Edge Architects — ' . trim(($jobEnquiryHero['headline_line1'] ?? 'Candidate Application') . ' ' . ($jobEnquiryHero['headline_line2'] ?? '')));
                    ?>
                    <img src="<?= htmlspecialchars(!empty($jobEnquiryHero['image_path']) ? $jobEnquiryHero['image_path'] : 'assets/images/hero/hero_banner.jpg'); ?>" alt="<?= htmlspecialchars($jobEnquiryHeroAlt); ?>" class="img-fluid w-100 object-fit-cover arch-hero-img">
                    <div class="arch-hero-image-badge position-absolute bottom-0 start-0 p-4 w-100 bg-white-glass d-flex justify-content-between align-items-center border-top border-subtle">
                        <div>
                            <span class="d-block text-accent text-uppercase tracking-wider x-small fw-bold">TALENT ACQUISITION</span>
                            <span class="text-heading font-serif h5 mb-0">Join Our Design Practice</span>
                        </div>
                        <span class="badge bg-terracotta-subtle text-accent font-sans px-3 py-2">DIRECT SUBMISSION</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
