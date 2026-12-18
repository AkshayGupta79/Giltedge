<!-- Client Testimonials & Endorsements Content Section -->
<section class="testimonials-page-content py-5 py-lg-6 bg-cream position-relative" id="testimonials-grid">
    <div class="container">
        
        <!-- Section Header & Category Filter Bar -->
        <div class="text-center max-width-700 mx-auto mb-5 reveal-on-scroll">
            <div class="section-label">CURATED CLIENT REVIEWS</div>
            <h2 class="editorial-heading section-title mb-3">Authentic Experiences & Endorsements</h2>
            <p class="section-desc text-muted">
                Explore unfiltered impressions from private homeowners, corporate directors, and hospitality visionaries who collaborated with Gilt Edge Architects.
            </p>

            <!-- Ultra-Premium Category Filter Pills Tray -->
            <div class="filter-tray-wrapper mt-4 mb-2">
                <div class="d-inline-flex flex-wrap justify-content-center gap-2 p-2 testimonial-filter-container shadow-sm">
                    <button type="button" class="btn btn-category-pill active" data-filter="all">
                        <i class="fa-solid fa-layer-group me-1 text-accent"></i> ALL STORIES
                    </button>
                    <button type="button" class="btn btn-category-pill" data-filter="architecture">
                        <i class="fa-solid fa-compass-drafting me-1"></i> ARCHITECTURE
                    </button>
                    <button type="button" class="btn btn-category-pill" data-filter="interior">
                        <i class="fa-solid fa-couch me-1"></i> LUXURY INTERIORS
                    </button>
                    <button type="button" class="btn btn-category-pill" data-filter="commercial">
                        <i class="fa-solid fa-hotel me-1"></i> HOSPITALITY & COMMERCIAL
                    </button>
                    <button type="button" class="btn btn-category-pill" data-filter="joinery">
                        <i class="fa-solid fa-gem me-1"></i> BESPOKE JOINERY
                    </button>
                </div>
            </div>
        </div>

        <!-- Featured Spotlight Testimonial -->
        <?php 
        $spotlight = null;
        foreach ($extendedTestimonials as $item) {
            if (!empty($item['is_spotlight'])) {
                $spotlight = $item;
                break;
            }
        }
        if (!$spotlight && !empty($extendedTestimonials)) {
            $spotlight = $extendedTestimonials[0];
        }
        ?>
        <?php if ($spotlight): ?>
            <div class="spotlight-testimonial-card mb-5 mb-lg-6 p-4 p-md-5 bg-white rounded-lg shadow-md reveal-on-scroll">
                <div class="row align-items-center g-4 g-lg-5">
                    
                    <!-- Left Column: Architectural Visual Box -->
                    <div class="col-lg-5 col-xl-4">
                        <div class="spotlight-img-wrap rounded-lg overflow-hidden position-relative shadow-sm">
                            <?php 
                            $spotlightAlt = !empty($spotlight['image_alt']) 
                                ? $spotlight['image_alt'] 
                                : ($spotlight['project_type'] . ' — ' . $spotlight['author'] . ' Client Spotlight | Gilt Edge Architects');
                            ?>
                            <img src="<?= htmlspecialchars($spotlight['project_image']); ?>" 
                                 alt="<?= htmlspecialchars($spotlightAlt); ?>" 
                                 class="spotlight-img" 
                                 onerror="this.onerror=null; this.src='assets/images/gallery/gallery_2.jpg';">
                            
                            <div class="spotlight-overlay-gradient"></div>
                            
                            <div class="spotlight-badge position-absolute top-0 start-0 m-3 px-3 py-1.5 bg-dark-glass text-white font-sans x-small text-uppercase tracking-wider rounded-pill border border-white-subtle">
                                <i class="fa-solid fa-crown me-1 text-gold"></i> FEATURED CASE STUDY
                            </div>
                            
                            <div class="spotlight-caption position-absolute bottom-0 start-0 w-100 p-3 p-md-4 text-white z-2">
                                <span class="d-block font-serif fs-5 fw-bold text-white mb-1"><?= htmlspecialchars($spotlight['project_type']); ?></span>
                                <span class="x-small text-gold text-uppercase tracking-wider font-sans fw-semibold">
                                    <i class="fa-solid fa-location-dot me-1"></i> <?= htmlspecialchars($spotlight['location']); ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Endorsement & Client Details -->
                    <div class="col-lg-7 col-xl-8">
                        <div class="spotlight-content ps-lg-2">
                            <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                                <div class="star-rating text-gold">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <span class="ms-2 fw-bold text-heading small font-sans">5.0 / 5.0 Rating</span>
                                </div>
                                <span class="verified-badge bg-gold-subtle text-accent px-3 py-1.5 rounded-pill small font-sans fw-semibold">
                                    <i class="fa-solid fa-circle-check me-1 text-accent"></i> Verified Client
                                </span>
                            </div>

                            <div class="quote-watermark mb-1">“</div>
                            <blockquote class="testimonial-quote fs-4 font-serif-italic mb-4 text-heading lh-base">
                                "<?= htmlspecialchars($spotlight['quote']); ?>"
                            </blockquote>

                            <div class="d-flex align-items-center justify-content-between pt-3 border-top border-subtle flex-wrap gap-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="author-avatar lg bg-accent-subtle text-accent fw-bold fs-5 shadow-xs">
                                        <?= htmlspecialchars(strtoupper(substr($spotlight['author'], 0, 1))); ?>
                                    </div>
                                    <div>
                                        <div class="author-name fs-5 fw-bold text-heading mb-0"><?= htmlspecialchars($spotlight['author']); ?></div>
                                        <div class="author-title text-muted small"><?= htmlspecialchars($spotlight['title']); ?></div>
                                    </div>
                                </div>
                                <div class="text-md-end">
                                    <span class="project-tag d-block text-accent fw-bold text-uppercase tracking-wider small"><?= htmlspecialchars($spotlight['project_type']); ?></span>
                                    <span class="text-muted x-small"><i class="fa-solid fa-location-dot me-1 text-gold"></i> <?= htmlspecialchars($spotlight['location']); ?> (<?= htmlspecialchars($spotlight['year']); ?>)</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        <?php endif; ?>

        <!-- Testimonial Grid Cards -->
        <div class="row g-4 g-lg-4" id="testimonialCardsContainer">
            <?php foreach ($extendedTestimonials as $testimonial): ?>
                <div class="col-lg-4 col-md-6 testimonial-grid-item" data-category="<?= htmlspecialchars($testimonial['category']); ?>">
                    <div class="testimonial-card h-100 p-4 p-lg-4 bg-white rounded-lg border border-subtle shadow-sm transition-all hover-lift d-flex flex-column justify-content-between">
                        
                        <div>
                            <!-- Top Meta Header -->
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="star-rating text-gold small">
                                    <?php for ($i = 0; $i < ($testimonial['rating'] ?? 5); $i++): ?>
                                        <i class="fa-solid fa-star"></i>
                                    <?php endfor; ?>
                                </div>
                                <span class="verified-badge bg-gold-subtle text-accent px-2.5 py-1 rounded-pill x-small font-sans fw-semibold">
                                    <i class="fa-solid fa-check me-1"></i> Verified
                                </span>
                            </div>

                            <!-- Quote Body -->
                            <div class="quote-watermark x-small mb-1">“</div>
                            <blockquote class="testimonial-quote font-serif-italic mb-4 text-heading fs-6 lh-base pe-2">
                                "<?= htmlspecialchars($testimonial['quote']); ?>"
                            </blockquote>
                        </div>

                        <!-- Author & Project Footer -->
                        <div class="testimonial-author-meta pt-3 border-top border-subtle mt-auto">
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <div class="author-avatar bg-cream text-accent fw-bold">
                                    <?= htmlspecialchars(strtoupper(substr($testimonial['author'], 0, 1))); ?>
                                </div>
                                <div>
                                    <div class="author-name text-heading fw-semibold fs-6 mb-0"><?= htmlspecialchars($testimonial['author']); ?></div>
                                    <div class="author-title text-muted x-small"><?= htmlspecialchars($testimonial['title']); ?></div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top border-dashed">
                                <span class="project-tag text-accent font-sans x-small fw-bold text-uppercase tracking-wider"><?= htmlspecialchars($testimonial['project_type']); ?></span>
                                <span class="text-muted x-small"><i class="fa-solid fa-location-dot me-1 text-accent"></i> <?= htmlspecialchars($testimonial['location']); ?></span>
                            </div>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Project Commission & Feedback Callout Banner -->
        <div class="testimonial-cta-box mt-5 mt-lg-6 p-4 p-md-5 rounded-lg text-white bg-dark position-relative overflow-hidden shadow-lg reveal-on-scroll">
            <div class="position-absolute top-0 end-0 opacity-10 p-5 pointer-events-none d-none d-md-block">
                <i class="fa-solid fa-building-columns display-1 text-gold"></i>
            </div>
            <div class="row align-items-center position-relative z-2">
                <div class="col-lg-8">
                    <span class="badge bg-gold text-dark px-3 py-2 font-sans mb-3 text-uppercase tracking-wider fw-bold">BEGIN YOUR COMMISSION</span>
                    <h3 class="font-serif display-6 mb-3 text-white">Ready to Shape Your Architectural Vision?</h3>
                    <p class="text-light opacity-75 lead mb-0 pe-lg-4">
                        Whether you are planning a private coastal residence, luxury commercial headquarters, or custom interior millwork, our team is ready to consult.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <a href="contact" class="btn-premium btn-accent btn-lg w-100 w-lg-auto">
                        START CONSULTATION <i class="fa-solid fa-arrow-right btn-icon-arrow ms-2"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Filter Interactivity Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterBtns = document.querySelectorAll('.testimonial-filter-container .btn-category-pill');
    const items = document.querySelectorAll('.testimonial-grid-item');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const filterValue = this.getAttribute('data-filter');

            items.forEach(item => {
                const itemCategory = item.getAttribute('data-category');
                if (filterValue === 'all' || itemCategory === filterValue) {
                    item.style.display = 'block';
                    item.style.opacity = '1';
                } else {
                    item.style.display = 'none';
                    item.style.opacity = '0';
                }
            });
        });
    });
});
</script>
