<?php
/**
 * GILT EDGE ARCHITECTS — LUXURY ARCHITECTURE & INTERIOR DESIGN
 * Terms of Service Dedicated Page
 */

require_once __DIR__ . '/config/database.php';

// Initialize Content Repository
$repository = new ContentRepository();

// Fetch Data for Terms Page Sections
$siteSettings   = $repository->getSiteSettings();
$termsHero      = $repository->getTermsPageHero();
$termsSections  = $repository->getTermsSections();
$companyDetails = $repository->getCompanyDetails();
$partners       = $repository->getPartners();

// SEO Metadata Configuration for Terms of Service Page
$pageTitle       = "Terms of Service | GILT EDGE ARCHITECTS";
$pageDescription = "Gilt Edge Architects Terms of Service governing architectural design engagement, intellectual property rights, and client agreements.";
$pageKeywords    = "terms of service, architectural design contract, copyright, legal disclaimer";
$baseUrl         = getBaseUrl();
$canonicalUrl    = getBaseUrl('terms-of-service');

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
            "name" => "Terms of Service",
            "item" => $canonicalUrl
        ]
    ]
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

// Include Layout Components
include_once __DIR__ . '/includes/header.php';
include_once __DIR__ . '/includes/navbar.php';
include_once __DIR__ . '/includes/terms_hero.php';
include_once __DIR__ . '/includes/terms_content.php';
include_once __DIR__ . '/includes/partners.php';
include_once __DIR__ . '/includes/footer.php';
