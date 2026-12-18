# ADR-0011: Future Roadmap & Pending Work

## Status
Accepted & Active

## Pending Work Items & Technical Roadmap

This document enumerates all pending tasks, deferred enhancements, and client wishlist items identified across project discussions.

---

## High Priority (Client Launch Blockers)

### 1. Final Vector Logo Asset Integration
- **Context**: Logo sketches (combining letters G, E, A with drafting scales and cantilevers) were reviewed and rendered in Phase 5 (Sep 30, 2026). The user explicitly instructed: *"for now I did not add company logo, once we final it I can update from the frontend"*.
- **Task**: Once the vector SVG/PNG logo mark is approved by the client:
  1. Save vector assets into `/assets/images/logo/logo.svg` (and high-res PNG).
  2. Update `/includes/navbar.php` and `/includes/footer.php` to render the SVG brandmark alongside the typography.
  3. Update `favicon.ico` / `favicon.jpg` to match the finalized mark.

### 2. Live Hostinger Deployment Execution
- **Context**: Deployment steps are fully documented in ADR-0010.
- **Task**: When domain DNS and Hostinger hosting account details are provided:
  1. Upload zip archive and import `database/database.sql`.
  2. Configure `config/database.php` live DB credentials.
  3. Adjust `.htaccess` rewrite base from `/giltedge/` to `/`.
  4. Verify SSL certificate binding and HTTPS redirects.

---

## Medium Priority (Backend & Operational Hardening)

### 3. SMTP Email Alerts for Inquiries & Job Applications
- **Context**: Currently, contact form inquiries and candidate job applications are saved directly into the database (`tbl_job_enquiries`).
- **Task**: Integrate a lightweight SMTP mailer (e.g., PHPMailer or native authenticated mail script) to:
  1. Dispatch an instant email alert to `giltdesign@gmail.com` when a new consultation request or candidate application arrives.
  2. Send an automated luxury confirmation email to the user acknowledging receipt within 24–48 hours.

### 4. CSRF Protection for Forms & Admin Operations
- **Context**: Forms currently rely on standard POST handling without unique anti-forgery tokens.
- **Task**: Add session-based CSRF tokens (`$_SESSION['csrf_token'] = bin2hex(random_bytes(32));`) validated on form submission in all admin actions and public forms (`contact.php`, `job-enquiry.php`).

### 5. Automated WebP Image Conversion & Optimization
- **Context**: Project portfolio photography currently utilizes high-resolution JPEG files.
- **Task**: Add automated WebP conversion on upload in `admin/gallery.php` using PHP GD / Imagick to serve smaller file sizes while preserving architectural detail.

---

## Low Priority (Long-term Enhancements)

### 6. Admin Role-Based Access Control (RBAC)
- Allow separating Super Admin (full database access) from HR Reviewer (access limited to `job_enquiries.php`) or Content Editor (limited to gallery and FAQs).

### 7. Custom 404 & 500 Error Pages
- Create bespoke, branded `/404.php` and `/500.php` templates that maintain the luxury ivory/charcoal styling and provide a quick link back to the homepage.
