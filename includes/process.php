<?php
// Architectural Design Process Timeline Section
$processStepsData = isset($processSteps) ? $processSteps : (isset($repository) ? $repository->getHomeProcessSteps() : []);
?>
<section class="blueprint-timeline-section py-5 position-relative" id="home-process">
    <div class="container py-4">
        <!-- Section Header -->
        <div class="row align-items-end mb-5 reveal-on-scroll">
            <div class="col-lg-7">
                <div class="section-label text-accent font-semibold" style="letter-spacing: 2.5px; text-transform: uppercase;">
                    METHODOLOGY &amp; PRACTICE
                </div>
                <h2 class="editorial-heading section-title text-white mb-0">
                    The Architectural Lifecycle
                </h2>
            </div>
            <div class="col-lg-5 mt-3 mt-lg-0 text-lg-end">
                <p class="section-desc mb-3 text-white-50">
                    From preliminary site briefing and plot topography to white-glove turnkey commissioning, our methodology ensures structural precision and artistic clarity.
                </p>
                <a href="about#about-philosophy" class="btn-premium btn-accent">
                    OUR STUDIO PHILOSOPHY <i class="fa-solid fa-arrow-right btn-icon-arrow ms-2"></i>
                </a>
            </div>
        </div>

        <!-- Timeline Steps Grid -->
        <div class="row g-4 position-relative">
            <?php foreach ($processStepsData as $step): ?>
                <div class="col-md-6 col-lg-3 reveal-on-scroll">
                    <div class="timeline-step-card">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="timeline-step-number"><?= htmlspecialchars($step['step']); ?></span>
                            <div class="timeline-step-icon">
                                <i class="fa-solid <?= htmlspecialchars($step['icon']); ?>"></i>
                            </div>
                        </div>
                        <div class="text-uppercase fw-semibold text-accent small letter-spacing-1 mb-2">
                            <?= htmlspecialchars($step['tag']); ?>
                        </div>
                        <h3 class="font-serif text-white h5 fw-bold mb-2">
                            <?= htmlspecialchars($step['title']); ?>
                        </h3>
                        <p class="small text-white-50 mb-0 lh-base">
                            <?= htmlspecialchars($step['description']); ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
