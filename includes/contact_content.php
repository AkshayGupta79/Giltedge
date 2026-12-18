<?php
/**
 * Contact Us Page Main Content Section
 * Gilt Edge Architects — Premium Architecture & Interior Design
 */
$companyDetails = $repository->getCompanyDetails();
$siteSettings   = $repository->getSiteSettings();
?>

<!-- ==========================================
     COMPANY OFFICIAL DETAILS & REGISTRATION TABLE
     ========================================== -->
<section class="company-detail-section py-6 bg-cream border-top border-bottom border-subtle" id="company-official-detail">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-5">
            <div class="section-label justify-content-center">VERIFIED CORPORATE CREDENTIALS</div>
            <h2 class="section-title">Official Company Details</h2>
            <p class="section-desc">
                Comprehensive statutory, contact, and structural details for Gilt Edge Architects consultancy practice.
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="company-detail-card bg-white rounded-lg shadow-md border border-subtle overflow-hidden">
                    <!-- Header Banner -->
                    <div class="company-card-header p-4 p-md-5 text-white bg-dark position-relative">
                        <div class="row align-items-center g-3">
                            <div class="col-md-8">
                                <span class="badge bg-terracotta text-uppercase px-3 py-2 mb-2 font-sans tracking-wider fs-7">ESTABLISHED CONSULTANCY</span>
                                <h3 class="font-serif display-6 mb-1 text-accent"><?= htmlspecialchars($companyDetails['company_name']); ?></h3>
                                <p class="mb-0 text-light opacity-90 fs-6">
                                    <?= htmlspecialchars($companyDetails['tagline']); ?>
                                </p>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <a href="http://<?= htmlspecialchars($companyDetails['website']); ?>" target="_blank" class="btn btn-outline-accent btn-sm rounded-pill px-3 py-2 text-white">
                                    <i class="fa-solid fa-globe me-1"></i> <?= htmlspecialchars($companyDetails['website']); ?>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Structured Data Table -->
                    <div class="table-responsive p-0">
                        <table class="table table-hover company-info-table m-0">
                            <tbody>
                                <tr>
                                    <th scope="row" class="w-35 bg-light-subtle align-middle text-uppercase fs-7 tracking-wider text-muted py-3 ps-4">
                                        <i class="fa-solid fa-user-tie text-accent me-2"></i> Contact Person(s)
                                    </th>
                                    <td class="align-middle py-3 pe-4 fw-semibold text-heading">
                                        <?php foreach ($companyDetails['contact_persons'] as $person): ?>
                                            <div class="d-inline-block me-4">
                                                <i class="fa-solid fa-user-check text-success me-1"></i> <?= htmlspecialchars($person); ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </td>
                                </tr>

                                <tr>
                                    <th scope="row" class="bg-light-subtle align-middle text-uppercase fs-7 tracking-wider text-muted py-3 ps-4">
                                        <i class="fa-solid fa-phone text-accent me-2"></i> Contact Number(s)
                                    </th>
                                    <td class="align-middle py-3 pe-4">
                                        <div class="d-flex flex-wrap gap-3 align-items-center">
                                            <?php foreach ($companyDetails['phone_numbers'] as $pNum): 
                                                $cleanTel = preg_replace('/[^0-9+]/', '', $pNum);
                                                $isLandline = stripos($pNum, 'landline') !== false;
                                            ?>
                                                <a href="tel:<?= htmlspecialchars($cleanTel); ?>" class="<?= $isLandline ? 'text-muted text-decoration-none small' : 'text-heading text-decoration-none fw-semibold me-2'; ?>">
                                                    <i class="fa-solid <?= $isLandline ? 'fa-phone-flip' : 'fa-mobile-screen'; ?> text-accent me-1"></i> <?= htmlspecialchars($pNum); ?>
                                                </a>
                                            <?php endforeach; ?>
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <th scope="row" class="bg-light-subtle align-middle text-uppercase fs-7 tracking-wider text-muted py-3 ps-4">
                                        <i class="fa-solid fa-envelope text-accent me-2"></i> Contact E-Mail Address
                                    </th>
                                    <td class="align-middle py-3 pe-4">
                                        <a href="mailto:<?= htmlspecialchars($companyDetails['email']); ?>" class="text-accent font-monospace text-decoration-none fw-bold">
                                            <?= htmlspecialchars($companyDetails['email']); ?>
                                        </a>
                                    </td>
                                </tr>

                                <tr>
                                    <th scope="row" class="bg-light-subtle align-middle text-uppercase fs-7 tracking-wider text-muted py-3 ps-4">
                                        <i class="fa-solid fa-map-location-dot text-accent me-2"></i> Corporate Address
                                    </th>
                                    <td class="align-middle py-3 pe-4 lh-base text-charcoal">
                                        <i class="fa-solid fa-location-dot text-terracotta me-1"></i> <?= htmlspecialchars($companyDetails['corporate_address']); ?>
                                    </td>
                                </tr>

                                <tr>
                                    <th scope="row" class="bg-light-subtle align-middle text-uppercase fs-7 tracking-wider text-muted py-3 ps-4">
                                        <i class="fa-solid fa-building-shield text-accent me-2"></i> Company Status
                                    </th>
                                    <td class="align-middle py-3 pe-4 fw-semibold text-heading">
                                        <span class="badge bg-secondary-subtle text-dark border px-3 py-2 font-sans"><?= htmlspecialchars($companyDetails['company_status']); ?></span>
                                    </td>
                                </tr>

                                <tr>
                                    <th scope="row" class="bg-light-subtle align-middle text-uppercase fs-7 tracking-wider text-muted py-3 ps-4">
                                        <i class="fa-solid fa-id-card text-accent me-2"></i> Permanent Account Number (PAN)
                                    </th>
                                    <td class="align-middle py-3 pe-4">
                                        <code class="fs-6 fw-bold text-dark bg-light px-2 py-1 rounded border"><?= htmlspecialchars($companyDetails['pan']); ?></code>
                                    </td>
                                </tr>

                                <tr>
                                    <th scope="row" class="bg-light-subtle align-middle text-uppercase fs-7 tracking-wider text-muted py-3 ps-4">
                                        <i class="fa-solid fa-receipt text-accent me-2"></i> Company GST Number
                                    </th>
                                    <td class="align-middle py-3 pe-4">
                                        <code class="fs-6 fw-bold text-accent bg-light px-2 py-1 rounded border"><?= htmlspecialchars($companyDetails['gst_number']); ?></code>
                                    </td>
                                </tr>

                                <tr>
                                    <th scope="row" class="bg-light-subtle align-middle text-uppercase fs-7 tracking-wider text-muted py-3 ps-4">
                                        <i class="fa-solid fa-piggy-bank text-accent me-2"></i> Financial Banking With
                                    </th>
                                    <td class="align-middle py-3 pe-4 fw-semibold text-heading">
                                        <i class="fa-solid fa-building-columns text-primary me-2"></i> <?= htmlspecialchars($companyDetails['financial_with']); ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Footer Action Bar -->
                    <div class="p-3 bg-light border-top d-flex flex-wrap align-items-center justify-content-between gap-3 px-4">
                        <span class="text-muted small">
                            <i class="fa-solid fa-circle-check text-success me-1"></i> All statutory registration details verified for architectural consultancy & turnkey projects.
                        </span>
                        <a href="tel:+919001991271" class="btn-premium btn-accent btn-sm text-decoration-none">
                            <i class="fa-solid fa-phone me-1"></i> DIRECT DIAL PRINCIPAL ARCHITECT
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================
     DIRECT CONTACT CHANNELS CARDS
     ========================================== -->
<section class="contact-channels-section py-6 bg-white" id="contact-channels">
    <div class="container">
        <div class="row g-4">
            <!-- Card 1: Main Studio Address -->
            <div class="col-md-6 col-lg-3">
                <div class="contact-channel-card p-4 rounded-lg bg-ivory border border-subtle h-100 shadow-sm transition-hover">
                    <div class="channel-icon-box mb-3 text-accent fs-3">
                        <i class="fa-solid fa-building-user"></i>
                    </div>
                    <h4 class="font-serif h5 mb-2">Corporate Studio</h4>
                    <p class="text-muted small mb-3 lh-relaxed">
                        <?= htmlspecialchars($companyDetails['corporate_address']); ?>
                    </p>
                    <a href="#contact-map" class="link-accent text-uppercase fs-7 fw-bold text-decoration-none">
                        GET DIRECTIONS <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <!-- Card 2: Telephone & Mobile -->
            <div class="col-md-6 col-lg-3">
                <div class="contact-channel-card p-4 rounded-lg bg-ivory border border-subtle h-100 shadow-sm transition-hover">
                    <div class="channel-icon-box mb-3 text-accent fs-3">
                        <i class="fa-solid fa-headset"></i>
                    </div>
                    <h4 class="font-serif h5 mb-2">Direct Phone Lines</h4>
                    <?php foreach (array_slice($companyDetails['phone_numbers'], 0, 3) as $pNum): ?>
                        <p class="text-muted small mb-1">
                            <?= htmlspecialchars($pNum); ?>
                        </p>
                    <?php endforeach; ?>
                    <a href="tel:<?= htmlspecialchars(preg_replace('/[^0-9+]/', '', $companyDetails['phone_numbers'][0] ?? '+919001991271')); ?>" class="link-accent text-uppercase fs-7 fw-bold text-decoration-none mt-2 d-inline-block">
                        CALL NOW <i class="fa-solid fa-phone ms-1"></i>
                    </a>
                </div>
            </div>

            <!-- Card 3: Email Channels -->
            <div class="col-md-6 col-lg-3">
                <div class="contact-channel-card p-4 rounded-lg bg-ivory border border-subtle h-100 shadow-sm transition-hover">
                    <div class="channel-icon-box mb-3 text-accent fs-3">
                        <i class="fa-solid fa-paper-plane"></i>
                    </div>
                    <h4 class="font-serif h5 mb-2">Email Desk</h4>
                    <p class="text-muted small mb-2">
                        Send project briefs, CAD drawings, or RFP documentation:
                    </p>
                    <p class="font-monospace text-accent fw-bold small mb-3">
                        <?= htmlspecialchars($companyDetails['email']); ?>
                    </p>
                    <a href="mailto:<?= htmlspecialchars($companyDetails['email']); ?>" class="link-accent text-uppercase fs-7 fw-bold text-decoration-none">
                        SEND MAIL <i class="fa-solid fa-envelope ms-1"></i>
                    </a>
                </div>
            </div>

            <!-- Card 4: Office Hours -->
            <div class="col-md-6 col-lg-3">
                <div class="contact-channel-card p-4 rounded-lg bg-ivory border border-subtle h-100 shadow-sm transition-hover">
                    <div class="channel-icon-box mb-3 text-accent fs-3">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <h4 class="font-serif h5 mb-2">Consultation Hours</h4>
                    <p class="text-muted small mb-1">
                        <?= htmlspecialchars($companyDetails['working_hours'] ?? 'Mon - Sat: 9:30 AM – 7:00 PM IST'); ?>
                    </p>
                    <p class="text-muted small mb-3">
                        <strong>Sunday:</strong> By Prior Appointment Only
                    </p>
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fs-8 text-uppercase">
                        <i class="fa-solid fa-circle text-success me-1 x-small"></i> STUDIO OPEN TODAY
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================
     INTERACTIVE PROJECT INQUIRY FORM SECTION
     ========================================== -->
<section class="inquiry-form-section py-6 bg-dark text-white position-relative" id="contact-inquiry-form">
    <div class="container position-relative z-2">
        <div class="row g-5 align-items-stretch">
            <!-- Left Info Panel -->
            <div class="col-lg-5 d-flex flex-column justify-content-between">
                <div>
                    <div class="section-label text-accent">START A CONVERSATION</div>
                    <h2 class="section-title text-white font-serif display-5 mb-4">
                        Discuss Your Architectural Vision.
                    </h2>
                    <p class="text-light opacity-80 mb-4 lh-lg">
                        Whether you are planning a high-end luxury villa, commercial workplace, institutional campus, or turnkey interior renovation, share your requirements and our principal architects will personally review your inquiry.
                    </p>
                </div>

                <div class="inquiry-highlights bg-card-dark p-4 rounded-lg border border-dark-subtle mt-4">
                    <h4 class="font-serif text-accent h5 mb-3">What happens next?</h4>
                    <ul class="list-unstyled text-light small m-0 p-0">
                        <li class="mb-3 d-flex align-items-start">
                            <i class="fa-solid fa-circle-check text-accent me-2 mt-1"></i>
                            <span><strong>Initial Review:</strong> Ar. Abhishek Malhotra or Ar. Sunil Sharma reviews your project brief within 24–48 hours.</span>
                        </li>
                        <li class="mb-3 d-flex align-items-start">
                            <i class="fa-solid fa-circle-check text-accent me-2 mt-1"></i>
                            <span><strong>Consultation Meeting:</strong> We schedule an initial face-to-face or video consultation at our Jaipur studio.</span>
                        </li>
                        <li class="d-flex align-items-start">
                            <i class="fa-solid fa-circle-check text-accent me-2 mt-1"></i>
                            <span><strong>Concept & Scope Proposal:</strong> We provide a tailored fee structure, scope outline, and project timeline.</span>
                        </li>
                    </ul>
                </div>

                <div class="mt-4 pt-3 border-top border-dark-subtle d-flex align-items-center gap-3">
                    <i class="fa-solid fa-shield-halved text-accent fs-3"></i>
                    <p class="text-muted x-small m-0">
                        Strict confidentiality guaranteed. We do not share your contact details or project briefs with third parties.
                    </p>
                </div>
            </div>

            <!-- Right Form Panel -->
            <div class="col-lg-7">
                <div class="inquiry-form-card bg-card-dark p-4 p-md-5 rounded-lg border border-dark-subtle shadow-lg position-relative">
                    <form id="contactProjectForm" action="contact#contact-inquiry-form" method="POST" novalidate>
                        <?= csrfField(); ?>
                        <input type="hidden" name="source_page" value="Contact Page">
                        <!-- Form Header -->
                        <div class="mb-4">
                            <h3 class="font-serif h4 text-white mb-1">Project Inquiry Form</h3>
                            <p class="text-muted small">Fill out the details below to request a consultation.</p>
                        </div>

                        <?php if (!empty($inquiryFeedback)): ?>
                            <div class="alert alert-<?= $inquiryFeedback['success'] ? 'success' : 'danger'; ?> mb-4 bg-terracotta text-white border-0" role="alert">
                                <i class="fa-solid <?= $inquiryFeedback['success'] ? 'fa-circle-check' : 'fa-triangle-exclamation'; ?> me-2"></i> <?= htmlspecialchars($inquiryFeedback['message']); ?>
                            </div>
                        <?php endif; ?>

                        <!-- Client-side Feedback Alert Box -->
                        <div id="formAlertBox" class="alert d-none mb-4 bg-terracotta text-white border-0" role="alert">
                            <i class="fa-solid fa-circle-check me-2 alert-icon"></i> <span id="formAlertText"></span>
                        </div>

                        <div class="row g-3">
                            <!-- Full Name -->
                            <div class="col-md-6">
                                <label for="client_name" class="form-label text-light fs-7 text-uppercase tracking-wider fw-semibold">Your Full Name *</label>
                                <input type="text" class="form-control dark-input" id="client_name" name="client_name" placeholder="e.g. Rajesh Singhania" required>
                                <div class="invalid-feedback">Please enter your full name.</div>
                            </div>

                            <!-- Email Address -->
                            <div class="col-md-6">
                                <label for="client_email" class="form-label text-light fs-7 text-uppercase tracking-wider fw-semibold">Email Address *</label>
                                <input type="email" class="form-control dark-input" id="client_email" name="client_email" placeholder="name@example.com" required>
                                <div class="invalid-feedback">Please enter a valid email address.</div>
                            </div>

                            <!-- Phone Number -->
                            <div class="col-md-6">
                                <label for="client_phone" class="form-label text-light fs-7 text-uppercase tracking-wider fw-semibold">Phone / WhatsApp *</label>
                                <input type="tel" class="form-control dark-input" id="client_phone" name="client_phone" placeholder="+91 98765 43210" required>
                                <div class="invalid-feedback">Please enter your contact number.</div>
                            </div>

                            <!-- Service Category -->
                            <div class="col-md-6">
                                <label for="service_type" class="form-label text-light fs-7 text-uppercase tracking-wider fw-semibold">Practice Area / Service *</label>
                                <select class="form-select dark-input" id="service_type" name="service_type" required>
                                    <option value="" selected disabled>Select Required Service...</option>
                                    <option value="Residential Architecture">Residential Architecture & Villas</option>
                                    <option value="Commercial Architecture">Commercial Landmarks & Workspaces</option>
                                    <option value="Luxury Interior Design">Luxury Interior Design & Joinery</option>
                                    <option value="Landscape Architecture">Landscape & Outdoor Planning</option>
                                    <option value="Turnkey Vendor Execution">Turnkey Vendor & Construction</option>
                                    <option value="Master Planning">Master Planning & Urban Design</option>
                                    <option value="Architectural Facelift">Exterior Facelift & Renovation</option>
                                </select>
                                <div class="invalid-feedback">Please select a service area.</div>
                            </div>

                            <!-- Budget Range -->
                            <div class="col-md-6">
                                <label for="budget_range" class="form-label text-light fs-7 text-uppercase tracking-wider fw-semibold">Estimated Budget Range</label>
                                <select class="form-select dark-input" id="budget_range" name="budget_range">
                                    <option value="" selected>Select Approximate Budget...</option>
                                    <option value="Under ₹50 Lakhs">Under ₹50 Lakhs</option>
                                    <option value="₹50 Lakhs - ₹1.5 Crore">₹50 Lakhs – ₹1.5 Crore</option>
                                    <option value="₹1.5 Crore - ₹5 Crore">₹1.5 Crore – ₹5 Crore</option>
                                    <option value="₹5 Crore+">₹5 Crore & Above</option>
                                    <option value="Consultancy Only">Architectural Consultancy Only</option>
                                </select>
                            </div>

                            <!-- Location -->
                            <div class="col-md-6">
                                <label for="project_location" class="form-label text-light fs-7 text-uppercase tracking-wider fw-semibold">Project City / Location</label>
                                <input type="text" class="form-control dark-input" id="project_location" name="project_location" placeholder="e.g. Jaipur, Udaipur, Delhi, Mumbai">
                            </div>

                            <!-- Message / Brief -->
                            <div class="col-12">
                                <label for="project_message" class="form-label text-light fs-7 text-uppercase tracking-wider fw-semibold">Project Brief / Key Requirements *</label>
                                <textarea class="form-control dark-input" id="project_message" name="project_message" rows="4" placeholder="Tell us about your plot size, architectural preferences, vision, or timeline..." required></textarea>
                                <div class="invalid-feedback">Please share a brief description of your project.</div>
                            </div>

                            <!-- Submit Button -->
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn-premium btn-accent w-100 py-3 text-uppercase font-sans tracking-wider fw-bold">
                                    SUBMIT PROJECT INQUIRY <i class="fa-solid fa-paper-plane ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================
     GOOGLE MAP & LOCATION SECTION
     ========================================== -->
<section class="contact-map-section py-6 bg-cream border-top border-subtle" id="contact-map">
    <div class="container">
        <div class="row align-items-center g-4 mb-4">
            <div class="col-md-8">
                <div class="section-label">VISIT OUR JAIPUR STUDIO</div>
                <h2 class="section-title mb-0">Corporate Studio Location</h2>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="https://maps.google.com/?q=D-8+Kalwar+Scheme+Gopal+Bari+Jaipur" target="_blank" class="btn-premium btn-outline-dark">
                    OPEN IN GOOGLE MAPS <i class="fa-solid fa-arrow-up-right-from-square ms-2"></i>
                </a>
            </div>
        </div>

        <div class="map-wrapper rounded-lg overflow-hidden border border-subtle shadow-md position-relative">
            <!-- Google Map Iframe -->
            <iframe 
                src="<?= !empty($companyDetails['map_embed_url']) ? htmlspecialchars($companyDetails['map_embed_url']) : 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3557.7787311100574!2d75.78918237628876!3d26.918451876643243!2m3!1f0!0f0!0f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396db406a4613ad3%3A0x6b4f8d55a8e0f6b!2sGopal+Bari%2C+Jaipur%2C+Rajasthan+302001!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin'; ?>" 
                width="100%" 
                height="450" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade"
                title="<?= htmlspecialchars($companyDetails['company_name'] ?? 'Gilt Edge Architects'); ?> Studio Location">
            </iframe>

            <!-- Overlay Location Info Badge -->
            <div class="map-floating-badge position-absolute bottom-0 start-0 m-3 m-md-4 p-4 bg-white rounded-lg shadow-lg border border-subtle max-w-400 d-none d-md-block">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="bg-terracotta text-white p-3 rounded-circle">
                        <i class="fa-solid fa-location-dot fs-5"></i>
                    </div>
                    <div>
                        <h4 class="font-serif h6 mb-0 text-heading"><?= htmlspecialchars($companyDetails['company_name'] ?? 'Gilt Edge Architects'); ?> Studio</h4>
                        <span class="text-muted x-small">Jaipur, Rajasthan, India</span>
                    </div>
                </div>
                <p class="text-muted small mb-2 lh-base">
                    <?= htmlspecialchars($companyDetails['corporate_address'] ?? 'D-8 Kalwar Scheme, Gopal Bari, Near Railway Station, Jaipur - 302001'); ?>
                </p>
                <div class="d-flex align-items-center justify-content-between pt-2 border-top border-subtle">
                    <span class="x-small text-accent fw-bold">NEAR RAILWAY STATION</span>
                    <a href="tel:<?= htmlspecialchars(preg_replace('/[^0-9+]/', '', $companyDetails['phone_numbers'][0] ?? '+919001991271')); ?>" class="text-heading small text-decoration-none fw-semibold">
                        <i class="fa-solid fa-phone text-accent me-1"></i> <?= htmlspecialchars($companyDetails['phone_numbers'][0] ?? '+91 9001991271'); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================
     FREQUENTLY ASKED QUESTIONS (FAQ) SECTION
     ========================================== -->
<section class="contact-faq-section py-6 bg-white border-top border-subtle" id="contact-faq">
    <div class="container max-w-900">
        <div class="text-center mb-5">
            <div class="section-label justify-content-center">FREQUENTLY ASKED QUESTIONS</div>
            <h2 class="section-title">Client Inquiry FAQs</h2>
            <p class="section-desc">
                Everything you need to know about starting a project consultation with Gilt Edge Architects.
            </p>
        </div>

        <?php $faqs = isset($repository) ? $repository->getFaqs() : []; ?>
        <div class="accordion arch-accordion" id="contactFaqAccordion">
            <?php foreach ($faqs as $index => $faq): ?>
                <?php 
                    $collapseId = 'collapseFaq' . ($index + 1);
                    $headingId  = 'headingFaq' . ($index + 1);
                    $isFirst    = ($index === 0);
                ?>
                <div class="accordion-item border-subtle mb-3 rounded-md overflow-hidden">
                    <h2 class="accordion-header" id="<?= $headingId; ?>">
                        <button class="accordion-button <?= !$isFirst ? 'collapsed' : ''; ?> font-serif h5 m-0 text-heading py-3 px-4" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $collapseId; ?>" aria-expanded="<?= $isFirst ? 'true' : 'false'; ?>" aria-controls="<?= $collapseId; ?>">
                            <i class="fa-solid fa-circle-question text-accent me-3"></i> <?= htmlspecialchars($faq['question']); ?>
                        </button>
                    </h2>
                    <div id="<?= $collapseId; ?>" class="accordion-collapse collapse <?= $isFirst ? 'show' : ''; ?>" aria-labelledby="<?= $headingId; ?>" data-bs-parent="#contactFaqAccordion">
                        <div class="accordion-body text-muted lh-lg px-4 pb-4">
                            <?= nl2br(htmlspecialchars($faq['answer'])); ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Client-side JavaScript Form Handler Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactProjectForm');
    const alertBox = document.getElementById('formAlertBox');
    const alertText = document.getElementById('formAlertText');

    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!form.checkValidity()) {
                e.stopPropagation();
                form.classList.add('was-validated');
                return;
            }

            // Display loading state on button
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> SUBMITTING INQUIRY...';

            const formData = new FormData(form);
            formData.append('is_ajax', '1');

            fetch('contact', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.json())
            .then(data => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;

                if (alertBox && alertText) {
                    alertText.textContent = data.message || 'Inquiry submitted successfully.';
                    alertBox.classList.remove('d-none', 'alert-success', 'alert-danger');
                    alertBox.classList.add(data.success ? 'alert-success' : 'alert-danger');
                    alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }

                if (data.success) {
                    form.reset();
                    form.classList.remove('was-validated');
                }
            })
            .catch(() => {
                // Network or parse error fallback: submit normally
                form.submit();
            });
        });
    }
});
</script>
