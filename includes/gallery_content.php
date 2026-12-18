<!-- Standalone Gallery Content Section with Multi-Faceted Filter Control Bar -->
<section class="gallery-section py-5 bg-ivory" id="gallery-content">
    <div class="container">
        
        <!-- Section Header -->
        <div class="d-flex flex-wrap align-items-end justify-content-between mb-5 reveal-on-scroll">
            <div>
                <div class="section-label">CURATED MONUMENTS</div>
                <h2 class="editorial-heading section-title mb-0">Project Gallery</h2>
            </div>
            <div class="mt-3 mt-md-0">
                <p class="section-desc mb-0 max-width-500">Filter our portfolio by project name, design category, tailored service, or architectural product element.</p>
            </div>
        </div>

        <!-- Filter Control Bar (Name/Type, Category, Service, Product) -->
        <div class="gallery-filter-card p-4 p-md-4 mb-5 rounded-lg border border-subtle bg-white shadow-sm" id="gallery-filters">
            <div class="row g-3 align-items-center">
                
                <!-- 1. Search by Name / Type -->
                <div class="col-12 col-lg-4">
                    <label for="gallerySearchInput" class="form-label x-small text-uppercase tracking-wider fw-bold text-muted mb-1">
                        <i class="fa-solid fa-magnifying-glass me-1 text-accent"></i> Search Name / Type
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-ivory border-end-0 text-muted"><i class="fa-solid fa-search"></i></span>
                        <input type="text" id="gallerySearchInput" class="form-control bg-ivory border-start-0 ps-0 shadow-none" placeholder="e.g. Glass Villa, Penthouse, Monolith...">
                    </div>
                </div>

<?php
// Extract dynamic filter options
$dynamicCategories = !empty($filterOptions['categories']) ? $filterOptions['categories'] : ['Architecture', 'Interior Design', 'Bespoke Spaces'];
$dynamicServices   = !empty($filterOptions['services']) ? $filterOptions['services'] : ['Residential Architecture', 'Custom Furniture & Joinery', 'Material & Art Curation', 'Hospitality Interiors'];
$dynamicProducts   = !empty($filterOptions['products']) ? $filterOptions['products'] : ['Glass Monoliths', 'Travertine & Stone', 'Custom Joinery', 'Sculptural Stairways', 'Steel & Metalwork'];
?>
                <!-- 2. Filter by Service -->
                <div class="col-12 col-md-6 col-lg-3">
                    <label for="galleryServiceFilter" class="form-label x-small text-uppercase tracking-wider fw-bold text-muted mb-1">
                        <i class="fa-solid fa-briefcase me-1 text-accent"></i> By Service
                    </label>
                    <select id="galleryServiceFilter" class="form-select bg-ivory shadow-none">
                        <option value="all">All Services (<?= count($galleryProjects); ?>)</option>
                        <?php foreach ($dynamicServices as $svc): ?>
                            <option value="<?= htmlspecialchars($svc); ?>"><?= htmlspecialchars($svc); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- 3. Filter by Product / Asset Type -->
                <div class="col-12 col-md-6 col-lg-3">
                    <label for="galleryProductFilter" class="form-label x-small text-uppercase tracking-wider fw-bold text-muted mb-1">
                        <i class="fa-solid fa-cube me-1 text-accent"></i> By Product / Element
                    </label>
                    <select id="galleryProductFilter" class="form-select bg-ivory shadow-none">
                        <option value="all">All Products / Elements</option>
                        <?php foreach ($dynamicProducts as $prd): ?>
                            <option value="<?= htmlspecialchars($prd); ?>"><?= htmlspecialchars($prd); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Reset Button & Results Count -->
                <div class="col-12 col-lg-2 d-flex flex-row flex-lg-column justify-content-between justify-content-lg-end align-items-lg-end gap-2 pt-lg-3">
                    <button type="button" id="resetGalleryFilters" class="btn btn-outline-dark btn-sm rounded-pill w-100 fw-semibold">
                        <i class="fa-solid fa-rotate-left me-1"></i> Reset Filters
                    </button>
                </div>

            </div>

            <!-- 4. Filter Pills by Category (Dynamic from DB) -->
            <div class="mt-4 pt-3 border-top border-subtle d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex flex-wrap align-items-center gap-2 gallery-category-pills" id="galleryCategoryPills">
                    <button type="button" class="btn btn-category-pill active" data-category="all">
                        ALL WORK
                    </button>
                    <?php foreach ($dynamicCategories as $cat): ?>
                        <button type="button" class="btn btn-category-pill" data-category="<?= htmlspecialchars($cat); ?>">
                            <?= strtoupper(htmlspecialchars($cat)); ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <div class="text-muted x-small fw-semibold tracking-wider text-uppercase" id="galleryResultsCounter">
                    SHOWING <span id="visibleProjectsCount" class="text-accent fw-bold"><?= count($galleryProjects); ?></span> PROJECTS
                </div>
            </div>
        </div>

        <!-- Asymmetrical Editorial Gallery Grid -->
        <div class="row g-4" id="galleryGridContainer">
            <?php foreach ($galleryProjects as $project): ?>
                <div class="<?= htmlspecialchars($project['size_class']); ?> gallery-item reveal-on-scroll"
                     data-title="<?= htmlspecialchars(strtolower($project['title'])); ?>"
                     data-category="<?= htmlspecialchars($project['category']); ?>"
                     data-service="<?= htmlspecialchars($project['service']); ?>"
                     data-product="<?= htmlspecialchars($project['product_type']); ?>">
                    
                    <div class="gallery-card shadow-sm rounded-md overflow-hidden position-relative group-hover-zoom"
                         data-bs-toggle="modal" 
                         data-bs-target="#projectDetailModal"
                         data-project-number="<?= htmlspecialchars($project['number']); ?>"
                         data-project-title="<?= htmlspecialchars($project['title']); ?>"
                         data-project-category="<?= htmlspecialchars($project['category']); ?>"
                         data-project-service="<?= htmlspecialchars($project['service']); ?>"
                         data-project-product="<?= htmlspecialchars($project['product_type']); ?>"
                         data-project-location="<?= htmlspecialchars($project['location']); ?>"
                         data-project-year="<?= htmlspecialchars($project['year']); ?>"
                         data-project-area="<?= htmlspecialchars($project['area']); ?>"
                         data-project-image="<?= htmlspecialchars($project['image_path']); ?>"
                         data-project-desc="<?= htmlspecialchars($project['description']); ?>"
                         data-project-alt="<?= htmlspecialchars(!empty($project['image_alt']) ? $project['image_alt'] : ($project['title'] . ' — ' . $project['category'] . ' | Gilt Edge Architects')); ?>"
                         role="button">
                        
                        <div class="gallery-image-wrapper">
                            <?php 
                            $projectAlt = !empty($project['image_alt']) 
                                ? $project['image_alt'] 
                                : ($project['title'] . ' — ' . $project['category'] . ' | Gilt Edge Architects');
                            ?>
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
                                    <span class="badge bg-dark-glass text-white font-sans x-small px-2 py-1"><?= htmlspecialchars($project['product_type']); ?></span>
                                </div>
                                <h3 class="gallery-title font-serif h4 text-white mb-1"><?= htmlspecialchars($project['title']); ?></h3>
                                <div class="gallery-location small text-white-50">
                                    <i class="fa-solid fa-location-dot me-1 text-accent"></i> <?= htmlspecialchars($project['location']); ?> • <?= htmlspecialchars($project['year']); ?>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Empty State Alert (Hidden by default) -->
        <div id="galleryEmptyState" class="text-center py-5 d-none">
            <div class="bg-white p-5 rounded-lg border border-subtle max-width-600 mx-auto shadow-sm">
                <i class="fa-solid fa-folder-open text-muted display-4 mb-3"></i>
                <h4 class="font-serif fw-bold mb-2">No Matching Projects Found</h4>
                <p class="text-muted small mb-4">Try adjusting your search keywords, category pills, service selection, or product filters.</p>
                <button type="button" class="btn-premium btn-accent" id="clearEmptyFilters">
                    CLEAR ALL FILTERS <i class="fa-solid fa-rotate-left ms-2"></i>
                </button>
            </div>
        </div>

    </div>
</section>

