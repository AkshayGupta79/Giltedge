# ADR-0010: Deployment Guide & Environment Setup

## Status
Accepted & Active

## Local Development Setup (XAMPP macOS / Windows)

The project is currently installed and running under local Apache/MySQL via XAMPP.

### 1. Directory Location
- **Path**: `/Applications/XAMPP/xamppfiles/htdocs/giltedge/`
- **Local URL**: `http://localhost/giltedge/`

### 2. Database Initialization
1. Start Apache and MySQL via the XAMPP Control Panel.
2. Open phpMyAdmin (`http://localhost/phpmyadmin/`).
3. Create a new database named `giltedge_db` with collation `utf8mb4_unicode_ci`.
4. Import the schema file located at `/Applications/XAMPP/xamppfiles/htdocs/giltedge/database/database.sql`.
5. Database connection credentials in `/config/database.php` default to:
   ```php
   $host     = "localhost";
   $db_name  = "giltedge_db";
   $username = "root";
   $password = "";
   ```

---

## Live Deployment Guide (Hostinger Shared Hosting)

The platform is designed for deployment to **Hostinger Shared Hosting** (cPanel / hPanel).

### Step 1: Uploading Files
1. Compress the contents of `/Applications/XAMPP/xamppfiles/htdocs/giltedge/` into a `.zip` archive (excluding `.git` or local temporary scratch files).
2. Open Hostinger **File Manager** and navigate to `public_html/` (or the respective addon domain folder).
3. Upload and extract the archive directly into `public_html/`.

### Step 2: Live Database Setup
1. In Hostinger hPanel, navigate to **Databases** ➔ **MySQL Databases**.
2. Create a new database:
   - Database Name: e.g. `u123456789_giltedge`
   - MySQL Username: e.g. `u123456789_giltuser`
   - MySQL Password: e.g. `AStrongPassword#2026`
3. Click on **Enter phpMyAdmin** for the new database.
4. Click **Import** and upload `database/database.sql`.

### Step 3: Updating Database Credentials in `config/database.php`
Edit lines 9–13 of `/Applications/XAMPP/xamppfiles/htdocs/giltedge/config/database.php` (on the live server):
```php
class Database {
    private $host     = "localhost";                     // Usually 'localhost' on Hostinger
    private $db_name  = "u123456789_giltedge";           // Your Hostinger Database Name
    private $username = "u123456789_giltuser";           // Your Hostinger MySQL Username
    private $password = "AStrongPassword#2026";          // Your Hostinger MySQL Password
    private $conn     = null;
```

### Step 4: Updating `.htaccess` for Production Root Domain
When deploying to the root of a domain (e.g. `https://giltedgearchitects.com/`):
1. Open `.htaccess` in `public_html/`.
2. Change:
   ```apache
   RewriteBase /giltedge/
   ```
   To:
   ```apache
   RewriteBase /
   ```
3. Update the 301 redirect conditions to remove the `/giltedge/` subfolder path:
   ```apache
   RewriteCond %{THE_REQUEST} \s/about\.php[\s?] [NC]
   RewriteRule ^about\.php$ about [R=301,L]
   ```
4. Uncomment the HTTPS canonical enforcement lines:
   ```apache
   RewriteCond %{HTTPS} off
   RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
   ```

### Step 5: Updating `robots.txt`
In `robots.txt`, change:
```text
Sitemap: http://localhost/giltedge/sitemap.xml
```
To:
```text
Sitemap: https://www.giltedgearchitects.com/sitemap.xml
```

### Step 6: Verifying Production Deployment
- Verify all clean slugs resolve properly (`/about`, `/architecture`, `/gallery`, etc.).
- Log into Admin Panel at `/admin/login.php` using `admin@gmail.com` / `Admin@123`.
- Test image and video uploads to ensure folder permissions (`755` for directories, `644` for files).
- Submit a test inquiry on `/contact` and a candidate application on `/job-enquiry`.
