<?php
// Stats Section (Home Page Floating Architectural Milestone Cards)
$homeStatsData = isset($homeStats) ? $homeStats : (isset($repository) ? $repository->getHomeStats() : []);

// Fallback icons if not defined
$defaultIcons = ['fa-award', 'fa-building', 'fa-trophy', 'fa-earth-americas'];
?>
<section class="stats-floating-section py-5" id="stats-overview" aria-label="Studio Milestones">
    <div class="container py-2">
        <div class="row g-4 justify-content-center">
            <?php foreach ($homeStatsData as $index => $stat): 
                $rawNumber = $stat['number'] ?? '';
                $hasPlus = (substr($rawNumber, -1) === '+');
                $displayNumber = $hasPlus ? substr($rawNumber, 0, -1) : $rawNumber;
                $iconClass = !empty($stat['icon']) ? $stat['icon'] : ($defaultIcons[$index % 4]);
            ?>
                <div class="col-6 col-lg-3 reveal-on-scroll">
                    <div class="stat-floating-card">
                        <!-- Micro Terracotta Icon Badge -->
                        <div class="stat-icon-badge">
                            <i class="fa-solid <?= htmlspecialchars($iconClass); ?>"></i>
                        </div>

                        <!-- Classical Bold Serif Number -->
                        <div class="stat-floating-num">
                            <?= htmlspecialchars($displayNumber); ?><?php if ($hasPlus): ?><span class="num-accent">+</span><?php endif; ?>
                        </div>

                        <!-- Uppercase Clean Label -->
                        <div class="stat-floating-label">
                            <?= htmlspecialchars($stat['label']); ?>
                        </div>

                        <!-- Subtext Description -->
                        <p class="stat-floating-subtext">
                            <?= htmlspecialchars($stat['subtext']); ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
