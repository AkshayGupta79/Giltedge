<?php
// Dynamic SEO Fallbacks
$metaTitle       = isset($pageTitle) && !empty($pageTitle) ? $pageTitle : ($siteSettings['site_title'] ?? 'GILT EDGE ARCHITECTS — Luxury Architecture & Interior Design Studio');
$metaDescription = isset($pageDescription) && !empty($pageDescription) ? $pageDescription : 'Gilt Edge Architects is an award-winning luxury architecture & interior design practice specializing in bespoke residential estates, commercial landmarks, and master planning.';
$metaKeywords    = isset($pageKeywords) && !empty($pageKeywords) ? $pageKeywords : 'luxury architecture, interior design studio, residential architect, luxury villas, commercial interior design, bespoke joinery, master planning';

$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
$currentHost = $_SERVER['HTTP_HOST'] ?? 'localhost';
$currentUri  = $_SERVER['REQUEST_URI'] ?? '/';
$fullUrl     = $protocol . "://" . $currentHost . strtok($currentUri, '?');

$metaCanonical   = isset($canonicalUrl) && !empty($canonicalUrl) ? $canonicalUrl : $fullUrl;
$siteBaseUrl     = function_exists('getBaseUrl') ? getBaseUrl() : ($protocol . "://" . $currentHost . '/');
$metaOgImage     = isset($ogImage) && !empty($ogImage) ? $ogImage : ($heroData['image_path'] ?? 'assets/images/hero/hero_banner.jpg');
if (!preg_match('~^https?://~i', $metaOgImage)) {
    $metaOgImage = rtrim($siteBaseUrl, '/') . '/' . ltrim($metaOgImage, '/');
}

$styleCssVer = file_exists(__DIR__ . '/../assets/css/style.css') ? filemtime(__DIR__ . '/../assets/css/style.css') : '1.0';
$respCssVer  = file_exists(__DIR__ . '/../assets/css/responsive.css') ? filemtime(__DIR__ . '/../assets/css/responsive.css') : '1.0';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <!-- Performance Optimization: Resource Hints -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
    <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">

    <!-- Favicon -->
    <link rel="icon" type="image/jpeg" href="assets/images/favicon.jpg">

    <!-- Primary SEO Metadata -->
    <title><?= htmlspecialchars($metaTitle); ?></title>
    <meta name="description" content="<?= htmlspecialchars($metaDescription); ?>">
    <meta name="keywords" content="<?= htmlspecialchars($metaKeywords); ?>">
    <meta name="author" content="Gilt Edge Architects">
    <meta name="robots" content="<?= isset($metaRobots) ? htmlspecialchars($metaRobots) : 'index, follow, max-image-preview:large'; ?>">
    <link rel="canonical" href="<?= htmlspecialchars($metaCanonical); ?>">

    <!-- Open Graph / Facebook SEO -->
    <meta property="og:locale" content="en_US">
    <meta property="og:site_name" content="Gilt Edge Architects">
    <meta property="og:title" content="<?= htmlspecialchars($metaTitle); ?>">
    <meta property="og:description" content="<?= htmlspecialchars($metaDescription); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= htmlspecialchars($metaCanonical); ?>">
    <meta property="og:image" content="<?= htmlspecialchars($metaOgImage); ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:alt" content="<?= htmlspecialchars($metaTitle); ?>">

    <!-- Twitter Card Metadata -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@giltedgearchitects">
    <meta name="twitter:creator" content="@giltedgearchitects">
    <meta name="twitter:title" content="<?= htmlspecialchars($metaTitle); ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($metaDescription); ?>">
    <meta name="twitter:image" content="<?= htmlspecialchars($metaOgImage); ?>">

    <!-- Theme Color for Mobile Browsers & Google Snippets -->
    <meta name="theme-color" content="#141413">

    <!-- Google Fonts with font-display=swap -->
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <!-- FontAwesome 6 Icons CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Custom Stylesheets (Asset caching via filemtime for optimal CWV/LCP) -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?= $styleCssVer; ?>">
    <link rel="stylesheet" href="assets/css/responsive.css?v=<?= $respCssVer; ?>">

    <!-- Structured Data: Schema.org JSON-LD (ArchitecturalFirm & LocalBusiness) -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": ["ArchitecturalFirm", "LocalBusiness"],
      "@id": "<?= htmlspecialchars(rtrim($siteBaseUrl, '/') . '/#organization'); ?>",
      "name": "Gilt Edge Architects",
      "alternateName": "Gilt Edge Architecture & Interior Design Studio",
      "url": "<?= htmlspecialchars($siteBaseUrl); ?>",
      "logo": "<?= htmlspecialchars(rtrim($siteBaseUrl, '/') . '/assets/images/hero/hero_banner.jpg'); ?>",
      "image": "<?= htmlspecialchars($metaOgImage); ?>",
      "description": "Bespoke luxury architectural planning, contemporary interior art direction, custom joinery, and turn-key estate master planning.",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "<?= htmlspecialchars($siteSettings['office_address'] ?? 'D-8 Kalwar Scheme, Gopal Bari, Near Railway Station'); ?>",
        "addressLocality": "Jaipur",
        "addressRegion": "Rajasthan",
        "postalCode": "302001",
        "addressCountry": "IN"
      },
      "geo": {
        "@type": "GeoCoordinates",
        "latitude": 26.91896,
        "longitude": 75.78912
      },
      "hasMap": "https://maps.google.com/?q=D-8+Kalwar+Scheme+Gopal+Bari+Jaipur",
      "areaServed": [
        { "@type": "City", "name": "Jaipur" },
        { "@type": "State", "name": "Rajasthan" },
        { "@type": "Country", "name": "India" }
      ],
      "telephone": "<?= htmlspecialchars($siteSettings['contact_phone'] ?? '+919001991271'); ?>",
      "email": "<?= htmlspecialchars($siteSettings['contact_email'] ?? 'giltdesign@gmail.com'); ?>",
      "priceRange": "$$$$",
      "currenciesAccepted": "INR",
      "openingHours": "Mo-Sat 09:30-19:00",
      "sameAs": [
        "https://www.instagram.com/giltedgearchitects",
        "https://www.pinterest.com/giltedgearchitects",
        "https://www.linkedin.com/company/giltedgearchitects"
      ]
    }
    </script>

    <!-- Structured Data: WebSite Schema (Enhances Google Site Name SERP display) -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebSite",
      "@id": "<?= htmlspecialchars(rtrim($siteBaseUrl, '/') . '/#website'); ?>",
      "url": "<?= htmlspecialchars($siteBaseUrl); ?>",
      "name": "Gilt Edge Architects",
      "description": "Luxury Architecture & Interior Design Studio",
      "publisher": {
        "@id": "<?= htmlspecialchars(rtrim($siteBaseUrl, '/') . '/#organization'); ?>"
      }
    }
    </script>

    <?php if (isset($breadcrumbSchemaJson) && !empty($breadcrumbSchemaJson)): ?>
    <!-- Structured Data: BreadcrumbList Schema -->
    <script type="application/ld+json">
    <?= $breadcrumbSchemaJson; ?>
    </script>
    <?php endif; ?>

    <?php if (isset($serviceSchemaJson) && !empty($serviceSchemaJson)): ?>
    <!-- Structured Data: Service Practice Schema -->
    <script type="application/ld+json">
    <?= $serviceSchemaJson; ?>
    </script>
    <?php endif; ?>

    <?php if (isset($reviewSchemaJson) && !empty($reviewSchemaJson)): ?>
    <!-- Structured Data: Aggregate Rating & Professional Reviews Schema -->
    <script type="application/ld+json">
    <?= $reviewSchemaJson; ?>
    </script>
    <?php endif; ?>

    <?php if (isset($jobPostingSchemaJson) && !empty($jobPostingSchemaJson)): ?>
    <!-- Structured Data: Google Jobs JobPosting Schema -->
    <script type="application/ld+json">
    <?= $jobPostingSchemaJson; ?>
    </script>
    <?php endif; ?>

    <?php if (isset($pageSchemaJson) && !empty($pageSchemaJson)): ?>
    <!-- Structured Data: Custom Page Schema -->
    <script type="application/ld+json">
    <?= $pageSchemaJson; ?>
    </script>
    <?php endif; ?>
</head>
<body id="top">

