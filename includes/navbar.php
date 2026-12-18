<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$currentUri  = $_SERVER['REQUEST_URI'] ?? '';

$isHome         = ($currentPage === 'index.php' || $currentPage === '' || preg_match('~^/(giltedge/?)?$~', $currentUri));
$isAbout        = ($currentPage === 'about.php' || strpos($currentUri, 'about') !== false);
$isArchitecture = ($currentPage === 'architecture.php' || strpos($currentUri, 'architecture') !== false);
$isInterior     = ($currentPage === 'interior.php' || strpos($currentUri, 'interior-design') !== false);
$isGallery      = ($currentPage === 'gallery.php' || strpos($currentUri, 'gallery') !== false);
$isContact      = ($currentPage === 'contact.php' || strpos($currentUri, 'contact') !== false);
$isPrivacy      = ($currentPage === 'privacy.php' || strpos($currentUri, 'privacy-policy') !== false);
$isTerms        = ($currentPage === 'terms.php' || strpos($currentUri, 'terms-of-service') !== false);
$isTestimonials = ($currentPage === 'testimonials.php' || strpos($currentUri, 'testimonials') !== false);
$isCareers      = ($currentPage === 'careers.php' || strpos($currentUri, 'careers') !== false);
$isJobEnquiry   = ($currentPage === 'job-enquiry.php' || strpos($currentUri, 'job-enquiry') !== false);
?>
<!-- Site Top Utility Bar (Matching Ultra-Premium Footer Status Bar) -->
<div class="header-top-bar d-none d-md-block" id="headerTopBar">
    <div class="container d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
            <div class="header-status-badge">
                <span class="status-indicator-dot"></span>
                <span class="header-status-text">STUDIO PRACTICE ONLINE</span>
            </div>
            <div class="header-clock-box">
                <i class="fa-regular fa-clock me-1"></i>
                <span id="headerStudioClock">JAIPUR, IN — 00:00:00 IST</span>
            </div>
        </div>
        <div class="d-flex align-items-center gap-3 header-top-contacts">
            <a href="mailto:<?= htmlspecialchars($siteSettings['contact_email']); ?>" class="header-top-link">
                <i class="fa-solid fa-envelope me-1 text-accent"></i> <?= htmlspecialchars($siteSettings['contact_email']); ?>
            </a>
            <span class="bullet-dot">•</span>
            <a href="tel:<?= htmlspecialchars($siteSettings['contact_phone']); ?>" class="header-top-link">
                <i class="fa-solid fa-phone me-1 text-accent"></i> <?= htmlspecialchars($siteSettings['contact_phone']); ?>
            </a>
        </div>
    </div>
</div>

<!-- Site Header / Sticky Navbar -->
<header class="site-header" id="siteHeader">
    <div class="container d-flex align-items-center justify-content-between">
        <!-- Logo -->
        <a href="./" class="navbar-brand-logo">
            <span class="brand-text"><?= htmlspecialchars($siteSettings['brand_name']); ?></span>
            <span class="brand-sub"><?= htmlspecialchars($siteSettings['sub_brand']); ?></span>
        </a>

        <!-- Desktop Navigation Links -->
        <nav class="d-none d-lg-flex align-items-center gap-1 desktop-nav-menu">
            <a href="./" class="nav-link-custom <?= $isHome ? 'active' : ''; ?>">HOME</a>
            <a href="about" class="nav-link-custom <?= $isAbout ? 'active' : ''; ?>">ABOUT US</a>
            
            <!-- SERVICES DROPDOWN -->
            <div class="nav-item-dropdown">
                <a href="#" class="nav-link-custom <?= ($isArchitecture || $isInterior) ? 'active' : ''; ?> dropdown-trigger" id="servicesDropdownTrigger" role="button" aria-expanded="false">
                    SERVICES <i class="fa-solid fa-chevron-down dropdown-arrow ms-1"></i>
                </a>
                <div class="nav-dropdown-menu" aria-labelledby="servicesDropdownTrigger">
                    <div class="dropdown-header-bar">
                        <span class="dropdown-header-label">PRACTICE AREAS</span>
                    </div>
                    <ul class="dropdown-list-wrapper m-0 p-0 list-unstyled">
                        <li>
                            <a href="architecture" class="dropdown-link-custom <?= $isArchitecture ? 'active' : ''; ?>">
                                <div class="dropdown-icon-box">
                                    <i class="fa-solid fa-compass-drafting"></i>
                                </div>
                                <div class="dropdown-text-content">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="dropdown-link-title">ARCHITECTURE</span>
                                        <i class="fa-solid fa-arrow-right dropdown-item-arrow"></i>
                                    </div>
                                    <span class="dropdown-link-sub">Bespoke Spatial & Structural Design</span>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="interior-design" class="dropdown-link-custom <?= $isInterior ? 'active' : ''; ?>">
                                <div class="dropdown-icon-box">
                                    <i class="fa-solid fa-couch"></i>
                                </div>
                                <div class="dropdown-text-content">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="dropdown-link-title">INTERIOR DESIGN</span>
                                        <i class="fa-solid fa-arrow-right dropdown-item-arrow"></i>
                                    </div>
                                    <span class="dropdown-link-sub">Luxury Curated Interiors & Joinery</span>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <a href="gallery" class="nav-link-custom <?= $isGallery ? 'active' : ''; ?>">GALLERY</a>
            <a href="testimonials" class="nav-link-custom <?= $isTestimonials ? 'active' : ''; ?>">TESTIMONIALS</a>

            <!-- CAREERS & ENQUIRY DROPDOWN -->
            <div class="nav-item-dropdown">
                <a href="careers" class="nav-link-custom <?= ($isCareers || $isJobEnquiry) ? 'active' : ''; ?> dropdown-trigger" id="careersDropdownTrigger" role="button" aria-expanded="false">
                    CAREERS <i class="fa-solid fa-chevron-down dropdown-arrow ms-1"></i>
                </a>
                <div class="nav-dropdown-menu" aria-labelledby="careersDropdownTrigger">
                    <div class="dropdown-header-bar">
                        <span class="dropdown-header-label">TALENT & CAREERS</span>
                    </div>
                    <ul class="dropdown-list-wrapper m-0 p-0 list-unstyled">
                        <li>
                            <a href="careers" class="dropdown-link-custom <?= $isCareers ? 'active' : ''; ?>">
                                <div class="dropdown-icon-box">
                                    <i class="fa-solid fa-briefcase"></i>
                                </div>
                                <div class="dropdown-text-content">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="dropdown-link-title">JOB POSTINGS</span>
                                        <i class="fa-solid fa-arrow-right dropdown-item-arrow"></i>
                                    </div>
                                    <span class="dropdown-link-sub">Active Architectural Openings</span>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="job-enquiry" class="dropdown-link-custom <?= $isJobEnquiry ? 'active' : ''; ?>">
                                <div class="dropdown-icon-box">
                                    <i class="fa-solid fa-paper-plane"></i>
                                </div>
                                <div class="dropdown-text-content">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="dropdown-link-title">JOB ENQUIRY</span>
                                        <i class="fa-solid fa-arrow-right dropdown-item-arrow"></i>
                                    </div>
                                    <span class="dropdown-link-sub">Submit Candidate Application & CV</span>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Desktop Header CTA -->
        <div class="d-none d-lg-flex align-items-center desktop-cta">
            <a href="contact" class="btn-premium btn-accent <?= $isContact ? 'active-cta' : ''; ?>">
                INQUIRE & CONTACT <i class="fa-solid fa-arrow-right btn-icon-arrow"></i>
            </a>
        </div>

        <!-- Mobile Navigation Hamburger Button -->
        <button class="mobile-nav-toggle d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNavDrawer" aria-controls="mobileNavDrawer" aria-label="Toggle navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</header>

<!-- Mobile Navigation Drawer -->
<div class="offcanvas offcanvas-end mobile-offcanvas" tabindex="-1" id="mobileNavDrawer" aria-labelledby="mobileNavDrawerLabel">
    <div class="offcanvas-header">
        <a href="./" class="navbar-brand-logo">
            <span class="brand-text"><?= htmlspecialchars($siteSettings['brand_name']); ?></span>
            <span class="brand-sub"><?= htmlspecialchars($siteSettings['sub_brand']); ?></span>
        </a>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column justify-content-between">
        <ul class="mobile-nav-list">
            <li><a href="./" class="mobile-nav-link <?= $isHome ? 'active' : ''; ?>" data-bs-dismiss="offcanvas">HOME</a></li>
            <li><a href="about" class="mobile-nav-link <?= $isAbout ? 'active' : ''; ?>" data-bs-dismiss="offcanvas">ABOUT US</a></li>
            <li class="mobile-nav-accordion my-2">
                <div class="mobile-nav-header text-uppercase font-serif fs-4 fw-bold text-accent mb-2">
                    SERVICES
                </div>
                <ul class="mobile-sub-list ps-3 list-unstyled border-start border-accent-subtle ms-2">
                    <li class="mb-2"><a href="architecture" class="mobile-nav-sublink <?= $isArchitecture ? 'active' : ''; ?>" data-bs-dismiss="offcanvas"><i class="fa-solid fa-compass-drafting me-2 small"></i> ARCHITECTURE</a></li>
                    <li class="mb-2"><a href="interior-design" class="mobile-nav-sublink <?= $isInterior ? 'active' : ''; ?>" data-bs-dismiss="offcanvas"><i class="fa-solid fa-couch me-2 small"></i> INTERIOR DESIGN</a></li>
                </ul>
            </li>
            <li><a href="gallery" class="mobile-nav-link <?= $isGallery ? 'active' : ''; ?>" data-bs-dismiss="offcanvas">PROJECT GALLERY</a></li>
            <li><a href="testimonials" class="mobile-nav-link <?= $isTestimonials ? 'active' : ''; ?>" data-bs-dismiss="offcanvas">CLIENT STORIES</a></li>
            <li class="mobile-nav-accordion my-2">
                <div class="mobile-nav-header text-uppercase font-serif fs-4 fw-bold text-accent mb-2">
                    TALENT & CAREERS
                </div>
                <ul class="mobile-sub-list ps-3 list-unstyled border-start border-accent-subtle ms-2">
                    <li class="mb-2"><a href="careers" class="mobile-nav-sublink <?= $isCareers ? 'active' : ''; ?>" data-bs-dismiss="offcanvas"><i class="fa-solid fa-briefcase me-2 small"></i> JOB POSTINGS</a></li>
                    <li class="mb-2"><a href="job-enquiry" class="mobile-nav-sublink <?= $isJobEnquiry ? 'active' : ''; ?>" data-bs-dismiss="offcanvas"><i class="fa-solid fa-paper-plane me-2 small"></i> JOB ENQUIRY</a></li>
                </ul>
            </li>
            <li><a href="<?= $isHome ? '#partners' : './#partners'; ?>" class="mobile-nav-link" data-bs-dismiss="offcanvas">OUR PARTNERS</a></li>
        </ul>

        <div>
            <a href="contact" class="btn-premium btn-accent w-100" data-bs-dismiss="offcanvas">
                INQUIRE & CONTACT <i class="fa-solid fa-arrow-right btn-icon-arrow"></i>
            </a>
            <p class="mt-4 text-center text-muted small">
                <?= htmlspecialchars($siteSettings['contact_email']); ?><br>
                <?= htmlspecialchars($siteSettings['contact_phone']); ?>
            </p>
        </div>
    </div>
</div>

<!-- Primary Semantic Main Landmark for Search Engine Hierarchy -->
<main id="main-content" class="site-main-content">

