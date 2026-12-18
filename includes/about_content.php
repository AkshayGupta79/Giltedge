<!-- Industry Verticals Worked Across (Home Page Warm Cream Theme) -->
<section class="py-6 bg-cream position-relative border-top border-subtle" id="about-verticals">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <div class="section-label justify-content-center">DIVERSE INDUSTRY VERTICALS</div>
                <h2 class="editorial-heading section-title mb-3">Industry Sectors We Serve</h2>
                <p class="section-desc mx-auto lead">
                    With <strong>36 years of combined experience</strong>, our team has delivered architectural, interior, and space planning solutions across key industry verticals.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($aboutVerticals as $vertical): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="arch-philosophy-card p-4 rounded-md bg-white border border-subtle h-100 position-relative shadow-sm hover-lift">
                        <div class="philosophy-icon text-accent mb-3 fs-2">
                            <i class="fa-solid <?= htmlspecialchars($vertical['icon']); ?>"></i>
                        </div>
                        <h4 class="text-heading font-serif h5 mb-2"><?= htmlspecialchars($vertical['title']); ?></h4>
                        <p class="text-muted small mb-0 lh-lg"><?= htmlspecialchars($vertical['description']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Multidisciplinary Capabilities & Core Consultancy (Home Page Ivory Theme) -->
<section class="py-6 bg-ivory position-relative border-top border-subtle" id="about-expertise">
    <div class="container">
        <div class="row align-items-end mb-5">
            <div class="col-lg-8">
                <div class="section-label">MULTIDISCIPLINARY CAPABILITIES</div>
                <h2 class="editorial-heading section-title mb-3">Our Expertise & Spectrum of Projects</h2>
                <p class="section-desc mb-0">
                    Consultancy has remained at the core of our practice since our inception. We believe that every successful project begins with a clear understanding of its purpose, context, people, and possibilities.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="#footer" class="btn-premium btn-accent">
                    INQUIRE CONSULTANCY <i class="fa-solid fa-arrow-right btn-icon-arrow ms-2"></i>
                </a>
            </div>
        </div>

        <!-- Consultancy Core Focus Card -->
        <div class="p-5 mb-5 rounded-lg bg-white border border-subtle shadow-sm">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge bg-cream text-accent border border-subtle px-3 py-2 text-uppercase tracking-wider small fw-bold mb-3 d-inline-block">FOUNDATIONAL PRACTICE</span>
                    <h3 class="font-serif text-heading h3 mb-3">Consultancy at the Core of Design</h3>
                    <p class="text-muted lh-lg mb-0">
                        From initial planning and architectural design to interiors, exteriors, and space transformation, we provide a comprehensive design approach tailored to each project. We integrate architectural consulting, interior design, landscape development, and strategic space planning into a seamless, unified workflow.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="p-4 bg-cream rounded-md border border-subtle text-center">
                        <div class="font-serif text-accent display-6 fw-bold mb-1">360°</div>
                        <div class="text-uppercase text-muted small tracking-wider fw-bold">Comprehensive Design Approach</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Project Expertise Grid -->
        <div class="row g-4">
            <?php foreach ($aboutExpertise as $index => $item): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="arch-discipline-card p-4 bg-white border border-subtle rounded-md h-100 d-flex flex-column justify-content-between position-relative shadow-sm hover-border-terracotta">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="service-number font-sans text-accent fs-5 fw-bold"><?= sprintf('%02d', $index + 1); ?></span>
                                <span class="badge bg-cream text-muted px-3 py-2 border border-subtle tracking-wider x-small"><?= htmlspecialchars($item['tag']); ?></span>
                            </div>
                            <h3 class="text-heading font-serif h5 mb-3"><?= htmlspecialchars($item['title']); ?></h3>
                            <p class="text-muted small mb-3 lh-lg"><?= htmlspecialchars($item['description']); ?></p>
                        </div>
                        <div class="pt-3 border-top border-subtle">
                            <span class="text-uppercase text-muted tracking-wider x-small fw-bold">TAILORED SOLUTIONS</span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Design That Transforms Spaces & Facelifts (Home Page Warm Cream Theme) -->
<section class="py-6 bg-cream position-relative border-top border-subtle" id="about-facelift">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <div class="section-label justify-content-center">TRANSFORMATIVE DESIGN</div>
                <h2 class="editorial-heading section-title mb-3">Design That Transforms Spaces</h2>
                <p class="section-desc mx-auto">
                    Enhancing character, functionality, and visual identity for both new developments and existing structures.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Exterior Remodelling Card -->
            <div class="col-lg-6">
                <div class="p-5 rounded-lg bg-white border border-subtle shadow-sm h-100 d-flex flex-column justify-content-between hover-lift">
                    <div>
                        <div class="philosophy-icon text-accent mb-4 fs-2">
                            <i class="fa-solid fa-wand-magic-sparkles"></i>
                        </div>
                        <h3 class="font-serif text-heading h4 mb-3">Exterior Remodelling & Architectural Facelift</h3>
                        <p class="text-muted lh-lg mb-4">
                            <?= nl2br(htmlspecialchars($aboutPhilosophy['transform_note'] ?? 'Exterior remodelling and architectural facelift form an integral part of our design expertise. Our architects, designers, and consultants bring together technical knowledge and creative vision to transform both new and existing spaces—enhancing their character, functionality, and visual identity.')); ?>
                        </p>
                    </div>
                    <div class="pt-4 border-top border-subtle d-flex justify-content-between align-items-center">
                        <span class="badge bg-cream text-accent border border-subtle px-3 py-2 text-uppercase tracking-wider x-small fw-bold">FACELIFT EXPERTISE</span>
                        <span class="text-muted small">New & Existing Spaces</span>
                    </div>
                </div>
            </div>

            <!-- Deeply Personal Design Card -->
            <div class="col-lg-6">
                <div class="p-5 rounded-lg bg-white border border-subtle shadow-sm h-100 d-flex flex-column justify-content-between hover-lift">
                    <div>
                        <div class="philosophy-icon text-accent mb-4 fs-2">
                            <i class="fa-solid fa-user-gear"></i>
                        </div>
                        <h3 class="font-serif text-heading h4 mb-3">Design That Is Deeply Personal</h3>
                        <p class="text-muted lh-lg mb-4">
                            <?= nl2br(htmlspecialchars($aboutPhilosophy['personal_note'] ?? 'We understand that design is deeply personal. Every client brings a unique perspective, aspiration, and way of experiencing a space. Our role is to understand that thought process and translate it into design solutions that are both distinctive and purposeful.')); ?>
                        </p>
                    </div>
                    <div class="pt-4 border-top border-subtle d-flex justify-content-between align-items-center">
                        <span class="badge bg-cream text-accent border border-subtle px-3 py-2 text-uppercase tracking-wider x-small fw-bold">CLIENT CENTRIC</span>
                        <span class="text-muted small">Distinctive & Purposeful</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Philosophy & Core Objective Section (Signature Editorial Callout) -->
<section class="py-6 bg-ivory position-relative border-top border-subtle" id="about-philosophy">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="p-5 p-lg-6 bg-cream border border-subtle rounded-lg shadow-md position-relative overflow-hidden">
                    <div class="section-label mb-3">OUR GUIDING PHILOSOPHY</div>
                    
                    <h2 class="editorial-heading section-title mb-4">
                        The Harmony of Vision & Execution
                    </h2>

                    <blockquote class="blockquote font-serif text-heading fs-4 lh-base mb-5 border-start border-accent border-4 ps-4">
                        "<?= htmlspecialchars($aboutPhilosophy['core_belief'] ?? 'At Gilt Edge Architects, we believe great design is created through the balance of vision, functionality, aesthetics, and thoughtful execution.'); ?>"
                    </blockquote>

                    <!-- Signature Objective Box -->
                    <div class="p-4 p-lg-5 bg-white rounded-md border border-subtle shadow-sm mt-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="badge bg-terracotta-subtle text-accent px-3 py-2 font-sans tracking-wider text-uppercase fw-bold x-small">OUR MISSION</span>
                            <span class="text-muted small text-uppercase tracking-wider">CORE OBJECTIVE</span>
                        </div>
                        <h3 class="font-serif text-heading h4 mb-2">Our Objective Is Simple</h3>
                        <p class="text-accent font-serif-italic lead mb-0">
                            "<?= htmlspecialchars($aboutPhilosophy['objective'] ?? 'To understand your vision, add creative design thinking, and transform your dreams into meaningful spaces.'); ?>"
                        </p>
                    </div>

                    <div class="mt-5 pt-4 border-top border-subtle d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="font-serif fw-bold text-heading">GILT EDGE ARCHITECTS</span>
                            <span class="text-muted">•</span>
                            <span class="text-muted small text-uppercase tracking-wider">CONSULTING STUDIO</span>
                        </div>
                        <a href="#footer" class="btn-premium btn-accent">
                            START YOUR VISION <i class="fa-solid fa-arrow-right btn-icon-arrow ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
