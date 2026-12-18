<!-- Gallery Section (Home Page Curated Works Showcase) -->
<section class="gallery-section" id="gallery">
    <div class="container">
        <!-- Section Header -->
        <div class="d-flex flex-wrap align-items-end justify-content-between mb-4 reveal-on-scroll">
            <div>
                <div class="section-label">SELECTED WORKS</div>
                <h2 class="editorial-heading section-title mb-0">Featured Architecture &amp; Interiors</h2>
            </div>
            <div class="mt-3 mt-md-0 d-flex flex-column align-items-md-end gap-2">
                <p class="section-desc mb-0 max-width-500 text-md-end">A curated portfolio of architectural monuments, luxury private residences, and bespoke spatial interiors.</p>
                <a href="gallery" class="btn-premium btn-accent">
                    EXPLORE FULL GALLERY <i class="fa-solid fa-arrow-right btn-icon-arrow ms-2"></i>
                </a>
            </div>
        </div>

        <!-- Interactive Category Filter Ribbon -->
        <div class="d-flex justify-content-center justify-content-md-start mb-5 reveal-on-scroll">
            <div class="gallery-filter-nav" role="tablist" aria-label="Portfolio Category Filters">
                <button type="button" class="gallery-filter-btn active" data-filter="all">All Works</button>
                <button type="button" class="gallery-filter-btn" data-filter="architecture">Architecture &amp; Villas</button>
                <button type="button" class="gallery-filter-btn" data-filter="interior">Bespoke Interiors</button>
                <button type="button" class="gallery-filter-btn" data-filter="commercial">Commercial Landmarks</button>
            </div>
        </div>

        <!-- Editorial Projects Grid -->
        <div class="row g-4" id="homeGalleryGrid">
            <?php 
            // Display top 6 featured projects for home page preview
            $homeGalleryProjects = array_slice($galleryProjects, 0, 6);
            foreach ($homeGalleryProjects as $index => $project): 
                $catLower = strtolower($project['category'] ?? '');
                $srvLower = strtolower($project['service'] ?? '');
                
                // Determine clean filter category slug
                $filterTag = 'architecture';
                if (strpos($catLower, 'interior') !== false || strpos($srvLower, 'interior') !== false || strpos($catLower, 'joinery') !== false) {
                    $filterTag = 'interior';
                } elseif (strpos($catLower, 'commercial') !== false || strpos($srvLower, 'commercial') !== false) {
                    $filterTag = 'commercial';
                }

                $projectAlt = !empty($project['image_alt']) 
                    ? $project['image_alt'] 
                    : ($project['title'] . ' — ' . $project['category'] . ' | Gilt Edge Architects');
                
                // Dynamic grid column sizing (asymmetrical editorial flow)
                $colClass = ($index === 0 || $index === 3) ? 'col-lg-8 col-md-12' : 'col-lg-4 col-md-6';
            ?>
                <div class="<?= $colClass; ?> gallery-project-col reveal-on-scroll" data-category="<?= htmlspecialchars($filterTag); ?>">
                    <a href="gallery#gallery-content" class="gallery-card d-block text-decoration-none">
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
                                <div class="gallery-meta-strip">
                                    <span class="gallery-category badge bg-terracotta text-white"><?= htmlspecialchars($project['category']); ?></span>
                                    <?php if (!empty($project['area'])): ?>
                                        <span class="gallery-scale-badge"><?= htmlspecialchars($project['area']); ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($project['year'])): ?>
                                        <span class="text-white-50 small"><?= htmlspecialchars($project['year']); ?></span>
                                    <?php endif; ?>
                                </div>
                                <h3 class="gallery-title font-serif h4 text-white mb-1"><?= htmlspecialchars($project['title']); ?></h3>
                                <div class="gallery-location small text-white-50"><?= htmlspecialchars($project['location']); ?></div>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Bottom CTA Bar -->
        <div class="text-center mt-5 pt-4">
            <a href="gallery" class="btn-premium btn-outline-dark px-5">
                VIEW ALL MONUMENTS &amp; BESPOKE INTERIORS <i class="fa-solid fa-arrow-right btn-icon-arrow ms-2"></i>
            </a>
        </div>
    </div>
</section>
