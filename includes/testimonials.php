<!-- Client Testimonials Section -->
<section class="testimonials-section" id="testimonials">
    <div class="container">
        <!-- Section Header -->
        <div class="d-flex flex-wrap align-items-end justify-content-between mb-5 reveal-on-scroll">
            <div>
                <div class="section-label">CLIENT STORIES</div>
                <h2 class="editorial-heading section-title mb-0">What Our Clients Say</h2>
            </div>
            <!-- Slider Navigation Controls -->
            <div class="testimonial-controls mt-3 mt-md-0">
                <button class="control-btn" id="testimonialPrev" aria-label="Previous Testimonial">
                    <i class="fa-solid fa-arrow-left"></i>
                </button>
                <span class="fw-semibold small text-muted px-2" id="testimonialCounter">01 / 03</span>
                <button class="control-btn" id="testimonialNext" aria-label="Next Testimonial">
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- Testimonial Slider Wrapper -->
        <div class="row reveal-on-scroll">
            <div class="col-lg-10 mx-auto">
                <div id="testimonialSliderContainer">
                    <?php foreach ($testimonials as $index => $testimonial): ?>
                        <div class="testimonial-card-item" style="<?= $index > 0 ? 'display: none;' : ''; ?>">
                            <div class="testimonial-card">
                                <div class="quote-icon">“</div>
                                <blockquote class="testimonial-quote">
                                    "<?= htmlspecialchars($testimonial['quote']); ?>"
                                </blockquote>
                                <div class="testimonial-author-meta">
                                    <div class="author-avatar">
                                        <?= htmlspecialchars(strtoupper(substr($testimonial['author'], 0, 1))); ?>
                                    </div>
                                    <div>
                                        <div class="author-name"><?= htmlspecialchars($testimonial['author']); ?></div>
                                        <div class="author-title"><?= htmlspecialchars($testimonial['title']); ?></div>
                                        <span class="project-tag"><?= htmlspecialchars($testimonial['project_type']); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

    </div>
</section>
