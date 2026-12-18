<?php
/**
 * GILT EDGE ARCHITECTS — JOB ENQUIRY & APPLICATION FORM CONTENT SECTION
 */
?>
<section class="py-6 bg-light-subtle" id="enquiry-form">
    <div class="container">
        <div class="row g-5 justify-content-center">
            <div class="col-lg-10 col-xl-8">
                <!-- Feedback Alert Messages -->
                <?php if (!empty($formFeedback)): ?>
                    <div class="alert alert-<?= $formFeedback['success'] ? 'success' : 'danger'; ?> alert-dismissible fade show p-4 border-0 shadow-md mb-5 rounded-lg" role="alert">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fa-solid fa-<?= $formFeedback['success'] ? 'circle-check' : 'triangle-exclamation'; ?> fs-2"></i>
                            <div>
                                <h4 class="alert-heading font-serif h5 mb-1"><?= $formFeedback['success'] ? 'Enquiry Submitted Successfully' : 'Submission Error'; ?></h4>
                                <p class="mb-0 small"><?= htmlspecialchars($formFeedback['message']); ?></p>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="card border border-subtle shadow-md p-4 p-md-5 bg-white rounded-lg position-relative">
                    <div class="border-bottom pb-4 mb-4">
                        <span class="text-accent text-uppercase tracking-wider fw-bold small">CANDIDATE APPLICATION FORM</span>
                        <h2 class="font-serif text-heading display-6 mt-1 mb-2">Job Enquiry & Resume Submission</h2>
                        <p class="text-muted mb-0">Please fill out your credentials below. Our architectural directors evaluate every submission with strict confidentiality.</p>
                    </div>

                    <form action="job-enquiry#enquiry-form" method="POST" class="needs-validation" novalidate>
                        <?= csrfField(); ?>
                        <input type="hidden" name="submit_job_enquiry" value="1">
                        
                        <?php if ($selectedJob): ?>
                            <input type="hidden" name="job_posting_id" value="<?= $selectedJob['id']; ?>">
                        <?php endif; ?>

                        <div class="row g-4">
                            <!-- Applicant Name -->
                            <div class="col-md-6">
                                <label for="applicant_name" class="form-label font-sans fw-bold text-uppercase x-small tracking-wider text-muted">Full Name <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-subtle"><i class="fa-solid fa-user text-accent"></i></span>
                                    <input type="text" class="form-control border-subtle p-3" id="applicant_name" name="applicant_name" placeholder="e.g. Ar. Rajesh Sharma" value="<?= htmlspecialchars($_POST['applicant_name'] ?? ''); ?>" required>
                                </div>
                                <div class="invalid-feedback">Please enter your full name.</div>
                            </div>

                            <!-- Email Address -->
                            <div class="col-md-6">
                                <label for="email" class="form-label font-sans fw-bold text-uppercase x-small tracking-wider text-muted">Email Address <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-subtle"><i class="fa-solid fa-envelope text-accent"></i></span>
                                    <input type="email" class="form-control border-subtle p-3" id="email" name="email" placeholder="name@domain.com" value="<?= htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                                </div>
                                <div class="invalid-feedback">Please enter a valid email address.</div>
                            </div>

                            <!-- Phone Number -->
                            <div class="col-md-6">
                                <label for="phone" class="form-label font-sans fw-bold text-uppercase x-small tracking-wider text-muted">Phone Number <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-subtle"><i class="fa-solid fa-phone text-accent"></i></span>
                                    <input type="tel" class="form-control border-subtle p-3" id="phone" name="phone" placeholder="+91 98765 43210" value="<?= htmlspecialchars($_POST['phone'] ?? ''); ?>" required>
                                </div>
                                <div class="invalid-feedback">Please enter your contact phone number.</div>
                            </div>

                            <!-- Position Applied For -->
                            <div class="col-md-6">
                                <label for="position_applied" class="form-label font-sans fw-bold text-uppercase x-small tracking-wider text-muted">Position Applied For <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-subtle"><i class="fa-solid fa-briefcase text-accent"></i></span>
                                    <select class="form-select border-subtle p-3" id="position_applied" name="position_applied" required>
                                        <option value="" disabled <?= empty($_POST['position_applied']) && !$selectedJob ? 'selected' : ''; ?>>Select a position...</option>
                                        
                                        <?php if (!empty($jobPostings)): ?>
                                            <optgroup label="Active Openings">
                                                <?php foreach ($jobPostings as $posting): ?>
                                                    <?php 
                                                        $isSelected = ($selectedJob && $selectedJob['id'] == $posting['id']) || (isset($_POST['position_applied']) && $_POST['position_applied'] === $posting['title']);
                                                    ?>
                                                    <option value="<?= htmlspecialchars($posting['title']); ?>" <?= $isSelected ? 'selected' : ''; ?>>
                                                        [<?= htmlspecialchars($posting['job_code']); ?>] <?= htmlspecialchars($posting['title']); ?> (<?= htmlspecialchars($posting['department']); ?>)
                                                    </option>
                                                <?php endforeach; ?>
                                            </optgroup>
                                        <?php endif; ?>

                                        <optgroup label="General Applications">
                                            <option value="General Architectural Application" <?= (isset($_POST['position_applied']) && $_POST['position_applied'] === 'General Architectural Application') ? 'selected' : ''; ?>>General Architectural Application</option>
                                            <option value="General Interior Design Application" <?= (isset($_POST['position_applied']) && $_POST['position_applied'] === 'General Interior Design Application') ? 'selected' : ''; ?>>General Interior Design Application</option>
                                            <option value="General Internship & Trainee Application" <?= (isset($_POST['position_applied']) && $_POST['position_applied'] === 'General Internship & Trainee Application') ? 'selected' : ''; ?>>General Internship & Trainee Application</option>
                                        </optgroup>
                                    </select>
                                </div>
                                <div class="invalid-feedback">Please select a position to apply for.</div>
                            </div>

                            <!-- Experience Years -->
                            <div class="col-md-6">
                                <label for="experience_years" class="form-label font-sans fw-bold text-uppercase x-small tracking-wider text-muted">Years of Experience <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-subtle"><i class="fa-solid fa-user-graduate text-accent"></i></span>
                                    <select class="form-select border-subtle p-3" id="experience_years" name="experience_years" required>
                                        <option value="" disabled <?= empty($_POST['experience_years']) ? 'selected' : ''; ?>>Select experience range...</option>
                                        <option value="0 - 2 Years (Fresh Graduate / Junior)" <?= (isset($_POST['experience_years']) && $_POST['experience_years'] === '0 - 2 Years (Fresh Graduate / Junior)') ? 'selected' : ''; ?>>0 - 2 Years (Fresh Graduate / Junior)</option>
                                        <option value="3 - 5 Years (Mid-level Professional)" <?= (isset($_POST['experience_years']) && $_POST['experience_years'] === '3 - 5 Years (Mid-level Professional)') ? 'selected' : ''; ?>>3 - 5 Years (Mid-level Professional)</option>
                                        <option value="6 - 10 Years (Senior Associate / Lead)" <?= (isset($_POST['experience_years']) && $_POST['experience_years'] === '6 - 10 Years (Senior Associate / Lead)') ? 'selected' : ''; ?>>6 - 10 Years (Senior Associate / Lead)</option>
                                        <option value="10+ Years (Principal / Director)" <?= (isset($_POST['experience_years']) && $_POST['experience_years'] === '10+ Years (Principal / Director)') ? 'selected' : ''; ?>>10+ Years (Principal / Director)</option>
                                    </select>
                                </div>
                                <div class="invalid-feedback">Please select your total experience level.</div>
                            </div>

                            <!-- Portfolio / LinkedIn / CV Link -->
                            <div class="col-md-6">
                                <label for="portfolio_url" class="form-label font-sans fw-bold text-uppercase x-small tracking-wider text-muted">Portfolio / Google Drive / LinkedIn Link</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-subtle"><i class="fa-solid fa-link text-accent"></i></span>
                                    <input type="url" class="form-control border-subtle p-3" id="portfolio_url" name="portfolio_url" placeholder="https://drive.google.com/... or Behance / LinkedIn" value="<?= htmlspecialchars($_POST['portfolio_url'] ?? ''); ?>">
                                </div>
                                <div class="form-text x-small">Share a link to your online portfolio, Behance, Google Drive, or LinkedIn profile.</div>
                            </div>

                            <!-- Cover Letter / Statement -->
                            <div class="col-12">
                                <label for="message" class="form-label font-sans fw-bold text-uppercase x-small tracking-wider text-muted">Cover Letter / Statement of Purpose <span class="text-danger">*</span></label>
                                <textarea class="form-control border-subtle p-3" id="message" name="message" rows="5" placeholder="Briefly describe your architectural philosophy, key software proficiencies, and why you wish to join Gilt Edge Architects..." required><?= htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                                <div class="invalid-feedback">Please provide a brief cover statement.</div>
                            </div>

                            <!-- Privacy & Terms Checkbox -->
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1" id="privacy_consent" required checked>
                                    <label class="form-check-label text-muted small" for="privacy_consent">
                                        I confirm that the details provided above are accurate and consent to Gilt Edge Architects storing my application information for candidate evaluation as described in our <a href="privacy-policy" target="_blank" class="text-accent text-decoration-underline">Privacy Policy</a>.
                                    </label>
                                    <div class="invalid-feedback">You must consent to data processing for candidate evaluation.</div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="col-12 mt-4 text-end">
                                <button type="submit" class="btn-premium btn-accent px-5 py-3 fs-6">
                                    SUBMIT JOB ENQUIRY <i class="fa-solid fa-paper-plane ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
