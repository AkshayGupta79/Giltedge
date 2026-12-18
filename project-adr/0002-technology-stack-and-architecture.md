# ADR-0002: Technology Stack & Architecture

## Status
Accepted & Active

## Architectural Decision

The platform uses a **Modular, Component-Driven Procedural PHP Architecture with a Centralized Data Repository Pattern** built on top of **Bootstrap 5.3**, **Vanilla JavaScript (ES6+)**, and **MySQL (PDO)**.

No heavy monolithic frameworks (such as Laravel, Symfony) or full-fledged CMS engines (WordPress, Drupal) are utilized.

---

## Technical Stack Summary

| Layer | Technology | Version / Specifics |
| :--- | :--- | :--- |
| **Server Runtime** | PHP | 8.0+ (Tested up to PHP 8.2 on XAMPP) |
| **Web Server** | Apache HTTP Server | Mod_rewrite, Mod_deflate, Mod_expires |
| **Database** | MySQL / MariaDB | InnoDB Engine, UTF8mb4 Charset |
| **Database Connector**| PHP PDO | Prepared Statements with Emulated Prepares Disabled |
| **Frontend Framework**| Twitter Bootstrap | 5.3.x (Grid, Offcanvas, Modals, Flex utilities) |
| **Typography & Icons** | FontAwesome 6 + Google Fonts | Cormorant Garamond & Plus Jakarta Sans |
| **Client Scripting** | Vanilla JavaScript | Zero jQuery, Zero external carousel plugins |
| **Deployment Target** | Apache on Linux / Hostinger | Shared Hosting compatible |

---

## Rationale for Architecture Choices

### 1. Why No PHP Framework (Laravel / WordPress)?
- **Blazing Fast Response Times**: A pure PHP procedural architecture delivers TTFB (Time to First Byte) under 50ms on shared hosting, compared to 400ms–1500ms typical for WordPress or heavy MVC frameworks.
- **Minimal Hosting Overhead**: Compatible out-of-the-box with standard shared hosting environments (Hostinger, cPanel) without requiring SSH access, Composer dependency installations, or Node build step runners on the server.
- **Complete Freedom of Layout**: Architectural studios require pixel-perfect editorial compositions, customized staggered masonry layouts, and bespoke micro-interactions that WordPress themes constantly restrict or bloat.
- **Zero Maintenance Drift**: No plugin vulnerabilities, no daily CMS core security updates, and no breaking plugin incompatibilities.

### 2. The Repository Pattern (`ContentRepository`)
Instead of mixing SQL queries directly inside HTML views, all database interactions are isolated in a single class:
- Location: `/Applications/XAMPP/xamppfiles/htdocs/giltedge/config/database.php`
- Class: `ContentRepository` (Over 4,000 lines of code)
- Provides **over 45 strongly typed, sanitized methods** for querying and updating every section of the website.
- **Fail-Safe Offline Mode**: Every single repository method implements an internal mock data fallback. If the local database is unconfigured or MySQL goes offline, the public website automatically falls back to rich built-in mock data rather than crashing or showing a database connection error.

---

## Directory Structure & Component Pipeline

```text
giltedge/
├── .htaccess                 # Clean URL rewrite engine, Gzip compression & browser caching
├── robots.txt                # Crawler directives & sitemap reference
├── sitemap.php               # Dynamic XML sitemap generator
│
├── [Public Root Page Controllers]
├── index.php                 # Home Page entry point
├── about.php                 # About Us & Studio History
├── architecture.php          # Architecture Practice & Services
├── interior.php              # Interior Design Practice & Services
├── gallery.php               # Interactive Filterable Project Portfolio
├── contact.php               # Studio Inquiries & Legal/Tax Details
├── testimonials.php          # Client Endorsements & Rating Schema
├── careers.php               # Career Openings (Schema.org JobPosting)
├── job-enquiry.php           # Job Candidate Submission Form
├── privacy.php               # Privacy Policy
├── terms.php                 # Terms of Service with Sticky TOC
│
├── config/
│   └── database.php          # PDO Database Connection & Master ContentRepository
│
├── database/
│   └── database.sql          # Full MySQL Schema Dump & Default Seed Data
│
├── includes/                 # 35 Modular Layout Components & Page Partials
│   ├── header.php            # HTML <head>, Meta tags, DNS preconnect, CSS assets
│   ├── navbar.php            # Utility bar (IST Live Clock) + Sticky Main Navigation
│   ├── footer.php            # Luxury Dark Footer, Map Card, IST Clock, Socials
│   ├── hero.php              # Autoplay Video Hero Section (Homepage)
│   ├── marquee.php           # Horizontal Infinite CSS Ticker
│   ├── stats.php             # Milestone Counter Strip
│   ├── about_preview.php     # Teaser Story Section
│   ├── services.php          # Split-Chapter Architecture & Interior Preview
│   ├── process.php           # 4-Step Studio Methodology
│   ├── gallery.php           # Curated Homepage Showcase Grid
│   ├── partners.php          # Collaborator Brands Strip
│   ├── testimonials.php      # Testimonial Carousel Component
│   ├── faq.php               # Dynamic Accordion FAQs
│   ├── home_inquiry.php      # Bottom Consultation CTA Banner
│   │
│   ├── about_hero.php        # Dedicated About Page Hero
│   ├── about_leadership.php  # Founders & Senior Consultant Profiles
│   ├── about_content.php     # Studio Narrative, Verticals & Competencies
│   ├── architecture_hero.php # Dedicated Architecture Hero
│   ├── architecture_content.php # Architecture Services, Philosophy & Process
│   ├── interior_hero.php     # Dedicated Interior Design Hero
│   ├── interior_content.php  # Interior Services, Philosophy & Process
│   ├── gallery_hero.php      # Dedicated Gallery Hero
│   ├── gallery_content.php   # Search, Category Pills, Filter Selects, Modal
│   ├── contact_hero.php      # Dedicated Contact Hero
│   ├── contact_content.php   # Studio Address, Banking/GST, Interactive Form
│   ├── testimonials_hero.php # Dedicated Testimonials Hero
│   ├── testimonials_content.php # Testimonial Grid, Spotlight Card, Category Pills
│   ├── careers_hero.php      # Dedicated Careers Hero
│   ├── careers_content.php   # Active Job Cards & Application Trigger
│   ├── job_enquiry_hero.php  # Dedicated Job Enquiry Hero
│   ├── job_enquiry_content.php # Candidate Application Form
│   ├── privacy_hero.php      # Dedicated Privacy Hero
│   ├── privacy_content.php   # Privacy Policy Clauses
│   ├── terms_hero.php        # Dedicated Terms Hero
│   └── terms_content.php     # Terms Clauses with ScrollSpy Table of Contents
│
├── admin/                    # Administrative CMS Control Panel (13 Files)
│   ├── login.php             # Secure Bcrypt Login Form
│   ├── logout.php            # Session Destroyer
│   ├── index.php             # Unified CMS Dashboard with Metrics
│   ├── hero.php              # Manage Video, Poster, Headlines, CTA
│   ├── marquee.php           # Manage Ticker Items
│   ├── about_contact.php     # Manage About Copy, Founders, Verticals, Tax Details
│   ├── architecture.php      # Manage Architecture Services, Philosophy & Steps
│   ├── interior.php          # Manage Interior Services, Philosophy & Steps
│   ├── gallery.php           # Manage Project Portfolio, Image Uploads, Filters
│   ├── job_postings.php      # Create / Edit Job Vacancies
│   ├── job_enquiries.php     # Review Candidate Resumes & Change Pipeline Status
│   ├── faqs.php              # Create / Edit / Order FAQ Items
│   └── testimonials.php      # Manage Client Reviews, Star Ratings & Spotlight
│
├── assets/
│   ├── css/
│   │   ├── style.css         # Master Luxury Design System (2,606 Lines)
│   │   └── responsive.css    # Responsive Breakpoints & Mobile Overrides (204 Lines)
│   ├── js/
│   │   └── main.js           # Interactive UI Subsystems (567 Lines)
│   ├── video/
│   │   └── banner.mp4        # Autoplay Background Hero Video
│   └── images/
│       ├── favicon.jpg       # Brand Monogram Favicon
│       ├── hero/             # Hero banners & video posters
│       ├── architecture/     # Architecture service photography
│       ├── interior/         # Interior design photography
│       ├── team/             # Sunil Sharma & Abhishek Malhotra portraits
│       └── gallery/          # High-resolution architectural project photography
│
└── project-adr/              # Architecture Decision Records
```

---

## Page Rendering Execution Flow

Every public page controller (e.g. `index.php`, `architecture.php`, `contact.php`) follows a strict standard lifecycle:

```
[ Incoming Request: e.g., /architecture ]
                    │
                    ▼
[ .htaccess rewrites /architecture to architecture.php ]
                    │
                    ▼
[ 1. require_once __DIR__ . '/config/database.php' ]
                    │
                    ▼
[ 2. Instantiate ContentRepository ($repository = new ContentRepository()) ]
                    │
                    ▼
[ 3. Fetch necessary section datasets with automatic fallback ]
     - $heroData = $repository->fetchHeroDataFromDb('architecture', ...)
     - $services = $repository->getArchitectureServices()
     - $philosophy = $repository->getPhilosophyByCategory('architecture')
                    │
                    ▼
[ 4. Define Page Metadata ]
     - $pageTitle, $pageDescription, $pageKeywords, $canonicalUrl
     - Structured JSON-LD schema configuration
                    │
                    ▼
[ 5. Include View Partials Sequentially ]
     - include_once 'includes/header.php'
     - include_once 'includes/navbar.php'
     - include_once 'includes/architecture_hero.php'
     - include_once 'includes/architecture_content.php'
     - include_once 'includes/partners.php'
     - include_once 'includes/testimonials.php'
     - include_once 'includes/footer.php'
```
