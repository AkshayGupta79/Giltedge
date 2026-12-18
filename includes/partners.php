<!-- Our Partners Section -->
<section class="partners-section" id="partners">
    <div class="container">
        <div class="row align-items-center mb-5 reveal-on-scroll">
            <div class="col-lg-6">
                <div class="section-label">OUR COLLABORATORS</div>
                <h2 class="editorial-heading section-title mb-0">Building with Trusted Partners</h2>
            </div>
            <div class="col-lg-6">
                <p class="section-desc mb-0">We collaborate with premier international fabricators, lighting artisans, structural engineers, and luxury material purveyors.</p>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            <?php foreach ($partners as $partner): ?>
                <div class="col-6 col-md-4 col-lg-2-4 reveal-on-scroll">
                    <div class="partner-card">
                        <h4 class="partner-name"><?= htmlspecialchars($partner['name']); ?></h4>
                        <div class="partner-tagline"><?= htmlspecialchars($partner['tagline']); ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
