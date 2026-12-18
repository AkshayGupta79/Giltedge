# Gilt Edge Architects — Web Platform & CMS

A full-stack PHP & MySQL web platform and custom Admin CMS for **Gilt Edge Architects** (Architecture, Interior Design, Portfolio Gallery, Testimonials, Careers, and Lead Management).

---

## Prerequisites

Make sure you have the following installed on your machine:

- **XAMPP / MAMP / WAMP** (Apache + PHP 8.0+ + MySQL / MariaDB)
- **Apache `mod_rewrite`** enabled (for clean URLs via `.htaccess`)
- **Git**

---

## Localhost Setup Guide (Step-by-Step)

### 1. Clone the Repository into `htdocs`

Navigate to your XAMPP `htdocs` directory and clone the repository:

- **macOS (XAMPP):**
  ```bash
  cd /Applications/XAMPP/xamppfiles/htdocs
  git clone https://github.com/AkshayGupta79/Giltedge.git giltedge
  cd giltedge
  ```
- **Windows (XAMPP):**
  ```bash
  cd C:\xampp\htdocs
  git clone https://github.com/AkshayGupta79/Giltedge.git giltedge
  cd giltedge
  ```
- **Linux (LAMPP):**
  ```bash
  cd /opt/lampp/htdocs
  git clone https://github.com/AkshayGupta79/Giltedge.git giltedge
  cd giltedge
  ```

> **Note:** Cloning into a folder named `giltedge` ensures URLs like `http://localhost/giltedge/` match cleanly.

---

### 2. Start Apache & MySQL

Open the **XAMPP Control Panel** (or Manager-OSX) and start:
- **Apache Web Server**
- **MySQL Database**

---

### 3. Import the Local Database

The local SQL dump (`database/database.sql`) automatically creates the `giltedge_db` database, all tables, and default seed data.

#### Option A: Using phpMyAdmin (Recommended)
1. Open [http://localhost/phpmyadmin](http://localhost/phpmyadmin) in your browser.
2. Click the **Import** tab in the top navigation bar.
3. Click **Choose File** and select `database/database.sql`.
4. Click **Import** (or **Go**) at the bottom.

#### Option B: Using MySQL CLI
```bash
mysql -u root -p < database/database.sql
```
*(Press Enter if your local MySQL `root` user has no password.)*

> **Note:** `database/giltedge_production.sql` is specifically prepared for shared hosting (e.g., Hostinger) where `CREATE DATABASE` / `USE` statements are restricted. For localhost, use `database/database.sql`.

---

### 4. Configure Environment (`.env`)

Copy `.env.example` to `.env` in the project root:

```bash
cp .env.example .env
```

Update `.env` with your local XAMPP settings:

```env
APP_ENV=local

DB_HOST=localhost
DB_NAME=giltedge_db
DB_USER=root
DB_PASS=

SITE_BASE_URL=http://localhost/giltedge/
```

*(If your local MySQL `root` account has a password, add it to `DB_PASS=`.)*

---

### 5. Check Upload Folder Permissions (macOS / Linux)

To allow image uploads from the Admin Panel (gallery, hero, services, testimonials), ensure `assets/images/` is writable:

```bash
chmod -R 755 assets/images
```

---

### 6. Open the Website & Admin Panel

- **Public Website:** [http://localhost/giltedge/](http://localhost/giltedge/)
- **Executive Report:** [http://localhost/giltedge/executive-report.html](http://localhost/giltedge/executive-report.html)
- **Admin Panel Login:** [http://localhost/giltedge/admin/login.php](http://localhost/giltedge/admin/login.php)

#### Default Admin Credentials
| Field | Value |
| :--- | :--- |
| **Username** | `admin` (or `admin@gmail.com`) |
| **Password** | `Admin@123` |

> **Security Tip:** Change the default admin password after logging in on any live/staging server.

---

## Project Structure

```text
giltedge/
├── admin/                  # Custom CMS Admin Panel (auth, CRUD modules, inquiries)
│   └── includes/           # Admin sidebar & shared partials
├── assets/                 # CSS, JS, images, and hero video
├── config/
│   └── database.php        # PDO database connection, .env loader & data helpers
├── database/
│   ├── database.sql        # Localhost SQL dump (includes CREATE DATABASE)
│   └── giltedge_production.sql  # Shared-hosting SQL dump (no CREATE DATABASE)
├── includes/               # Reusable frontend sections (navbar, hero, footer, etc.)
├── project-adr/            # Architecture Decision Records (0000 - 0012)
├── .env.example            # Environment configuration template
├── .htaccess               # Clean URLs, security headers & file protection
├── index.php               # Homepage & public entry point
└── *.php                   # Public pages (about, architecture, interior, gallery, careers, contact, etc.)
```

---

## Troubleshooting on Localhost

- **404 on clean URLs (e.g. `/about`, `/contact`):**
  Ensure Apache `mod_rewrite` is enabled and `AllowOverride All` is set for your `htdocs` directory in `httpd.conf`.
- **"Could not connect to database server":**
  Verify MySQL is running in XAMPP, `giltedge_db` exists in phpMyAdmin, and `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` in `.env` match your local setup.
- **Image upload fails in Admin Panel:**
  Confirm `assets/images/` subfolders exist and have write permissions (`chmod -R 755 assets/images`).
