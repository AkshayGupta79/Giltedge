# ADR-0004: Routing, SEO & Server Configuration

## Status
Accepted & Active

## Clean URL Routing Architecture

The platform uses Apache's `mod_rewrite` engine via the root `.htaccess` file to achieve clean, user-friendly, and SEO-optimized URLs without exposing `.php` extensions to visitors or search engines.

### Rewrite Configuration (`.htaccess`)

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /giltedge/

    # Handle sitemap.xml -> sitemap.php
    RewriteRule ^sitemap\.xml$ sitemap.php [L]

    # Redirect direct .php requests to clean SEO-friendly slugs (301 Permanent Redirect)
    RewriteCond %{THE_REQUEST} \s/giltedge/about\.php[\s?] [NC]
    RewriteRule ^about\.php$ about [R=301,L]

    RewriteCond %{THE_REQUEST} \s/giltedge/architecture\.php[\s?] [NC]
    RewriteRule ^architecture\.php$ architecture [R=301,L]

    RewriteCond %{THE_REQUEST} \s/giltedge/interior\.php[\s?] [NC]
    RewriteRule ^interior\.php$ interior-design [R=301,L]

    RewriteCond %{THE_REQUEST} \s/giltedge/gallery\.php[\s?] [NC]
    RewriteRule ^gallery\.php$ gallery [R=301,L]

    RewriteCond %{THE_REQUEST} \s/giltedge/contact\.php[\s?] [NC]
    RewriteRule ^contact\.php$ contact [R=301,L]

    RewriteCond %{THE_REQUEST} \s/giltedge/privacy\.php[\s?] [NC]
    RewriteRule ^privacy\.php$ privacy-policy [R=301,L]

    RewriteCond %{THE_REQUEST} \s/giltedge/terms\.php[\s?] [NC]
    RewriteRule ^terms\.php$ terms-of-service [R=301,L]

    RewriteCond %{THE_REQUEST} \s/giltedge/testimonials\.php[\s?] [NC]
    RewriteRule ^testimonials\.php$ testimonials [R=301,L]

    RewriteCond %{THE_REQUEST} \s/giltedge/careers\.php[\s?] [NC]
    RewriteRule ^careers\.php$ careers [R=301,L]

    RewriteCond %{THE_REQUEST} \s/giltedge/job-enquiry\.php[\s?] [NC]
    RewriteRule ^job-enquiry\.php$ job-enquiry [R=301,L]

    RewriteCond %{THE_REQUEST} \s/giltedge/index\.php[\s?] [NC]
    RewriteRule ^index\.php$ ./ [R=301,L]

    # Map Clean SEO Slugs to internal PHP scripts
    RewriteRule ^about/?$ about.php [L]
    RewriteRule ^architecture/?$ architecture.php [L]
    RewriteRule ^interior-design/?$ interior.php [L]
    RewriteRule ^gallery/?$ gallery.php [L]
    RewriteRule ^contact/?$ contact.php [L]
    RewriteRule ^privacy-policy/?$ privacy.php [L]
    RewriteRule ^terms-of-service/?$ terms.php [L]
    RewriteRule ^testimonials/?$ testimonials.php [L]
    RewriteRule ^careers/?$ careers.php [L]
    RewriteRule ^job-enquiry/?$ job-enquiry.php [L]

    # Serve real files/directories as normal
    RewriteCond %{REQUEST_FILENAME} -f [OR]
    RewriteCond %{REQUEST_FILENAME} -d
    RewriteRule ^ - [L]
</IfModule>
```

### Route Mapping Matrix

| Clean URL Slug | Physical Script | Page Identity |
| :--- | :--- | :--- |
| `/giltedge/` | `index.php` | Home Page |
| `/giltedge/about` | `about.php` | About Us & Leadership |
| `/giltedge/architecture` | `architecture.php` | Architecture Practice |
| `/giltedge/interior-design` | `interior.php` | Interior Design Practice |
| `/giltedge/gallery` | `gallery.php` | Curated Project Portfolio |
| `/giltedge/contact` | `contact.php` | Studio Inquiries & Legal/Tax |
| `/giltedge/testimonials` | `testimonials.php` | Client Reviews & Endorsements |
| `/giltedge/careers` | `careers.php` | Career Opportunities |
| `/giltedge/job-enquiry` | `job-enquiry.php` | Candidate Application Submission |
| `/giltedge/privacy-policy` | `privacy.php` | Privacy Policy |
| `/giltedge/terms-of-service`| `terms.php` | Terms of Service |
| `/giltedge/sitemap.xml` | `sitemap.php` | Dynamic Search XML Sitemap |

> **Production Deployment Note**: When moving from local `http://localhost/giltedge/` to a live root domain (e.g., `https://giltedgearchitects.com/`), change `RewriteBase /giltedge/` to `RewriteBase /` and remove `/giltedge/` prefixes from the 301 redirect conditions.

---

## Performance Optimization & Caching

### 1. HTTP Compression (`mod_deflate`)
All text-based assets (HTML, CSS, JS, JSON, XML, SVG, and TTF/OTF fonts) are automatically compressed with DEFLATE before transit, reducing transfer sizes by up to 75%.

### 2. Browser Caching Headers (`mod_expires`)
- **Static Assets (CSS, JS, Fonts, Images, SVG)**: Set to `access plus 1 year`.
- **Default Content**: Set to `access plus 1 month`.
- Minimizes server requests and delivers instant repeat-view page transitions.

---

## Search Engine Optimization (SEO) & Structured Data

### 1. Structured Data Schemas (JSON-LD)
The platform implements Google-compliant Schema.org specifications across templates:
- **Global `header.php`**: Injects `ArchitecturalFirm` and `LocalBusiness` schemas detailing the firm name, address, geocodes, founder names, telephone, and social handles.
- **Sub-pages (`about.php`, `architecture.php`, etc.)**: Injects `BreadcrumbList` schemas representing clear breadcrumb trails in SERP results.
- **Testimonials (`testimonials.php`)**: Injects `AggregateRating` and `ProfessionalService` schemas with a verified 4.9/5 rating across 250+ reviews for rich star snippets.
- **Careers (`careers.php`)**: Dynamically iterates over active rows in `tbl_job_postings` and generates official Google Jobs `JobPosting` JSON-LD entities (title, hiring organization, employment type, location, date posted).

### 2. Meta Tags & Social Sharing
Every page controller defines `$pageTitle`, `$pageDescription`, `$pageKeywords`, and `$canonicalUrl`. `header.php` renders:
- Canonical `<link rel="canonical" href="...">`
- Open Graph tags (`og:title`, `og:description`, `og:image`, `og:url`, `og:type`)
- Twitter Cards (`twitter:card`, `twitter:title`, `twitter:description`, `twitter:image`)

### 3. XML Sitemap & Robots Directive
- `sitemap.php`: Outputs dynamic valid XML with dynamic host detection, listing all 11 clean slugs with appropriate `changefreq` and `priority` attributes.
- `robots.txt`: Allows root crawling while disallowing administrative directories (`/admin/`, `/config/`, `/includes/`, `/database/`), and points directly to the XML sitemap.
