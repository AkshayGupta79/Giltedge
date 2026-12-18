<?php
/**
 * GILT EDGE ARCHITECTS — LUXURY ARCHITECTURE & INTERIOR DESIGN
 * Privacy Policy Dedicated Page
 */

require_once __DIR__ . '/config/database.php';

// Initialize Content Repository
$repository = new ContentRepository();

// Fetch Data for Privacy Policy Page
$siteSettings   = $repository->getSiteSettings();
$privacyHero    = $repository->getPrivacyPageHero();
$companyDetails = $repository->getCompanyDetails();
$partners       = $repository->getPartners();

// SEO Metadata Configuration for Privacy Policy Page
$pageTitle       = "Privacy Policy | GILT EDGE ARCHITECTS";
$pageDescription = "Gilt Edge Architects Privacy Policy detailing data protection, cookie usage, client confidentiality, and security practices.";
$pageKeywords    = "privacy policy, data protection, client confidentiality, cookie policy";
$baseUrl         = getBaseUrl();
$canonicalUrl    = getBaseUrl('privacy-policy');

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
            "name" => "Privacy Policy",
            "item" => $canonicalUrl
        ]
    ]
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

// Include Layout Components
include_once __DIR__ . '/includes/header.php';
include_once __DIR__ . '/includes/navbar.php';
include_once __DIR__ . '/includes/privacy_hero.php';
include_once __DIR__ . '/includes/privacy_content.php';
include_once __DIR__ . '/includes/partners.php';
include_once __DIR__ . '/includes/footer.php';
