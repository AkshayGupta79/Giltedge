<?php
/**
 * GILT EDGE ARCHITECTS — UNIFIED ADMIN SIDEBAR NAVIGATION
 * Reusable partial component for all admin pages.
 */

$currentPage = basename($_SERVER['PHP_SELF'] ?? '');

$menuItems = [
    [
        'label' => 'Dashboard',
        'url'   => 'index.php',
        'icon'  => 'fa-solid fa-chart-pie'
    ],
    [
        'label' => 'Hero Banner & Video',
        'url'   => 'hero.php',
        'icon'  => 'fa-solid fa-film'
    ],
    [
        'label' => 'Home Marquee Ticker',
        'url'   => 'marquee.php',
        'icon'  => 'fa-solid fa-note-sticky'
    ],
    [
        'label' => 'About & Contact Info',
        'url'   => 'about_contact.php',
        'icon'  => 'fa-solid fa-id-card'
    ],
    [
        'label' => 'Architecture',
        'url'   => 'architecture.php',
        'icon'  => 'fa-solid fa-compass-drafting'
    ],
    [
        'label' => 'Interior Page',
        'url'   => 'interior.php',
        'icon'  => 'fa-solid fa-couch'
    ],
    [
        'label' => 'Gallery Projects',
        'url'   => 'gallery.php',
        'icon'  => 'fa-solid fa-images'
    ],
    [
        'label' => 'Client Inquiries',
        'url'   => 'inquiries.php',
        'icon'  => 'fa-solid fa-envelope'
    ],
    [
        'label' => 'Job Postings',
        'url'   => 'job_postings.php',
        'icon'  => 'fa-solid fa-briefcase'
    ],
    [
        'label' => 'Job Enquiries',
        'url'   => 'job_enquiries.php',
        'icon'  => 'fa-solid fa-envelope-open-text'
    ],
    [
        'label' => 'Home FAQs',
        'url'   => 'faqs.php',
        'icon'  => 'fa-solid fa-circle-question'
    ],
    [
        'label' => 'Client Testimonials',
        'url'   => 'testimonials.php',
        'icon'  => 'fa-solid fa-comments'
    ],
];
?>
<style>
/* Authoritative Sidebar Styling - Prevents Zoom/Shift on Navigation */
.admin-sidebar {
    background: var(--bg-dark, #141413) !important;
    color: #FFFFFF !important;
    min-height: 100vh;
    padding: 32px 24px;
}
.admin-brand {
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: 1.8rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    color: #FFFFFF !important;
    margin-bottom: 2rem;
    display: block;
    text-decoration: none;
}
.admin-nav-link {
    color: rgba(255, 255, 255, 0.7) !important;
    text-decoration: none;
    padding: 12px 16px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 0.9rem !important;
    margin-bottom: 8px !important;
    transition: background 0.2s ease, color 0.2s ease;
}
.admin-nav-link:hover, .admin-nav-link.active {
    background: rgba(255, 255, 255, 0.1) !important;
    color: #FFFFFF !important;
}
</style>
<!-- Sidebar Navigation -->
<div class="col-lg-2 admin-sidebar d-none d-lg-block">
    <a href="index.php" class="admin-brand">GILT EDGE</a>
    <div class="nav flex-column">
        <?php foreach ($menuItems as $item): ?>
            <?php $isActive = ($currentPage === $item['url']); ?>
            <a href="<?= htmlspecialchars($item['url']); ?>" class="admin-nav-link <?= $isActive ? 'active' : ''; ?>">
                <i class="<?= htmlspecialchars($item['icon']); ?> me-2"></i> <?= htmlspecialchars($item['label']); ?>
            </a>
        <?php endforeach; ?>
        
        <a href="../" target="_blank" class="admin-nav-link mt-2">
            <i class="fa-solid fa-globe me-2"></i> View Site
        </a>
        <a href="logout.php" class="admin-nav-link text-danger mt-4">
            <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
        </a>
    </div>
</div>
