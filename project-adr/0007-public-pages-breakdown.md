# ADR-0007: Public Pages Breakdown

## Status
Accepted & Active

## Comprehensive Public Pages Directory (11 Pages)

Each public page operates as an autonomous PHP controller that queries the centralized `ContentRepository`, sets SEO/Schema metadata, and assembles modular view partials from `includes/`.

---

### 1. Home Page (`index.php`)
- **Route**: `http://localhost/giltedge/` (or `/giltedge/index.php` ➔ 301 redirects to `/giltedge/`)
- **Layout Flow**:
  1. `header.php`: Global HTML `<head>`, meta tags, JSON-LD schemas.
  2. `navbar.php`: Utility bar + main sticky navigation.
  3. `hero.php`: Autoplay HTML5 background video (`assets/video/banner.mp4`), luxury headline, CTA button, and 18+ years badge.
  4. `marquee.php`: Infinite CSS-scrolling capabilities ticker.
  5. `stats.php`: 4 studio milestone counters.
  6. `about_preview.php`: Teaser section introducing studio legacy and MNIT alumni founders.
  7. `services.php`: Editorial split-chapter presentation of Architecture and Interior Design disciplines.
  8. `process.php`: 4-phase architectural methodology.
  9. `gallery.php`: Curated portfolio grid of flagship projects.
  10. `partners.php`: Collaborator luxury brands strip.
  11. `testimonials.php`: Client testimonial slider with counter.
  12. `faq.php`: Categorized accordion FAQs.
  13. `home_inquiry.php`: Bottom consultation booking banner.
  14. `footer.php`: Luxury dark interactive footer.

---

### 2. About Us (`about.php`)
- **Clean Route**: `/giltedge/about`
- **Controller Data**:
  - `getAboutPageHero()`: Hero headlines, background photography, and stats JSON (`20+ Years Experience`, `8+ Industry Verticals`, `100% Client-Centric Vision`, `360° Design & Consultancy`).
  - `getFounders()`: Detailed profiles for Ar. Sunil Sharma and Ar. Abhishek Malhotra (education, bios, philosophy quotes).
  - `getSeniorConsultant()`: Bio and credential badge for Senior Consultant Shyam.
  - `getAboutVerticals()`: 8 commercial and residential industry sectors.
  - `getAboutExpertise()`: 7 core architectural competencies.
  - `getAboutMeta()`: Narrative founding story and quotes.
- **Partials**: `about_hero.php`, `about_leadership.php`, `about_content.php`, `partners.php`, `testimonials.php`, `footer.php`.

---

### 3. Architecture Practice (`architecture.php`)
- **Clean Route**: `/giltedge/architecture`
- **Controller Data**:
  - `getArchitecturePageHero()`: Eyebrow, headlines, and milestone stats (`150+ Estates Delivered`, `14 Design Awards`, `100% Sustainable Focus`, `18 Global Cities`).
  - `getPhilosophyByCategory('architecture')`: Contextual Integration, Tectonic & Material Truth, Net-Zero Passive Engineering, Volumetric Flow & Light.
  - `getArchitectureServices()`: The 4 core architectural services.
  - `getArchitectureProcessSteps()`: 4-step execution methodology.
  - `getArchitectureProjects()`: Filtered architectural projects.
- **Partials**: `architecture_hero.php`, `architecture_content.php`, `faq.php`, `partners.php`, `testimonials.php`, `footer.php`.

---

### 4. Interior Design Practice (`interior.php`)
- **Clean Route**: `/giltedge/interior-design`
- **Controller Data**:
  - `getInteriorPageHero()`: Eyebrow, headlines, and interior stats (`300+ Private Residences`, `100% Bespoke Joinery`, `200+ Artisan Network`, `18+ Years Excellence`).
  - `getPhilosophyByCategory('interior')`: Sensory Tactility, Bespoke Millwork & Joinery, Lighting as Sculpture, Biophilic Spatial Harmony.
  - `getInteriorServices()`: The 5 interior design services.
  - `getInteriorProcessSteps()`: 4-step interior design process.
  - `getInteriorProjects()`: Filtered luxury interior projects.
- **Partials**: `interior_hero.php`, `interior_content.php`, `partners.php`, `testimonials.php`, `footer.php`.

---

### 5. Curated Project Gallery (`gallery.php`)
- **Clean Route**: `/giltedge/gallery`
- **Controller Data**:
  - `getGalleryPageHero()`: Eyebrow, headlines, and stats (`250+ Portfolios`, `18+ Years Curated`, `100% Original Works`, `4 Design Disciplines`).
  - `getGalleryProjects()`: All portfolio projects with images, categories, dimensions, and descriptions.
  - `getGalleryCategories()`, `getGalleryServices()`, `getGalleryProductTypes()`: Dynamic filter dimensions.
- **Interactive Features**: Multi-faceted filter bar (real-time search input, category pills, service and product type dropdowns) + Project Detail Modal (`#projectDetailModal`).
- **Partials**: `gallery_hero.php`, `gallery_content.php`, `partners.php`, `testimonials.php`, `footer.php`.

---

### 6. Studio Contact & Corporate Credentials (`contact.php`)
- **Clean Route**: `/giltedge/contact`
- **Controller Data**:
  - `getContactPageHero()`: Eyebrow, headlines, and stats (`24-48 Hours Response`, `20+ Years Experience`, `Jaipur, India Location`, `100% Bespoke Support`).
  - `getCompanyDetails()`: Tax numbers (PAN: `AAGFG0767Q`, GST: `08AAGFG0767Q1ZT`), banking info (Punjab National Bank), partnership credentials, working hours, and Google Maps embed URL.
- **Interactive Features**: Consultation inquiry form (`#contact-inquiry-form`) with direct submit action.
- **Partials**: `contact_hero.php`, `contact_content.php`, `partners.php`, `footer.php`.

---

### 7. Client Endorsements & Testimonials (`testimonials.php`)
- **Clean Route**: `/giltedge/testimonials`
- **Controller Data**:
  - `getTestimonialsPageHero()`: Eyebrow, headlines, and stats (`100% Client Satisfaction`, `250+ Estates Delivered`, `4.9/5 Average Rating`, `36 Yrs Combined Practice`).
  - `getSpotlightTestimonial()`: Featured client testimonial endorsement.
  - `getAllTestimonials()`: Full collection of verified reviews with star ratings (1-5), client roles, and project imagery.
- **SEO Injections**: Embeds Schema.org `AggregateRating` and `ProfessionalService` structured data.
- **Partials**: `testimonials_hero.php`, `testimonials_content.php`, `partners.php`, `footer.php`.

---

### 8. Careers Portal (`careers.php`)
- **Clean Route**: `/giltedge/careers`
- **Controller Data**:
  - `getCareersPageHero()`: Eyebrow, headlines, and practice attributes (`BESPOKE Creative Autonomy`, `GLOBAL Luxury Portfolio`, `BIM & CGI Advanced Workflows`, `100% Craft Integrity`).
  - `getActiveJobPostings()`: Active job vacancies from `tbl_job_postings`.
- **SEO Injections**: Injects official Google Jobs `JobPosting` JSON-LD entities for each active vacancy.
- **Interactive Features**: Each opening features an "APPLY FOR THIS ROLE" button that links directly to `/job-enquiry?position_id={id}`.
- **Partials**: `careers_hero.php`, `careers_content.php`, `partners.php`, `footer.php`.

---

### 9. Candidate Job Application (`job-enquiry.php`)
- **Clean Route**: `/giltedge/job-enquiry`
- **Controller Logic**:
  - Handles `POST` application submissions.
  - Validates inputs (name, email, phone, applied position, experience years, portfolio link, cover message).
  - Persists application to `tbl_job_enquiries` via `ContentRepository::saveJobEnquiry()`.
  - Sets success flash message and handles `?position_id={id}` pre-population.
- **Partials**: `job_enquiry_hero.php`, `job_enquiry_content.php`, `partners.php`, `footer.php`.

---

### 10. Privacy Policy (`privacy.php`)
- **Clean Route**: `/giltedge/privacy-policy`
- **Controller Data**:
  - `getPrivacyPageHero()`: Eyebrow, headlines, and confidentiality stats.
  - Comprehensive clauses covering architectural NDA protection, client data handling, cookie consent, and communications security.
- **Partials**: `privacy_hero.php`, `privacy_content.php`, `partners.php`, `footer.php`.

---

### 11. Terms of Service (`terms.php`)
- **Clean Route**: `/giltedge/terms-of-service`
- **Controller Data**:
  - `getTermsPageHero()`: Eyebrow, headlines, and legal compliance stats.
  - `getTermsSections()`: Clauses fetched from `tbl_terms_sections` with JSON key points.
- **Interactive Features**: Sticky sidebar Table of Contents (`.toc-link`) with real-time ScrollSpy tracking (`initTOCScrollSpy()`).
- **Partials**: `terms_hero.php`, `terms_content.php`, `partners.php`, `footer.php`.
