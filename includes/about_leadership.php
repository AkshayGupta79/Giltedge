<!-- Founders & Leadership Introduction Section (Home Page Warm Cream Theme) -->
<section class="py-6 bg-cream position-relative border-top border-subtle" id="about-leadership">
    <div class="container">
        <!-- Section Header -->
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <div class="section-label justify-content-center">STUDIO LEADERSHIP & FOUNDERS</div>
                <h2 class="editorial-heading section-title mb-3">INTRODUCTION.</h2>
                <p class="section-desc mx-auto lead">
                    Spearheaded by visionaries with over 36 years of combined expertise in architecture consulting, structural precision, and spatial art direction.
                </p>
            </div>
        </div>

        <!-- Founder Profiles Grid -->
        <div class="row g-4 justify-content-center mb-5">
            <?php foreach ($founders as $founder): ?>
                <div class="col-md-6 col-lg-5">
                    <div class="arch-discipline-card p-4 p-lg-5 bg-white border border-subtle rounded-lg h-100 text-center shadow-sm hover-lift hover-border-terracotta">
                        <div class="founder-photo-wrapper rounded-circle mx-auto mb-4">
                            <?php 
                            $founderAlt = !empty($founder['image_alt']) 
                                ? $founder['image_alt'] 
                                : ($founder['name'] . ' — ' . $founder['designation'] . ' | Gilt Edge Architects');
                            ?>
                            <img src="<?= htmlspecialchars($founder['image_path']); ?>" alt="<?= htmlspecialchars($founderAlt); ?>" class="founder-photo-img rounded-circle">
                        </div>
                        <h3 class="font-serif text-heading h3 mb-2"><?= htmlspecialchars($founder['name']); ?></h3>
                        <div class="text-accent font-sans x-small text-uppercase tracking-wider fw-bold mb-3"><?= htmlspecialchars($founder['designation']); ?></div>
                        <div class="d-flex justify-content-center gap-2 mb-4">
                            <span class="badge bg-cream text-dark-custom px-3 py-2 x-small tracking-wider"><?= htmlspecialchars($founder['education']); ?></span>
                            <span class="badge bg-terracotta-subtle text-accent px-3 py-2 x-small tracking-wider fw-bold"><?= htmlspecialchars($founder['experience']); ?></span>
                        </div>
                        <p class="text-muted small mb-0 lh-lg"><?= htmlspecialchars($founder['bio']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Studio Narrative & Origins Card -->
        <div class="p-5 rounded-lg bg-white border border-subtle shadow-sm mb-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge bg-terracotta-subtle text-accent px-3 py-2 text-uppercase tracking-wider x-small fw-bold"><?= htmlspecialchars($seniorTeam['intro_badge'] ?? 'FOUNDING STORY • EST. 2003'); ?></span>
                        <span class="text-dark-custom small fw-semibold">MNIT Jaipur Alumni</span>
                    </div>
                    <h3 class="font-serif text-heading h4 mb-3"><?= htmlspecialchars($seniorTeam['story_title'] ?? 'From Garage Vision to Industry Icon'); ?></h3>
                    <p class="text-muted lh-lg mb-4">
                        <?= nl2br(htmlspecialchars($seniorTeam['intro_text'] ?? '')); ?>
                    </p>
                    <?php if (!empty($seniorTeam['story_p2'])): ?>
                        <p class="text-muted lh-lg mb-0">
                            <?= nl2br(htmlspecialchars($seniorTeam['story_p2'])); ?>
                        </p>
                    <?php endif; ?>
                </div>
                <div class="col-lg-4">
                    <div class="p-4 bg-cream rounded-md border border-subtle text-center">
                        <div class="font-serif text-accent display-5 fw-bold mb-1"><?= htmlspecialchars($seniorTeam['team_count'] ?? '15+'); ?></div>
                        <div class="text-uppercase text-heading small tracking-wider fw-bold mb-2"><?= htmlspecialchars($seniorTeam['team_label'] ?? 'Consultants & Designers'); ?></div>
                        <div class="text-muted x-small tracking-wider">Multidisciplinary Architectural & Interior Practice</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Senior Team Highlight: Senior Consultant Shyam -->
        <?php $sc = $seniorTeam['senior_consultant'] ?? []; ?>
        <div class="p-4 p-lg-5 rounded-lg bg-cream border border-subtle shadow-sm">
            <div class="row align-items-center g-4">
                <div class="col-md-2 text-center">
                    <div class="mx-auto rounded-circle bg-white border border-subtle shadow-sm d-flex align-items-center justify-content-center" style="width: 90px; height: 90px;">
                        <i class="fa-solid fa-user-tie text-accent fs-1"></i>
                    </div>
                </div>
                <div class="col-md-10">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                        <div>
                            <span class="badge bg-terracotta-subtle text-accent px-3 py-1 font-sans x-small tracking-wider text-uppercase fw-bold">SENIOR CONSULTANT SPOTLIGHT</span>
                            <h4 class="font-serif text-heading h4 mt-2 mb-0"><?= htmlspecialchars($sc['name'] ?? 'Senior Consultant – Shyam'); ?></h4>
                        </div>
                        <span class="badge bg-white text-dark-custom border border-subtle px-3 py-2 x-small tracking-wider"><?= htmlspecialchars($sc['badge'] ?? 'ASSOCIATED SINCE INCEPTION (2003)'); ?></span>
                    </div>
                    <p class="text-muted lh-lg mb-0">
                        <?= nl2br(htmlspecialchars($sc['bio'] ?? '')); ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
