# ADR-0003: Database Schema & Data Layer

## Status
Accepted & Active

## Database Specifications

- **Database Engine**: MySQL 5.7+ / MariaDB 10.3+
- **Database Name**: `giltedge_db`
- **Default Character Set**: `utf8mb4`
- **Default Collation**: `utf8mb4_unicode_ci` / `utf8mb4_general_ci`
- **Default Table Engine**: `InnoDB`
- **Schema Definition File**: `/Applications/XAMPP/xamppfiles/htdocs/giltedge/database/database.sql`
- **Connection Configuration**: `/Applications/XAMPP/xamppfiles/htdocs/giltedge/config/database.php`

---

## Complete Table Schema Reference (21 Tables)

### 1. `tbl_admin`
Stores administrative authentication credentials.
- `id` INT AUTO_INCREMENT PRIMARY KEY
- `username` VARCHAR(100) NOT NULL UNIQUE
- `email` VARCHAR(150) NOT NULL UNIQUE
- `password` VARCHAR(255) NOT NULL (Stores bcrypt hashes via `password_hash()`)
- `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
- *Default Seed*: User: `admin` | Email: `admin@gmail.com` | Password Hash for: `Admin@123`

### 2. `tbl_site_settings`
Global studio contact information and brand identity strings.
- `id` INT AUTO_INCREMENT PRIMARY KEY
- `site_title` VARCHAR(255) NOT NULL
- `brand_name` VARCHAR(100) NOT NULL
- `sub_brand` VARCHAR(100) NOT NULL
- `contact_email` VARCHAR(150) NOT NULL
- `contact_phone` VARCHAR(50) NOT NULL
- `office_address` TEXT NOT NULL
- `whatsapp_number` VARCHAR(50) NOT NULL
- `website` VARCHAR(150) NOT NULL
- `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP

### 3. `tbl_hero`
Homepage main hero section data.
- `id` INT AUTO_INCREMENT PRIMARY KEY
- `eyebrow` VARCHAR(255) NOT NULL
- `headline_main` VARCHAR(255) NOT NULL
- `headline_accent` VARCHAR(255) NOT NULL
- `description` TEXT NOT NULL
- `cta_text` VARCHAR(100) NOT NULL
- `cta_link` VARCHAR(255) NOT NULL
- `image_path` VARCHAR(255) NOT NULL (Poster fallback image)
- `video_path` VARCHAR(255) DEFAULT NULL (Relative path to MP4, e.g., `assets/video/banner.mp4`)
- `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP

### 4. `tbl_marquee`
Infinite scrolling ticker capability tags.
- `id` INT AUTO_INCREMENT PRIMARY KEY
- `text` VARCHAR(255) NOT NULL
- `display_order` INT DEFAULT 0
- `is_active` TINYINT(1) DEFAULT 1

### 5. `tbl_architecture_services`
The four core disciplines of the architectural practice.
- `id` INT AUTO_INCREMENT PRIMARY KEY
- `service_number` VARCHAR(10) NOT NULL
- `title` VARCHAR(255) NOT NULL
- `description` TEXT NOT NULL
- `link` VARCHAR(255) NOT NULL
- `display_order` INT DEFAULT 0
- `is_active` TINYINT(1) DEFAULT 1

### 6. `tbl_interior_services`
The five specialized interior design services.
- `id` INT AUTO_INCREMENT PRIMARY KEY
- `service_number` VARCHAR(10) NOT NULL
- `title` VARCHAR(255) NOT NULL
- `description` TEXT NOT NULL
- `link` VARCHAR(255) NOT NULL
- `display_order` INT DEFAULT 0
- `is_active` TINYINT(1) DEFAULT 1

### 7. `tbl_gallery`
Curated project portfolio items displayed on both homepage and standalone `/gallery`.
- `id` INT AUTO_INCREMENT PRIMARY KEY
- `project_number` VARCHAR(20) NOT NULL
- `title` VARCHAR(255) NOT NULL
- `category` VARCHAR(100) NOT NULL (e.g., `Residential`, `Commercial`, `Hospitality`)
- `service` VARCHAR(100) NOT NULL (e.g., `Architecture`, `Interior Design`)
- `product_type` VARCHAR(100) NOT NULL (e.g., `Monolithic Villa`, `Penthouse`, `Flagship`)
- `location` VARCHAR(150) NOT NULL (e.g., `Jaipur, Rajasthan`, `Alwar, Rajasthan`)
- `year` VARCHAR(10) NOT NULL
- `sqft` VARCHAR(50) NOT NULL
- `dimensions` VARCHAR(100) DEFAULT NULL
- `description` TEXT DEFAULT NULL
- `image_path` VARCHAR(255) NOT NULL
- `col_size` VARCHAR(50) DEFAULT 'col-lg-6' (Used for responsive masonry grid composition)
- `display_order` INT DEFAULT 0
- `is_active` TINYINT(1) DEFAULT 1
- `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP

### 8. `tbl_partners`
Collaborator luxury brands and artisanal materials manufacturers.
- `id` INT AUTO_INCREMENT PRIMARY KEY
- `name` VARCHAR(150) NOT NULL (e.g., `Vitra`, `Marazzi`, `Flos`, `Poliform`, `Gaggenau`)
- `tagline` VARCHAR(255) NOT NULL
- `display_order` INT DEFAULT 0
- `is_active` TINYINT(1) DEFAULT 1

### 9. `tbl_testimonials`
Verified client reviews and endorsements.
- `id` INT AUTO_INCREMENT PRIMARY KEY
- `quote` TEXT NOT NULL
- `client_name` VARCHAR(150) NOT NULL
- `client_title` VARCHAR(255) NOT NULL
- `project_type` VARCHAR(150) NOT NULL
- `category` VARCHAR(100) DEFAULT 'Residential'
- `rating` INT DEFAULT 5 (1 to 5 stars)
- `is_verified` TINYINT(1) DEFAULT 1
- `is_spotlight` TINYINT(1) DEFAULT 0 (Flags the featured endorsement card)
- `project_image` VARCHAR(255) DEFAULT NULL
- `display_order` INT DEFAULT 0
- `is_active` TINYINT(1) DEFAULT 1

### 10. `tbl_job_postings`
Career openings managed dynamically via admin.
- `id` INT AUTO_INCREMENT PRIMARY KEY
- `job_code` VARCHAR(50) NOT NULL UNIQUE
- `title` VARCHAR(255) NOT NULL
- `department` VARCHAR(100) NOT NULL
- `location` VARCHAR(150) NOT NULL
- `job_type` VARCHAR(50) DEFAULT 'Full-time'
- `experience` VARCHAR(50) NOT NULL
- `overview` TEXT NOT NULL
- `responsibilities` TEXT NOT NULL
- `requirements` TEXT NOT NULL
- `display_order` INT DEFAULT 0
- `is_active` TINYINT(1) DEFAULT 1
- `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP

### 11. `tbl_job_enquiries`
Candidate applications submitted from `/job-enquiry`.
- `id` INT AUTO_INCREMENT PRIMARY KEY
- `job_posting_id` INT DEFAULT NULL
- `applicant_name` VARCHAR(150) NOT NULL
- `email` VARCHAR(150) NOT NULL
- `phone` VARCHAR(50) NOT NULL
- `position_applied` VARCHAR(255) NOT NULL
- `experience_years` VARCHAR(50) NOT NULL
- `portfolio_url` VARCHAR(255) DEFAULT NULL
- `message` TEXT NOT NULL
- `status` VARCHAR(50) DEFAULT 'New' (`New`, `Reviewed`, `Shortlisted`, `Rejected`)
- `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP

### 12. `tbl_page_heroes`
Dynamic, admin-manageable hero banners for all dedicated internal pages.
- `id` INT AUTO_INCREMENT PRIMARY KEY
- `page_slug` VARCHAR(50) NOT NULL UNIQUE (`about`, `architecture`, `interior`, `gallery`, `contact`, `testimonials`, `careers`, `job-enquiry`, `privacy`, `terms`)
- `eyebrow` VARCHAR(255) NOT NULL
- `headline_line1` VARCHAR(255) NOT NULL
- `headline_line2` VARCHAR(255) NOT NULL
- `headline_accent` VARCHAR(255) NOT NULL
- `description` TEXT NOT NULL
- `cta_text` VARCHAR(100) DEFAULT NULL
- `cta_link` VARCHAR(255) DEFAULT NULL
- `image_path` VARCHAR(255) NOT NULL
- `stats_json` TEXT DEFAULT NULL (JSON array of `{value, label}` badges)
- `is_active` TINYINT(1) DEFAULT 1
- `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP

### 13. `tbl_philosophy`
Core architectural and interior design pillars.
- `id` INT AUTO_INCREMENT PRIMARY KEY
- `category` VARCHAR(50) NOT NULL (`architecture`, `interior`)
- `icon` VARCHAR(100) NOT NULL (FontAwesome class name)
- `title` VARCHAR(255) NOT NULL
- `description` TEXT NOT NULL
- `display_order` INT DEFAULT 0
- `is_active` TINYINT(1) DEFAULT 1

### 14. `tbl_process_steps`
The four-phase methodology.
- `id` INT AUTO_INCREMENT PRIMARY KEY
- `category` VARCHAR(50) NOT NULL (`architecture`, `interior`, `home`)
- `step_number` VARCHAR(10) NOT NULL
- `title` VARCHAR(255) NOT NULL
- `subtitle` VARCHAR(255) NOT NULL
- `description` TEXT NOT NULL
- `display_order` INT DEFAULT 0
- `is_active` TINYINT(1) DEFAULT 1

### 15. `tbl_founders`
Executive leadership biographies.
- `id` INT AUTO_INCREMENT PRIMARY KEY
- `name` VARCHAR(150) NOT NULL
- `role` VARCHAR(150) NOT NULL
- `education` VARCHAR(255) NOT NULL (e.g. `MNIT Jaipur`)
- `bio` TEXT NOT NULL
- `quote` VARCHAR(255) NOT NULL
- `image_path` VARCHAR(255) NOT NULL
- `display_order` INT DEFAULT 0
- `is_active` TINYINT(1) DEFAULT 1

### 16. `tbl_verticals`
The 8 commercial and residential sectors served by the firm.
- `id` INT AUTO_INCREMENT PRIMARY KEY
- `number` VARCHAR(10) NOT NULL
- `name` VARCHAR(255) NOT NULL
- `display_order` INT DEFAULT 0
- `is_active` TINYINT(1) DEFAULT 1

### 17. `tbl_expertise`
The 7 core design and execution competencies.
- `id` INT AUTO_INCREMENT PRIMARY KEY
- `number` VARCHAR(10) NOT NULL
- `name` VARCHAR(255) NOT NULL
- `display_order` INT DEFAULT 0
- `is_active` TINYINT(1) DEFAULT 1

### 18. `tbl_about_meta`
Key-value pair narrative content for the About Us story.
- `meta_key` VARCHAR(100) PRIMARY KEY
- `meta_value` TEXT NOT NULL

### 19. `tbl_company_details`
Official tax, legal, banking, and physical credentials.
- `id` INT AUTO_INCREMENT PRIMARY KEY
- `company_name` VARCHAR(255) NOT NULL
- `tagline` VARCHAR(255) NOT NULL
- `website` VARCHAR(150) NOT NULL
- `contact_persons` VARCHAR(255) NOT NULL
- `contact_numbers` VARCHAR(255) NOT NULL
- `email` VARCHAR(150) NOT NULL
- `corporate_address` TEXT NOT NULL
- `company_status` VARCHAR(100) NOT NULL
- `pan` VARCHAR(50) NOT NULL
- `gst_number` VARCHAR(50) NOT NULL
- `financial_with` VARCHAR(150) NOT NULL
- `whatsapp_number` VARCHAR(50) DEFAULT '+919001991271'
- `working_hours` VARCHAR(150) DEFAULT 'Mon - Sat: 10:00 AM - 7:00 PM'
- `map_embed_url` TEXT DEFAULT NULL
- `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP

### 20. `tbl_faqs`
Categorized frequently asked questions and answers.
- `id` INT AUTO_INCREMENT PRIMARY KEY
- `question` VARCHAR(500) NOT NULL
- `answer` TEXT NOT NULL
- `category` VARCHAR(100) DEFAULT 'General'
- `display_order` INT DEFAULT 0
- `is_active` TINYINT(1) DEFAULT 1
- `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
- `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP

### 21. `tbl_terms_sections`
Terms of Service legal sections with summary and key points.
- `id` INT AUTO_INCREMENT PRIMARY KEY
- `section_id` VARCHAR(100) NOT NULL (Anchor tag slug)
- `number` VARCHAR(10) NOT NULL
- `title` VARCHAR(255) NOT NULL
- `summary` VARCHAR(255) NOT NULL
- `content` TEXT NOT NULL
- `key_points_json` TEXT DEFAULT NULL (JSON array of bullet points)
- `display_order` INT DEFAULT 0
- `is_active` TINYINT(1) DEFAULT 1

---

## Data Layer Architecture: `ContentRepository`

Located in `config/database.php`, `ContentRepository` acts as the single data gatekeeper:

1. **Self-Healing Schemas**:
   Methods like `ensureGallerySchema()`, `ensureFaqsTable()`, and `ensureHeroSchema()` check for table existence and column existence (`CREATE TABLE IF NOT EXISTS`, `ALTER TABLE ... ADD COLUMN`) at runtime. This prevents schema drift between development and live hosting.

2. **Zero-Crash Fallback Engine**:
   Every read query wraps database access in a `try/catch` block. If `PDOException` or `Exception` occurs, or if `$this->db` is `null`, the method cleanly returns pre-baked, production-grade fallback arrays. The public site never prints broken SQL errors to users.

3. **Secure Parameterized Queries**:
   All database writes and reads use PDO prepared statements with positional or named parameters (`:param`), completely eliminating SQL injection vectors. Emulated prepares are explicitly turned off (`PDO::ATTR_EMULATE_PREPARES => false`).
