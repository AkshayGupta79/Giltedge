<?php
/**
 * GILT EDGE ARCHITECTS — LUXURY ARCHITECTURE & INTERIOR DESIGN
 * Gallery Dedicated Page
 */

require_once __DIR__ . '/config/database.php';

// Initialize Content Repository
$repository = new ContentRepository();

// Fetch Data for Standalone Gallery Page Sections
$siteSettings        = $repository->getSiteSettings();
$galleryHero         = $repository->getGalleryPageHero();
$galleryProjects     = $repository->getGalleryProjects();
$filterOptions       = $repository->getGalleryFilterOptions();
$partners            = $repository->getPartners();
$testimonials        = $repository->getTestimonials();

// SEO Metadata Configuration for Project Gallery Page
$pageTitle       = "Project Gallery — Luxury Architectural Portfolio & Interior Works | GILT EDGE";
$pageDescription = "Browse the architectural and interior design portfolio of Gilt Edge Architects featuring luxury private residences, modern estates, penthouse interiors, and commercial spaces.";
$pageKeywords    = "architectural portfolio, luxury villa gallery, interior design photos, luxury residence showcase, architectural photography";
$baseUrl         = getBaseUrl();
$canonicalUrl    = getBaseUrl('gallery');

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
            "name" => "Project Gallery",
            "item" => $canonicalUrl
        ]
    ]
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

// Include Layout Components in Exact Required Order
include_once __DIR__ . '/includes/header.php';
include_once __DIR__ . '/includes/navbar.php';
include_once __DIR__ . '/includes/gallery_hero.php';
include_once __DIR__ . '/includes/gallery_content.php';
include_once __DIR__ . '/includes/partners.php';
include_once __DIR__ . '/includes/testimonials.php';
include_once __DIR__ . '/includes/footer.php';
