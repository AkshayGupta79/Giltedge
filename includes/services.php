<!-- Services Section (01 Architecture & 02 Interior Chapters) -->
<section class="services-section" id="services">
    <div class="container">
        
        <!-- CHAPTER 01 — ARCHITECTURE SERVICES -->
        <div class="service-chapter" id="architecture-services">
            <div class="row align-items-stretch g-5">
                <!-- Architecture Image -->
                <div class="col-lg-5 service-image-col reveal-on-scroll">
                    <div class="service-image-container">
                        <img src="assets/images/architecture/architecture_service.jpg" alt="Bespoke Residential Architecture Facade Design — Gilt Edge Architects" class="service-image" loading="lazy">
                        <!-- Decorative Image Badge -->
                        <div class="service-image-badge">
                            <span class="badge-dot"></span>
                            <span>SINCE 2006 • JAIPUR</span>
                        </div>
                    </div>
                </div>

                <!-- Architecture Content & List -->
                <div class="col-lg-7 reveal-on-scroll">
                    <div class="chapter-badge">01</div>
                    <div class="section-label">ARCHITECTURE SERVICES</div>
                    <h2 class="editorial-heading section-title">Architecture designed around proportion, purpose &amp; place.</h2>
                    <p class="section-desc">
                        Our architectural discipline merges structural integrity with sculpted natural light, creating residential and commercial sanctuaries tailored to modern living.
                    </p>

                    <!-- Mini Credibility Stats -->
                    <div class="service-mini-stats mb-4">
                        <div class="mini-stat-item">
                            <span class="mini-stat-value">150+</span>
                            <span class="mini-stat-label">Estates Delivered</span>
                        </div>
                        <div class="mini-stat-divider"></div>
                        <div class="mini-stat-item">
                            <span class="mini-stat-value">14</span>
                            <span class="mini-stat-label">Design Awards</span>
                        </div>
                        <div class="mini-stat-divider"></div>
                        <div class="mini-stat-item">
                            <span class="mini-stat-value">18</span>
                            <span class="mini-stat-label">Global Cities</span>
                        </div>
                    </div>

                    <!-- Clean Stable Service Cards List (Opens Pop-up Modal) -->
                    <div class="service-accordion-card shadow-sm rounded-3 overflow-hidden" style="background: #FFFFFF; border: 1px solid rgba(26, 25, 24, 0.1);">
                        <div class="service-list m-0">
                            <?php foreach ($architectureServices as $index => $service): ?>
                                <div class="service-item service-modal-trigger" 
                                     data-bs-toggle="modal" 
                                     data-bs-target="#serviceDetailModal"
                                     data-service-number="<?= htmlspecialchars($service['number']); ?>"
                                     data-service-title="<?= htmlspecialchars($service['title']); ?>"
                                     data-service-category="ARCHITECTURE PRACTICE"
                                     data-service-desc="<?= htmlspecialchars($service['description']); ?>"
                                     data-service-icon="<?= htmlspecialchars($service['icon'] ?? 'fa-compass-drafting'); ?>"
                                     data-service-link="architecture">
                                    <div class="service-item-header">
                                        <div class="service-item-left">
                                            <span class="service-number"><?= htmlspecialchars($service['number']); ?></span>
                                            <?php if (!empty($service['icon'])): ?>
                                                <div class="service-icon-box">
                                                    <i class="fa-solid <?= htmlspecialchars($service['icon']); ?>"></i>
                                                </div>
                                            <?php endif; ?>
                                            <h3 class="service-title"><?= htmlspecialchars($service['title']); ?></h3>
                                        </div>
                                        <div class="service-arrow" title="View details in quick-view pop-up">
                                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- CTA to Dedicated Architecture Page -->
                    <div class="service-cta-wrap">
                        <a href="architecture" class="btn-premium btn-accent">
                            VIEW ARCHITECTURE PORTFOLIO <i class="fa-solid fa-arrow-right btn-icon-arrow ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- CHAPTER 02 — INTERIOR SERVICES -->
        <div class="service-chapter" id="interior-services">
            <div class="row align-items-stretch g-5 flex-lg-row-reverse">
                <!-- Interior Image -->
                <div class="col-lg-5 service-image-col reveal-on-scroll">
                    <div class="service-image-container">
                        <img src="assets/images/interior/interior_service.jpg" alt="Luxury Living Room Interior Architecture &amp; Bespoke Joinery — Gilt Edge Architects" class="service-image" loading="lazy">
                        <!-- Decorative Image Badge -->
                        <div class="service-image-badge">
                            <span class="badge-dot"></span>
                            <span>BESPOKE CRAFT • TURNKEY</span>
                        </div>
                    </div>
                </div>

                <!-- Interior Content & List -->
                <div class="col-lg-7 reveal-on-scroll">
                    <div class="chapter-badge">02</div>
                    <div class="section-label">INTERIOR SERVICES</div>
                    <h2 class="editorial-heading section-title">Interiors shaped around how you live and feel.</h2>
                    <p class="section-desc">
                        We compose tactile environments using organic stone, custom joinery, bespoke lighting, and curated art pieces to craft atmosphere and warmth.
                    </p>

                    <!-- Mini Credibility Stats -->
                    <div class="service-mini-stats mb-4">
                        <div class="mini-stat-item">
                            <span class="mini-stat-value">200+</span>
                            <span class="mini-stat-label">Residences Curated</span>
                        </div>
                        <div class="mini-stat-divider"></div>
                        <div class="mini-stat-item">
                            <span class="mini-stat-value">100%</span>
                            <span class="mini-stat-label">Bespoke Joinery</span>
                        </div>
                        <div class="mini-stat-divider"></div>
                        <div class="mini-stat-item">
                            <span class="mini-stat-value">25</span>
                            <span class="mini-stat-label">Material Partners</span>
                        </div>
                    </div>

                    <!-- Clean Stable Service Cards List (Opens Pop-up Modal) -->
                    <div class="service-accordion-card shadow-sm rounded-3 overflow-hidden" style="background: #FFFFFF; border: 1px solid rgba(26, 25, 24, 0.1);">
                        <div class="service-list m-0">
                            <?php foreach ($interiorServices as $index => $service): ?>
                                <div class="service-item service-modal-trigger" 
                                     data-bs-toggle="modal" 
                                     data-bs-target="#serviceDetailModal"
                                     data-service-number="<?= htmlspecialchars($service['number']); ?>"
                                     data-service-title="<?= htmlspecialchars($service['title']); ?>"
                                     data-service-category="INTERIOR DESIGN DISCIPLINE"
                                     data-service-desc="<?= htmlspecialchars($service['description']); ?>"
                                     data-service-icon="<?= htmlspecialchars($service['icon'] ?? 'fa-couch'); ?>"
                                     data-service-link="interior-design">
                                    <div class="service-item-header">
                                        <div class="service-item-left">
                                            <span class="service-number"><?= htmlspecialchars($service['number']); ?></span>
                                            <?php if (!empty($service['icon'])): ?>
                                                <div class="service-icon-box">
                                                    <i class="fa-solid <?= htmlspecialchars($service['icon']); ?>"></i>
                                                </div>
                                            <?php endif; ?>
                                            <h3 class="service-title"><?= htmlspecialchars($service['title']); ?></h3>
                                        </div>
                                        <div class="service-arrow" title="View details in quick-view pop-up">
                                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- CTA to Dedicated Interior Page -->
                    <div class="service-cta-wrap">
                        <a href="interior-design" class="btn-premium btn-accent">
                            EXPLORE INTERIOR PORTFOLIO <i class="fa-solid fa-arrow-right btn-icon-arrow ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Service Quick-View Architectural Modal (Pop-up Interface) -->
    <div class="modal fade service-detail-modal" id="serviceDetailModal" tabindex="-1" aria-labelledby="serviceModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg" style="background-color: #FBF9F5; border-radius: 16px; overflow: hidden; border: 1px solid rgba(26, 25, 24, 0.1) !important;">
                <div class="modal-header border-0 pb-0 pt-4 px-4 px-md-5 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <span class="service-modal-badge badge bg-terracotta text-white px-3 py-1.5 rounded-pill text-uppercase letter-spacing-1 font-sans" id="serviceModalCategory" style="font-size: 0.72rem; letter-spacing: 1.5px;">
                            PRACTICE DISCIPLINE
                        </span>
                        <span class="service-modal-number font-serif fw-bold text-accent" id="serviceModalNumber" style="font-size: 1.35rem;">
                            01
                        </span>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 px-md-5 py-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="service-modal-icon-box rounded-circle d-flex align-items-center justify-content-center" id="serviceModalIconBox" style="width: 48px; height: 48px; background: rgba(194, 109, 71, 0.1); color: #C26D47; font-size: 1.25rem;">
                            <i class="fa-solid fa-compass-drafting" id="serviceModalIcon"></i>
                        </div>
                        <h3 class="font-serif display-6 fw-bold text-dark mb-0" id="serviceModalTitle" style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 2.1rem; color: #0F0F0E;">
                            Service Title
                        </h3>
                    </div>
                    <hr style="border-color: rgba(26, 25, 24, 0.08); margin: 1.2rem 0;">
                    <p class="section-desc mb-4" id="serviceModalDesc" style="color: #4A4844; font-size: 1.05rem; line-height: 1.75;">
                        Service detailed description will appear here.
                    </p>
                    <div class="service-deliverables-card p-3 p-md-4 rounded-3 mb-2" style="background: #FFFFFF; border: 1px solid rgba(26, 25, 24, 0.08);">
                        <div class="small text-uppercase fw-bold text-accent letter-spacing-1 mb-2.5" style="font-size: 0.75rem; letter-spacing: 1.5px;">
                            STUDIO DELIVERABLES &amp; SCOPE
                        </div>
                        <ul class="row list-unstyled g-2.5 mb-0" id="serviceModalScope">
                            <li class="col-md-6 d-flex align-items-center gap-2 small text-dark">
                                <i class="fa-solid fa-check text-accent" style="font-size: 0.8rem;"></i>
                                <span>Bespoke 3D Spatial Modeling &amp; Renderings</span>
                            </li>
                            <li class="col-md-6 d-flex align-items-center gap-2 small text-dark">
                                <i class="fa-solid fa-check text-accent" style="font-size: 0.8rem;"></i>
                                <span>Comprehensive BOQ &amp; Material Specifications</span>
                            </li>
                            <li class="col-md-6 d-flex align-items-center gap-2 small text-dark">
                                <i class="fa-solid fa-check text-accent" style="font-size: 0.8rem;"></i>
                                <span>Municipal Compliance &amp; Structural Feasibility</span>
                            </li>
                            <li class="col-md-6 d-flex align-items-center gap-2 small text-dark">
                                <i class="fa-solid fa-check text-accent" style="font-size: 0.8rem;"></i>
                                <span>Turnkey Site Supervision &amp; Quality Administration</span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 pb-4 px-4 px-md-5 d-flex justify-content-between align-items-center" style="background-color: transparent;">
                    <button type="button" class="btn btn-outline-dark px-4 py-2 small fw-semibold" data-bs-dismiss="modal">
                        CLOSE
                    </button>
                    <a href="architecture" id="serviceModalLink" class="btn-premium btn-accent py-2.5 px-4 text-nowrap">
                        EXPLORE ARCHITECTURE PORTFOLIO <i class="fa-solid fa-arrow-right btn-icon-arrow ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
