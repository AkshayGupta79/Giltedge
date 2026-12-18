<?php
/**
 * GILT EDGE ARCHITECTS — LUXURY ARCHITECTURE & INTERIOR DESIGN
 * Careers & Job Postings Dedicated Page
 */

require_once __DIR__ . '/config/database.php';

// Initialize Content Repository
$repository = new ContentRepository();

// Fetch Data for Careers Page
$siteSettings = $repository->getSiteSettings();
$careersHero  = $repository->getCareersHeroData();
$jobPostings  = $repository->getJobPostings(true);
$partners     = $repository->getPartners();

// SEO Metadata Configuration
$pageTitle       = "Careers & Job Postings — Architectural Openings | GILT EDGE ARCHITECTS";
$pageDescription = "Explore active job openings for senior architects, luxury interior designers, CGI visualizers, and project site managers at Gilt Edge Architects.";
$pageKeywords    = "architecture jobs, interior designer hiring, 3D CGI visualizer career, architectural project manager jobs, Gilt Edge careers, Jaipur architecture jobs";
$baseUrl         = getBaseUrl();
$canonicalUrl    = getBaseUrl('careers');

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
            "name" => "Careers & Job Postings",
            "item" => $canonicalUrl
        ]
    ]
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

// JobPosting Schema.org JSON-LD for Google Jobs Integration
$jobPostingSchemas = [];
foreach ($jobPostings as $job) {
    $jobPostingSchemas[] = [
        "@context" => "https://schema.org",
        "@type" => "JobPosting",
        "title" => $job['title'],
        "description" => $job['overview'] . " " . $job['responsibilities'] . " " . $job['requirements'],
        "identifier" => [
            "@type" => "PropertyValue",
            "name" => "Gilt Edge Architects",
            "value" => $job['job_code']
        ],
        "datePosted" => date('Y-m-d', strtotime($job['created_at'] ?? '2026-01-01')),
        "employmentType" => "FULL_TIME",
        "hiringOrganization" => [
            "@type" => "Organization",
            "name" => "Gilt Edge Architects",
            "sameAs" => $baseUrl,
            "logo" => $baseUrl . "/assets/images/hero/hero_banner.jpg"
        ],
        "jobLocation" => [
            "@type" => "Place",
            "address" => [
                "@type" => "PostalAddress",
                "streetAddress" => "D-8 Kalwar Scheme, Gopal Bari",
                "addressLocality" => "Jaipur",
                "addressRegion" => "Rajasthan",
                "postalCode" => "302001",
                "addressCountry" => "IN"
            ]
        ]
    ];
}
$jobPostingSchemaJson = !empty($jobPostingSchemas) ? json_encode($jobPostingSchemas, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) : null;

// Include Layout Components in Standard Order
include_once __DIR__ . '/includes/header.php';
include_once __DIR__ . '/includes/navbar.php';
include_once __DIR__ . '/includes/careers_hero.php';
include_once __DIR__ . '/includes/careers_content.php';
include_once __DIR__ . '/includes/partners.php';
include_once __DIR__ . '/includes/footer.php';
