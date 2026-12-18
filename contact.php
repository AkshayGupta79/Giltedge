<?php
/**
 * GILT EDGE ARCHITECTS — LUXURY ARCHITECTURE & INTERIOR DESIGN
 * Contact Us Dedicated Page
 */

require_once __DIR__ . '/config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Initialize Content Repository
$repository = new ContentRepository();

// Handle Client Project Inquiry Form Submission (Both AJAX & Standard POST)
$inquiryFeedback = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') 
              || (isset($_POST['is_ajax']) && $_POST['is_ajax'] === '1');

    if (!verifyCsrfToken()) {
        $response = ['success' => false, 'message' => 'Security token expired or invalid request. Please reload the page and try again.'];
        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode($response);
            exit();
        }
        $_SESSION['inquiry_feedback'] = $response;
        header("Location: contact#contact-inquiry-form");
        exit();
    }

    $saved = $repository->saveContactInquiry($_POST);
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode($saved);
        exit();
    }

    $_SESSION['inquiry_feedback'] = $saved;
    header("Location: contact#contact-inquiry-form");
    exit();
}

// Consume flash feedback if present
if (isset($_SESSION['inquiry_feedback'])) {
    $inquiryFeedback = $_SESSION['inquiry_feedback'];
    unset($_SESSION['inquiry_feedback']);
}

// Fetch Data for Contact Page Sections
$siteSettings   = $repository->getSiteSettings();
$contactHero    = $repository->getContactPageHero();
$companyDetails = $repository->getCompanyDetails();
$partners       = $repository->getPartners();
$testimonials   = $repository->getTestimonials();

// SEO Metadata Configuration for Contact Page
$pageTitle       = "Contact Us — Architectural Consultations & Inquiries | GILT EDGE";
$pageDescription = "Get in touch with Gilt Edge Architects for luxury residential, commercial, or interior design consultations. Located in Jaipur, India.";
$pageKeywords    = "contact architects, architectural consultation, hire luxury interior designer, Jaipur architects address, architecture office contact";
$baseUrl         = getBaseUrl();
$canonicalUrl    = getBaseUrl('contact');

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
            "name" => "Contact Us",
            "item" => $canonicalUrl
        ]
    ]
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

// Include Layout Components
include_once __DIR__ . '/includes/header.php';
include_once __DIR__ . '/includes/navbar.php';
include_once __DIR__ . '/includes/contact_hero.php';
include_once __DIR__ . '/includes/contact_content.php';
include_once __DIR__ . '/includes/partners.php';
include_once __DIR__ . '/includes/footer.php';
