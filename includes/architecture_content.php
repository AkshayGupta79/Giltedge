<!-- Architectural Philosophy Section (Home Page Warm Cream Theme) -->
<section class="py-6 bg-cream position-relative border-top border-subtle" id="architecture-philosophy">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <div class="section-label justify-content-center">CORE PRINCIPLES</div>
                <h2 class="editorial-heading section-title mb-3">Our Architectural Philosophy</h2>
                <p class="section-desc mx-auto">
                    We view architecture not merely as structural shelter, but as a permanent physical dialogue between topography, light, material permanence, and human emotion.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($archPhilosophy as $item): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="arch-philosophy-card p-4 rounded-md bg-white border border-subtle h-100 position-relative shadow-sm hover-lift">
                        <div class="philosophy-icon text-accent mb-4 fs-2">
                            <i class="fa-solid <?= htmlspecialchars($item['icon']); ?>"></i>
                        </div>
                        <h4 class="text-heading font-serif h5 mb-3"><?= htmlspecialchars($item['title']); ?></h4>
                        <p class="text-muted small mb-0 lh-lg"><?= htmlspecialchars($item['description']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Detailed Architectural Services Grid (Home Page Ivory Theme) -->
<section class="py-6 bg-ivory position-relative border-top border-subtle" id="architecture-services-detail">
    <div class="container">
        <div class="row align-items-end mb-5">
            <div class="col-lg-7">
                <div class="section-label">SPECTRUM OF CAPABILITIES</div>
                <h2 class="editorial-heading section-title mb-0">Architectural Disciplines</h2>
            </div>
            <div class="col-lg-5 text-lg-end mt-3 mt-lg-0">
                <a href="#footer" class="btn-premium btn-accent">
                    INQUIRE PROJECT <i class="fa-solid fa-arrow-right btn-icon-arrow ms-2"></i>
                </a>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($archServices as $service): ?>
                <div class="col-lg-6">
                    <div class="arch-discipline-card p-5 bg-white border border-subtle rounded-md h-100 d-flex flex-column justify-content-between position-relative shadow-sm hover-border-terracotta">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <span class="service-number font-sans text-accent fs-4 fw-bold">
                                    <?php if (!empty($service['icon'])): ?>
                                        <i class="fa-solid <?= htmlspecialchars($service['icon']); ?> me-2 text-accent" style="font-size: 1.1rem;"></i>
                                    <?php endif; ?>
                                    <?= htmlspecialchars($service['number']); ?>
                                </span>
                                <span class="badge bg-cream text-muted px-3 py-2 border border-subtle tracking-wider x-small">ESTATE LEVEL</span>
                            </div>
                            <h3 class="text-heading font-serif h4 mb-3"><?= htmlspecialchars($service['title']); ?></h3>
                            <p class="text-muted mb-4 lh-lg"><?= htmlspecialchars($service['description']); ?></p>
                        </div>
                        
                        <div class="pt-4 border-top border-subtle d-flex justify-content-between align-items-center">
                            <span class="text-uppercase text-muted tracking-wider x-small fw-bold">FULL SPECTRUM DELIVERY</span>
                            <a href="#footer" class="text-accent text-uppercase tracking-wider small fw-bold text-decoration-none">
                                DISCUSS SPECIALIZATION <i class="fa-solid fa-chevron-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Step-by-Step Architectural Process (Home Page Warm Cream Theme) -->
<section class="py-6 bg-cream position-relative border-top border-subtle" id="architecture-process">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <div class="section-label justify-content-center">THE METHODOLOGY</div>
                <h2 class="editorial-heading section-title mb-3">How We Sculpt Buildings</h2>
                <p class="section-desc mx-auto">
                    A rigorous 4-phase architectural methodology ensuring seamless alignment from site analysis to final structural handover.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($archProcess as $index => $proc): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="arch-process-card p-4 bg-white border border-subtle rounded-md h-100 position-relative shadow-sm hover-lift">
                        <div class="process-header d-flex align-items-center justify-content-between mb-4">
                            <span class="process-num font-serif text-accent display-6 fw-bold"><?= htmlspecialchars($proc['step']); ?></span>
                            <span class="process-dot"></span>
                        </div>
                        <h4 class="text-heading font-serif h5 mb-3"><?= htmlspecialchars($proc['title']); ?></h4>
                        <p class="text-muted small mb-0 lh-lg"><?= htmlspecialchars($proc['description']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Architecture Projects Portfolio Showcase (Home Page Ivory Theme) -->
<section class="py-6 bg-ivory position-relative border-top border-subtle" id="architecture-portfolio">
    <div class="container">
        <div class="row align-items-end mb-5">
            <div class="col-lg-8">
                <div class="section-label">ARCHITECTURAL PORTFOLIO</div>
                <h2 class="editorial-heading section-title mb-0">Selected Architectural Works</h2>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <span class="text-muted small">Displaying Architectural Commissions</span>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($archProjects as $project): ?>
                <?php 
                $projectAlt = !empty($project['image_alt']) 
                    ? $project['image_alt'] 
                    : ($project['title'] . ' — ' . $project['category'] . ' | Gilt Edge Architects');
                ?>
                <div class="col-lg-6">
                    <div class="gallery-card tall shadow-sm rounded-md overflow-hidden position-relative group-hover-zoom"
                         data-bs-toggle="modal" 
                         data-bs-target="#projectDetailModal"
                         data-project-number="<?= htmlspecialchars($project['number']); ?>"
                         data-project-title="<?= htmlspecialchars($project['title']); ?>"
                         data-project-category="<?= htmlspecialchars($project['category']); ?>"
                         data-project-service="<?= htmlspecialchars($project['service'] ?? 'Residential Architecture'); ?>"
                         data-project-product="<?= htmlspecialchars($project['product_type'] ?? 'Glass Monoliths'); ?>"
                         data-project-location="<?= htmlspecialchars($project['location']); ?>"
                         data-project-year="<?= htmlspecialchars($project['year'] ?? '2025'); ?>"
                         data-project-area="<?= htmlspecialchars($project['area'] ?? '12,500 sq ft'); ?>"
                         data-project-image="<?= htmlspecialchars($project['image_path']); ?>"
                         data-project-desc="<?= htmlspecialchars($project['description'] ?? ''); ?>"
                         data-project-alt="<?= htmlspecialchars($projectAlt); ?>"
                         role="button"
                         style="cursor: pointer;">
                        <div class="gallery-image-wrapper">
                            <img src="<?= htmlspecialchars($project['image_path']); ?>" alt="<?= htmlspecialchars($projectAlt); ?>" class="gallery-image" loading="lazy">
                        </div>
                        <div class="gallery-overlay">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="gallery-num font-serif"><?= htmlspecialchars($project['number']); ?></span>
                                <div class="gallery-action-arrow bg-white text-dark rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex flex-wrap gap-2 mb-2">
                                    <span class="badge bg-terracotta text-white font-sans x-small px-2 py-1"><?= htmlspecialchars($project['category']); ?></span>
                                    <span class="badge bg-dark-glass text-white font-sans x-small px-2 py-1"><?= htmlspecialchars($project['product_type'] ?? 'Glass Monoliths'); ?></span>
                                </div>
                                <h3 class="gallery-title font-serif h4 text-white mb-1"><?= htmlspecialchars($project['title']); ?></h3>
                                <div class="gallery-location small text-white-50">
                                    <i class="fa-solid fa-location-dot me-1 text-accent"></i> <?= htmlspecialchars($project['location']); ?> • <?= htmlspecialchars($project['year'] ?? '2025'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
