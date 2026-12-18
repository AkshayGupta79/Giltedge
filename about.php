<?php
/**
 * GILT EDGE ARCHITECTS — LUXURY ARCHITECTURE & INTERIOR DESIGN
 * About Us Dedicated Page
 */

require_once __DIR__ . '/config/database.php';

// Initialize Content Repository
$repository = new ContentRepository();

// Fetch Data for About Page Sections
$siteSettings    = $repository->getSiteSettings();
$aboutHero       = $repository->getAboutPageHero();
$founders        = $repository->getAboutFounders();
$seniorTeam      = $repository->getAboutSeniorTeam();
$aboutVerticals  = $repository->getAboutVerticals();
$aboutExpertise  = $repository->getAboutExpertise();
$aboutPhilosophy = $repository->getAboutPhilosophy();
$partners        = $repository->getPartners();
$testimonials    = $repository->getTestimonials();

// SEO Metadata Configuration for About Page
$pageTitle       = "About Us — Luxury Architectural Practice & Founders | GILT EDGE ARCHITECTS";
$pageDescription = "Learn about Gilt Edge Architects' legacy, principal founders, architectural philosophy, and multi-disciplinary team delivering bespoke residential and commercial spaces.";
$pageKeywords    = "about gilt edge architects, architectural studio legacy, luxury architects team, principal founders architecture, design philosophy";
$baseUrl         = getBaseUrl();
$canonicalUrl    = getBaseUrl('about');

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
            "name" => "About Us",
            "item" => $canonicalUrl
        ]
    ]
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

// Include Layout Components
include_once __DIR__ . '/includes/header.php';
include_once __DIR__ . '/includes/navbar.php';
include_once __DIR__ . '/includes/about_hero.php';
include_once __DIR__ . '/includes/about_leadership.php';
include_once __DIR__ . '/includes/about_content.php';
include_once __DIR__ . '/includes/partners.php';
include_once __DIR__ . '/includes/testimonials.php';
include_once __DIR__ . '/includes/footer.php';
