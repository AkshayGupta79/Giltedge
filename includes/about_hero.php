<!-- About Page Hero Section (Home Page Warm Light Theme) -->
<section class="about-hero-section py-5 pt-lg-7 pb-lg-6" id="about-hero">
    <div class="container">
        <!-- Breadcrumb Navigation -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb arch-breadcrumb text-uppercase">
                <li class="breadcrumb-item"><a href="./">HOME</a></li>
                <li class="breadcrumb-item active" aria-current="page">ABOUT US</li>
            </ol>
        </nav>

        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="section-label">SERVICE-ORIENTED CONSULTING • 36 YEARS COMBINED EXPERIENCE</div>
                
                <h1 class="about-hero-title section-title mb-4">
                    <span class="d-block">ABOUT</span>
                    <span class="d-block text-muted">GILT EDGE</span>
                    <span class="d-block text-accent font-serif-italic">ARCHITECTS.</span>
                </h1>

                <p class="section-desc mb-4 lead pe-lg-4">
                    <strong>Gilt Edge Architects</strong> is a service-oriented architectural consulting firm dedicated to creating thoughtful, functional, and distinctive spaces through architecture, interior design, landscape development, and strategic space planning.
                </p>

                <p class="text-muted mb-5 pe-lg-4 lh-lg">
                    With <strong>36 years of combined experience</strong>, our team has worked across diverse industry verticals including <strong>Hospitality, Telecom, Education, Manufacturing, Real Estate, Finance, Trusts & NGOs, and HNIs</strong>. Our approach combines professional expertise, creative thinking, and a deep understanding of each client's vision and requirements.
                </p>

                <div class="d-flex flex-wrap align-items-center gap-3">
                    <a href="#about-expertise" class="btn-premium btn-accent">
                        OUR EXPERTISE <i class="fa-solid fa-arrow-down btn-icon-arrow ms-2"></i>
                    </a>
                    <a href="#about-philosophy" class="btn-premium btn-outline-dark">
                        OUR PHILOSOPHY <i class="fa-solid fa-arrow-right btn-icon-arrow ms-2"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="arch-hero-image-container position-relative rounded-lg overflow-hidden shadow-md">
                    <?php 
                    $aboutHeroAlt = !empty($aboutHero['image_alt']) 
                        ? $aboutHero['image_alt'] 
                        : ('Gilt Edge Architects — ' . trim(($aboutHero['headline_line1'] ?? 'Architectural Practice') . ' ' . ($aboutHero['headline_line2'] ?? '')));
                    ?>
                    <img src="<?= htmlspecialchars($aboutHero['image_path']); ?>" alt="<?= htmlspecialchars($aboutHeroAlt); ?>" class="img-fluid w-100 object-fit-cover arch-hero-img">
                    <div class="arch-hero-image-badge position-absolute bottom-0 start-0 p-4 w-100 bg-white-glass d-flex justify-content-between align-items-center border-top border-subtle">
                        <div>
                            <span class="d-block text-accent text-uppercase tracking-wider x-small fw-bold">CONSULTING PRACTICE</span>
                            <span class="text-heading font-serif h5 mb-0">Gilt Edge Studio</span>
                        </div>
                        <span class="badge bg-terracotta-subtle text-accent font-sans px-3 py-2">36 YEARS EXP.</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Studio Metrics Strip -->
        <div class="arch-stats-strip mt-5 pt-5 border-top border-subtle">
            <div class="row g-4 text-center text-md-start">
                <?php foreach ($aboutHero['stats'] as $stat): ?>
                    <div class="col-6 col-md-3">
                        <div class="arch-stat-card p-4 rounded-md bg-white border border-subtle h-100 shadow-sm">
                            <h2 class="stat-value font-serif text-accent mb-1 display-6 fw-bold"><?= htmlspecialchars($stat['value']); ?></h2>
                            <p class="stat-label text-uppercase text-muted small mb-0 tracking-wider"><?= htmlspecialchars($stat['label']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
