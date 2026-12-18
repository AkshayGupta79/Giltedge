<?php
/**
 * GILT EDGE ARCHITECTS — LUXURY ARCHITECTURE & INTERIOR DESIGN
 * Client Testimonials & Endorsements Dedicated Page
 */

require_once __DIR__ . '/config/database.php';

// Initialize Content Repository
$repository = new ContentRepository();

// Fetch Data for Standalone Testimonials Page
$siteSettings        = $repository->getSiteSettings();
$testimonialsHero    = $repository->getTestimonialsPageHero();
$extendedTestimonials = $repository->getExtendedTestimonials();
$partners            = $repository->getPartners();

// SEO Metadata Configuration for Dedicated Testimonials Page
$pageTitle       = "Client Stories & Testimonials — Architectural Reviews | GILT EDGE";
$pageDescription = "Read authentic client reviews, endorsements, and stories from estate owners, art collectors, luxury brands, and institutional partners who commissioned Gilt Edge Architects.";
$pageKeywords    = "client testimonials, architectural reviews, luxury interior feedback, client stories, Gilt Edge Architects reviews, luxury home builder reviews";
$baseUrl         = getBaseUrl();
$canonicalUrl    = getBaseUrl('testimonials');

// Breadcrumb Structured Data Schema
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
            "name" => "Client Testimonials",
            "item" => $canonicalUrl
        ]
    ]
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

// Aggregate Rating Structured Data Schema for Google Rich Snippets
$reviewSchemaJson = json_encode([
    "@context" => "https://schema.org",
    "@type" => "ProfessionalService",
    "name" => "Gilt Edge Architects",
    "image" => $baseUrl . "/assets/images/hero/hero_banner.jpg",
    "telephone" => "+91-141-2378558",
    "email" => "giltdesign@gmail.com",
    "url" => $baseUrl,
    "address" => [
        "@type" => "PostalAddress",
        "streetAddress" => "D-8 Kalwar Scheme, Gopal Bari, Near Railway Station",
        "addressLocality" => "Jaipur",
        "addressRegion" => "Rajasthan",
        "postalCode" => "302001",
        "addressCountry" => "IN"
    ],
    "aggregateRating" => [
        "@type" => "AggregateRating",
        "ratingValue" => "4.9",
        "reviewCount" => count($extendedTestimonials),
        "bestRating" => "5",
        "worstRating" => "1"
    ]
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

// Include Layout Components in Standard Order
include_once __DIR__ . '/includes/header.php';
include_once __DIR__ . '/includes/navbar.php';
include_once __DIR__ . '/includes/testimonials_hero.php';
include_once __DIR__ . '/includes/testimonials_content.php';
include_once __DIR__ . '/includes/partners.php';
include_once __DIR__ . '/includes/footer.php';
