# ADR-0008: Admin Panel & CMS Back-Office

## Status
Accepted & Active

## Architecture of `admin/` Directory

The admin control panel enables studio staff and content managers to update copy, media, job openings, and project portfolios without writing code or touching the database directly.

All administrative routes live under the `/admin/` directory.

---

## Authentication & Security Model

1. **Session Enforcement**:
   - Every administrative file begins with a session check:
     ```php
     session_start();
     if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
         header('Location: login.php');
         exit;
     }
     ```
2. **Password Hashing**:
   - Authentication against `tbl_admin` uses PHP's native `password_verify($password, $user['password'])`.
   - Passwords are encrypted using `PASSWORD_BCRYPT`.
3. **Default Admin Account**:
   - Username: `admin`
   - Email: `admin@gmail.com`
   - Default Password: `Admin@123`
4. **Post-Redirect-Get (PRG) Pattern**:
   - All form submissions (updates, creations, deletions) process the `POST` request, set a flash message in `$_SESSION`, and issue an immediate `header('Location: ...')` redirect.
   - Prevents duplicate form submissions on page refresh.

---

## Management Modules Reference (13 Files)

### 1. `admin/login.php` & `admin/logout.php`
- Clean, dark-mode branded login portal.
- Rate-limited and validated against `tbl_admin`.
- `logout.php` safely clears `$_SESSION` and destroys the session before redirecting to `login.php`.

### 2. `admin/index.php` (Master Dashboard)
- Unified overview dashboard showing real-time statistics cards:
  - Active Gallery Projects count
  - Open Job Postings count
  - Pending Candidate Enquiries count
  - Active Testimonials count
  - Total FAQs count
- Quick action shortcuts to edit key site sections.

### 3. `admin/hero.php` (Home Hero & Video Manager)
- Allows editing:
  - Eyebrow text
  - Headline Main & Accent words
  - Editorial description paragraph
  - CTA Button Text & Destination URL
  - Poster Fallback Image upload
  - Background MP4 Video upload (`assets/video/banner.mp4`) with automatic file validation and directory placement.

### 4. `admin/marquee.php` (Ticker Manager)
- Manage items in the horizontal scrolling ticker on the homepage:
  - Add new capability tags
  - Edit existing text
  - Reorder items via `display_order`
  - Toggle active/inactive visibility.

### 5. `admin/about_contact.php` (About & Corporate Credentials Editor)
- Unified manager for studio identity:
  - About Us narrative story paragraphs (`story_p1`, `story_p2`, quotes)
  - Team member count and senior leadership profiles (Sunil Sharma, Abhishek Malhotra, Shyam)
  - Industry Verticals (8 items) and Core Competencies (7 items)
  - Corporate details: Company Name, Tagline, PAN, GST number, bank details, contact phone numbers, email, and Google Maps iframe embed code.

### 6. `admin/architecture.php` (Architecture Practice Manager)
- Manage Architecture sub-page content:
  - Architecture Hero copy, background image, and numerical stats
  - The 4 core architecture services (titles, descriptions, links)
  - 4 design philosophy points (icons, titles, explanations)
  - 4-phase architectural process steps.

### 7. `admin/interior.php` (Interior Design Practice Manager)
- Manage Interior Design sub-page content:
  - Interior Hero copy, background image, and numerical stats
  - The 5 specialized interior design services
  - 4 interior design philosophy pillars
  - 4-phase interior styling process steps.

### 8. `admin/gallery.php` (Project Portfolio CMS)
- Full CRUD management of the architectural and interior project portfolio:
  - Project Title & Number
  - Category (Residential, Commercial, Hospitality, Institutional)
  - Architectural Service & Product Type
  - Project Location, Completion Year, Square Footage, and Dimensions
  - Column size class (`col-lg-6`, `col-lg-8`, `col-lg-4`, `col-lg-12`)
  - Image upload handler with file size and MIME-type validation.
  - Active toggle and delete operations.

### 9. `admin/job_postings.php` (HR Career Vacancies Manager)
- Create, update, and toggle active job vacancies:
  - Job Code (e.g. `GEA-ARCH-01`)
  - Job Title, Department, Studio Location, and Employment Type
  - Required Experience level (e.g. `6 - 10 Years`)
  - Detailed Role Overview, Key Responsibilities, and Technical Requirements.
  - Automatically feeds live Google Jobs JSON-LD schema on the frontend.

### 10. `admin/job_enquiries.php` (Candidate Application Review Board)
- Review pipeline for job candidate submissions received from `/job-enquiry`:
  - Displays applicant name, contact details (email, phone), applied role, years of experience, and portfolio link.
  - Read applicant's cover letter/message.
  - Pipeline Status dropdown (`New` ➔ `Reviewed` ➔ `Shortlisted` ➔ `Rejected`) with instant status update.
  - Delete candidate records.

### 11. `admin/faqs.php` (FAQ CMS)
- Comprehensive FAQ manager:
  - Add new Questions and Answers
  - Assign category (`General`, `Architecture`, `Interior Design`, `Process`)
  - Set `display_order`
  - Toggle visibility status (`is_active`).

### 12. `admin/testimonials.php` (Client Testimonials & Spotlight CMS)
- Manage client reviews and endorsements:
  - Client Name, Designation/Title, Project Type, and Category
  - Client Quote narrative
  - Star Rating (1 to 5 stars)
  - Verified Client badge toggle
  - **Spotlight Featured Endorsement** toggle (determines which review renders in the large spotlight card on `/testimonials`).
