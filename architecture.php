<?php
/**
 * GILT EDGE ARCHITECTS — LUXURY ARCHITECTURE & INTERIOR DESIGN
 * Architecture Dedicated Page
 */

require_once __DIR__ . '/config/database.php';

// Initialize Content Repository
$repository = new ContentRepository();

// Fetch Data for Architecture Page Sections
$siteSettings        = $repository->getSiteSettings();
$archHero            = $repository->getArchitecturePageHero();
$archPhilosophy      = $repository->getArchitecturePhilosophy();
$archServices        = $repository->getArchitectureServices();
$archProcess         = $repository->getArchitectureProcess();
$archProjects        = $repository->getArchitectureProjectsOnly();
$partners            = $repository->getPartners();
$testimonials        = $repository->getTestimonials();
$faqs                = $repository->getFaqs();

// SEO Metadata Configuration for Architecture Page
$pageTitle       = "Architecture Practice — Bespoke Residential & Commercial Design | GILT EDGE";
$pageDescription = "Explore Gilt Edge Architects' architectural practice services including bespoke residential estates, luxury villas, commercial landmarks, and master planning.";
$pageKeywords    = "architecture practice, residential architecture, luxury villa architects, commercial building design, master planning, sustainable architectural design";
$baseUrl         = getBaseUrl();
$canonicalUrl    = getBaseUrl('architecture');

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
            "name" => "Architecture Practice",
            "item" => $canonicalUrl
        ]
    ]
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

$serviceSchemaJson = json_encode([
    "@context" => "https://schema.org",
    "@type" => "Service",
    "name" => "Luxury Architectural Planning & Design",
    "serviceType" => "Architectural Practice",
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
    "description" => "Bespoke spatial design, luxury residential estates, turnkey villas, commercial landmarks, and sustainable master planning."
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

// Include Layout Components
include_once __DIR__ . '/includes/header.php';
include_once __DIR__ . '/includes/navbar.php';
include_once __DIR__ . '/includes/architecture_hero.php';
include_once __DIR__ . '/includes/architecture_content.php';
include_once __DIR__ . '/includes/partners.php';
include_once __DIR__ . '/includes/testimonials.php';
include_once __DIR__ . '/includes/faq.php';
include_once __DIR__ . '/includes/footer.php';
