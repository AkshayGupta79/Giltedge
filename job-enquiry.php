<?php
/**
 * GILT EDGE ARCHITECTS — LUXURY ARCHITECTURE & INTERIOR DESIGN
 * Job Enquiry & Candidate Application Page
 */

require_once __DIR__ . '/config/database.php';

// Initialize Content Repository
$repository = new ContentRepository();

// Handle Form Submission
$formFeedback = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_job_enquiry'])) {
    if (!verifyCsrfToken()) {
        $formFeedback = ['success' => false, 'message' => 'Security token expired or invalid request. Please reload and try again.'];
    } else {
        $formFeedback = $repository->saveJobEnquiry($_POST);
        if ($formFeedback['success']) {
            // Clear post fields after successful submission
            $_POST = [];
        }
    }
}

// Fetch Pre-selected Position if passed via URL parameter ?position_id=X
$positionId = isset($_GET['position_id']) ? intval($_GET['position_id']) : null;
$selectedJob = $positionId ? $repository->getJobPostingById($positionId) : null;

// Fetch Data for Page Rendering
$siteSettings   = $repository->getSiteSettings();
$jobEnquiryHero = $repository->getJobEnquiryHeroData();
$jobPostings    = $repository->getJobPostings(true);
$partners       = $repository->getPartners();

// SEO Metadata Configuration
$pageTitle       = "Submit Job Enquiry & Candidate Application | GILT EDGE ARCHITECTS";
$pageDescription = "Submit your architectural portfolio, resume, and career inquiry to Gilt Edge Architects. We are evaluating top architectural and interior design talent.";
$pageKeywords    = "job enquiry, architect resume submit, interior design application, career inquiry, Gilt Edge hiring, architectural portfolio submission";
$baseUrl         = getBaseUrl();
$canonicalUrl    = getBaseUrl('job-enquiry');

// Breadcrumb Structured Data Schema
$breadcrumbSchemaJson = json_encode([
    "@context" => "https://schema.org",
    "@type" => "BreadcrumbList",
    "itemListElement" => [
        [
            "@type" => "ListItem",
            "position" => 1,
            "name" => "Home",
            "item" => $baseUrl . "/"
        ],
        [
            "@type" => "ListItem",
            "position" => 2,
            "name" => "Careers",
            "item" => $baseUrl . "/careers"
        ],
        [
            "@type" => "ListItem",
            "position" => 3,
            "name" => "Job Enquiry",
            "item" => $canonicalUrl
        ]
    ]
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

// Include Layout Components in Standard Order
include_once __DIR__ . '/includes/header.php';
include_once __DIR__ . '/includes/navbar.php';
include_once __DIR__ . '/includes/job_enquiry_hero.php';
include_once __DIR__ . '/includes/job_enquiry_content.php';
include_once __DIR__ . '/includes/partners.php';
include_once __DIR__ . '/includes/footer.php';
