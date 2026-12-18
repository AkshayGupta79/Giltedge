<?php
/**
 * GILT EDGE ARCHITECTS — LUXURY ARCHITECTURE & INTERIOR DESIGN
 * Interior Dedicated Page
 */

require_once __DIR__ . '/config/database.php';

// Initialize Content Repository
$repository = new ContentRepository();

// Fetch Data for Interior Page Sections
$siteSettings        = $repository->getSiteSettings();
$interiorHero        = $repository->getInteriorPageHero();
$interiorPhilosophy  = $repository->getInteriorPhilosophy();
$interiorServices    = $repository->getInteriorServices();
$interiorProcess     = $repository->getInteriorProcess();
$interiorProjects    = $repository->getInteriorProjectsOnly();
$partners            = $repository->getPartners();
$testimonials        = $repository->getTestimonials();

// SEO Metadata Configuration for Interior Design Page
$pageTitle       = "Interior Design Studio — Curated Luxury Interiors & Custom Joinery | GILT EDGE";
$pageDescription = "Discover Gilt Edge Interior Design Studio. We specialize in luxury residential interiors, turn-key furniture curation, bespoke millwork, and sensory lighting design.";
$pageKeywords    = "interior design studio, luxury interior design, bespoke joinery, luxury furniture curation, residential interiors, turnkey luxury design";
$baseUrl         = getBaseUrl();
$canonicalUrl    = getBaseUrl('interior-design');

$breadcrumbSchemaJson = json_encode([
    "@context" => "https://schema.org",
    "@type" => "BreadcrumbList",
    "itemListElement" => [
        [
            "@type" => "ListItem",
            "position" => 1,
            "name" => "Home",
            "item" => rtrim($baseUrl, '/') . '/'
        ],
        [
            "@type" => "ListItem",
            "position" => 2,
            "name" => "Interior Design Studio",
            "item" => $canonicalUrl
        ]
    ]
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

$serviceSchemaJson = json_encode([
    "@context" => "https://schema.org",
    "@type" => "Service",
    "name" => "Curated Luxury Interior Design & Custom Millwork",
    "serviceType" => "Interior Design Practice",
    "provider" => [
        "@type" => "ArchitecturalFirm",
        "name" => "Gilt Edge Architects",
        "url" => $baseUrl
    ],
    "areaServed" => [
        ["@type" => "City", "name" => "Jaipur"],
        ["@type" => "State", "name" => "Rajasthan"],
        ["@type" => "Country", "name" => "India"]
    ],
    "description" => "Turnkey interior curation, bespoke cabinetry, sensory lighting architecture, high-end materials, and art direction."
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

// Include Layout Components
include_once __DIR__ . '/includes/header.php';
include_once __DIR__ . '/includes/navbar.php';
include_once __DIR__ . '/includes/interior_hero.php';
include_once __DIR__ . '/includes/interior_content.php';
include_once __DIR__ . '/includes/partners.php';
include_once __DIR__ . '/includes/testimonials.php';
include_once __DIR__ . '/includes/footer.php';
