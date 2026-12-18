<?php
/**
 * GILT EDGE ARCHITECTS — HOME PAGE ABOUT US PREVIEW SECTION
 * Editorial studio introduction with direct redirection to the full about page.
 */
$aboutData = isset($aboutHeroData) ? $aboutHeroData : (isset($repository) ? $repository->getAboutPageHero() : []);
?>

<!-- Home Page Editorial About Us Preview Section -->
<section class="home-about-section py-5 position-relative" id="about-preview" style="background-color: #FBF9F5; border-top: 1px solid rgba(26, 25, 24, 0.08); border-bottom: 1px solid rgba(26, 25, 24, 0.08);">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            
            <!-- Left Column: Concise Editorial Story & Direct CTA -->
            <div class="col-lg-6 reveal-on-scroll">
                <div class="section-label text-uppercase mb-2 text-accent font-semibold" style="letter-spacing: 2.5px; font-size: 0.85rem;">
                    ABOUT GILT EDGE ARCHITECTS • JAIPUR STUDIO
                </div>
                
                <h2 class="editorial-heading section-title mb-4" style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 2.75rem; font-weight: 600; color: #0F0F0E; line-height: 1.18;">
                    Crafting thoughtful, enduring &amp; <span class="text-accent">distinctive spaces.</span>
                </h2>
                
                <p class="section-desc mb-4" style="color: #4A4844; font-size: 1.05rem; line-height: 1.75;">
                    Founded by MNIT Jaipur alumni with over 36 years of collective consulting practice, Gilt Edge Architects creates bespoke residential sanctuaries, commercial landmarks, and tactile interior environments across India. We unite structural engineering precision with sculpted natural light and contextual material mastery.
                </p>

                <!-- Core Practice Highlights -->
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 h-100" style="background: #FFFFFF; border: 1px solid rgba(26, 25, 24, 0.08);">
                            <div class="d-flex align-items-center gap-2.5 mb-1">
                                <i class="fa-solid fa-compass-drafting text-accent fs-6"></i>
                                <h4 class="h6 mb-0 text-dark fw-bold" style="font-size: 0.95rem;">36+ Years Practice</h4>
                            </div>
                            <p class="mb-0 text-muted small lh-sm">
                                Deep multi-vertical consulting &amp; municipal statutory expertise.
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 h-100" style="background: #FFFFFF; border: 1px solid rgba(26, 25, 24, 0.08);">
                            <div class="d-flex align-items-center gap-2.5 mb-1">
                                <i class="fa-solid fa-award text-accent fs-6"></i>
                                <h4 class="h6 mb-0 text-dark fw-bold" style="font-size: 0.95rem;">360° Turnkey Delivery</h4>
                            </div>
                            <p class="mb-0 text-muted small lh-sm">
                                Concept modeling to white-glove site administration.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Primary CTA Button to Complete About Page -->
                <div class="about-cta-wrap pt-1">
                    <a href="about" class="btn-premium btn-accent py-3 px-4">
                        READ COMPLETE STUDIO STORY <i class="fa-solid fa-arrow-right btn-icon-arrow ms-2"></i>
                    </a>
                </div>
            </div>

            <!-- Right Column: Striking Studio Architectural Visual with Floating Monogram Badge -->
            <div class="col-lg-6 reveal-on-scroll">
                <div class="about-preview-image-container position-relative">
                    <!-- Top Status Badge -->
                    <div class="about-preview-badge-top">
                        <span class="badge-dot"></span>
                        <span>EST. 2006 • JAIPUR STUDIO HQ</span>
                    </div>

                    <!-- Architectural Photograph -->
                    <img src="assets/images/gallery/gallery_1.jpg" alt="Gilt Edge Architects Studio Practice — Jaipur" class="about-preview-image" loading="lazy">

                    <!-- Floating Principal Architects Badge -->
                    <div class="about-preview-floating-card">
                        <div class="d-flex align-items-center gap-3">
                            <div class="principal-icon-box rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; background: rgba(194, 109, 71, 0.12); color: #C26D47;">
                                <i class="fa-solid fa-user-tie fs-5"></i>
                            </div>
                            <div>
                                <h4 class="h6 mb-0 text-dark fw-bold" style="font-size: 1rem;">Founded by Principal Architects</h4>
                                <div class="small fw-semibold text-accent">Ar. Abhishek Malhotra &amp; Ar. Sunil Sharma</div>
                                <div class="text-muted" style="font-size: 0.8rem;">MNIT Jaipur Alumni • 360° Turnkey Practice</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
