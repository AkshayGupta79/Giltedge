</main>

<!-- Footer Section -->
<footer class="site-footer" id="footer" style="background-color: #0B0C10 !important; background: #0B0C10 !important; color: #EFECE6 !important; position: relative; overflow: hidden; padding-top: 60px; padding-bottom: 40px; border-top: 1px solid rgba(212, 175, 55, 0.2);">
    <!-- Background Alice Light Sweep & Grid -->
    <div class="footer-ambient-glow" id="footerAmbientGlow"></div>
    <div class="footer-grid-overlay"></div>

    <div class="container position-relative z-2">
        <!-- Top Studio Status & Quick Action Bar -->
        <div class="footer-top-bar" style="background: rgba(255, 255, 255, 0.04) !important; border: 1px solid rgba(255, 255, 255, 0.12) !important;">
            <div class="footer-status-badge">
                <span class="status-indicator-dot"></span>
                <span class="status-text" style="color: rgba(255, 255, 255, 0.9) !important;">STUDIO ACTIVE • ACCEPTING 2026 COMMISSIONS</span>
            </div>
            <div class="footer-clock-box" style="background: rgba(212, 175, 55, 0.1) !important; border: 1px solid rgba(212, 175, 55, 0.3) !important; color: #D4955B !important;">
                <i class="fa-regular fa-clock me-2 text-gold"></i>
                <span id="footerStudioClock">JAIPUR, IN — 00:00:00 IST</span>
            </div>
            <a href="contact" class="footer-cta-pill">
                <span>INQUIRE PROJECT</span>
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="row g-5">
            <!-- Brand Column -->
            <div class="col-lg-4">
                <div class="footer-brand-title" style="color: #FFFFFF !important;">
                    <?= htmlspecialchars($siteSettings['brand_name']); ?> <span class="text-gold" style="color: #D4955B !important;"><?= htmlspecialchars($siteSettings['sub_brand']); ?></span>
                </div>
                <p class="footer-desc" style="color: rgba(255, 255, 255, 0.72) !important;">
                    An internationally recognized architecture and interior design practice dedicated to creating bespoke residences, commercial landmarks, and sensory environments.
                </p>
                
                <div class="footer-social-wrapper">
                    <div class="footer-social-title" style="color: rgba(255, 255, 255, 0.5) !important;">CONNECT WITH US</div>
                    <div class="social-links" id="magneticSocialLinks">
                        <a href="https://www.instagram.com/giltedgearchitects" target="_blank" rel="noopener noreferrer" class="social-icon magnetic-item" aria-label="Instagram" data-tooltip="Instagram" style="background: rgba(255, 255, 255, 0.05) !important; border: 1px solid rgba(255, 255, 255, 0.15) !important; color: #FFFFFF !important;">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="https://www.pinterest.com/giltedgearchitects" target="_blank" rel="noopener noreferrer" class="social-icon magnetic-item" aria-label="Pinterest" data-tooltip="Pinterest" style="background: rgba(255, 255, 255, 0.05) !important; border: 1px solid rgba(255, 255, 255, 0.15) !important; color: #FFFFFF !important;">
                            <i class="fa-brands fa-pinterest-p"></i>
                        </a>
                        <a href="https://www.linkedin.com/company/giltedgearchitects" target="_blank" rel="noopener noreferrer" class="social-icon magnetic-item" aria-label="LinkedIn" data-tooltip="LinkedIn" style="background: rgba(255, 255, 255, 0.05) !important; border: 1px solid rgba(255, 255, 255, 0.15) !important; color: #FFFFFF !important;">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                        <a href="https://www.houzz.com" target="_blank" rel="noopener noreferrer" class="social-icon magnetic-item" aria-label="Houzz" data-tooltip="Houzz" style="background: rgba(255, 255, 255, 0.05) !important; border: 1px solid rgba(255, 255, 255, 0.15) !important; color: #FFFFFF !important;">
                            <i class="fa-brands fa-houzz"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Studio Column -->
            <div class="col-6 col-md-3 col-lg-2">
                <div class="footer-col-title" style="color: #D4955B !important;">STUDIO</div>
                <ul class="footer-links">
                    <li><a href="about" class="footer-alive-link" style="color: rgba(255, 255, 255, 0.75) !important;">About Us</a></li>
                    <li><a href="about#about-philosophy" class="footer-alive-link" style="color: rgba(255, 255, 255, 0.75) !important;">Philosophy</a></li>
                    <li><a href="architecture" class="footer-alive-link" style="color: rgba(255, 255, 255, 0.75) !important;">Architecture</a></li>
                    <li><a href="interior-design" class="footer-alive-link" style="color: rgba(255, 255, 255, 0.75) !important;">Interiors</a></li>
                    <li><a href="gallery" class="footer-alive-link" style="color: rgba(255, 255, 255, 0.75) !important;">Projects</a></li>
                    <li><a href="testimonials" class="footer-alive-link" style="color: rgba(255, 255, 255, 0.75) !important;">Testimonials</a></li>
                    <li><a href="./#faqs" class="footer-alive-link" style="color: rgba(255, 255, 255, 0.75) !important;">Frequently Asked Questions</a></li>
                    <li><a href="careers" class="footer-alive-link" style="color: rgba(255, 255, 255, 0.75) !important;">Careers & Openings</a></li>
                    <li><a href="job-enquiry" class="footer-alive-link" style="color: rgba(255, 255, 255, 0.75) !important;">Job Enquiry & Apply</a></li>
                    <li><a href="contact" class="footer-alive-link" style="color: rgba(255, 255, 255, 0.75) !important;">Contact Us</a></li>
                    <li><a href="./#partners" class="footer-alive-link" style="color: rgba(255, 255, 255, 0.75) !important;">Collaborators</a></li>
                </ul>
            </div>

            <!-- Practice Areas Column -->
            <div class="col-6 col-md-3 col-lg-2">
                <div class="footer-col-title" style="color: #D4955B !important;">PRACTICE</div>
                <ul class="footer-links">
                    <li><a href="architecture#architecture-services-detail" class="footer-alive-link" style="color: rgba(255, 255, 255, 0.75) !important;">Residences</a></li>
                    <li><a href="architecture#architecture-services-detail" class="footer-alive-link" style="color: rgba(255, 255, 255, 0.75) !important;">Landmarks</a></li>
                    <li><a href="interior-design#interior-services-detail" class="footer-alive-link" style="color: rgba(255, 255, 255, 0.75) !important;">Interiors</a></li>
                    <li><a href="interior-design#interior-services-detail" class="footer-alive-link" style="color: rgba(255, 255, 255, 0.75) !important;">Joinery & Detail</a></li>
                    <li><a href="architecture#architecture-services-detail" class="footer-alive-link" style="color: rgba(255, 255, 255, 0.75) !important;">Master Planning</a></li>
                </ul>
            </div>

            <!-- Location Map & Contact Column -->
            <div class="col-md-12 col-lg-4">
                <div class="footer-col-title d-flex justify-content-between align-items-center" style="color: #D4955B !important;">
                    <span>LOCATION & MAP</span>
                    <span class="badge bg-gold-subtle text-gold px-2 py-1 fs-xs text-uppercase fw-normal letter-spacing-1" style="background: rgba(212, 149, 91, 0.15) !important; color: #D4955B !important; border: 1px solid rgba(212, 149, 91, 0.3) !important;">Jaipur HQ</span>
                </div>
                
                <!-- Interactive Location Map Card -->
                <div class="footer-map-card" style="background: rgba(255, 255, 255, 0.04) !important; border: 1px solid rgba(212, 175, 55, 0.25) !important;">
                    <div class="footer-map-header">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-location-dot text-gold fs-6"></i>
                            <span class="footer-map-address" style="color: rgba(255, 255, 255, 0.88) !important;"><?= htmlspecialchars($siteSettings['office_address']); ?></span>
                        </div>
                        <a href="https://maps.google.com/?q=D-8+Kalwar+Scheme+Gopal+Bari+Jaipur" target="_blank" rel="noopener noreferrer" class="map-external-btn" title="Open in Google Maps" style="color: #D4955B !important;">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </a>
                    </div>

                    <div class="footer-map-frame-wrap position-relative" style="border: 1px solid rgba(255, 255, 255, 0.12) !important;">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3557.658826978438!2d75.78912!3d26.91896!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396db40a7677fa8f%3A0x867085b736b47c94!2sGopal%20Bari%2C%20Jaipur%2C%20Rajasthan%20302001!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin" 
                            width="100%" 
                            height="150" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade" 
                            title="Gilt Edge Architects Jaipur HQ Map">
                        </iframe>
                        <div class="map-interactive-overlay">
                            <a href="https://maps.google.com/?q=D-8+Kalwar+Scheme+Gopal+Bari+Jaipur" target="_blank" rel="noopener noreferrer" class="btn-map-directions">
                                <i class="fa-solid fa-diamond-turn-right me-1"></i> Get Directions
                            </a>
                        </div>
                    </div>

                    <div class="footer-contact-actions">
                        <a href="mailto:<?= htmlspecialchars($siteSettings['contact_email']); ?>" class="footer-contact-badge copy-trigger" data-copy="<?= htmlspecialchars($siteSettings['contact_email']); ?>" title="Click to copy email" style="background: rgba(255, 255, 255, 0.04) !important; border: 1px solid rgba(255, 255, 255, 0.08) !important; color: rgba(255, 255, 255, 0.85) !important;">
                            <i class="fa-solid fa-envelope text-gold"></i>
                            <span class="text-truncate"><?= htmlspecialchars($siteSettings['contact_email']); ?></span>
                            <i class="fa-solid fa-copy copy-icon ms-auto"></i>
                        </a>
                        <a href="tel:<?= htmlspecialchars($siteSettings['contact_phone']); ?>" class="footer-contact-badge" title="Call studio" style="background: rgba(255, 255, 255, 0.04) !important; border: 1px solid rgba(255, 255, 255, 0.08) !important; color: rgba(255, 255, 255, 0.85) !important;">
                            <i class="fa-solid fa-phone text-gold"></i>
                            <span><?= htmlspecialchars($siteSettings['contact_phone']); ?></span>
                            <i class="fa-solid fa-arrow-up-right-from-square ms-auto opacity-50 fs-xs"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Copyright & Legal Bar -->
        <div class="footer-bottom" style="border-top: 1px solid rgba(255, 255, 255, 0.1) !important; color: rgba(255, 255, 255, 0.65) !important;">
            <div class="d-flex align-items-center gap-3">
                <span class="footer-copyright-text" style="color: rgba(255, 255, 255, 0.65) !important;">
                    © <?= date('Y'); ?> <?= htmlspecialchars($siteSettings['brand_name']); ?> <?= htmlspecialchars($siteSettings['sub_brand']); ?>. All Rights Reserved.
                </span>
            </div>
            <div class="footer-bottom-links">
                <a href="privacy-policy" class="footer-alive-link" style="color: rgba(255, 255, 255, 0.75) !important;">Privacy Policy</a>
                <span class="bullet-dot" style="color: rgba(212, 175, 55, 0.5) !important;">•</span>
                <a href="terms-of-service" class="footer-alive-link" style="color: rgba(255, 255, 255, 0.75) !important;">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>

<!-- Global Project Detail Modal -->
<?php require_once __DIR__ . '/project_modal.php'; ?>

<!-- Floating Action Button (FAB) -->
<a href="#top" class="floating-action-btn" id="floatingActionBtn" aria-label="Back to Top">
    <i class="fa-solid fa-arrow-up"></i>
    <span class="fab-tooltip">TOP OF PAGE</span>
</a>

<!-- Bootstrap 5 JavaScript Bundle CDN (Deferred for Core Web Vitals) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous" defer></script>

<!-- Custom Main JavaScript (Deferred) -->
<script src="assets/js/main.js" defer></script>

</body>
</html>


