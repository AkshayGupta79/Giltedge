<?php
/**
 * Terms of Service Content Section
 * Gilt Edge Architects — Premium Architecture & Interior Design
 */
$termsSections = $repository->getTermsSections();
$companyDetails = $repository->getCompanyDetails();
?>
<!-- Terms Content Section -->
<section class="terms-content-section py-5 py-md-6 bg-cream-subtle" id="terms-content">
    <div class="container">
        <div class="row g-4 g-lg-5">
            
            <!-- Sticky Sidebar: Table of Contents & Quick Actions -->
            <div class="col-lg-4">
                <div class="sticky-top pt-2" style="top: 100px; z-index: 10;">
                    <div class="bg-white p-3 p-md-4 rounded-lg border border-subtle shadow-sm mb-4 overflow-hidden">
                        <h5 class="font-serif text-accent mb-3 d-flex align-items-center justify-content-between text-uppercase tracking-wider">
                            <span>TABLE OF CLAUSES</span>
                            <i class="fa-solid fa-list-ol text-muted fs-6"></i>
                        </h5>
                        <hr class="border-subtle my-2">
                        <nav id="terms-toc-nav" class="nav flex-column gap-1 mt-3">
                            <?php foreach ($termsSections as $section): ?>
                                <a class="nav-link py-2 px-2 rounded-md text-dark font-sans small d-flex align-items-center gap-2 toc-link text-nowrap" href="#<?= htmlspecialchars($section['id']); ?>">
                                    <span class="badge bg-terracotta-subtle text-accent rounded-pill px-2.5 py-1 x-small fw-bold flex-shrink-0"><?= htmlspecialchars($section['number']); ?></span>
                                    <span class="toc-title-text text-heading font-sans text-nowrap"><?= htmlspecialchars($section['title']); ?></span>
                                </a>
                            <?php endforeach; ?>
                        </nav>
                    </div>

                    <!-- Assistance / Contact Box -->
                    <div class="bg-dark text-light p-4 rounded-lg shadow-md border border-dark-subtle overflow-hidden">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="badge bg-terracotta-subtle text-accent font-sans px-2.5 py-1 rounded-pill x-small fw-bold tracking-wider">CONTRACT ENQUIRIES</span>
                            <div class="p-2 rounded-circle bg-terracotta-subtle text-accent d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                <i class="fa-solid fa-file-contract fs-6"></i>
                            </div>
                        </div>
                        <h5 class="font-serif text-white mb-2 fs-5">Custom Project Agreement?</h5>
                        <p class="small text-muted mb-4 lh-base" style="font-size: 0.85rem;">
                            For enterprise commercial landmarks, HNI estates, or government master plans, our legal counsel provides bespoke service level agreements (SLAs).
                        </p>
                        <a href="contact" class="btn-premium btn-accent btn-sm w-100 justify-content-center text-center">
                            CONTACT LEGAL DESK <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Terms Content Area -->
            <div class="col-lg-8">
                
                <!-- Notice Banner -->
                <div class="alert bg-white border border-accent-subtle p-4 rounded-lg mb-4 mb-md-5 shadow-sm d-flex align-items-start gap-3">
                    <div class="p-3 bg-terracotta-subtle text-accent rounded-circle flex-shrink-0">
                        <i class="fa-solid fa-shield-halved fs-4"></i>
                    </div>
                    <div>
                        <h6 class="font-serif text-heading h5 mb-1">Official Architectural Governance Notice</h6>
                        <p class="text-muted small mb-0 lh-base">
                            Gilt Edge Architects operates under the professional guidelines set forth by the Council of Architecture (India) and standard international architectural practice norms. By commissioning design work, you acknowledge having read and agreed to these foundational terms.
                        </p>
                    </div>
                </div>

                <!-- Terms Clauses List -->
                <div class="terms-clauses-wrapper d-flex flex-column gap-4 gap-md-5">
                    <?php foreach ($termsSections as $section): ?>
                        <div class="terms-clause-card bg-white p-4 p-md-5 rounded-lg border border-subtle shadow-sm position-relative scroll-margin-top overflow-hidden" id="<?= htmlspecialchars($section['id']); ?>">
                            
                            <div class="d-flex align-items-sm-center justify-content-between flex-column flex-sm-row gap-3 mb-3 pb-3 border-bottom border-subtle">
                                <div class="d-flex align-items-start align-items-sm-center gap-3">
                                    <span class="clause-number font-serif display-6 text-accent fw-bold flex-shrink-0 lh-1" style="min-width: 42px;">
                                        <?= htmlspecialchars($section['number']); ?>
                                    </span>
                                    <div>
                                        <h3 class="font-serif text-heading h4 mb-1 lh-sm"><?= htmlspecialchars($section['title']); ?></h3>
                                        <span class="text-muted x-small text-uppercase tracking-wider font-sans d-block"><?= htmlspecialchars($section['summary']); ?></span>
                                    </div>
                                </div>
                                <a href="#top" class="text-muted text-decoration-none x-small d-inline-flex align-items-center gap-1 hover-accent flex-shrink-0 ms-auto ms-sm-0">
                                    <i class="fa-solid fa-arrow-up"></i> TOP
                                </a>
                            </div>

                            <div class="clause-body text-charcoal lh-lg font-sans mb-4">
                                <p class="mb-0"><?= htmlspecialchars($section['content']); ?></p>
                            </div>

                            <?php if (!empty($section['key_points'])): ?>
                                <div class="clause-highlights bg-ivory p-3 p-md-4 rounded-md border border-subtle">
                                    <h6 class="text-accent text-uppercase font-sans x-small tracking-wider fw-bold mb-3 d-flex align-items-center gap-2">
                                        <i class="fa-solid fa-check-double"></i> KEY CLAUSE HIGHLIGHTS & OBLIGATIONS
                                    </h6>
                                    <ul class="list-unstyled mb-0 d-flex flex-column gap-2">
                                        <?php foreach ($section['key_points'] as $point): ?>
                                            <li class="d-flex align-items-start gap-2.5 small text-charcoal">
                                                <i class="fa-solid fa-angle-right text-accent mt-1 flex-shrink-0"></i>
                                                <span class="lh-base"><?= htmlspecialchars($point); ?></span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Footer Summary Card -->
                <div class="bg-dark text-white p-4 p-md-5 rounded-lg mt-5 shadow-md">
                    <div class="row align-items-center g-4">
                        <div class="col-md-8">
                            <h4 class="font-serif text-white mb-2">Questions Regarding Our Terms of Service?</h4>
                            <p class="text-muted small mb-0">
                                Our legal and project coordination team in Jaipur is available to discuss scope adjustments, non-disclosure agreements (NDAs), and structural consultancy terms.
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <a href="contact" class="btn-premium btn-accent w-100 w-md-auto">
                                GET IN TOUCH <i class="fa-solid fa-paper-plane ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Custom Scroll Offset Style for Sticky Anchors -->
<style>
.scroll-margin-top {
    scroll-margin-top: 110px;
}
.toc-link {
    transition: background-color 0.2s ease, color 0.2s ease;
    border-radius: 6px;
}
.toc-link:hover, .toc-link.active {
    background-color: var(--bg-cream) !important;
    color: var(--accent-terracotta) !important;
}
.toc-link:hover .toc-title-text, .toc-link.active .toc-title-text {
    color: var(--accent-terracotta) !important;
    font-weight: 600;
}
.hover-accent:hover {
    color: var(--accent-terracotta) !important;
}
</style>
