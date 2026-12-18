<?php
/**
 * GILT EDGE ARCHITECTS — 404 LUXURY NOT FOUND PAGE
 * Elegant branded fallback when requested pages or projects cannot be resolved.
 */

http_response_code(404);

require_once __DIR__ . '/config/database.php';

$repository   = new ContentRepository();
$siteSettings = $repository->getSiteSettings();

// SEO Metadata Configuration
$pageTitle       = "404 • Page Not Found — GILT EDGE ARCHITECTS";
$pageDescription = "The architectural page, project showcase, or spatial coordinates you are seeking cannot be resolved. Explore our curated portfolio of luxury residences and bespoke interiors.";
$pageKeywords    = "404 error, page not found, Gilt Edge Architects";
$metaRobots      = "noindex, nofollow";
$canonicalUrl    = getBaseUrl('404');

include_once __DIR__ . '/includes/header.php';
include_once __DIR__ . '/includes/navbar.php';
?>

<div class="error-page-main py-6" style="background-color: #0F0F0E; color: #FFFFFF; min-height: 70vh; display: flex; align-items: center;">
    <div class="container text-center py-5">
        <div class="max-w-700 mx-auto">
            <span class="badge px-3 py-2 text-uppercase mb-3" style="background: rgba(194, 109, 71, 0.2); color: #E6A15C; border: 1px solid rgba(194, 109, 71, 0.4); letter-spacing: 2px; font-size: 0.75rem;">
                SPATIAL COORDINATES NOT FOUND
            </span>
            
            <h1 class="display-1 font-serif fw-bold mb-2" style="color: #D4AF37; font-size: calc(3.5rem + 3vw); line-height: 1;">
                404
            </h1>
            
            <h2 class="h3 font-serif mb-4" style="color: #FFFFFF; letter-spacing: 0.05em;">
                The Architectural Blueprint Has Been Relocated
            </h2>
            
            <p class="mb-5 mx-auto text-light opacity-75" style="max-width: 580px; font-size: 1.05rem; line-height: 1.7;">
                The spatial address or project drawing you requested is no longer accessible at this URL. We invite you to explore our live architectural practices and curated portfolio below.
            </p>

            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="<?= getBaseUrl(); ?>" class="btn-premium btn-accent px-4 py-3 text-uppercase fw-semibold" style="letter-spacing: 1px;">
                    <i class="fa-solid fa-house me-2"></i> Return to Homepage
                </a>
                <a href="<?= getBaseUrl('architecture'); ?>" class="btn btn-outline-light rounded-pill px-4 py-3 text-uppercase fw-semibold" style="letter-spacing: 1px; font-size: 0.85rem;">
                    <i class="fa-solid fa-compass-drafting me-2 text-gold"></i> Architecture Works
                </a>
                <a href="<?= getBaseUrl('interior-design'); ?>" class="btn btn-outline-light rounded-pill px-4 py-3 text-uppercase fw-semibold" style="letter-spacing: 1px; font-size: 0.85rem;">
                    <i class="fa-solid fa-couch me-2 text-gold"></i> Interior Works
                </a>
                <a href="<?= getBaseUrl('contact'); ?>" class="btn btn-outline-light rounded-pill px-4 py-3 text-uppercase fw-semibold" style="letter-spacing: 1px; font-size: 0.85rem;">
                    <i class="fa-solid fa-envelope me-2 text-gold"></i> Inquire Project
                </a>
            </div>
        </div>
    </div>
</div>

<?php
include_once __DIR__ . '/includes/footer.php';
?>
