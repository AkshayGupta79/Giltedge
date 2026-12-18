<?php
/**
 * GILT EDGE ARCHITECTS — CAREERS & JOB POSTINGS CONTENT SECTION
 */
?>
<!-- Job Postings Main List Section -->
<section class="py-6 bg-light-subtle" id="openings">
    <div class="container">
        <div class="text-center max-w-3xl mx-auto mb-5">
            <span class="text-accent text-uppercase tracking-wider fw-bold small">CURRENT OPPORTUNITIES</span>
            <h2 class="section-title display-5 mt-2 font-serif">Active Architectural Openings</h2>
            <p class="text-muted lead">Explore our open roles across architectural design, interior art direction, 3D CGI rendering, and luxury site execution.</p>
        </div>

        <?php if (empty($jobPostings)): ?>
            <div class="card p-5 text-center border-subtle shadow-sm my-5">
                <i class="fa-solid fa-briefcase text-accent fs-1 mb-3"></i>
                <h3 class="font-serif">No Open Postings At This Moment</h3>
                <p class="text-muted max-w-lg mx-auto mb-4">We are always interested in connecting with extraordinary talent. Submit a general job enquiry to keep your portfolio on file with our talent team.</p>
                <div>
                    <a href="job-enquiry" class="btn-premium btn-accent">
                        SUBMIT GENERAL JOB ENQUIRY <i class="fa-solid fa-paper-plane ms-2"></i>
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($jobPostings as $job): ?>
                    <div class="col-12">
                        <div class="card border border-subtle shadow-sm hover-shadow-md transition-all p-4 p-md-5 bg-white rounded-lg">
                            <div class="row align-items-start g-4">
                                <div class="col-lg-8">
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                        <span class="badge bg-dark text-white px-3 py-2 text-uppercase tracking-wider small"><?= htmlspecialchars($job['job_code']); ?></span>
                                        <span class="badge bg-accent-subtle text-accent px-3 py-2 text-uppercase tracking-wider small"><?= htmlspecialchars($job['department']); ?></span>
                                        <span class="badge bg-light text-dark border px-3 py-2 text-uppercase tracking-wider small"><i class="fa-solid fa-location-dot text-accent me-1"></i> <?= htmlspecialchars($job['location']); ?></span>
                                        <span class="badge bg-light text-dark border px-3 py-2 text-uppercase tracking-wider small"><i class="fa-solid fa-clock me-1"></i> <?= htmlspecialchars($job['job_type']); ?></span>
                                    </div>

                                    <h3 class="font-serif h2 text-heading mb-3"><?= htmlspecialchars($job['title']); ?></h3>
                                    
                                    <div class="d-flex align-items-center gap-4 text-muted small mb-4">
                                        <span><i class="fa-solid fa-user-graduate text-accent me-1"></i> Experience: <strong><?= htmlspecialchars($job['experience']); ?></strong></span>
                                    </div>

                                    <p class="text-muted mb-4 pe-lg-4 fs-6 lh-relaxed">
                                        <?= nl2br(htmlspecialchars($job['overview'])); ?>
                                    </p>

                                    <!-- Collapsible Accordion for Responsibilities and Requirements -->
                                    <div class="accordion accordion-flush mb-4" id="accordionJob<?= htmlspecialchars((string)$job['id']); ?>">
                                        <div class="accordion-item bg-light-subtle border rounded mb-2">
                                            <h4 class="accordion-header" id="headingResp<?= htmlspecialchars((string)$job['id']); ?>">
                                                <button class="accordion-button collapsed fw-bold font-sans text-uppercase text-dark py-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapseResp<?= htmlspecialchars((string)$job['id']); ?>" aria-expanded="false" aria-controls="collapseResp<?= htmlspecialchars((string)$job['id']); ?>">
                                                    <i class="fa-solid fa-list-check me-2 text-accent"></i> Key Responsibilities
                                                </button>
                                            </h4>
                                            <div id="collapseResp<?= htmlspecialchars((string)$job['id']); ?>" class="accordion-collapse collapse" aria-labelledby="headingResp<?= htmlspecialchars((string)$job['id']); ?>" data-bs-parent="#accordionJob<?= htmlspecialchars((string)$job['id']); ?>">
                                                <div class="accordion-body text-secondary small lh-lg">
                                                    <?= nl2br(htmlspecialchars($job['responsibilities'])); ?>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="accordion-item bg-light-subtle border rounded">
                                            <h4 class="accordion-header" id="headingReq<?= htmlspecialchars((string)$job['id']); ?>">
                                                <button class="accordion-button collapsed fw-bold font-sans text-uppercase text-dark py-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapseReq<?= htmlspecialchars((string)$job['id']); ?>" aria-expanded="false" aria-controls="collapseReq<?= htmlspecialchars((string)$job['id']); ?>">
                                                    <i class="fa-solid fa-award me-2 text-accent"></i> Role Requirements & Qualifications
                                                </button>
                                            </h4>
                                            <div id="collapseReq<?= htmlspecialchars((string)$job['id']); ?>" class="accordion-collapse collapse" aria-labelledby="headingReq<?= htmlspecialchars((string)$job['id']); ?>" data-bs-parent="#accordionJob<?= htmlspecialchars((string)$job['id']); ?>">
                                                <div class="accordion-body text-secondary small lh-lg">
                                                    <?= nl2br(htmlspecialchars($job['requirements'])); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4 d-flex flex-column justify-content-between h-100 border-start-lg ps-lg-4">
                                    <div class="bg-light p-4 rounded-md mb-4 border border-subtle">
                                        <h5 class="font-serif text-accent h6 text-uppercase mb-2">APPLICATION PROCESS</h5>
                                        <p class="x-small text-muted mb-0">Submit your portfolio, CV link, and career details through our dedicated Job Enquiry page for priority evaluation.</p>
                                    </div>

                                    <div class="d-grid gap-2">
                                        <a href="job-enquiry?position_id=<?= htmlspecialchars((string)$job['id']); ?>" class="btn-premium btn-accent text-center">
                                            APPLY FOR THIS ROLE <i class="fa-solid fa-arrow-right btn-icon-arrow ms-2"></i>
                                        </a>
                                        <a href="job-enquiry" class="btn-premium btn-outline-dark text-center">
                                            GENERAL ENQUIRY <i class="fa-solid fa-envelope me-2"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Bottom Banner Callout -->
        <div class="mt-5 p-5 bg-dark text-white rounded-lg position-relative overflow-hidden shadow-lg">
            <div class="row align-items-center position-relative z-index-2 g-4">
                <div class="col-lg-8">
                    <span class="text-accent text-uppercase tracking-wider fw-bold small">CAN'T FIND YOUR SPECIFIC ROLE?</span>
                    <h3 class="font-serif text-white display-6 mt-2 mb-3">Submit a General Candidate Enquiry</h3>
                    <p class="text-white-50 lead mb-0">We regularly review unsolicited portfolios for upcoming residential, commercial, and interior masterplans.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="job-enquiry" class="btn-premium btn-accent px-4 py-3 fs-6">
                        SUBMIT APPLICATION <i class="fa-solid fa-paper-plane ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
