<?php
/**
 * GILT EDGE ARCHITECTS — LUXURY ARCHITECTURE & INTERIOR DESIGN
 * Main Entry Point (Home Page Only)
 */

require_once __DIR__ . '/config/database.php';

// Initialize Content Repository
$repository = new ContentRepository();

// Fetch Data for Sections (with fallback support)
$siteSettings        = $repository->getSiteSettings();
$heroData            = $repository->getHeroData();
$marqueeItems        = $repository->getMarqueeItems();
$homeStats           = $repository->getHomeStats();
$aboutHeroData       = $repository->getAboutPageHero();
$aboutVerticals      = $repository->getAboutVerticals();
$architectureServices= $repository->getArchitectureServices();
$interiorServices    = $repository->getInteriorServices();
$processSteps        = $repository->getHomeProcessSteps();
$galleryProjects     = $repository->getGalleryProjects();
$partners            = $repository->getPartners();
$testimonials        = $repository->getTestimonials();
$faqs                = $repository->getFaqs();

// SEO Metadata Configuration for Home Page
$pageTitle       = "GILT EDGE ARCHITECTS — High-End Luxury Architecture & Interior Design Studio";
$pageDescription = "Gilt Edge Architects is an internationally recognized luxury architecture and interior design studio crafting bespoke private residences, commercial landmarks, and sensory spaces.";
$pageKeywords    = "luxury architecture firm, interior design studio, residential architects, luxury villa design, bespoke furniture design, commercial architecture";
$canonicalUrl    = rtrim(getBaseUrl(), '/') . '/';

// Include Layout Components in Exact Required Order
include_once __DIR__ . '/includes/header.php';
include_once __DIR__ . '/includes/navbar.php';
include_once __DIR__ . '/includes/hero.php';
include_once __DIR__ . '/includes/marquee.php';
include_once __DIR__ . '/includes/stats.php';
include_once __DIR__ . '/includes/about_preview.php';
include_once __DIR__ . '/includes/services.php';
include_once __DIR__ . '/includes/process.php';
include_once __DIR__ . '/includes/gallery.php';
include_once __DIR__ . '/includes/partners.php';
include_once __DIR__ . '/includes/testimonials.php';
include_once __DIR__ . '/includes/faq.php';
include_once __DIR__ . '/includes/home_inquiry.php';
include_once __DIR__ . '/includes/footer.php';
