<?php
// Home Page Direct Consultation Inquiry Section
?>
<section class="home-inquiry-section py-5" id="home-inquiry" style="background: linear-gradient(180deg, #12141B 0%, #0B0C10 100%); border-top: 1px solid rgba(212, 175, 55, 0.25);">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <!-- Left Info Column -->
            <div class="col-lg-6 reveal-on-scroll">
                <div class="section-label" style="color: #E6A15C; font-size: 0.85rem; letter-spacing: 2.5px; text-transform: uppercase; font-weight: 600;">START A CONVERSATION</div>
                <h2 class="editorial-heading section-title text-white mb-4" style="font-family: 'Cormorant Garamond', serif; font-size: 2.75rem; line-height: 1.2; font-weight: 600;">
                    Ready to bring your architectural vision to life?
                </h2>
                <p class="section-desc mb-4 fs-6 lh-lg" style="color: rgba(255, 255, 255, 0.82); font-size: 1.05rem;">
                    Whether you are commissioning a private estate, a luxury penthouse interior, or a commercial landmark, our studio team is ready to consult on your project.
                </p>
                <div class="d-flex flex-column gap-3 mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-circle rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: rgba(230, 161, 92, 0.15); color: #E6A15C; border: 1px solid rgba(230, 161, 92, 0.4);">
                            <i class="fa-solid fa-location-dot fs-6"></i>
                        </div>
                        <div>
                            <div class="fs-xs text-uppercase fw-semibold" style="color: #E6A15C; letter-spacing: 1px;">STUDIO HQ</div>
                            <div class="text-white small fw-medium" style="color: rgba(255, 255, 255, 0.95) !important; font-size: 0.95rem;"><?= htmlspecialchars($siteSettings['office_address'] ?? 'D-8 Kalwar Scheme, Gopal Bari, Jaipur'); ?></div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-circle rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: rgba(230, 161, 92, 0.15); color: #E6A15C; border: 1px solid rgba(230, 161, 92, 0.4);">
                            <i class="fa-solid fa-envelope fs-6"></i>
                        </div>
                        <div>
                            <div class="fs-xs text-uppercase fw-semibold" style="color: #E6A15C; letter-spacing: 1px;">DIRECT EMAIL</div>
                            <div class="text-white small fw-medium" style="color: rgba(255, 255, 255, 0.95) !important; font-size: 0.95rem;"><?= htmlspecialchars($siteSettings['contact_email'] ?? 'giltdesign@gmail.com'); ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Inquiry Form Card -->
            <div class="col-lg-6 reveal-on-scroll">
                <div class="inquiry-form-card p-4 p-md-5 rounded-3 position-relative" style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.16); backdrop-filter: blur(12px);">
                    <h3 class="text-white font-serif h4 mb-2" style="font-size: 1.6rem; font-weight: 600;">Quick Project Consultation</h3>
                    <p class="mb-4" style="color: rgba(255, 255, 255, 0.78); font-size: 0.92rem;">Submit your details below and an associate director will contact you within 24 hours.</p>

                    <form action="contact" method="POST" id="homeInquiryForm" class="row g-3">
                        <?= csrfField(); ?>
                        <input type="hidden" name="form_type" value="home_quick_inquiry">
                        <div class="col-md-6">
                            <label for="inquiry_name" class="form-label small text-uppercase fw-semibold" style="color: rgba(255, 255, 255, 0.9); letter-spacing: 1px;">Your Name *</label>
                            <input type="text" class="form-control text-white" id="inquiry_name" name="name" required placeholder="e.g. Marcus Vance" style="background: rgba(255, 255, 255, 0.07) !important; border: 1px solid rgba(255, 255, 255, 0.25) !important; color: #FFFFFF !important;">
                        </div>
                        <div class="col-md-6">
                            <label for="inquiry_phone" class="form-label small text-uppercase fw-semibold" style="color: rgba(255, 255, 255, 0.9); letter-spacing: 1px;">Phone Number *</label>
                            <input type="tel" class="form-control text-white" id="inquiry_phone" name="phone" required placeholder="+91 90000 00000" style="background: rgba(255, 255, 255, 0.07) !important; border: 1px solid rgba(255, 255, 255, 0.25) !important; color: #FFFFFF !important;">
                        </div>
                        <div class="col-md-12">
                            <label for="inquiry_email" class="form-label small text-uppercase fw-semibold" style="color: rgba(255, 255, 255, 0.9); letter-spacing: 1px;">Email Address *</label>
                            <input type="email" class="form-control text-white" id="inquiry_email" name="email" required placeholder="name@domain.com" style="background: rgba(255, 255, 255, 0.07) !important; border: 1px solid rgba(255, 255, 255, 0.25) !important; color: #FFFFFF !important;">
                        </div>
                        <div class="col-md-12">
                            <label for="inquiry_service" class="form-label small text-uppercase fw-semibold" style="color: rgba(255, 255, 255, 0.9); letter-spacing: 1px;">Primary Service Required</label>
                            <select class="form-select text-white" id="inquiry_service" name="service" style="background-color: rgba(255, 255, 255, 0.07) !important; border: 1px solid rgba(255, 255, 255, 0.25) !important; color: #FFFFFF !important;">
                                <option value="Residential Architecture" style="color: #111; background-color: #FFF;">Residential Architecture & Estate Planning</option>
                                <option value="Interior Design & Joinery" style="color: #111; background-color: #FFF;">Bespoke Interior Design & Joinery</option>
                                <option value="Commercial Landmark" style="color: #111; background-color: #FFF;">Commercial Architecture & Master Planning</option>
                                <option value="Turnkey Consultancy" style="color: #111; background-color: #FFF;">Full Turnkey Architectural Consultancy</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label for="inquiry_message" class="form-label small text-uppercase fw-semibold" style="color: rgba(255, 255, 255, 0.9); letter-spacing: 1px;">Project Brief / Details</label>
                            <textarea class="form-control text-white" id="inquiry_message" name="message" rows="3" placeholder="Describe project site location, scope, or timeline..." style="background: rgba(255, 255, 255, 0.07) !important; border: 1px solid rgba(255, 255, 255, 0.25) !important; color: #FFFFFF !important;"></textarea>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn-premium btn-accent w-100 py-3 justify-content-center fw-bold" style="letter-spacing: 1.5px;">
                                SUBMIT PROJECT INQUIRY <i class="fa-solid fa-paper-plane ms-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
