<?php
/**
 * Database Connection & Data Provider
 * High-End Architecture & Interior Design Studio
 */

// Load .env configuration if present (12-factor cloud/cPanel standard)
if (file_exists(__DIR__ . '/../.env')) {
    $envLines = @file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (is_array($envLines)) {
        foreach ($envLines as $line) {
            $line = trim($line);
            if ($line === '' || strpos($line, '#') === 0) continue;
            if (strpos($line, '=') !== false) {
                list($envKey, $envVal) = explode('=', $line, 2);
                $envKey = trim($envKey);
                $envVal = trim($envVal, " \t\n\r\0\x0B\"'");
                $_ENV[$envKey] = $envVal;
                $_SERVER[$envKey] = $envVal;
                if (function_exists('putenv')) {
                    @putenv("$envKey=$envVal");
                }
            }
        }
    }
}

// Helper to reliably read environment variables even if putenv/getenv is restricted on shared hosting
if (!function_exists('getEnvVar')) {
    function getEnvVar($key, $default = '') {
        if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
            return $_ENV[$key];
        }
        if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
            return $_SERVER[$key];
        }
        $val = function_exists('getenv') ? getenv($key) : false;
        return ($val !== false && $val !== '') ? $val : $default;
    }
}

// Production Error Suppression (Prevents sensitive path disclosure on live servers)
if (getEnvVar('APP_ENV') === 'production' || (!empty($_SERVER['SERVER_NAME']) && $_SERVER['SERVER_NAME'] !== 'localhost' && $_SERVER['SERVER_NAME'] !== '127.0.0.1')) {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
}

class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    private $conn = null;

    public function __construct() {
        $this->host     = getEnvVar('DB_HOST', 'localhost');
        $this->db_name  = getEnvVar('DB_NAME', 'giltedge_db');
        $this->username = getEnvVar('DB_USER', 'root');
        $this->password = isset($_ENV['DB_PASS']) ? $_ENV['DB_PASS'] : (isset($_SERVER['DB_PASS']) ? $_SERVER['DB_PASS'] : (function_exists('getenv') && getenv('DB_PASS') !== false ? getenv('DB_PASS') : ''));
    }

    public function getConnection() {
        if ($this->conn !== null) {
            return $this->conn;
        }

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ];

        $targets = [
            "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
            "mysql:host=127.0.0.1;port=3306;dbname=" . $this->db_name . ";charset=utf8mb4",
            "mysql:unix_socket=/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock;dbname=" . $this->db_name . ";charset=utf8mb4"
        ];

        foreach ($targets as $dsn) {
            try {
                $this->conn = new PDO($dsn, $this->username, $this->password, $options);
                if ($this->conn) {
                    break;
                }
            } catch (PDOException $exception) {
                $this->conn = null;
            }
        }

        return $this->conn;
    }
}

/**
 * CSRF Protection Helpers
 */
if (!function_exists('getCsrfToken')) {
    function getCsrfToken() {
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrfField')) {
    function csrfField() {
        $token = htmlspecialchars(getCsrfToken(), ENT_QUOTES, 'UTF-8');
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }
}

if (!function_exists('verifyCsrfToken')) {
    function verifyCsrfToken($token = null) {
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
        if ($token === null) {
            $token = $_POST['csrf_token'] ?? '';
        }
        if (empty($_SESSION['csrf_token']) || empty($token)) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }
}

/**
 * Dynamic Platform Base URL Resolver
 * Seamlessly resolves localhost subdirectory (/giltedge) and live root domains.
 */
if (!function_exists('getBaseUrl')) {
    function getBaseUrl($path = '') {
        $envBase = getenv('SITE_BASE_URL');
        if (!empty($envBase)) {
            $base = rtrim($envBase, '/');
            if (!empty($path)) {
                return $base . '/' . ltrim($path, '/');
            }
            return $base;
        }

        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443) ? "https" : "http";
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $requestUri = $_SERVER['REQUEST_URI'] ?? '';
        
        $baseDir = '';
        if (strpos($scriptName, '/giltedge') === 0 || strpos($requestUri, '/giltedge') === 0) {
            $baseDir = '/giltedge';
        }
        
        $base = $protocol . '://' . $host . $baseDir;
        if (!empty($path)) {
            return rtrim($base, '/') . '/' . ltrim($path, '/');
        }
        return $base;
    }
}

/**
 * Validates an uploaded media file against allowed extensions, MIME types, and maximum filesize.
 *
 * @param array $file $_FILES array item
 * @param array $allowedExts Array of lowercase allowed extensions, e.g. ['jpg', 'jpeg', 'png', 'webp']
 * @param int $maxBytes Max file size in bytes (default 10MB)
 * @return bool True if valid, false otherwise.
 */
if (!function_exists('validateUploadedMedia')) {
    function validateUploadedMedia($file, array $allowedExts, $maxBytes = 10485760) {
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }
        if ($file['size'] > $maxBytes || $file['size'] <= 0) {
            return false;
        }
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExts, true)) {
            return false;
        }

        // Validate MIME type via finfo if available
        if (function_exists('finfo_open') && !empty($file['tmp_name']) && is_uploaded_file($file['tmp_name'])) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            $mimeMap = [
                'jpg'  => ['image/jpeg', 'image/pjpeg'],
                'jpeg' => ['image/jpeg', 'image/pjpeg'],
                'png'  => ['image/png'],
                'webp' => ['image/webp'],
                'gif'  => ['image/gif'],
                'svg'  => ['image/svg+xml', 'text/plain', 'text/xml'],
                'mp4'  => ['video/mp4', 'video/x-m4v'],
                'webm' => ['video/webm'],
                'ogg'  => ['video/ogg', 'audio/ogg'],
                'mov'  => ['video/quicktime'],
                'pdf'  => ['application/pdf']
            ];

            if (isset($mimeMap[$ext]) && !in_array($mime, $mimeMap[$ext], true)) {
                return false;
            }
        }

        return true;
    }
}

/**
 * Data Repository Helper
 * Provides DB records or high-quality default fallbacks
 */
class ContentRepository {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->ensureSeoSchema();
    }

    /**
     * Auto-migrates database tables to ensure Google SEO image_alt columns exist across all image modules.
     */
    public function ensureSeoSchema() {
        if (!$this->db) return;
        try {
            $addColumn = function($table, $column, $definition) {
                try {
                    $cols = [];
                    $stmt = $this->db->query("SHOW COLUMNS FROM {$table}");
                    if ($stmt) {
                        while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            $cols[] = strtolower($r['Field']);
                        }
                    }
                    if (!in_array(strtolower($column), $cols)) {
                        $this->db->exec("ALTER TABLE {$table} ADD COLUMN {$column} {$definition}");
                    }
                } catch (Exception $e) {}
            };

            $addColumn('tbl_hero', 'image_alt', "VARCHAR(255) DEFAULT ''");
            $addColumn('tbl_gallery', 'image_alt', "VARCHAR(255) DEFAULT ''");
            $addColumn('tbl_page_heroes', 'image_alt', "VARCHAR(255) DEFAULT ''");
            $addColumn('tbl_founders', 'image_alt', "VARCHAR(255) DEFAULT ''");
            $addColumn('tbl_testimonials', 'image_alt', "VARCHAR(255) DEFAULT ''");
        } catch (Exception $e) {}
    }

    private function fetchHeroDataFromDb($slug, $fallback) {
        if ($this->db) {
            try {
                $stmt = $this->db->prepare("SELECT * FROM tbl_page_heroes WHERE page_slug = :slug AND is_active = 1 LIMIT 1");
                $stmt->execute([':slug' => $slug]);
                $result = $stmt->fetch();
                if ($result) {
                    if (!empty($result['stats_json'])) {
                        $result['stats'] = json_decode($result['stats_json'], true);
                    } else if (isset($fallback['stats'])) {
                        $result['stats'] = $fallback['stats'];
                    }
                    return array_merge($fallback, array_filter($result, fn($v) => $v !== null && $v !== ''));
                }
            } catch (Exception $e) {}
        }
        return $fallback;
    }

    private function fetchListFromDb($table, $whereClause, $params, $fallback) {
        if ($this->db) {
            try {
                $stmt = $this->db->prepare("SELECT * FROM {$table} WHERE {$whereClause}");
                $stmt->execute($params);
                $items = $stmt->fetchAll();
                if (!empty($items)) return $items;
            } catch (Exception $e) {}
        }
        return $fallback;
    }

    public function getSiteSettings() {
        if ($this->db) {
            try {
                $stmt = $this->db->prepare("SELECT * FROM tbl_site_settings LIMIT 1");
                $stmt->execute();
                $result = $stmt->fetch();
                if ($result) return $result;
            } catch (Exception $e) {}
        }
        return [
            'site_title' => 'GILT EDGE ARCHITECTS — Premium Architecture & Interior Design',
            'brand_name' => 'GILT EDGE',
            'sub_brand' => 'ARCHITECTS',
            'contact_email' => 'giltdesign@gmail.com',
            'contact_phone' => '+91-141-2378558',
            'office_address' => 'D-8 Kalwar Scheme, Gopal Bari, Near Railway Station, Jaipur, Rajasthan 302001',
            'whatsapp_number' => '+919001991271',
            'website' => 'www.giltedgearchitects.com'
        ];
    }

    public function getHeroData() {
        if ($this->db) {
            try {
                $stmt = $this->db->prepare("SELECT * FROM tbl_hero WHERE is_active = 1 LIMIT 1");
                $stmt->execute();
                $result = $stmt->fetch();
                if ($result) {
                    if (empty($result['video_path'])) {
                        $result['video_path'] = 'assets/video/banner.mp4';
                    }
                    return $result;
                }
            } catch (Exception $e) {}
        }
        return [
            'eyebrow' => 'ARCHITECTURE • INTERIOR • BESPOKE SPACES',
            'headline_line1' => 'DESIGNING SPACES',
            'headline_line2' => 'THAT DEFINE',
            'headline_accent' => 'LIVING.',
            'description' => 'We curate timeless residential and commercial environments where architectural precision meets refined interior art direction.',
            'cta_text' => 'EXPLORE OUR WORK',
            'cta_link' => '#gallery',
            'image_path' => 'assets/images/hero/hero_banner.jpg',
            'video_path' => 'assets/video/banner.mp4',
            'image_alt' => 'Gilt Edge Architects — Designing Spaces That Define Living'
        ];
    }

    public function updateHeroData($data, $files = []) {
        $eyebrow         = trim($data['eyebrow'] ?? '');
        $headline_line1  = trim($data['headline_line1'] ?? '');
        $headline_line2  = trim($data['headline_line2'] ?? '');
        $headline_accent = trim($data['headline_accent'] ?? '');
        $description     = trim($data['description'] ?? '');
        $cta_text        = trim($data['cta_text'] ?? '');
        $cta_link        = trim($data['cta_link'] ?? '');
        $imageAlt        = trim($data['image_alt'] ?? '');
        
        $currentHero = $this->getHeroData();
        $imagePath   = $currentHero['image_path'] ?? 'assets/images/hero/hero_banner.jpg';
        $videoPath   = $currentHero['video_path'] ?? 'assets/video/banner.mp4';

        // Handle Poster Image Upload
        if (!empty($files['image_file']['name']) && validateUploadedMedia($files['image_file'], ['jpg', 'jpeg', 'png', 'webp', 'gif'], 15728640)) {
            $ext = strtolower(pathinfo($files['image_file']['name'], PATHINFO_EXTENSION));
            $targetDir = __DIR__ . '/../assets/images/hero/';
            if (!is_dir($targetDir)) {
                @mkdir($targetDir, 0755, true);
            }
            $filename = 'hero_' . time() . '_' . rand(100, 999) . '.' . $ext;
            if (move_uploaded_file($files['image_file']['tmp_name'], $targetDir . $filename)) {
                $imagePath = 'assets/images/hero/' . $filename;
            }
        } elseif (!empty($data['image_path_input'])) {
            $imagePath = trim($data['image_path_input']);
        }

        // Handle Video File Upload
        if (!empty($files['video_file']['name']) && validateUploadedMedia($files['video_file'], ['mp4', 'webm', 'ogg', 'mov'], 104857600)) {
            $ext = strtolower(pathinfo($files['video_file']['name'], PATHINFO_EXTENSION));
            $targetDir = __DIR__ . '/../assets/video/';
            if (!is_dir($targetDir)) {
                @mkdir($targetDir, 0755, true);
            }
            $filename = 'hero_video_' . time() . '_' . rand(100, 999) . '.' . $ext;
            if (move_uploaded_file($files['video_file']['tmp_name'], $targetDir . $filename)) {
                $videoPath = 'assets/video/' . $filename;
            }
        } elseif (!empty($data['video_path_input'])) {
            $videoPath = trim($data['video_path_input']);
        }

        if ($this->db) {
            try {
                // Ensure video_path and image_alt columns exist in tbl_hero table dynamically
                try {
                    $this->db->exec("ALTER TABLE tbl_hero ADD COLUMN video_path VARCHAR(255) DEFAULT 'assets/video/banner.mp4'");
                } catch (Exception $ex) {}
                try {
                    $this->db->exec("ALTER TABLE tbl_hero ADD COLUMN image_alt VARCHAR(255) DEFAULT ''");
                } catch (Exception $ex) {}

                $stmt = $this->db->prepare("SELECT id FROM tbl_hero LIMIT 1");
                $stmt->execute();
                $existing = $stmt->fetch();

                if ($existing) {
                    $updateStmt = $this->db->prepare("UPDATE tbl_hero SET eyebrow = ?, headline_line1 = ?, headline_line2 = ?, headline_accent = ?, description = ?, cta_text = ?, cta_link = ?, image_path = ?, video_path = ?, image_alt = ? WHERE id = ?");
                    return $updateStmt->execute([$eyebrow, $headline_line1, $headline_line2, $headline_accent, $description, $cta_text, $cta_link, $imagePath, $videoPath, $imageAlt, $existing['id']]);
                } else {
                    $insertStmt = $this->db->prepare("INSERT INTO tbl_hero (eyebrow, headline_line1, headline_line2, headline_accent, description, cta_text, cta_link, image_path, video_path, image_alt, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");
                    return $insertStmt->execute([$eyebrow, $headline_line1, $headline_line2, $headline_accent, $description, $cta_text, $cta_link, $imagePath, $videoPath, $imageAlt]);
                }
            } catch (Exception $e) {
                return false;
            }
        }
        return true;
    }

    public function ensureMarqueeSchema() {
        if (!$this->db) return;
        try {
            $this->db->exec("CREATE TABLE IF NOT EXISTS tbl_marquee (
                id INT AUTO_INCREMENT PRIMARY KEY,
                item_text VARCHAR(100) NOT NULL,
                display_order INT DEFAULT 0,
                is_active TINYINT(1) DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $countStmt = $this->db->query("SELECT COUNT(*) FROM tbl_marquee");
            if ($countStmt && $countStmt->fetchColumn() == 0) {
                $defaults = [
                    'ARCHITECTURE',
                    'INTERIOR DESIGN',
                    'BESPOKE RESIDENCES',
                    'CONTEMPORARY LIVING',
                    'MATERIAL MASTERY',
                    'URBAN PLANNING',
                    'SUSTAINABLE LUXURY'
                ];
                $ins = $this->db->prepare("INSERT INTO tbl_marquee (item_text, display_order, is_active) VALUES (?, ?, 1)");
                foreach ($defaults as $idx => $text) {
                    $ins->execute([$text, $idx + 1]);
                }
            }
        } catch (Exception $e) {}
    }

    public function getMarqueeItems() {
        $this->ensureMarqueeSchema();
        if ($this->db) {
            try {
                $stmt = $this->db->prepare("SELECT item_text FROM tbl_marquee WHERE is_active = 1 ORDER BY display_order ASC, id ASC");
                $stmt->execute();
                $items = $stmt->fetchAll(PDO::FETCH_COLUMN);
                if (!empty($items)) return $items;
            } catch (Exception $e) {}
        }
        return [
            'ARCHITECTURE',
            'INTERIOR DESIGN',
            'BESPOKE RESIDENCES',
            'CONTEMPORARY LIVING',
            'MATERIAL MASTERY',
            'URBAN PLANNING',
            'SUSTAINABLE LUXURY'
        ];
    }

    public function getAllMarqueeItems($onlyActive = false) {
        $this->ensureMarqueeSchema();
        if ($this->db) {
            try {
                $sql = "SELECT * FROM tbl_marquee";
                if ($onlyActive) {
                    $sql .= " WHERE is_active = 1";
                }
                $sql .= " ORDER BY display_order ASC, id ASC";
                $stmt = $this->db->query($sql);
                $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
                if (!empty($items)) return $items;
            } catch (Exception $e) {}
        }
        $defaults = [
            'ARCHITECTURE', 'INTERIOR DESIGN', 'BESPOKE RESIDENCES',
            'CONTEMPORARY LIVING', 'MATERIAL MASTERY', 'URBAN PLANNING', 'SUSTAINABLE LUXURY'
        ];
        $fallback = [];
        foreach ($defaults as $i => $t) {
            $fallback[] = [
                'id' => $i + 1,
                'item_text' => $t,
                'display_order' => $i + 1,
                'is_active' => 1
            ];
        }
        return $fallback;
    }

    public function createMarqueeItem($data) {
        $this->ensureMarqueeSchema();
        if (!$this->db) return false;
        try {
            $text = trim($data['item_text'] ?? '');
            if (empty($text)) return false;
            $order = intval($data['display_order'] ?? 0);
            if ($order === 0) {
                $cnt = $this->db->query("SELECT MAX(display_order) FROM tbl_marquee")->fetchColumn();
                $order = intval($cnt) + 1;
            }
            $stmt = $this->db->prepare("INSERT INTO tbl_marquee (item_text, display_order, is_active) VALUES (:text, :order, 1)");
            return $stmt->execute([
                ':text'  => $text,
                ':order' => $order
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function updateMarqueeItem($id, $data) {
        $this->ensureMarqueeSchema();
        if (!$this->db) return false;
        try {
            $text = trim($data['item_text'] ?? '');
            if (empty($text)) return false;
            $order = intval($data['display_order'] ?? 0);
            $stmt = $this->db->prepare("UPDATE tbl_marquee SET item_text = :text, display_order = :order WHERE id = :id");
            return $stmt->execute([
                ':text'  => $text,
                ':order' => $order,
                ':id'    => intval($id)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function toggleMarqueeStatus($id, $status) {
        $this->ensureMarqueeSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("UPDATE tbl_marquee SET is_active = :status WHERE id = :id");
            return $stmt->execute([
                ':status' => intval($status),
                ':id'     => intval($id)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function deleteMarqueeItem($id) {
        $this->ensureMarqueeSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("DELETE FROM tbl_marquee WHERE id = :id");
            return $stmt->execute([':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function getArchitectureServices($onlyActive = true) {
        $this->ensureArchitectureSchema();
        if ($this->db) {
            try {
                $where = $onlyActive ? "WHERE is_active = 1" : "";
                $stmt = $this->db->prepare("SELECT * FROM tbl_architecture_services $where ORDER BY display_order ASC, id ASC");
                $stmt->execute();
                $items = $stmt->fetchAll();
                if (!empty($items)) return $items;
            } catch (Exception $e) {}
        }
        return [
            [
                'number' => '01',
                'title' => 'Residential Architecture',
                'description' => 'Bespoke private estates and modern villas conceived around site topography, natural light, and climate resilience.',
                'icon' => 'fa-house-chimney',
                'link' => '#contact'
            ],
            [
                'number' => '02',
                'title' => 'Commercial Architecture',
                'description' => 'Flagship corporate headquarters, boutique retail spaces, and mixed-use cultural landmarks designed for impact.',
                'icon' => 'fa-city',
                'link' => '#contact'
            ],
            [
                'number' => '03',
                'title' => 'Master Planning & Urban Design',
                'description' => 'Comprehensive master plans synthesizing ecological sensitivity with high-density architectural harmony.',
                'icon' => 'fa-map-location-dot',
                'link' => '#contact'
            ],
            [
                'number' => '04',
                'title' => 'Adaptive Renovation & Heritage Restorations',
                'description' => 'Reimagining historic structures through sensitive contemporary interventions and structural reinvention.',
                'icon' => 'fa-landmark',
                'link' => '#contact'
            ]
        ];
    }

    public function getInteriorServices($onlyActive = true) {
        $this->ensureInteriorSchema();
        $condition = $onlyActive 
            ? "is_active = 1 ORDER BY display_order ASC, id ASC" 
            : "ORDER BY display_order ASC, id ASC";
        return $this->fetchListFromDb('tbl_interior_services', $condition, [], [
            [
                'id' => 1,
                'number' => '01',
                'title' => 'Residential Interiors',
                'description' => 'Curated living spaces customized with bespoke cabinetry, layered textures, and tailored lighting design.',
                'icon' => 'fa-couch',
                'link' => '#contact',
                'display_order' => 1,
                'is_active' => 1
            ],
            [
                'id' => 2,
                'number' => '02',
                'title' => 'Hospitality & Boutique Interiors',
                'description' => 'Sensory interior environments for luxury hotels, private member clubs, and fine dining destinations.',
                'icon' => 'fa-hotel',
                'link' => '#contact',
                'display_order' => 2,
                'is_active' => 1
            ],
            [
                'id' => 3,
                'number' => '03',
                'title' => 'Custom Furniture & Joinery',
                'description' => 'Exclusive millwork, custom furniture pieces, and artisanal metalwork fabricated to exacting standards.',
                'icon' => 'fa-hammer',
                'link' => '#contact',
                'display_order' => 3,
                'is_active' => 1
            ],
            [
                'id' => 4,
                'number' => '04',
                'title' => 'Material Curation & Art Curation',
                'description' => 'Sourcing rare stone, tactile fabrics, and fine art pieces to impart character and soul to every room.',
                'icon' => 'fa-gem',
                'link' => '#contact',
                'display_order' => 4,
                'is_active' => 1
            ],
            [
                'id' => 5,
                'number' => '05',
                'title' => 'Turnkey Interior Styling',
                'description' => 'Comprehensive white-glove interior execution from initial mood board through final decorative placement.',
                'icon' => 'fa-wand-magic-sparkles',
                'link' => '#contact',
                'display_order' => 5,
                'is_active' => 1
            ]
        ]);
    }

    public function getGalleryPageHero() {
        return $this->fetchHeroDataFromDb('gallery', [
            'eyebrow' => 'CURATED PORTFOLIO • ARCHITECTURAL MONUMENTS & BESPOKE INTERIORS',
            'headline_line1' => 'EXPLORE OUR',
            'headline_line2' => 'ARCHITECTURAL & INTERIOR',
            'headline_accent' => 'GALLERY.',
            'description' => 'Immerse yourself in a curated gallery of monolithic private estates, sensory luxury interiors, and artisanal joinery masterpieces crafted across the globe.',
            'cta_text' => 'FILTER PORTFOLIO',
            'cta_link' => '#gallery-filters',
            'image_path' => 'assets/images/gallery/gallery_2.jpg',
            'stats' => [
                ['value' => '250+', 'label' => 'Bespoke Projects'],
                ['value' => '28', 'label' => 'International Awards'],
                ['value' => '16', 'label' => 'Global Countries'],
                ['value' => '100%', 'label' => 'Bespoke Precision']
            ]
        ]);
    }

    public function ensureGallerySchema() {
        if (!$this->db) return;
        try {
            // 1. Create table if not exists
            $this->db->exec("CREATE TABLE IF NOT EXISTS tbl_gallery (
                id INT AUTO_INCREMENT PRIMARY KEY,
                number VARCHAR(10) NOT NULL,
                title VARCHAR(255) NOT NULL,
                category VARCHAR(150) NOT NULL,
                service VARCHAR(150) DEFAULT 'Residential Architecture',
                product_type VARCHAR(150) DEFAULT 'Glass Monoliths',
                location VARCHAR(150) NOT NULL,
                year VARCHAR(20) DEFAULT '2025',
                area VARCHAR(50) DEFAULT '5,000 sq ft',
                image_path VARCHAR(255) NOT NULL,
                image_alt VARCHAR(255) DEFAULT '',
                size_class VARCHAR(50) DEFAULT 'col-lg-6 col-md-6',
                description TEXT DEFAULT NULL,
                display_order INT DEFAULT 0,
                is_active TINYINT(1) DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            // 2. Ensure all columns exist
            $existingCols = [];
            $colStmt = $this->db->query("SHOW COLUMNS FROM tbl_gallery");
            if ($colStmt) {
                while ($row = $colStmt->fetch(PDO::FETCH_ASSOC)) {
                    $existingCols[] = strtolower($row['Field']);
                }
            }

            $columnsToAdd = [
                'service'      => "VARCHAR(150) DEFAULT 'Residential Architecture'",
                'product_type' => "VARCHAR(150) DEFAULT 'Glass Monoliths'",
                'year'         => "VARCHAR(20) DEFAULT '2025'",
                'area'         => "VARCHAR(50) DEFAULT '5,000 sq ft'",
                'image_alt'    => "VARCHAR(255) DEFAULT ''",
                'description'  => "TEXT DEFAULT NULL",
                'size_class'   => "VARCHAR(50) DEFAULT 'col-lg-6 col-md-6'",
                'created_at'   => "TIMESTAMP DEFAULT CURRENT_TIMESTAMP",
                'updated_at'   => "TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP"
            ];

            foreach ($columnsToAdd as $col => $definition) {
                if (!in_array($col, $existingCols)) {
                    $this->db->exec("ALTER TABLE tbl_gallery ADD COLUMN {$col} {$definition}");
                }
            }

            // 3. Seed records if table is completely empty
            $countStmt = $this->db->query("SELECT COUNT(*) FROM tbl_gallery");
            if ($countStmt && $countStmt->fetchColumn() == 0) {
                $seeds = $this->getDefaultGalleryProjects();
                $insertStmt = $this->db->prepare("INSERT INTO tbl_gallery 
                    (number, title, category, service, product_type, location, year, area, image_path, image_alt, size_class, description, display_order, is_active)
                    VALUES (:number, :title, :category, :service, :product_type, :location, :year, :area, :image_path, :image_alt, :size_class, :description, :display_order, :is_active)");
                foreach ($seeds as $seed) {
                    $insertStmt->execute([
                        ':number'        => $seed['number'],
                        ':title'         => $seed['title'],
                        ':category'      => $seed['category'],
                        ':service'       => $seed['service'],
                        ':product_type'  => $seed['product_type'],
                        ':location'      => $seed['location'],
                        ':year'          => $seed['year'],
                        ':area'          => $seed['area'],
                        ':image_path'    => $seed['image_path'],
                        ':image_alt'     => $seed['image_alt'] ?? ($seed['title'] . ' — ' . $seed['category'] . ' | Gilt Edge Architects'),
                        ':size_class'    => $seed['size_class'],
                        ':description'   => $seed['description'],
                        ':display_order' => $seed['display_order'] ?? 0,
                        ':is_active'     => $seed['is_active'] ?? 1
                    ]);
                }
            } else {
                $this->db->exec("UPDATE tbl_gallery SET service = 'Residential Architecture' WHERE service IS NULL OR service = ''");
                $this->db->exec("UPDATE tbl_gallery SET product_type = 'Glass Monoliths' WHERE product_type IS NULL OR product_type = ''");
                $this->db->exec("UPDATE tbl_gallery SET year = '2025' WHERE year IS NULL OR year = ''");
                $this->db->exec("UPDATE tbl_gallery SET area = '5,000 sq ft' WHERE area IS NULL OR area = ''");
            }

            // 4. Ensure tbl_page_heroes has gallery slug
            $this->db->exec("CREATE TABLE IF NOT EXISTS tbl_page_heroes (
                id INT AUTO_INCREMENT PRIMARY KEY,
                page_slug VARCHAR(50) NOT NULL UNIQUE,
                eyebrow VARCHAR(255) NOT NULL,
                headline_line1 VARCHAR(255) NOT NULL,
                headline_line2 VARCHAR(255) NOT NULL,
                headline_accent VARCHAR(255) NOT NULL,
                description TEXT NOT NULL,
                cta_text VARCHAR(100) DEFAULT NULL,
                cta_link VARCHAR(255) DEFAULT NULL,
                image_path VARCHAR(255) NOT NULL,
                image_alt VARCHAR(255) DEFAULT '',
                stats_json TEXT DEFAULT NULL,
                is_active TINYINT(1) DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            // Ensure image_alt exists in tbl_page_heroes
            try {
                $this->db->exec("ALTER TABLE tbl_page_heroes ADD COLUMN image_alt VARCHAR(255) DEFAULT ''");
            } catch (Exception $ex) {}

            $heroCheck = $this->db->prepare("SELECT COUNT(*) FROM tbl_page_heroes WHERE page_slug = 'gallery'");
            $heroCheck->execute();
            if ($heroCheck->fetchColumn() == 0) {
                $statsDefault = json_encode([
                    ['value' => '250+', 'label' => 'Bespoke Projects'],
                    ['value' => '28', 'label' => 'International Awards'],
                    ['value' => '16', 'label' => 'Global Countries'],
                    ['value' => '100%', 'label' => 'Bespoke Precision']
                ]);
                $heroInsert = $this->db->prepare("INSERT INTO tbl_page_heroes 
                    (page_slug, eyebrow, headline_line1, headline_line2, headline_accent, description, cta_text, cta_link, image_path, image_alt, stats_json, is_active)
                    VALUES ('gallery', :eyebrow, :line1, :line2, :accent, :desc, :cta_text, :cta_link, :img, :image_alt, :stats, 1)");
                $heroInsert->execute([
                    ':eyebrow'   => 'CURATED PORTFOLIO • ARCHITECTURAL MONUMENTS & BESPOKE INTERIORS',
                    ':line1'     => 'EXPLORE OUR',
                    ':line2'     => 'ARCHITECTURAL & INTERIOR',
                    ':accent'    => 'GALLERY.',
                    ':desc'      => 'A comprehensive visual collection of executed private estates, modern facades, bespoke penthouses, and turnkey commercial environments crafted by Gilt Edge Architects.',
                    ':cta_text'  => 'FILTER PORTFOLIO',
                    ':cta_link'  => '#gallery-filters',
                    ':img'       => 'assets/images/gallery/gallery_2.jpg',
                    ':image_alt' => 'Gilt Edge Architects Portfolio Gallery Showcase',
                    ':stats'     => $statsDefault
                ]);
            }
        } catch (Exception $e) {}
    }

    public function getDefaultGalleryProjects() {
        return [
            [
                'id' => 1,
                'number' => '01',
                'title' => 'THE GLASS VILLA',
                'category' => 'Architecture',
                'service' => 'Residential Architecture',
                'product_type' => 'Glass Monoliths',
                'location' => 'Malibu, USA',
                'year' => '2025',
                'area' => '12,500 sq ft',
                'image_path' => 'assets/images/gallery/gallery_2.jpg',
                'size_class' => 'col-lg-8 col-md-12',
                'description' => 'A floating glass and board-formed concrete pavilion perched over coastal cliffs, engineered for seamless indoor-outdoor living.',
                'display_order' => 1,
                'is_active' => 1
            ],
            [
                'id' => 2,
                'number' => '02',
                'title' => 'MONOLITH RESIDENCE',
                'category' => 'Architecture',
                'service' => 'Residential Architecture',
                'product_type' => 'Travertine & Stone',
                'location' => 'Zurich, Switzerland',
                'year' => '2025',
                'area' => '9,800 sq ft',
                'image_path' => 'assets/images/architecture/architecture_service.jpg',
                'size_class' => 'col-lg-4 col-md-6',
                'description' => 'Scandic brutalist residence utilizing raw granite massing and thermal glass curtains integrated into mountain topography.',
                'display_order' => 2,
                'is_active' => 1
            ],
            [
                'id' => 3,
                'number' => '03',
                'title' => 'TRAVERTINE SKY PENTHOUSE',
                'category' => 'Interior Design',
                'service' => 'Material & Art Curation',
                'product_type' => 'Travertine & Stone',
                'location' => 'New York, USA',
                'year' => '2026',
                'area' => '6,400 sq ft',
                'image_path' => 'assets/images/gallery/gallery_3.jpg',
                'size_class' => 'col-lg-4 col-md-6',
                'description' => 'Double-height luxury penthouse lined with bookmatched Italian travertine stone, organic curved seating, and brass pendants.',
                'display_order' => 3,
                'is_active' => 1
            ],
            [
                'id' => 4,
                'number' => '04',
                'title' => 'LUMEN SCULPTURAL STAIRWAY',
                'category' => 'Bespoke Spaces',
                'service' => 'Custom Furniture & Joinery',
                'product_type' => 'Sculptural Stairways',
                'location' => 'Kyoto, Japan',
                'year' => '2024',
                'area' => '3,200 sq ft',
                'image_path' => 'assets/images/gallery/gallery_1.jpg',
                'size_class' => 'col-lg-8 col-md-12',
                'description' => 'Helical micro-cement and bronzed steel staircase bathed in dynamic zenith skylighting.',
                'display_order' => 4,
                'is_active' => 1
            ],
            [
                'id' => 5,
                'number' => '05',
                'title' => 'TERRACOTTA & BOUCLÉ APARTMENT',
                'category' => 'Interior Design',
                'service' => 'Hospitality Interiors',
                'product_type' => 'Custom Joinery',
                'location' => 'Milan, Italy',
                'year' => '2026',
                'area' => '4,500 sq ft',
                'image_path' => 'assets/images/interior/interior_service.jpg',
                'size_class' => 'col-lg-6 col-md-6',
                'description' => 'Sensory apartment interior combining hand-finished terracotta plasters with organic white bouclé upholstery.',
                'display_order' => 5,
                'is_active' => 1
            ],
            [
                'id' => 6,
                'number' => '06',
                'title' => 'ALPINE MINIMALIST CHALET',
                'category' => 'Architecture',
                'service' => 'Residential Architecture',
                'product_type' => 'Steel & Metalwork',
                'location' => 'Aspen, USA',
                'year' => '2025',
                'area' => '8,100 sq ft',
                'image_path' => 'assets/images/gallery/gallery_4.jpg',
                'size_class' => 'col-lg-6 col-md-6',
                'description' => 'Charcoal timber slatted mountain pavilion featuring heated infinity plunge deck overlooking alpine panoramas.',
                'display_order' => 6,
                'is_active' => 1
            ],
            [
                'id' => 7,
                'number' => '07',
                'title' => 'SMOKED OAK & MARBLE KITCHEN MONOLITH',
                'category' => 'Bespoke Spaces',
                'service' => 'Custom Furniture & Joinery',
                'product_type' => 'Custom Joinery',
                'location' => 'London, UK',
                'year' => '2026',
                'area' => '1,800 sq ft',
                'image_path' => 'assets/images/gallery/gallery_5.jpg',
                'size_class' => 'col-lg-12 col-md-12',
                'description' => 'Bespoke culinary studio featuring a 4-meter solid dark statuary marble island and fluted smoked oak joinery.',
                'display_order' => 7,
                'is_active' => 1
            ]
        ];
    }

    public function getGalleryProjects($onlyActive = true, $category = null, $service = null, $product = null, $search = null) {
        $this->ensureGallerySchema();
        if ($this->db) {
            try {
                $sql = "SELECT * FROM tbl_gallery WHERE 1=1";
                $params = [];

                if ($onlyActive) {
                    $sql .= " AND is_active = 1";
                }
                if (!empty($category) && $category !== 'all') {
                    $sql .= " AND category LIKE :cat";
                    $params[':cat'] = '%' . $category . '%';
                }
                if (!empty($service) && $service !== 'all') {
                    $sql .= " AND service = :service";
                    $params[':service'] = $service;
                }
                if (!empty($product) && $product !== 'all') {
                    $sql .= " AND product_type = :product";
                    $params[':product'] = $product;
                }
                if (!empty($search)) {
                    $sql .= " AND (title LIKE :q OR description LIKE :q OR location LIKE :q OR category LIKE :q)";
                    $params[':q'] = '%' . $search . '%';
                }

                $sql .= " ORDER BY display_order ASC, id ASC";
                $stmt = $this->db->prepare($sql);
                $stmt->execute($params);
                $items = $stmt->fetchAll();
                if (!empty($items)) return $items;
            } catch (Exception $e) {}
        }
        
        $fallback = $this->getDefaultGalleryProjects();
        if ($onlyActive) {
            $fallback = array_filter($fallback, fn($p) => !empty($p['is_active']));
        }
        return array_values($fallback);
    }

    public function getGalleryProjectById($id) {
        $this->ensureGallerySchema();
        if ($this->db) {
            try {
                $stmt = $this->db->prepare("SELECT * FROM tbl_gallery WHERE id = :id LIMIT 1");
                $stmt->execute([':id' => intval($id)]);
                $item = $stmt->fetch();
                if ($item) return $item;
            } catch (Exception $e) {}
        }
        $defaults = $this->getDefaultGalleryProjects();
        foreach ($defaults as $p) {
            if ($p['id'] == $id) return $p;
        }
        return null;
    }

    public function createGalleryProject($data, $files = []) {
        $this->ensureGallerySchema();
        if (!$this->db) return false;
        try {
            $imagePath = 'assets/images/gallery/gallery_2.jpg';
            if (isset($files['image_file']) && validateUploadedMedia($files['image_file'], ['jpg', 'jpeg', 'png', 'webp'], 15728640)) {
                $file = $files['image_file'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $uploadDir = __DIR__ . '/../assets/images/gallery/';
                if (!is_dir($uploadDir)) @mkdir($uploadDir, 0755, true);
                $filename = 'gallery_' . time() . '_' . rand(100, 999) . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
                    $imagePath = 'assets/images/gallery/' . $filename;
                }
            } elseif (!empty($data['image_path'])) {
                $imagePath = trim($data['image_path']);
            }

            $number = trim($data['number'] ?? '');
            if (empty($number)) {
                $cnt = $this->db->query("SELECT COUNT(*) FROM tbl_gallery")->fetchColumn();
                $number = str_pad($cnt + 1, 2, '0', STR_PAD_LEFT);
            }

            $stmt = $this->db->prepare("INSERT INTO tbl_gallery 
                (number, title, category, service, product_type, location, year, area, image_path, image_alt, size_class, description, display_order, is_active)
                VALUES (:number, :title, :category, :service, :product_type, :location, :year, :area, :image_path, :image_alt, :size_class, :description, :display_order, :is_active)");

            return $stmt->execute([
                ':number'        => $number,
                ':title'         => trim($data['title'] ?? ''),
                ':category'      => trim($data['category'] ?? 'Architecture'),
                ':service'       => trim($data['service'] ?? 'Residential Architecture'),
                ':product_type'  => trim($data['product_type'] ?? 'Glass Monoliths'),
                ':location'      => trim($data['location'] ?? 'Jaipur, India'),
                ':year'          => trim($data['year'] ?? date('Y')),
                ':area'          => trim($data['area'] ?? '5,000 sq ft'),
                ':image_path'    => $imagePath,
                ':image_alt'     => trim($data['image_alt'] ?? ''),
                ':size_class'    => trim($data['size_class'] ?? 'col-lg-6 col-md-6'),
                ':description'   => trim($data['description'] ?? ''),
                ':display_order' => intval($data['display_order'] ?? 0),
                ':is_active'     => isset($data['is_active']) ? intval($data['is_active']) : 1
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function updateGalleryProject($id, $data, $files = []) {
        $this->ensureGallerySchema();
        if (!$this->db) return false;
        try {
            $existing = $this->getGalleryProjectById($id);
            $imagePath = $existing['image_path'] ?? 'assets/images/gallery/gallery_2.jpg';

            if (isset($files['image_file']) && validateUploadedMedia($files['image_file'], ['jpg', 'jpeg', 'png', 'webp'], 15728640)) {
                $file = $files['image_file'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $uploadDir = __DIR__ . '/../assets/images/gallery/';
                if (!is_dir($uploadDir)) @mkdir($uploadDir, 0755, true);
                $filename = 'gallery_' . time() . '_' . rand(100, 999) . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
                    $imagePath = 'assets/images/gallery/' . $filename;
                }
            } elseif (!empty($data['image_path'])) {
                $imagePath = trim($data['image_path']);
            }

            $stmt = $this->db->prepare("UPDATE tbl_gallery SET
                number = :number,
                title = :title,
                category = :category,
                service = :service,
                product_type = :product_type,
                location = :location,
                year = :year,
                area = :area,
                image_path = :image_path,
                image_alt = :image_alt,
                size_class = :size_class,
                description = :description,
                display_order = :display_order,
                is_active = :is_active
                WHERE id = :id");

            return $stmt->execute([
                ':number'        => trim($data['number'] ?? $existing['number'] ?? '01'),
                ':title'         => trim($data['title'] ?? ''),
                ':category'      => trim($data['category'] ?? 'Architecture'),
                ':service'       => trim($data['service'] ?? 'Residential Architecture'),
                ':product_type'  => trim($data['product_type'] ?? 'Glass Monoliths'),
                ':location'      => trim($data['location'] ?? ''),
                ':year'          => trim($data['year'] ?? date('Y')),
                ':area'          => trim($data['area'] ?? ''),
                ':image_path'    => $imagePath,
                ':image_alt'     => trim($data['image_alt'] ?? ($existing['image_alt'] ?? '')),
                ':size_class'    => trim($data['size_class'] ?? 'col-lg-6 col-md-6'),
                ':description'   => trim($data['description'] ?? ''),
                ':display_order' => intval($data['display_order'] ?? 0),
                ':is_active'     => isset($data['is_active']) ? intval($data['is_active']) : 1,
                ':id'            => intval($id)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function toggleGalleryProjectStatus($id, $status) {
        $this->ensureGallerySchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("UPDATE tbl_gallery SET is_active = :status WHERE id = :id");
            return $stmt->execute([
                ':status' => intval($status),
                ':id'     => intval($id)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function deleteGalleryProject($id) {
        $this->ensureGallerySchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("DELETE FROM tbl_gallery WHERE id = :id");
            return $stmt->execute([':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function getGalleryFilterOptions() {
        $this->ensureGallerySchema();
        $projects = $this->getGalleryProjects(true);

        $categories = [];
        $services   = [];
        $products   = [];

        foreach ($projects as $p) {
            if (!empty($p['category'])) {
                $cat = trim($p['category']);
                if (!in_array($cat, $categories)) $categories[] = $cat;
            }
            if (!empty($p['service'])) {
                $svc = trim($p['service']);
                if (!in_array($svc, $services)) $services[] = $svc;
            }
            if (!empty($p['product_type'])) {
                $prd = trim($p['product_type']);
                if (!in_array($prd, $products)) $products[] = $prd;
            }
        }

        sort($categories);
        sort($services);
        sort($products);

        return [
            'categories' => $categories,
            'services'   => $services,
            'products'   => $products
        ];
    }

    public function updateGalleryHero($data, $files = []) {
        if (!$this->db) return false;
        try {
            $hero = $this->getGalleryPageHero();
            $imagePath = $hero['image_path'] ?? 'assets/images/gallery/gallery_2.jpg';

            if (isset($files['hero_image']) && validateUploadedMedia($files['hero_image'], ['jpg', 'jpeg', 'png', 'webp'], 15728640)) {
                $file = $files['hero_image'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $uploadDir = __DIR__ . '/../assets/images/gallery/';
                if (!is_dir($uploadDir)) @mkdir($uploadDir, 0755, true);
                $filename = 'gallery_hero_' . time() . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
                    $imagePath = 'assets/images/gallery/' . $filename;
                }
            } elseif (!empty($data['image_path'])) {
                $imagePath = trim($data['image_path']);
            }

            $stats = [];
            if (!empty($data['stat_val']) && is_array($data['stat_val'])) {
                foreach ($data['stat_val'] as $i => $val) {
                    $lbl = $data['stat_lbl'][$i] ?? '';
                    if (!empty($val) || !empty($lbl)) {
                        $stats[] = ['value' => trim($val), 'label' => trim($lbl)];
                    }
                }
            }
            if (empty($stats) && isset($hero['stats'])) {
                $stats = $hero['stats'];
            }

            $stmt = $this->db->prepare("UPDATE tbl_page_heroes SET
                eyebrow = :eyebrow,
                headline_line1 = :line1,
                headline_line2 = :line2,
                headline_accent = :accent,
                description = :desc,
                cta_text = :cta_text,
                cta_link = :cta_link,
                image_path = :img,
                image_alt = :image_alt,
                stats_json = :stats
                WHERE page_slug = 'gallery'");

            return $stmt->execute([
                ':eyebrow'   => trim($data['eyebrow'] ?? ''),
                ':line1'     => trim($data['headline_line1'] ?? ''),
                ':line2'     => trim($data['headline_line2'] ?? ''),
                ':accent'    => trim($data['headline_accent'] ?? ''),
                ':desc'      => trim($data['description'] ?? ''),
                ':cta_text'  => trim($data['cta_text'] ?? 'FILTER PORTFOLIO'),
                ':cta_link'  => trim($data['cta_link'] ?? '#gallery-filters'),
                ':img'       => $imagePath,
                ':image_alt' => trim($data['image_alt'] ?? ($hero['image_alt'] ?? '')),
                ':stats'     => json_encode($stats)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function getPartners() {
        if ($this->db) {
            try {
                $stmt = $this->db->prepare("SELECT * FROM tbl_partners WHERE is_active = 1 ORDER BY display_order ASC");
                $stmt->execute();
                $items = $stmt->fetchAll();
                if (!empty($items)) return $items;
            } catch (Exception $e) {}
        }
        return [
            ['name' => 'VITRA ARCHITECTURE', 'tagline' => 'Furniture & Structural Systems'],
            ['name' => 'MARAZZI GROUP', 'tagline' => 'Italian Porcelain & Marble'],
            ['name' => 'FLOS LIGHTING', 'tagline' => 'Architectural Illuminations'],
            ['name' => 'POLIFORM', 'tagline' => 'Bespoke Joinery Systems'],
            ['name' => 'GAGGENAU', 'tagline' => 'Luxury Built-In Kitchens']
        ];
    }

    public function getTestimonials() {
        if ($this->db) {
            try {
                $stmt = $this->db->prepare("SELECT * FROM tbl_testimonials WHERE is_active = 1 ORDER BY display_order ASC");
                $stmt->execute();
                $items = $stmt->fetchAll();
                if (!empty($items)) return $items;
            } catch (Exception $e) {}
        }
        return [
            [
                'quote' => 'Working with Gilt Edge Architects transformed our original ideas into a home that feels like a living sculpture. Their command over spatial balance and natural light is extraordinary.',
                'author' => 'Marcus Vance',
                'title' => 'Founder, Vance Global Holdings',
                'project_type' => 'Private Cliffside Estate'
            ],
            [
                'quote' => 'Every corner of our flagship studio reflects meticulous craft. Their interior team seamlessly integrated custom travertine elements with organic warmth.',
                'author' => 'Evelyn St. Claire',
                'title' => 'Creative Director',
                'project_type' => 'Heritage Penthouse Interior'
            ],
            [
                'quote' => 'From initial site analysis to final furniture placement, Gilt Edge Architects demonstrated architectural vision and relentless commitment to structural quality.',
                'author' => 'Dr. Henrik Lindqvist',
                'title' => 'Collector & Philanthropist',
                'project_type' => 'Modern Art Foundation & Residence'
            ]
        ];
    }

    public function ensureTestimonialsSchema() {
        if (!$this->db) return;
        try {
            // 1. Create table if not exists
            $this->db->exec("CREATE TABLE IF NOT EXISTS tbl_testimonials (
                id INT AUTO_INCREMENT PRIMARY KEY,
                quote TEXT NOT NULL,
                author VARCHAR(150) NOT NULL,
                title VARCHAR(150) NOT NULL,
                project_type VARCHAR(150) NOT NULL,
                category VARCHAR(50) DEFAULT 'architecture',
                category_label VARCHAR(100) DEFAULT 'Residential Architecture',
                location VARCHAR(150) DEFAULT 'Jaipur, India',
                year VARCHAR(10) DEFAULT '2025',
                rating INT DEFAULT 5,
                is_verified TINYINT(1) DEFAULT 1,
                is_spotlight TINYINT(1) DEFAULT 0,
                project_image VARCHAR(255) DEFAULT 'assets/images/gallery/gallery_2.jpg',
                image_alt VARCHAR(255) DEFAULT '',
                display_order INT DEFAULT 0,
                is_active TINYINT(1) DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            // 2. Check and add any missing columns for existing table
            $existingCols = [];
            $colStmt = $this->db->query("SHOW COLUMNS FROM tbl_testimonials");
            if ($colStmt) {
                while ($row = $colStmt->fetch(PDO::FETCH_ASSOC)) {
                    $existingCols[] = strtolower($row['Field']);
                }
            }

            $columnsToAdd = [
                'category'       => "VARCHAR(50) DEFAULT 'architecture'",
                'category_label' => "VARCHAR(100) DEFAULT 'Residential Architecture'",
                'location'       => "VARCHAR(150) DEFAULT 'Jaipur, India'",
                'year'           => "VARCHAR(10) DEFAULT '2025'",
                'rating'         => "INT DEFAULT 5",
                'is_verified'    => "TINYINT(1) DEFAULT 1",
                'is_spotlight'   => "TINYINT(1) DEFAULT 0",
                'project_image'  => "VARCHAR(255) DEFAULT 'assets/images/gallery/gallery_2.jpg'",
                'image_alt'      => "VARCHAR(255) DEFAULT ''",
                'display_order'  => "INT DEFAULT 0",
                'is_active'      => "TINYINT(1) DEFAULT 1",
                'created_at'     => "TIMESTAMP DEFAULT CURRENT_TIMESTAMP",
                'updated_at'     => "TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP"
            ];

            foreach ($columnsToAdd as $col => $definition) {
                if (!in_array($col, $existingCols)) {
                    $this->db->exec("ALTER TABLE tbl_testimonials ADD COLUMN {$col} {$definition}");
                }
            }

            // 3. Seed records if table is completely empty
            $countStmt = $this->db->query("SELECT COUNT(*) FROM tbl_testimonials");
            if ($countStmt && $countStmt->fetchColumn() == 0) {
                $seeds = $this->getDefaultTestimonials();
                $insertStmt = $this->db->prepare("INSERT INTO tbl_testimonials 
                    (quote, author, title, project_type, category, category_label, location, year, rating, is_verified, is_spotlight, project_image, image_alt, display_order, is_active)
                    VALUES (:quote, :author, :title, :project_type, :category, :category_label, :location, :year, :rating, :is_verified, :is_spotlight, :project_image, :image_alt, :display_order, 1)");
                foreach ($seeds as $idx => $seed) {
                    $insertStmt->execute([
                        ':quote'          => $seed['quote'],
                        ':author'         => $seed['author'],
                        ':title'          => $seed['title'],
                        ':project_type'   => $seed['project_type'],
                        ':category'       => $seed['category'] ?? 'architecture',
                        ':category_label' => $seed['category_label'] ?? 'Residential Architecture',
                        ':location'       => $seed['location'] ?? 'Jaipur, India',
                        ':year'           => $seed['year'] ?? '2025',
                        ':rating'         => $seed['rating'] ?? 5,
                        ':is_verified'    => !empty($seed['is_verified']) ? 1 : 0,
                        ':is_spotlight'   => !empty($seed['is_spotlight']) ? 1 : 0,
                        ':project_image'  => $seed['project_image'] ?? 'assets/images/gallery/gallery_2.jpg',
                        ':image_alt'      => $seed['project_type'] . ' — ' . $seed['author'] . ' Client Spotlight | Gilt Edge Architects',
                        ':display_order'  => $idx + 1
                    ]);
                }
            }

            // 4. Ensure tbl_page_heroes exists & seed testimonials page hero
            $this->db->exec("CREATE TABLE IF NOT EXISTS tbl_page_heroes (
                id INT AUTO_INCREMENT PRIMARY KEY,
                page_slug VARCHAR(50) NOT NULL UNIQUE,
                eyebrow VARCHAR(255) NOT NULL,
                headline_line1 VARCHAR(255) NOT NULL,
                headline_line2 VARCHAR(255) NOT NULL,
                headline_accent VARCHAR(255) NOT NULL,
                description TEXT NOT NULL,
                cta_text VARCHAR(100) DEFAULT NULL,
                cta_link VARCHAR(255) DEFAULT NULL,
                image_path VARCHAR(255) NOT NULL,
                image_alt VARCHAR(255) DEFAULT '',
                stats_json TEXT DEFAULT NULL,
                is_active TINYINT(1) DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            try {
                $this->db->exec("ALTER TABLE tbl_page_heroes ADD COLUMN image_alt VARCHAR(255) DEFAULT ''");
            } catch (Exception $ex) {}

            $heroCheck = $this->db->prepare("SELECT COUNT(*) FROM tbl_page_heroes WHERE page_slug = 'testimonials'");
            $heroCheck->execute();
            if ($heroCheck->fetchColumn() == 0) {
                $heroInsert = $this->db->prepare("INSERT INTO tbl_page_heroes (page_slug, eyebrow, headline_line1, headline_line2, headline_accent, description, cta_text, cta_link, image_path, stats_json, is_active)
                    VALUES ('testimonials', :eyebrow, :line1, :line2, :accent, :desc, :cta_text, :cta_link, :img, :stats, 1)");
                $heroInsert->execute([
                    ':eyebrow'  => 'CLIENT ENDORSEMENTS • UNCOMPROMISING TRUST & CREATIVE VISION',
                    ':line1'    => 'VOICES OF OUR',
                    ':line2'    => 'ARCHITECTURAL',
                    ':accent'   => 'PATRONS.',
                    ':desc'     => 'Discover authentic stories and project experiences shared by estate owners, luxury brand executives, art collectors, and institutional leaders who entrusted Gilt Edge Architects with their flagship spaces.',
                    ':cta_text' => 'EXPLORE CLIENT STORIES',
                    ':cta_link' => '#testimonials-grid',
                    ':img'      => 'assets/images/gallery/gallery_2.jpg',
                    ':stats'    => json_encode([
                        ['value' => '100%', 'label' => 'Client Satisfaction'],
                        ['value' => '250+', 'label' => 'Estates Delivered'],
                        ['value' => '4.9/5', 'label' => 'Average Rating'],
                        ['value' => '36 Yrs', 'label' => 'Combined Practice']
                    ])
                ]);
            }
        } catch (Exception $e) {}
    }

    public function getDefaultTestimonials() {
        return [
            [
                'id' => 1,
                'quote' => 'Working with Gilt Edge Architects transformed our original ideas into a home that feels like a living sculpture. Their command over spatial balance, shadow interplay, and natural light is extraordinary.',
                'author' => 'Marcus Vance',
                'title' => 'Founder & Chairman, Vance Global Holdings',
                'project_type' => 'Private Cliffside Estate',
                'category' => 'architecture',
                'category_label' => 'Residential Architecture',
                'location' => 'Malibu, California',
                'year' => '2025',
                'rating' => 5,
                'is_verified' => true,
                'is_spotlight' => true,
                'project_image' => 'assets/images/gallery/gallery_2.jpg',
                'display_order' => 1,
                'is_active' => 1
            ],
            [
                'id' => 2,
                'quote' => 'Every corner of our flagship studio reflects meticulous craft. Their interior design team seamlessly integrated custom travertine elements with organic warmth, creating an atmosphere our clients constantly praise.',
                'author' => 'Evelyn St. Claire',
                'title' => 'Creative Director, St. Claire Atelier',
                'project_type' => 'Heritage Penthouse Interior',
                'category' => 'interior',
                'category_label' => 'Luxury Interiors',
                'location' => 'New York, USA',
                'year' => '2026',
                'rating' => 5,
                'is_verified' => true,
                'is_spotlight' => false,
                'project_image' => 'assets/images/gallery/gallery_3.jpg',
                'display_order' => 2,
                'is_active' => 1
            ],
            [
                'id' => 3,
                'quote' => 'From initial site analysis to final furniture placement, Gilt Edge Architects demonstrated profound architectural vision and relentless commitment to structural quality and spatial harmony.',
                'author' => 'Dr. Henrik Lindqvist',
                'title' => 'Collector & Philanthropist',
                'project_type' => 'Modern Art Foundation & Residence',
                'category' => 'architecture',
                'category_label' => 'Residential Architecture',
                'location' => 'Zurich, Switzerland',
                'year' => '2025',
                'rating' => 5,
                'is_verified' => true,
                'is_spotlight' => false,
                'project_image' => 'assets/images/architecture/architecture_service.jpg',
                'display_order' => 3,
                'is_active' => 1
            ],
            [
                'id' => 4,
                'quote' => 'The fluted smoked oak joinery and bookmatched marble island crafted for our culinary suite exceeded all expectations. The level of precision in their custom millwork is simply world-class.',
                'author' => 'Alistair Sterling',
                'title' => 'Managing Director, Sterling Capital',
                'project_type' => 'Bespoke Culinary Suite & Joinery',
                'category' => 'joinery',
                'category_label' => 'Bespoke Joinery',
                'location' => 'London, UK',
                'year' => '2026',
                'rating' => 5,
                'is_verified' => true,
                'is_spotlight' => false,
                'project_image' => 'assets/images/gallery/gallery_5.jpg',
                'display_order' => 4,
                'is_active' => 1
            ],
            [
                'id' => 5,
                'quote' => 'Gilt Edge Architects reimagined our resort property with incredible ecological sensitivity and high-density luxury. Their turnkey execution and site supervision gave us complete peace of mind.',
                'author' => 'Sophia Rodriguez',
                'title' => 'Vice President, Solstice Luxury Hospitality Group',
                'project_type' => 'Boutique Eco-Resort & Spa',
                'category' => 'commercial',
                'category_label' => 'Hospitality & Commercial',
                'location' => 'Kyoto, Japan',
                'year' => '2024',
                'rating' => 5,
                'is_verified' => true,
                'is_spotlight' => false,
                'project_image' => 'assets/images/gallery/gallery_1.jpg',
                'display_order' => 5,
                'is_active' => 1
            ],
            [
                'id' => 6,
                'quote' => 'Our mountain chalet slatted timber pavilion is a masterclass in thermal glass integration and alpine minimalism. Ar. Sunil Sharma and Ar. Abhishek Malhotra brought boundless creativity.',
                'author' => 'Jonathan & Elena Hayes',
                'title' => 'Private Estate Owners',
                'project_type' => 'Alpine Minimalist Chalet',
                'category' => 'architecture',
                'category_label' => 'Residential Architecture',
                'location' => 'Aspen, Colorado',
                'year' => '2025',
                'rating' => 5,
                'is_verified' => true,
                'is_spotlight' => false,
                'project_image' => 'assets/images/gallery/gallery_4.jpg',
                'display_order' => 6,
                'is_active' => 1
            ],
            [
                'id' => 7,
                'quote' => 'Sensory apartment interior combining hand-finished terracotta plasters with organic bouclé upholstery. They understood our lifestyle nuances perfectly.',
                'author' => 'Matteo Rossi',
                'title' => 'Design Collector & Private Investor',
                'project_type' => 'Terracotta & Bouclé Luxury Residence',
                'category' => 'interior',
                'category_label' => 'Luxury Interiors',
                'location' => 'Milan, Italy',
                'year' => '2026',
                'rating' => 5,
                'is_verified' => true,
                'is_spotlight' => false,
                'project_image' => 'assets/images/interior/interior_service.jpg',
                'display_order' => 7,
                'is_active' => 1
            ],
            [
                'id' => 8,
                'quote' => 'Their 36 years of combined consultancy experience shines through in every phase—from preliminary feasibility to statutory clearances and final white-glove handover.',
                'author' => 'Rajeshwar Singhania',
                'title' => 'Chairman, Singhania Heritage Group',
                'project_type' => 'Corporate Campus & Master Plan',
                'category' => 'commercial',
                'category_label' => 'Hospitality & Commercial',
                'location' => 'Jaipur, India',
                'year' => '2025',
                'rating' => 5,
                'is_verified' => true,
                'is_spotlight' => false,
                'project_image' => 'assets/images/hero/hero_banner.jpg',
                'display_order' => 8,
                'is_active' => 1
            ]
        ];
    }

    public function getTestimonialsPageHero() {
        $this->ensureTestimonialsSchema();
        return $this->fetchHeroDataFromDb('testimonials', [
            'eyebrow' => 'CLIENT ENDORSEMENTS • UNCOMPROMISING TRUST & CREATIVE VISION',
            'headline_line1' => 'VOICES OF OUR',
            'headline_line2' => 'ARCHITECTURAL',
            'headline_accent' => 'PATRONS.',
            'description' => 'Discover authentic stories and project experiences shared by estate owners, luxury brand executives, art collectors, and institutional leaders who entrusted Gilt Edge Architects with their flagship spaces.',
            'cta_text' => 'EXPLORE CLIENT STORIES',
            'cta_link' => '#testimonials-grid',
            'image_path' => 'assets/images/gallery/gallery_2.jpg',
            'stats' => [
                ['value' => '100%', 'label' => 'Client Satisfaction'],
                ['value' => '250+', 'label' => 'Estates Delivered'],
                ['value' => '4.9/5', 'label' => 'Average Rating'],
                ['value' => '36 Yrs', 'label' => 'Combined Practice']
            ]
        ]);
    }

    public function updateTestimonialsHero($data, $files = []) {
        $this->ensureTestimonialsSchema();
        if (!$this->db) return false;
        try {
            $currentHero = $this->getTestimonialsPageHero();
            $imagePath = $currentHero['image_path'] ?? 'assets/images/gallery/gallery_2.jpg';

            if (isset($files['hero_image']) && validateUploadedMedia($files['hero_image'], ['jpg', 'jpeg', 'png', 'webp'], 15728640)) {
                $file = $files['hero_image'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $uploadDir = __DIR__ . '/../assets/images/gallery/';
                if (!is_dir($uploadDir)) @mkdir($uploadDir, 0755, true);
                $filename = 'testimonials_hero_' . time() . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
                    $imagePath = 'assets/images/gallery/' . $filename;
                }
            } elseif (!empty($data['image_path'])) {
                $imagePath = trim($data['image_path']);
            }

            $stats = [];
            for ($i = 1; $i <= 4; $i++) {
                if (isset($data["stat_{$i}_value"]) || isset($data["stat_{$i}_label"])) {
                    $stats[] = [
                        'value' => trim($data["stat_{$i}_value"] ?? ''),
                        'label' => trim($data["stat_{$i}_label"] ?? '')
                    ];
                }
            }
            $statsJson = !empty($stats) ? json_encode($stats) : null;

            $stmt = $this->db->prepare("INSERT INTO tbl_page_heroes 
                (page_slug, eyebrow, headline_line1, headline_line2, headline_accent, description, cta_text, cta_link, image_path, image_alt, stats_json, is_active)
                VALUES ('testimonials', :eyebrow, :line1, :line2, :accent, :desc, :cta_text, :cta_link, :img, :image_alt, :stats, 1)
                ON DUPLICATE KEY UPDATE
                    eyebrow = VALUES(eyebrow),
                    headline_line1 = VALUES(headline_line1),
                    headline_line2 = VALUES(headline_line2),
                    headline_accent = VALUES(headline_accent),
                    description = VALUES(description),
                    cta_text = VALUES(cta_text),
                    cta_link = VALUES(cta_link),
                    image_path = VALUES(image_path),
                    image_alt = VALUES(image_alt),
                    stats_json = VALUES(stats_json),
                    is_active = 1");

            return $stmt->execute([
                ':eyebrow'   => trim($data['eyebrow'] ?? ''),
                ':line1'     => trim($data['headline_line1'] ?? ''),
                ':line2'     => trim($data['headline_line2'] ?? ''),
                ':accent'    => trim($data['headline_accent'] ?? ''),
                ':desc'      => trim($data['description'] ?? ''),
                ':cta_text'  => trim($data['cta_text'] ?? ''),
                ':cta_link'  => trim($data['cta_link'] ?? ''),
                ':img'       => $imagePath,
                ':image_alt' => trim($data['image_alt'] ?? ($currentHero['image_alt'] ?? '')),
                ':stats'     => $statsJson
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function getExtendedTestimonials($activeOnly = true) {
        $this->ensureTestimonialsSchema();
        if ($this->db) {
            try {
                $where = $activeOnly ? "WHERE is_active = 1" : "";
                $stmt = $this->db->prepare("SELECT * FROM tbl_testimonials {$where} ORDER BY is_spotlight DESC, display_order ASC, id ASC");
                $stmt->execute();
                $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
                if (!empty($items)) return $items;
            } catch (Exception $e) {}
        }
        return $this->getDefaultTestimonials();
    }

    public function getTestimonialById($id) {
        $this->ensureTestimonialsSchema();
        if (!$this->db) return null;
        try {
            $stmt = $this->db->prepare("SELECT * FROM tbl_testimonials WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => intval($id)]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return null;
        }
    }

    public function createTestimonial($data, $files = []) {
        $this->ensureTestimonialsSchema();
        if (!$this->db) return false;
        try {
            $projectImage = 'assets/images/gallery/gallery_2.jpg';
            if (isset($files['project_image']) && validateUploadedMedia($files['project_image'], ['jpg', 'jpeg', 'png', 'webp'], 15728640)) {
                $file = $files['project_image'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $uploadDir = __DIR__ . '/../assets/images/gallery/';
                if (!is_dir($uploadDir)) @mkdir($uploadDir, 0755, true);
                $filename = 'testimonial_' . time() . '_' . rand(100, 999) . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
                    $projectImage = 'assets/images/gallery/' . $filename;
                }
            } elseif (!empty($data['project_image'])) {
                $projectImage = trim($data['project_image']);
            }

            $category = trim($data['category'] ?? 'architecture');
            $categoryLabels = [
                'architecture' => 'Residential Architecture',
                'interior'     => 'Luxury Interiors',
                'commercial'   => 'Hospitality & Commercial',
                'joinery'      => 'Bespoke Joinery'
            ];
            $categoryLabel = !empty($data['category_label']) ? trim($data['category_label']) : ($categoryLabels[$category] ?? 'Residential Architecture');

            $isSpotlight = !empty($data['is_spotlight']) ? 1 : 0;
            if ($isSpotlight) {
                $this->db->exec("UPDATE tbl_testimonials SET is_spotlight = 0");
            }

            $stmt = $this->db->prepare("INSERT INTO tbl_testimonials 
                (quote, author, title, project_type, category, category_label, location, year, rating, is_verified, is_spotlight, project_image, image_alt, display_order, is_active)
                VALUES (:quote, :author, :title, :project_type, :category, :category_label, :location, :year, :rating, :is_verified, :is_spotlight, :project_image, :image_alt, :display_order, :is_active)");

            return $stmt->execute([
                ':quote'          => trim($data['quote'] ?? ''),
                ':author'         => trim($data['author'] ?? ''),
                ':title'          => trim($data['title'] ?? ''),
                ':project_type'   => trim($data['project_type'] ?? ''),
                ':category'       => $category,
                ':category_label' => $categoryLabel,
                ':location'       => trim($data['location'] ?? 'Jaipur, India'),
                ':year'           => trim($data['year'] ?? date('Y')),
                ':rating'         => max(1, min(5, intval($data['rating'] ?? 5))),
                ':is_verified'    => !empty($data['is_verified']) ? 1 : 0,
                ':is_spotlight'   => $isSpotlight,
                ':project_image'  => $projectImage,
                ':image_alt'      => trim($data['image_alt'] ?? ''),
                ':display_order'  => intval($data['display_order'] ?? 0),
                ':is_active'      => isset($data['is_active']) ? intval($data['is_active']) : 1
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function updateTestimonial($id, $data, $files = []) {
        $this->ensureTestimonialsSchema();
        if (!$this->db) return false;
        try {
            $existing = $this->getTestimonialById($id);
            if (!$existing) return false;

            $projectImage = $existing['project_image'] ?? 'assets/images/gallery/gallery_2.jpg';
            if (isset($files['project_image']) && validateUploadedMedia($files['project_image'], ['jpg', 'jpeg', 'png', 'webp'], 15728640)) {
                $file = $files['project_image'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $uploadDir = __DIR__ . '/../assets/images/gallery/';
                if (!is_dir($uploadDir)) @mkdir($uploadDir, 0755, true);
                $filename = 'testimonial_' . time() . '_' . rand(100, 999) . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
                    $projectImage = 'assets/images/gallery/' . $filename;
                }
            } elseif (!empty($data['project_image'])) {
                $projectImage = trim($data['project_image']);
            }

            $category = trim($data['category'] ?? $existing['category']);
            $categoryLabels = [
                'architecture' => 'Residential Architecture',
                'interior'     => 'Luxury Interiors',
                'commercial'   => 'Hospitality & Commercial',
                'joinery'      => 'Bespoke Joinery'
            ];
            $categoryLabel = !empty($data['category_label']) ? trim($data['category_label']) : ($categoryLabels[$category] ?? 'Residential Architecture');

            $isSpotlight = isset($data['is_spotlight']) ? (!empty($data['is_spotlight']) ? 1 : 0) : $existing['is_spotlight'];
            if ($isSpotlight && !$existing['is_spotlight']) {
                $this->db->exec("UPDATE tbl_testimonials SET is_spotlight = 0");
            }

            $stmt = $this->db->prepare("UPDATE tbl_testimonials SET
                quote = :quote,
                author = :author,
                title = :title,
                project_type = :project_type,
                category = :category,
                category_label = :category_label,
                location = :location,
                year = :year,
                rating = :rating,
                is_verified = :is_verified,
                is_spotlight = :is_spotlight,
                project_image = :project_image,
                image_alt = :image_alt,
                display_order = :display_order,
                is_active = :is_active
                WHERE id = :id");

            return $stmt->execute([
                ':quote'          => trim($data['quote'] ?? $existing['quote']),
                ':author'         => trim($data['author'] ?? $existing['author']),
                ':title'          => trim($data['title'] ?? $existing['title']),
                ':project_type'   => trim($data['project_type'] ?? $existing['project_type']),
                ':category'       => $category,
                ':category_label' => $categoryLabel,
                ':location'       => trim($data['location'] ?? $existing['location']),
                ':year'           => trim($data['year'] ?? $existing['year']),
                ':rating'         => max(1, min(5, intval($data['rating'] ?? $existing['rating']))),
                ':is_verified'    => isset($data['is_verified']) ? (!empty($data['is_verified']) ? 1 : 0) : $existing['is_verified'],
                ':is_spotlight'   => $isSpotlight,
                ':project_image'  => $projectImage,
                ':image_alt'      => trim($data['image_alt'] ?? ($existing['image_alt'] ?? '')),
                ':display_order'  => isset($data['display_order']) ? intval($data['display_order']) : $existing['display_order'],
                ':is_active'      => isset($data['is_active']) ? intval($data['is_active']) : $existing['is_active'],
                ':id'             => intval($id)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function deleteTestimonial($id) {
        $this->ensureTestimonialsSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("DELETE FROM tbl_testimonials WHERE id = :id");
            return $stmt->execute([':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function toggleTestimonialStatus($id, $status) {
        $this->ensureTestimonialsSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("UPDATE tbl_testimonials SET is_active = :status WHERE id = :id");
            return $stmt->execute([':status' => intval($status), ':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function setTestimonialSpotlight($id) {
        $this->ensureTestimonialsSchema();
        if (!$this->db) return false;
        try {
            $this->db->beginTransaction();
            $this->db->exec("UPDATE tbl_testimonials SET is_spotlight = 0");
            $stmt = $this->db->prepare("UPDATE tbl_testimonials SET is_spotlight = 1, is_active = 1 WHERE id = :id");
            $res = $stmt->execute([':id' => intval($id)]);
            $this->db->commit();
            return $res;
        } catch (Exception $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            return false;
        }
    }

    public function toggleTestimonialVerified($id, $status) {
        $this->ensureTestimonialsSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("UPDATE tbl_testimonials SET is_verified = :status WHERE id = :id");
            return $stmt->execute([':status' => intval($status), ':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }



    public function ensureArchitectureSchema() {
        if (!$this->db) return;
        try {
            // 1. Ensure tbl_architecture_services
            $this->db->exec("CREATE TABLE IF NOT EXISTS tbl_architecture_services (
                id INT AUTO_INCREMENT PRIMARY KEY,
                number VARCHAR(10) NOT NULL,
                title VARCHAR(255) NOT NULL,
                description TEXT NOT NULL,
                icon VARCHAR(100) DEFAULT 'fa-compass-drafting',
                link VARCHAR(255) DEFAULT '#contact',
                display_order INT DEFAULT 0,
                is_active TINYINT(1) DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            // Check if icon column exists
            $cols = [];
            $colStmt = $this->db->query("SHOW COLUMNS FROM tbl_architecture_services");
            if ($colStmt) {
                while ($r = $colStmt->fetch(PDO::FETCH_ASSOC)) {
                    $cols[] = strtolower($r['Field']);
                }
            }
            if (!in_array('icon', $cols)) {
                $this->db->exec("ALTER TABLE tbl_architecture_services ADD COLUMN icon VARCHAR(100) DEFAULT 'fa-compass-drafting'");
            }

            // Seed default services if empty
            $countStmt = $this->db->query("SELECT COUNT(*) FROM tbl_architecture_services");
            if ($countStmt && $countStmt->fetchColumn() == 0) {
                $seedServices = [
                    ['01', 'Residential Architecture', 'Bespoke private estates and modern villas conceived around site topography, natural light, and climate resilience.', 'fa-house-chimney', '#contact', 1],
                    ['02', 'Commercial Architecture', 'Flagship corporate headquarters, boutique retail spaces, and mixed-use cultural landmarks designed for impact.', 'fa-city', '#contact', 2],
                    ['03', 'Master Planning & Urban Design', 'Comprehensive master plans synthesizing ecological sensitivity with high-density architectural harmony.', 'fa-map-location-dot', '#contact', 3],
                    ['04', 'Adaptive Renovation & Heritage Restorations', 'Reimagining historic structures through sensitive contemporary interventions and structural reinvention.', 'fa-landmark', '#contact', 4]
                ];
                $ins = $this->db->prepare("INSERT INTO tbl_architecture_services (number, title, description, icon, link, display_order, is_active) VALUES (?, ?, ?, ?, ?, ?, 1)");
                foreach ($seedServices as $s) {
                    $ins->execute($s);
                }
            }

            // 2. Ensure tbl_philosophy
            $this->db->exec("CREATE TABLE IF NOT EXISTS tbl_philosophy (
                id INT AUTO_INCREMENT PRIMARY KEY,
                category VARCHAR(50) NOT NULL,
                icon VARCHAR(100) NOT NULL,
                title VARCHAR(255) NOT NULL,
                description TEXT NOT NULL,
                display_order INT DEFAULT 0,
                is_active TINYINT(1) DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $pCount = $this->db->query("SELECT COUNT(*) FROM tbl_philosophy WHERE category = 'architecture'");
            if ($pCount && $pCount->fetchColumn() == 0) {
                $seedPhil = [
                    ['architecture', 'fa-compass-drafting', 'Contextual Integration', 'Every design emerges organically from its surrounding landscape, topography, and solar orientation.', 1],
                    ['architecture', 'fa-cubes', 'Tectonic & Material Truth', 'Honoring raw board-formed concrete, weathered steel, travertine, and glass without superficial facade ornament.', 2],
                    ['architecture', 'fa-leaf', 'Net-Zero Passive Engineering', 'Synthesizing passive solar design, geothermal regulation, and rainwater harvesting into high-end architecture.', 3],
                    ['architecture', 'fa-layer-group', 'Volumetric Flow & Light', 'Engineering soaring ceiling heights, shadow lines, and double-height glass envelopes for uninhibited movement.', 4]
                ];
                $insP = $this->db->prepare("INSERT INTO tbl_philosophy (category, icon, title, description, display_order, is_active) VALUES (?, ?, ?, ?, ?, 1)");
                foreach ($seedPhil as $p) {
                    $insP->execute($p);
                }
            }

            // 3. Ensure tbl_process_steps
            $this->db->exec("CREATE TABLE IF NOT EXISTS tbl_process_steps (
                id INT AUTO_INCREMENT PRIMARY KEY,
                category VARCHAR(50) NOT NULL,
                step VARCHAR(10) NOT NULL,
                title VARCHAR(255) NOT NULL,
                description TEXT NOT NULL,
                display_order INT DEFAULT 0,
                is_active TINYINT(1) DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $stepCount = $this->db->query("SELECT COUNT(*) FROM tbl_process_steps WHERE category = 'architecture'");
            if ($stepCount && $stepCount->fetchColumn() == 0) {
                $seedSteps = [
                    ['architecture', '01', 'Feasibility & Site Analysis', 'Environmental impact assessments, topographical LiDAR mapping, solar trajectory analysis, and client lifestyle briefing.', 1],
                    ['architecture', '02', 'Concept & Massing Strategy', 'Volumetric physical models, 3D spatial flow diagrams, and preliminary materiality studies.', 2],
                    ['architecture', '03', 'Detailed Structural Engineering', 'BIM modeling, load-bearing glass specifications, bespoke steel joinery detailing, and municipal permit clearance.', 3],
                    ['architecture', '04', 'Execution & Craft Supervision', 'Daily site supervision, precision tolerance management, and white-glove architectural handover.', 4]
                ];
                $insStep = $this->db->prepare("INSERT INTO tbl_process_steps (category, step, title, description, display_order, is_active) VALUES (?, ?, ?, ?, ?, 1)");
                foreach ($seedSteps as $st) {
                    $insStep->execute($st);
                }
            }

            // 4. Ensure tbl_page_heroes entry for architecture
            $this->db->exec("CREATE TABLE IF NOT EXISTS tbl_page_heroes (
                id INT AUTO_INCREMENT PRIMARY KEY,
                page_slug VARCHAR(50) NOT NULL UNIQUE,
                eyebrow VARCHAR(255) NOT NULL,
                headline_line1 VARCHAR(255) NOT NULL,
                headline_line2 VARCHAR(255) NOT NULL,
                headline_accent VARCHAR(255) NOT NULL,
                description TEXT NOT NULL,
                cta_text VARCHAR(100) DEFAULT NULL,
                cta_link VARCHAR(255) DEFAULT NULL,
                image_path VARCHAR(255) NOT NULL,
                stats_json TEXT DEFAULT NULL,
                is_active TINYINT(1) DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $heroCheck = $this->db->prepare("SELECT COUNT(*) FROM tbl_page_heroes WHERE page_slug = 'architecture'");
            $heroCheck->execute();
            if ($heroCheck->fetchColumn() == 0) {
                $defaultStats = json_encode([
                    ['value' => '150+', 'label' => 'Estates Delivered'],
                    ['value' => '14', 'label' => 'Design Awards'],
                    ['value' => '100%', 'label' => 'Sustainable Focus'],
                    ['value' => '18', 'label' => 'Global Cities']
                ]);
                $insHero = $this->db->prepare("INSERT INTO tbl_page_heroes (page_slug, eyebrow, headline_line1, headline_line2, headline_accent, description, cta_text, cta_link, image_path, stats_json, is_active) VALUES ('architecture', 'STRUCTURAL PRECISION • SPATIAL MASTER-PLANNING', 'ARCHITECTURAL', 'MASTERY &', 'INNOVATION.', 'Sculpting iconic residential monoliths, sustainable corporate landmarks, and timeless master plans rooted in site topography and raw materiality.', 'VIEW ARCHITECTURE PORTFOLIO', '#architecture-portfolio', 'assets/images/architecture/architecture_service.jpg', ?, 1)");
                $insHero->execute([$defaultStats]);
            }
        } catch (Exception $e) {}
    }

    public function getArchitecturePageHero() {
        $this->ensureArchitectureSchema();
        return $this->fetchHeroDataFromDb('architecture', [
            'eyebrow' => 'STRUCTURAL PRECISION • SPATIAL MASTER-PLANNING',
            'headline_line1' => 'ARCHITECTURAL',
            'headline_line2' => 'MASTERY &',
            'headline_accent' => 'INNOVATION.',
            'description' => 'Sculpting iconic residential monoliths, sustainable corporate landmarks, and timeless master plans rooted in site topography and raw materiality.',
            'cta_text' => 'VIEW ARCHITECTURE PORTFOLIO',
            'cta_link' => '#architecture-portfolio',
            'image_path' => 'assets/images/architecture/architecture_service.jpg',
            'stats' => [
                ['value' => '150+', 'label' => 'Estates Delivered'],
                ['value' => '14', 'label' => 'Design Awards'],
                ['value' => '100%', 'label' => 'Sustainable Focus'],
                ['value' => '18', 'label' => 'Global Cities']
            ]
        ]);
    }

    public function updateArchitectureHero($data, $files = []) {
        $this->ensureArchitectureSchema();
        if (!$this->db) return false;
        try {
            $currentHero = $this->getArchitecturePageHero();
            $imagePath = $currentHero['image_path'] ?? 'assets/images/architecture/architecture_service.jpg';

            if (isset($files['hero_image']) && validateUploadedMedia($files['hero_image'], ['jpg', 'jpeg', 'png', 'webp'], 15728640)) {
                $file = $files['hero_image'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $uploadDir = __DIR__ . '/../assets/images/architecture/';
                if (!is_dir($uploadDir)) @mkdir($uploadDir, 0755, true);
                $filename = 'architecture_hero_' . time() . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
                    $imagePath = 'assets/images/architecture/' . $filename;
                }
            } elseif (!empty($data['image_path'])) {
                $imagePath = trim($data['image_path']);
            }

            $stats = [];
            for ($i = 1; $i <= 4; $i++) {
                if (isset($data["stat_{$i}_value"]) || isset($data["stat_{$i}_label"])) {
                    $stats[] = [
                        'value' => trim($data["stat_{$i}_value"] ?? ''),
                        'label' => trim($data["stat_{$i}_label"] ?? '')
                    ];
                }
            }
            $statsJson = !empty($stats) ? json_encode($stats) : null;

            $stmt = $this->db->prepare("INSERT INTO tbl_page_heroes 
                (page_slug, eyebrow, headline_line1, headline_line2, headline_accent, description, cta_text, cta_link, image_path, image_alt, stats_json, is_active)
                VALUES ('architecture', :eyebrow, :line1, :line2, :accent, :desc, :cta_text, :cta_link, :img, :image_alt, :stats, 1)
                ON DUPLICATE KEY UPDATE
                    eyebrow = VALUES(eyebrow),
                    headline_line1 = VALUES(headline_line1),
                    headline_line2 = VALUES(headline_line2),
                    headline_accent = VALUES(headline_accent),
                    description = VALUES(description),
                    cta_text = VALUES(cta_text),
                    cta_link = VALUES(cta_link),
                    image_path = VALUES(image_path),
                    image_alt = VALUES(image_alt),
                    stats_json = VALUES(stats_json),
                    is_active = 1");

            return $stmt->execute([
                ':eyebrow'   => trim($data['eyebrow'] ?? ''),
                ':line1'     => trim($data['headline_line1'] ?? ''),
                ':line2'     => trim($data['headline_line2'] ?? ''),
                ':accent'    => trim($data['headline_accent'] ?? ''),
                ':desc'      => trim($data['description'] ?? ''),
                ':cta_text'  => trim($data['cta_text'] ?? ''),
                ':cta_link'  => trim($data['cta_link'] ?? '#architecture-portfolio'),
                ':img'       => $imagePath,
                ':image_alt' => trim($data['image_alt'] ?? ($currentHero['image_alt'] ?? '')),
                ':stats'     => $statsJson
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function createArchitectureService($data) {
        $this->ensureArchitectureSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("INSERT INTO tbl_architecture_services (number, title, description, icon, link, display_order, is_active) VALUES (:number, :title, :desc, :icon, :link, :order, 1)");
            return $stmt->execute([
                ':number' => trim($data['number'] ?? '01'),
                ':title'  => trim($data['title']),
                ':desc'   => trim($data['description']),
                ':icon'   => trim($data['icon'] ?? 'fa-compass-drafting'),
                ':link'   => trim($data['link'] ?? '#contact'),
                ':order'  => intval($data['display_order'] ?? 0)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function updateArchitectureService($id, $data) {
        $this->ensureArchitectureSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("UPDATE tbl_architecture_services SET number = :number, title = :title, description = :desc, icon = :icon, link = :link, display_order = :order WHERE id = :id");
            return $stmt->execute([
                ':number' => trim($data['number'] ?? '01'),
                ':title'  => trim($data['title']),
                ':desc'   => trim($data['description']),
                ':icon'   => trim($data['icon'] ?? 'fa-compass-drafting'),
                ':link'   => trim($data['link'] ?? '#contact'),
                ':order'  => intval($data['display_order'] ?? 0),
                ':id'     => intval($id)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function deleteArchitectureService($id) {
        $this->ensureArchitectureSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("DELETE FROM tbl_architecture_services WHERE id = :id");
            return $stmt->execute([':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function toggleArchitectureServiceStatus($id, $status) {
        $this->ensureArchitectureSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("UPDATE tbl_architecture_services SET is_active = :status WHERE id = :id");
            return $stmt->execute([':status' => intval($status), ':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function getArchitecturePhilosophy($onlyActive = true) {
        $this->ensureArchitectureSchema();
        $condition = $onlyActive 
            ? "category = 'architecture' AND is_active = 1 ORDER BY display_order ASC, id ASC" 
            : "category = 'architecture' ORDER BY display_order ASC, id ASC";
        return $this->fetchListFromDb('tbl_philosophy', $condition, [], [
            [
                'id' => 1,
                'icon' => 'fa-compass-drafting',
                'title' => 'Contextual Integration',
                'description' => 'Every design emerges organically from its surrounding landscape, topography, and solar orientation.',
                'display_order' => 1,
                'is_active' => 1
            ],
            [
                'id' => 2,
                'icon' => 'fa-cubes',
                'title' => 'Tectonic & Material Truth',
                'description' => 'Honoring raw board-formed concrete, weathered steel, travertine, and glass without superficial facade ornament.',
                'display_order' => 2,
                'is_active' => 1
            ],
            [
                'id' => 3,
                'icon' => 'fa-leaf',
                'title' => 'Net-Zero Passive Engineering',
                'description' => 'Synthesizing passive solar design, geothermal regulation, and rainwater harvesting into high-end architecture.',
                'display_order' => 3,
                'is_active' => 1
            ],
            [
                'id' => 4,
                'icon' => 'fa-layer-group',
                'title' => 'Volumetric Flow & Light',
                'description' => 'Engineering soaring ceiling heights, shadow lines, and double-height glass envelopes for uninhibited movement.',
                'display_order' => 4,
                'is_active' => 1
            ]
        ]);
    }

    public function createArchitecturePhilosophy($data) {
        $this->ensureArchitectureSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("INSERT INTO tbl_philosophy (category, icon, title, description, display_order, is_active) VALUES ('architecture', :icon, :title, :desc, :order, 1)");
            return $stmt->execute([
                ':icon'  => trim($data['icon'] ?? 'fa-compass-drafting'),
                ':title' => trim($data['title']),
                ':desc'  => trim($data['description']),
                ':order' => intval($data['display_order'] ?? 0)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function updateArchitecturePhilosophy($id, $data) {
        $this->ensureArchitectureSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("UPDATE tbl_philosophy SET icon = :icon, title = :title, description = :desc, display_order = :order WHERE id = :id AND category = 'architecture'");
            return $stmt->execute([
                ':icon'  => trim($data['icon'] ?? 'fa-compass-drafting'),
                ':title' => trim($data['title']),
                ':desc'  => trim($data['description']),
                ':order' => intval($data['display_order'] ?? 0),
                ':id'    => intval($id)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function deleteArchitecturePhilosophy($id) {
        $this->ensureArchitectureSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("DELETE FROM tbl_philosophy WHERE id = :id AND category = 'architecture'");
            return $stmt->execute([':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function toggleArchitecturePhilosophyStatus($id, $status) {
        $this->ensureArchitectureSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("UPDATE tbl_philosophy SET is_active = :status WHERE id = :id AND category = 'architecture'");
            return $stmt->execute([':status' => intval($status), ':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function getArchitectureProcess($onlyActive = true) {
        $this->ensureArchitectureSchema();
        $condition = $onlyActive 
            ? "category = 'architecture' AND is_active = 1 ORDER BY display_order ASC, id ASC" 
            : "category = 'architecture' ORDER BY display_order ASC, id ASC";
        return $this->fetchListFromDb('tbl_process_steps', $condition, [], [
            [
                'id' => 1,
                'step' => '01',
                'title' => 'Feasibility & Site Analysis',
                'description' => 'Environmental impact assessments, topographical LiDAR mapping, solar trajectory analysis, and client lifestyle briefing.',
                'display_order' => 1,
                'is_active' => 1
            ],
            [
                'id' => 2,
                'step' => '02',
                'title' => 'Concept & Massing Strategy',
                'description' => 'Volumetric physical models, 3D spatial flow diagrams, and preliminary materiality studies.',
                'display_order' => 2,
                'is_active' => 1
            ],
            [
                'id' => 3,
                'step' => '03',
                'title' => 'Detailed Structural Engineering',
                'description' => 'BIM modeling, load-bearing glass specifications, bespoke steel joinery detailing, and municipal permit clearance.',
                'display_order' => 3,
                'is_active' => 1
            ],
            [
                'id' => 4,
                'step' => '04',
                'title' => 'Execution & Craft Supervision',
                'description' => 'Daily site supervision, precision tolerance management, and white-glove architectural handover.',
                'display_order' => 4,
                'is_active' => 1
            ]
        ]);
    }

    public function createArchitectureProcess($data) {
        $this->ensureArchitectureSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("INSERT INTO tbl_process_steps (category, step, title, description, display_order, is_active) VALUES ('architecture', :step, :title, :desc, :order, 1)");
            return $stmt->execute([
                ':step'  => trim($data['step'] ?? '01'),
                ':title' => trim($data['title']),
                ':desc'  => trim($data['description']),
                ':order' => intval($data['display_order'] ?? 0)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function updateArchitectureProcess($id, $data) {
        $this->ensureArchitectureSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("UPDATE tbl_process_steps SET step = :step, title = :title, description = :desc, display_order = :order WHERE id = :id AND category = 'architecture'");
            return $stmt->execute([
                ':step'  => trim($data['step'] ?? '01'),
                ':title' => trim($data['title']),
                ':desc'  => trim($data['description']),
                ':order' => intval($data['display_order'] ?? 0),
                ':id'    => intval($id)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function deleteArchitectureProcess($id) {
        $this->ensureArchitectureSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("DELETE FROM tbl_process_steps WHERE id = :id AND category = 'architecture'");
            return $stmt->execute([':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function toggleArchitectureProcessStatus($id, $status) {
        $this->ensureArchitectureSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("UPDATE tbl_process_steps SET is_active = :status WHERE id = :id AND category = 'architecture'");
            return $stmt->execute([':status' => intval($status), ':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function getArchitectureProjectsOnly() {
        $allProjects = $this->getGalleryProjects();
        $filtered = array_filter($allProjects, function($project) {
            return (stripos($project['category'], 'Architecture') !== false);
        });
        if (!empty($filtered)) {
            return array_values($filtered);
        }
        return $allProjects;
    }

    public function ensureInteriorSchema() {
        if (!$this->db) return;
        try {
            // 1. Ensure tbl_interior_services table
            $this->db->exec("CREATE TABLE IF NOT EXISTS tbl_interior_services (
                id INT AUTO_INCREMENT PRIMARY KEY,
                number VARCHAR(10) NOT NULL,
                title VARCHAR(255) NOT NULL,
                description TEXT NOT NULL,
                icon VARCHAR(100) DEFAULT 'fa-couch',
                link VARCHAR(255) DEFAULT '#contact',
                display_order INT DEFAULT 0,
                is_active TINYINT(1) DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $existingCols = [];
            $colStmt = $this->db->query("SHOW COLUMNS FROM tbl_interior_services");
            if ($colStmt) {
                while ($row = $colStmt->fetch(PDO::FETCH_ASSOC)) {
                    $existingCols[] = strtolower($row['Field']);
                }
            }
            if (!in_array('icon', $existingCols)) {
                $this->db->exec("ALTER TABLE tbl_interior_services ADD COLUMN icon VARCHAR(100) DEFAULT 'fa-couch'");
            }

            $sCount = $this->db->query("SELECT COUNT(*) FROM tbl_interior_services");
            if ($sCount && $sCount->fetchColumn() == 0) {
                $seedServices = [
                    ['01', 'Residential Interiors', 'Curated living spaces customized with bespoke cabinetry, layered textures, and tailored lighting design.', 'fa-couch', '#contact', 1],
                    ['02', 'Hospitality & Boutique Interiors', 'Sensory interior environments for luxury hotels, private member clubs, and fine dining destinations.', 'fa-hotel', '#contact', 2],
                    ['03', 'Custom Furniture & Joinery', 'Exclusive millwork, custom furniture pieces, and artisanal metalwork fabricated to exacting standards.', 'fa-hammer', '#contact', 3],
                    ['04', 'Material Curation & Art Curation', 'Sourcing rare stone, tactile fabrics, and fine art pieces to impart character and soul to every room.', 'fa-gem', '#contact', 4],
                    ['05', 'Turnkey Interior Styling', 'Comprehensive white-glove interior execution from initial mood board through final decorative placement.', 'fa-wand-magic-sparkles', '#contact', 5]
                ];
                $insS = $this->db->prepare("INSERT INTO tbl_interior_services (number, title, description, icon, link, display_order, is_active) VALUES (?, ?, ?, ?, ?, ?, 1)");
                foreach ($seedServices as $s) {
                    $insS->execute($s);
                }
            }

            // 2. Ensure tbl_philosophy
            $this->db->exec("CREATE TABLE IF NOT EXISTS tbl_philosophy (
                id INT AUTO_INCREMENT PRIMARY KEY,
                category VARCHAR(50) NOT NULL,
                icon VARCHAR(100) NOT NULL,
                title VARCHAR(255) NOT NULL,
                description TEXT NOT NULL,
                display_order INT DEFAULT 0,
                is_active TINYINT(1) DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $pCount = $this->db->query("SELECT COUNT(*) FROM tbl_philosophy WHERE category = 'interior'");
            if ($pCount && $pCount->fetchColumn() == 0) {
                $seedPhil = [
                    ['interior', 'fa-gem', 'Tactile Materiality', 'Honoring raw bookmatched marble, organic bouclé linens, patinated brass, and hand-rubbed timber to create sensory depth.', 1],
                    ['interior', 'fa-palette', 'Spatial Art Direction', 'Composing each room as a cohesive visual canvas where furniture scale, color temperature, and proportions harmonize seamlessly.', 2],
                    ['interior', 'fa-couch', 'Artisanal Custom Joinery', 'Engineering white-glove bespoke millwork, architectural cabinetry, and custom furniture tailored strictly to client lifestyle.', 3],
                    ['interior', 'fa-wand-magic-sparkles', 'Layered Illumination', 'Designing layered architectural lighting systems that dynamically transform room mood from daylight warmth to evening drama.', 4]
                ];
                $insP = $this->db->prepare("INSERT INTO tbl_philosophy (category, icon, title, description, display_order, is_active) VALUES (?, ?, ?, ?, ?, 1)");
                foreach ($seedPhil as $p) {
                    $insP->execute($p);
                }
            }

            // 3. Ensure tbl_process_steps
            $this->db->exec("CREATE TABLE IF NOT EXISTS tbl_process_steps (
                id INT AUTO_INCREMENT PRIMARY KEY,
                category VARCHAR(50) NOT NULL,
                step VARCHAR(10) NOT NULL,
                title VARCHAR(255) NOT NULL,
                description TEXT NOT NULL,
                display_order INT DEFAULT 0,
                is_active TINYINT(1) DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $stepCount = $this->db->query("SELECT COUNT(*) FROM tbl_process_steps WHERE category = 'interior'");
            if ($stepCount && $stepCount->fetchColumn() == 0) {
                $seedSteps = [
                    ['interior', '01', 'Concept & Material Palette', '3D spatial moodboards, tactile physical material trays, lighting warmth schemes, and lifestyle spatial flow mapping.', 1],
                    ['interior', '02', 'Bespoke Joinery & Furniture Schematics', 'Precision millwork engineering, custom furniture elevation drawings, and exclusive fabric/textile curation.', 2],
                    ['interior', '03', 'Sourcing & Global Procurement', 'Direct sourcing of rare natural stone slabs, artisanal European brasswork, fine art acquisitions, and vintage collectibles.', 3],
                    ['interior', '04', 'Turnkey Installation & Art Styling', 'White-glove site delivery, precision fitting, custom styling placement, final lighting calibration, and client handover.', 4]
                ];
                $insStep = $this->db->prepare("INSERT INTO tbl_process_steps (category, step, title, description, display_order, is_active) VALUES (?, ?, ?, ?, ?, 1)");
                foreach ($seedSteps as $st) {
                    $insStep->execute($st);
                }
            }

            // 4. Ensure tbl_page_heroes entry for interior
            $this->db->exec("CREATE TABLE IF NOT EXISTS tbl_page_heroes (
                id INT AUTO_INCREMENT PRIMARY KEY,
                page_slug VARCHAR(50) NOT NULL UNIQUE,
                eyebrow VARCHAR(255) NOT NULL,
                headline_line1 VARCHAR(255) NOT NULL,
                headline_line2 VARCHAR(255) NOT NULL,
                headline_accent VARCHAR(255) NOT NULL,
                description TEXT NOT NULL,
                cta_text VARCHAR(100) DEFAULT NULL,
                cta_link VARCHAR(255) DEFAULT NULL,
                image_path VARCHAR(255) NOT NULL,
                stats_json TEXT DEFAULT NULL,
                is_active TINYINT(1) DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $heroCheck = $this->db->prepare("SELECT COUNT(*) FROM tbl_page_heroes WHERE page_slug = 'interior'");
            $heroCheck->execute();
            if ($heroCheck->fetchColumn() == 0) {
                $defaultStats = json_encode([
                    ['value' => '200+', 'label' => 'Residences Curated'],
                    ['value' => '100%', 'label' => 'Bespoke Joinery'],
                    ['value' => '12', 'label' => 'Art Curation Awards'],
                    ['value' => '25', 'label' => 'Luxury Material Partners']
                ]);
                $insHero = $this->db->prepare("INSERT INTO tbl_page_heroes (page_slug, eyebrow, headline_line1, headline_line2, headline_accent, description, cta_text, cta_link, image_path, stats_json, is_active) VALUES ('interior', 'BESPOKE INTERIORS • ART DIRECTION • MATERIAL CURATION', 'TACTILE &', 'ATMOSPHERIC', 'INTERIORS.', 'Crafting sensory living environments where artisanal custom millwork, tactile natural stone, bespoke illumination, and fine art curation harmonize into timeless luxury.', 'VIEW INTERIOR PORTFOLIO', '#interior-portfolio', 'assets/images/interior/interior_service.jpg', ?, 1)");
                $insHero->execute([$defaultStats]);
            }
        } catch (Exception $e) {}
    }

    public function getInteriorPageHero() {
        $this->ensureInteriorSchema();
        return $this->fetchHeroDataFromDb('interior', [
            'eyebrow' => 'BESPOKE INTERIORS • ART DIRECTION • MATERIAL CURATION',
            'headline_line1' => 'TACTILE &',
            'headline_line2' => 'ATMOSPHERIC',
            'headline_accent' => 'INTERIORS.',
            'description' => 'Crafting sensory living environments where artisanal custom millwork, tactile natural stone, bespoke illumination, and fine art curation harmonize into timeless luxury.',
            'cta_text' => 'VIEW INTERIOR PORTFOLIO',
            'cta_link' => '#interior-portfolio',
            'image_path' => 'assets/images/interior/interior_service.jpg',
            'stats' => [
                ['value' => '200+', 'label' => 'Residences Curated'],
                ['value' => '100%', 'label' => 'Bespoke Joinery'],
                ['value' => '12', 'label' => 'Art Curation Awards'],
                ['value' => '25', 'label' => 'Luxury Material Partners']
            ]
        ]);
    }

    public function updateInteriorHero($data, $files = []) {
        $this->ensureInteriorSchema();
        if (!$this->db) return false;
        try {
            $currentHero = $this->getInteriorPageHero();
            $imagePath = $currentHero['image_path'] ?? 'assets/images/interior/interior_service.jpg';

            if (isset($files['hero_image']) && validateUploadedMedia($files['hero_image'], ['jpg', 'jpeg', 'png', 'webp'], 15728640)) {
                $file = $files['hero_image'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $uploadDir = __DIR__ . '/../assets/images/interior/';
                if (!is_dir($uploadDir)) @mkdir($uploadDir, 0755, true);
                $filename = 'interior_hero_' . time() . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
                    $imagePath = 'assets/images/interior/' . $filename;
                }
            } elseif (!empty($data['image_path'])) {
                $imagePath = trim($data['image_path']);
            }

            $stats = [];
            for ($i = 1; $i <= 4; $i++) {
                if (isset($data["stat_{$i}_value"]) || isset($data["stat_{$i}_label"])) {
                    $stats[] = [
                        'value' => trim($data["stat_{$i}_value"] ?? ''),
                        'label' => trim($data["stat_{$i}_label"] ?? '')
                    ];
                }
            }
            $statsJson = !empty($stats) ? json_encode($stats) : null;

            $stmt = $this->db->prepare("INSERT INTO tbl_page_heroes 
                (page_slug, eyebrow, headline_line1, headline_line2, headline_accent, description, cta_text, cta_link, image_path, image_alt, stats_json, is_active)
                VALUES ('interior', :eyebrow, :line1, :line2, :accent, :desc, :cta_text, :cta_link, :img, :image_alt, :stats, 1)
                ON DUPLICATE KEY UPDATE
                    eyebrow = VALUES(eyebrow),
                    headline_line1 = VALUES(headline_line1),
                    headline_line2 = VALUES(headline_line2),
                    headline_accent = VALUES(headline_accent),
                    description = VALUES(description),
                    cta_text = VALUES(cta_text),
                    cta_link = VALUES(cta_link),
                    image_path = VALUES(image_path),
                    image_alt = VALUES(image_alt),
                    stats_json = VALUES(stats_json),
                    is_active = 1");

            return $stmt->execute([
                ':eyebrow'   => trim($data['eyebrow'] ?? ''),
                ':line1'     => trim($data['headline_line1'] ?? ''),
                ':line2'     => trim($data['headline_line2'] ?? ''),
                ':accent'    => trim($data['headline_accent'] ?? ''),
                ':desc'      => trim($data['description'] ?? ''),
                ':cta_text'  => trim($data['cta_text'] ?? ''),
                ':cta_link'  => trim($data['cta_link'] ?? '#interior-portfolio'),
                ':img'       => $imagePath,
                ':image_alt' => trim($data['image_alt'] ?? ($currentHero['image_alt'] ?? '')),
                ':stats'     => $statsJson
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function createInteriorService($data) {
        $this->ensureInteriorSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("INSERT INTO tbl_interior_services (number, title, description, icon, link, display_order, is_active) VALUES (:number, :title, :desc, :icon, :link, :order, 1)");
            return $stmt->execute([
                ':number' => trim($data['number'] ?? '01'),
                ':title'  => trim($data['title']),
                ':desc'   => trim($data['description']),
                ':icon'   => trim($data['icon'] ?? 'fa-couch'),
                ':link'   => trim($data['link'] ?? '#contact'),
                ':order'  => intval($data['display_order'] ?? 0)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function updateInteriorService($id, $data) {
        $this->ensureInteriorSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("UPDATE tbl_interior_services SET number = :number, title = :title, description = :desc, icon = :icon, link = :link, display_order = :order WHERE id = :id");
            return $stmt->execute([
                ':number' => trim($data['number'] ?? '01'),
                ':title'  => trim($data['title']),
                ':desc'   => trim($data['description']),
                ':icon'   => trim($data['icon'] ?? 'fa-couch'),
                ':link'   => trim($data['link'] ?? '#contact'),
                ':order'  => intval($data['display_order'] ?? 0),
                ':id'     => intval($id)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function deleteInteriorService($id) {
        $this->ensureInteriorSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("DELETE FROM tbl_interior_services WHERE id = :id");
            return $stmt->execute([':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function toggleInteriorServiceStatus($id, $status) {
        $this->ensureInteriorSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("UPDATE tbl_interior_services SET is_active = :status WHERE id = :id");
            return $stmt->execute([':status' => intval($status), ':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function getInteriorPhilosophy($onlyActive = true) {
        $this->ensureInteriorSchema();
        $condition = $onlyActive 
            ? "category = 'interior' AND is_active = 1 ORDER BY display_order ASC, id ASC" 
            : "category = 'interior' ORDER BY display_order ASC, id ASC";
        return $this->fetchListFromDb('tbl_philosophy', $condition, [], [
            [
                'id' => 1,
                'icon' => 'fa-gem',
                'title' => 'Tactile Materiality',
                'description' => 'Honoring raw bookmatched marble, organic bouclé linens, patinated brass, and hand-rubbed timber to create sensory depth.',
                'display_order' => 1,
                'is_active' => 1
            ],
            [
                'id' => 2,
                'icon' => 'fa-palette',
                'title' => 'Spatial Art Direction',
                'description' => 'Composing each room as a cohesive visual canvas where furniture scale, color temperature, and proportions harmonize seamlessly.',
                'display_order' => 2,
                'is_active' => 1
            ],
            [
                'id' => 3,
                'icon' => 'fa-couch',
                'title' => 'Artisanal Custom Joinery',
                'description' => 'Engineering white-glove bespoke millwork, architectural cabinetry, and custom furniture tailored strictly to client lifestyle.',
                'display_order' => 3,
                'is_active' => 1
            ],
            [
                'id' => 4,
                'icon' => 'fa-wand-magic-sparkles',
                'title' => 'Layered Illumination',
                'description' => 'Designing layered architectural lighting systems that dynamically transform room mood from daylight warmth to evening drama.',
                'display_order' => 4,
                'is_active' => 1
            ]
        ]);
    }

    public function createInteriorPhilosophy($data) {
        $this->ensureInteriorSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("INSERT INTO tbl_philosophy (category, icon, title, description, display_order, is_active) VALUES ('interior', :icon, :title, :desc, :order, 1)");
            return $stmt->execute([
                ':icon'  => trim($data['icon'] ?? 'fa-gem'),
                ':title' => trim($data['title']),
                ':desc'  => trim($data['description']),
                ':order' => intval($data['display_order'] ?? 0)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function updateInteriorPhilosophy($id, $data) {
        $this->ensureInteriorSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("UPDATE tbl_philosophy SET icon = :icon, title = :title, description = :desc, display_order = :order WHERE id = :id AND category = 'interior'");
            return $stmt->execute([
                ':icon'  => trim($data['icon'] ?? 'fa-gem'),
                ':title' => trim($data['title']),
                ':desc'  => trim($data['description']),
                ':order' => intval($data['display_order'] ?? 0),
                ':id'    => intval($id)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function deleteInteriorPhilosophy($id) {
        $this->ensureInteriorSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("DELETE FROM tbl_philosophy WHERE id = :id AND category = 'interior'");
            return $stmt->execute([':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function toggleInteriorPhilosophyStatus($id, $status) {
        $this->ensureInteriorSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("UPDATE tbl_philosophy SET is_active = :status WHERE id = :id AND category = 'interior'");
            return $stmt->execute([':status' => intval($status), ':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function getInteriorProcess($onlyActive = true) {
        $this->ensureInteriorSchema();
        $condition = $onlyActive 
            ? "category = 'interior' AND is_active = 1 ORDER BY display_order ASC, id ASC" 
            : "category = 'interior' ORDER BY display_order ASC, id ASC";
        return $this->fetchListFromDb('tbl_process_steps', $condition, [], [
            [
                'id' => 1,
                'step' => '01',
                'title' => 'Concept & Material Palette',
                'description' => '3D spatial moodboards, tactile physical material trays, lighting warmth schemes, and lifestyle spatial flow mapping.',
                'display_order' => 1,
                'is_active' => 1
            ],
            [
                'id' => 2,
                'step' => '02',
                'title' => 'Bespoke Joinery & Furniture Schematics',
                'description' => 'Precision millwork engineering, custom furniture elevation drawings, and exclusive fabric/textile curation.',
                'display_order' => 2,
                'is_active' => 1
            ],
            [
                'id' => 3,
                'step' => '03',
                'title' => 'Sourcing & Global Procurement',
                'description' => 'Direct sourcing of rare natural stone slabs, artisanal European brasswork, fine art acquisitions, and vintage collectibles.',
                'display_order' => 3,
                'is_active' => 1
            ],
            [
                'id' => 4,
                'step' => '04',
                'title' => 'Turnkey Installation & Art Styling',
                'description' => 'White-glove site delivery, precision fitting, custom styling placement, final lighting calibration, and client handover.',
                'display_order' => 4,
                'is_active' => 1
            ]
        ]);
    }

    public function createInteriorProcess($data) {
        $this->ensureInteriorSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("INSERT INTO tbl_process_steps (category, step, title, description, display_order, is_active) VALUES ('interior', :step, :title, :desc, :order, 1)");
            return $stmt->execute([
                ':step'  => trim($data['step'] ?? '01'),
                ':title' => trim($data['title']),
                ':desc'  => trim($data['description']),
                ':order' => intval($data['display_order'] ?? 0)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function updateInteriorProcess($id, $data) {
        $this->ensureInteriorSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("UPDATE tbl_process_steps SET step = :step, title = :title, description = :desc, display_order = :order WHERE id = :id AND category = 'interior'");
            return $stmt->execute([
                ':step'  => trim($data['step'] ?? '01'),
                ':title' => trim($data['title']),
                ':desc'  => trim($data['description']),
                ':order' => intval($data['display_order'] ?? 0),
                ':id'    => intval($id)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function deleteInteriorProcess($id) {
        $this->ensureInteriorSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("DELETE FROM tbl_process_steps WHERE id = :id AND category = 'interior'");
            return $stmt->execute([':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function toggleInteriorProcessStatus($id, $status) {
        $this->ensureInteriorSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("UPDATE tbl_process_steps SET is_active = :status WHERE id = :id AND category = 'interior'");
            return $stmt->execute([':status' => intval($status), ':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function getInteriorProjectsOnly() {
        $allProjects = $this->getGalleryProjects();
        $filtered = array_filter($allProjects, function($project) {
            return (stripos($project['category'], 'Interior') !== false);
        });
        if (!empty($filtered)) {
            return array_values($filtered);
        }
        return $allProjects;
    }

    public function getAboutPageHero() {
        return $this->fetchHeroDataFromDb('about', [
            'eyebrow' => 'SERVICE-ORIENTED CONSULTING • 36 YEARS COMBINED EXPERIENCE',
            'headline_line1' => 'CRAFTING',
            'headline_line2' => 'THOUGHTFUL &',
            'headline_accent' => 'DISTINCTIVE SPACES.',
            'description' => 'Gilt Edge Architects is a service-oriented architectural consulting firm dedicated to creating thoughtful, functional, and distinctive spaces through architecture, interior design, landscape development, and strategic space planning.',
            'experience_text' => 'With 36 years of combined experience, our team has worked across diverse industry verticals including Hospitality, Telecom, Education, Manufacturing, Real Estate, Finance, Trusts & NGOs, and HNIs.',
            'image_path' => 'assets/images/hero/hero_banner.jpg',
            'stats' => [
                ['value' => '20+', 'label' => 'Years Combined Experience'],
                ['value' => '8+', 'label' => 'Industry Verticals'],
                ['value' => '100%', 'label' => 'Client-Centric Vision'],
                ['value' => '360°', 'label' => 'Design & Consultancy']
            ]
        ]);
    }

    public function getContactPageHero() {
        return $this->fetchHeroDataFromDb('contact', [
            'eyebrow' => 'GET IN TOUCH • CONSULTANCY & PROJECT INQUIRIES',
            'headline_line1' => 'CONNECT WITH OUR',
            'headline_line2' => 'ARCHITECTURAL',
            'headline_accent' => 'STUDIO.',
            'description' => 'Whether you are planning a bespoke residence, commercial landmark, luxury interior, or strategic master plan, our principal architects and consultants are here to discuss your vision.',
            'cta_text' => 'INQUIRE PROJECT',
            'cta_link' => '#contact-inquiry-form',
            'image_path' => 'assets/images/hero/hero_banner.jpg',
            'stats' => [
                ['value' => '24-48 Hours', 'label' => 'Response Time'],
                ['value' => '20+', 'label' => 'Years Experience'],
                ['value' => 'Jaipur, India', 'label' => 'Head Office Location'],
                ['value' => '100%', 'label' => 'Bespoke Support']
            ]
        ]);
    }

    public function getAboutVerticals($onlyActive = true) {
        $this->ensureAboutContactSchema();
        $condition = $onlyActive ? "is_active = 1 ORDER BY display_order ASC, id ASC" : "1=1 ORDER BY display_order ASC, id ASC";
        return $this->fetchListFromDb('tbl_verticals', $condition, [], [
            [
                'id' => 1,
                'icon' => 'fa-hotel',
                'title' => 'Hospitality',
                'description' => 'Luxury boutique hotels, fine dining destinations, and experiential resort environments.',
                'display_order' => 1,
                'is_active' => 1
            ],
            [
                'id' => 2,
                'icon' => 'fa-tower-cell',
                'title' => 'Telecom',
                'description' => 'High-performance tech centers, control infrastructure, and modern office hubs.',
                'display_order' => 2,
                'is_active' => 1
            ],
            [
                'id' => 3,
                'icon' => 'fa-graduation-cap',
                'title' => 'Education',
                'description' => 'Inspiring educational campuses, academic facilities, and progressive learning environments.',
                'display_order' => 3,
                'is_active' => 1
            ],
            [
                'id' => 4,
                'icon' => 'fa-industry',
                'title' => 'Manufacturing',
                'description' => 'State-of-the-art factory premises, industrial complexes, and administrative buildings.',
                'display_order' => 4,
                'is_active' => 1
            ],
            [
                'id' => 5,
                'icon' => 'fa-building',
                'title' => 'Real Estate',
                'description' => 'Bespoke residential developments, master planning, and landmark commercial complexes.',
                'display_order' => 5,
                'is_active' => 1
            ],
            [
                'id' => 6,
                'icon' => 'fa-coins',
                'title' => 'Finance',
                'description' => 'Prestigious banking halls, corporate finance headquarters, and private wealth centers.',
                'display_order' => 6,
                'is_active' => 1
            ],
            [
                'id' => 7,
                'icon' => 'fa-hand-holding-heart',
                'title' => 'Trusts & NGOs',
                'description' => 'Civic institutions, community centers, and non-profit development projects.',
                'display_order' => 7,
                'is_active' => 1
            ],
            [
                'id' => 8,
                'icon' => 'fa-crown',
                'title' => 'HNIs',
                'description' => 'Bespoke private luxury estates, high-end penthouses, and custom residences for HNIs.',
                'display_order' => 8,
                'is_active' => 1
            ]
        ]);
    }

    public function getAboutExpertise($onlyActive = true) {
        $this->ensureAboutContactSchema();
        $condition = $onlyActive ? "is_active = 1 ORDER BY display_order ASC, id ASC" : "1=1 ORDER BY display_order ASC, id ASC";
        return $this->fetchListFromDb('tbl_expertise', $condition, [], [
            [
                'id' => 1,
                'title' => 'Residential Developments',
                'tag' => 'ARCHITECTURE & INTERIORS',
                'description' => 'Tailored luxury residences and private estates crafted around client lifestyle and context.',
                'display_order' => 1,
                'is_active' => 1
            ],
            [
                'id' => 2,
                'title' => 'Corporate Offices & Workspaces',
                'tag' => 'STRATEGIC SPACE PLANNING',
                'description' => 'Modern, productive work environments that reflect company culture and operational efficiency.',
                'display_order' => 2,
                'is_active' => 1
            ],
            [
                'id' => 3,
                'title' => 'Factory Premises & Industrial',
                'tag' => 'MASTER PLANNING',
                'description' => 'Functional, efficient, and robust manufacturing facilities built to high technical standards.',
                'display_order' => 3,
                'is_active' => 1
            ],
            [
                'id' => 4,
                'title' => 'Hotels, Restaurants & Hospitality',
                'tag' => 'EXPERIENTIAL DESIGN',
                'description' => 'Sensory dining, lodging, and leisure spaces engineered for memorable visitor experiences.',
                'display_order' => 4,
                'is_active' => 1
            ],
            [
                'id' => 5,
                'title' => 'Hospitals & Healthcare Facilities',
                'tag' => 'CIVIC & HEALTHCARE',
                'description' => 'Human-centered medical environments prioritizing wellness, patient flow, and sterile precision.',
                'display_order' => 5,
                'is_active' => 1
            ],
            [
                'id' => 6,
                'title' => 'Educational Campuses',
                'tag' => 'ACADEMIC ARCHITECTURE',
                'description' => 'Future-focused learning spaces designed for collaboration, innovation, and campus harmony.',
                'display_order' => 6,
                'is_active' => 1
            ],
            [
                'id' => 7,
                'title' => 'Civic & Institutional Projects',
                'tag' => 'COMMUNITY IMPACT',
                'description' => 'Public structures and community facilities built for timeless aesthetic and social value.',
                'display_order' => 7,
                'is_active' => 1
            ]
        ]);
    }

    public function getAboutMeta() {
        $this->ensureAboutContactSchema();
        $meta = [];
        if ($this->db) {
            try {
                $stmt = $this->db->query("SELECT meta_key, meta_value FROM tbl_about_meta");
                $rows = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
                if (!empty($rows)) {
                    return $rows;
                }
            } catch (Exception $e) {}
        }
        return $meta;
    }

    public function getAboutPhilosophy() {
        $meta = $this->getAboutMeta();
        return [
            'core_belief' => $meta['philosophy_quote'] ?? 'At Gilt Edge Architects, we believe great design is created through the balance of vision, functionality, aesthetics, and thoughtful execution.',
            'objective' => $meta['objective_text'] ?? 'To understand your vision, add creative design thinking, and transform your dreams into meaningful spaces.',
            'consultancy_note' => $meta['consultancy_note'] ?? 'Consultancy has remained at the core of our practice since our inception. We believe that every successful project begins with a clear understanding of its purpose, context, people, and possibilities.',
            'transform_note' => $meta['transform_note'] ?? 'Exterior remodelling and architectural facelift form an integral part of our design expertise. Our architects, designers, and consultants bring together technical knowledge and creative vision to transform both new and existing spaces—enhancing their character, functionality, and visual identity.',
            'personal_note' => $meta['personal_note'] ?? 'We understand that design is deeply personal. Every client brings a unique perspective, aspiration, and way of experiencing a space. Our role is to understand that thought process and translate it into design solutions that are both distinctive and purposeful.'
        ];
    }

    public function getAboutFounders($onlyActive = true) {
        $this->ensureAboutContactSchema();
        $condition = $onlyActive ? "is_active = 1 ORDER BY display_order ASC, id ASC" : "1=1 ORDER BY display_order ASC, id ASC";
        return $this->fetchListFromDb('tbl_founders', $condition, [], [
            [
                'id' => 1,
                'name' => 'Ar. Sunil Sharma',
                'designation' => 'Co-Founder & Principal Architect',
                'education' => 'B.Arch — MNIT, Jaipur',
                'experience' => '20+ Years Experience',
                'image_path' => 'assets/images/team/sunil_sharma.jpg',
                'bio' => 'Co-founder of Gilt-Edge Architects with ~20 years of consulting experience. Graduated in Bachelor of Arch. from MNIT Jaipur, initiating the firm in 2003 with a focus on spatial innovation and technical integrity.',
                'display_order' => 1,
                'is_active' => 1
            ],
            [
                'id' => 2,
                'name' => 'Ar. Abhishek Malhotra',
                'designation' => 'Co-Founder & Principal Architect',
                'education' => 'B.Arch — MNIT, Jaipur',
                'experience' => '20+ Years Experience',
                'image_path' => 'assets/images/team/abhishek_malhotra.jpg',
                'bio' => 'Co-founder of Gilt-Edge Architects with ~20 years of consulting experience. Completed B.Arch from MNIT Jaipur, co-founding the practice in 2003 to build an industry-defining consultancy brand.',
                'display_order' => 2,
                'is_active' => 1
            ]
        ]);
    }

    public function getAboutSeniorTeam() {
        $meta = $this->getAboutMeta();
        return [
            'intro_heading' => $meta['intro_heading'] ?? 'INTRODUCTION.',
            'intro_badge'   => $meta['intro_badge'] ?? 'FOUNDING STORY • EST. 2003',
            'story_title'   => $meta['story_title'] ?? 'From Garage Vision to Industry Icon',
            'intro_text'    => $meta['story_p1'] ?? 'With around 20 years of experience each in the field of Architecture Consulting – Ar. Sunil Sharma & Ar. Abhishek Malhotra are the founder of Gilt-Edge Architects. They completed Bachelor of Arch. from MNIT, Jaipur & with a passion and vision of making it in big in the field of Architecture started the Consulting Business from the House Garage in 2003.',
            'story_p2'      => $meta['story_p2'] ?? 'Now together with a team of 15+ highly qualified team of Consultants and Designers build a well known brand Gilt-Edge in the Industry and earned a prominent name for self. Their clients vouch for the quality & credibility they bring on the table.',
            'team_count'    => $meta['team_count'] ?? '15+',
            'team_label'    => $meta['team_label'] ?? 'Consultants & Designers',
            'senior_consultant' => [
                'name'       => $meta['senior_name'] ?? 'Shyam',
                'title'      => $meta['senior_title'] ?? 'Senior Consultant',
                'badge'      => $meta['senior_badge'] ?? 'ASSOCIATED SINCE INCEPTION (2003)',
                'experience' => 'Associated Since Inception (2003)',
                'bio'        => $meta['senior_bio'] ?? 'Senior consultant – Shyam has been associated with Gilt Edge Architects since inception and played a key role in the success of the Organization. He is known among customers for his in-depth knowledge on designing & executing high quality Projects.'
            ]
        ];
    }

    public function getCompanyDetails() {
        $this->ensureAboutContactSchema();
        if ($this->db) {
            try {
                $stmt = $this->db->prepare("SELECT * FROM tbl_company_details LIMIT 1");
                $stmt->execute();
                $res = $stmt->fetch();
                if ($res) {
                    $persons = is_string($res['contact_persons']) ? array_map('trim', explode(',', $res['contact_persons'])) : (array)$res['contact_persons'];
                    $numbers = is_string($res['contact_numbers']) ? array_map('trim', explode(',', $res['contact_numbers'])) : (array)$res['contact_numbers'];
                    $res['contact_persons_raw'] = is_string($res['contact_persons']) ? $res['contact_persons'] : implode(', ', (array)$res['contact_persons']);
                    $res['contact_numbers_raw'] = is_string($res['contact_numbers']) ? $res['contact_numbers'] : implode(', ', (array)$res['contact_numbers']);
                    $res['contact_persons'] = $persons;
                    $res['contact_numbers'] = $numbers;
                    return $res;
                }
            } catch (Exception $e) {}
        }
        return [
            'id' => 1,
            'company_name' => 'Gilt Edge Architects',
            'tagline' => 'Architects, Interior Designers, Landscape Designers, Turn key Vendor',
            'website' => 'www.giltedgearchitects.com',
            'contact_persons_raw' => 'Ar. Abhishek Malhotra, Ar. Sunil Sharma',
            'contact_numbers_raw' => '9001991271, 9001991272, 91-141-2378558',
            'contact_persons' => [
                'Ar. Abhishek Malhotra',
                'Ar. Sunil Sharma'
            ],
            'contact_numbers' => [
                '9001991271',
                '9001991272',
                '91-141-2378558'
            ],
            'email' => 'giltdesign@gmail.com',
            'corporate_address' => 'D-8 Kalwar Scheme, Gopal Bari, Near Railway Station, Jaipur Rajasthan-302001',
            'company_status' => 'Partnership',
            'pan' => 'AAGFG0767Q',
            'gst_number' => '08AAGFG0767Q1ZT',
            'financial_with' => 'Punjab National Bank',
            'whatsapp_number' => '+919001991271',
            'working_hours' => 'Mon - Sat: 10:00 AM - 7:00 PM',
            'map_embed_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3557.7346124443916!2d75.790938!3d26.920257!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396db3e4776e0bc1%3A0x6b4ef84c7a6bca2b!2sGilt%20Edge%20Architects!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin'
        ];
    }


    public function getFaqs($onlyActive = true) {
        $condition = $onlyActive ? "is_active = 1 ORDER BY display_order ASC, id ASC" : "1=1 ORDER BY display_order ASC, id ASC";
        return $this->fetchListFromDb('tbl_faqs', $condition, [], [
            [
                'id' => 1,
                'question' => 'How do I initiate a new architectural or interior project?',
                'answer' => 'You can initiate a project by filling out our online Inquiry Form on this page, sending an email with your CAD plans to giltdesign@gmail.com, or calling our principal architects directly at +91 9001991271 / 9001991272. We will review your site details and schedule an initial briefing meeting.',
                'category' => 'Consultation',
                'display_order' => 1,
                'is_active' => 1
            ],
            [
                'id' => 2,
                'question' => 'Do you undertake turnkey projects outside Jaipur?',
                'answer' => 'Yes! While our main consultancy studio is located in Jaipur, Gilt Edge Architects provides complete architectural design, interior consultancy, and turnkey vendor services across Rajasthan, Delhi NCR, Gujarat, and major PAN-India locations.',
                'category' => 'Execution',
                'display_order' => 2,
                'is_active' => 1
            ],
            [
                'id' => 3,
                'question' => 'What services are included in Turnkey Execution?',
                'answer' => 'Our turnkey vendor service offers single-point accountability. It covers structural execution, MEP engineering, custom joinery, bespoke furniture fabrication, material procurement (stone, timber, glass), site supervision, and white-glove final handover.',
                'category' => 'Turnkey',
                'display_order' => 3,
                'is_active' => 1
            ],
            [
                'id' => 4,
                'question' => 'Can we request exterior remodelling or facelift for existing buildings?',
                'answer' => 'Absolutely. Exterior remodelling and architectural facelifts are a core specialty at Gilt Edge Architects. We transform existing elevation designs, upgrade structural facades, and modernize older properties into contemporary luxury architectural statements.',
                'category' => 'Architecture',
                'display_order' => 4,
                'is_active' => 1
            ],
            [
                'id' => 5,
                'question' => 'Who are the principal contacts at Gilt Edge Architects?',
                'answer' => 'The practice is co-founded and led by principal architects Ar. Abhishek Malhotra and Ar. Sunil Sharma (both B.Arch graduates from MNIT Jaipur with over 20 years of individual consulting experience). You will interact directly with our founding principals throughout your project lifecycle.',
                'category' => 'General',
                'display_order' => 5,
                'is_active' => 1
            ]
        ]);
    }

    public function getPrivacyPageHero() {
        return $this->fetchHeroDataFromDb('privacy', [
            'eyebrow' => 'LEGAL & GOVERNANCE • DATA PRIVACY & CONFIDENTIALITY',
            'headline_line1' => 'PRIVACY POLICY &',
            'headline_line2' => 'DATA GOVERNANCE',
            'headline_accent' => 'STANDARDS.',
            'description' => 'Our commitment to protecting your personal information, architectural project privacy, digital safety, and client confidentiality across all engagements.',
            'cta_text' => 'VIEW PRIVACY CLAUSES',
            'cta_link' => '#privacy-overview',
            'image_path' => 'assets/images/hero/hero_banner.jpg',
            'last_updated' => 'August 2026',
            'stats' => [
                ['value' => '100%', 'label' => 'Client Privacy'],
                ['value' => 'NDAs', 'label' => 'Project Protection'],
                ['value' => 'GDPR/IT Act', 'label' => 'Compliance Ready'],
                ['value' => 'Zero', 'label' => 'Data Monetization']
            ]
        ]);
    }




    public function getTermsPageHero() {
        return $this->fetchHeroDataFromDb('terms', [
            'eyebrow' => 'LEGAL & CONSULTANCY AGREEMENT • TERMS OF SERVICE',
            'headline_line1' => 'TERMS & CONDITIONS OF',
            'headline_line2' => 'ARCHITECTURAL & INTERIOR',
            'headline_accent' => 'ENGAGEMENT.',
            'description' => 'These Terms of Service govern all professional consulting, master planning, interior design, custom joinery, site supervision, and turnkey services provided by Gilt Edge Architects.',
            'cta_text' => 'VIEW TERMS CLAUSES',
            'cta_link' => '#terms-overview',
            'image_path' => 'assets/images/hero/hero_banner.jpg',
            'last_updated' => 'August 2026',
            'stats' => [
                ['value' => '10 Clauses', 'label' => 'Comprehensive Coverage'],
                ['value' => '36 Years', 'label' => 'Combined Practice Integrity'],
                ['value' => 'Jaipur, RJ', 'label' => 'Legal Jurisdiction'],
                ['value' => '100%', 'label' => 'Transparent Agreements']
            ]
        ]);
    }

    public function getTermsSections() {
        if ($this->db) {
            try {
                $stmt = $this->db->prepare("SELECT * FROM tbl_terms_sections WHERE is_active = 1 ORDER BY display_order ASC");
                $stmt->execute();
                $items = $stmt->fetchAll();
                if (!empty($items)) {
                    foreach ($items as &$item) {
                        if (!empty($item['key_points_json'])) {
                            $item['key_points'] = json_decode($item['key_points_json'], true);
                        }
                    }
                    return $items;
                }
            } catch (Exception $e) {}
        }
        return [
            [
                'id' => 'section-acceptance',
                'number' => '01',
                'title' => 'Acceptance of Terms & Scope',
                'summary' => 'Binding agreement for architectural consulting, spatial planning, and interior art direction.',
                'content' => 'By accessing our website (www.giltedgearchitects.com), retaining our services, signing an architectural consultancy proposal, or executing a turnkey design contract with Gilt Edge Architects ("Firm", "We", "Us"), you ("Client", "User") explicitly accept and agree to be bound by these Terms of Service. Gilt Edge Architects provides comprehensive professional consulting across Architecture, Residential Developments, Commercial Landmarks, Interior Design, Custom Furniture & Joinery, Urban Planning, and Turnkey Project Execution.',
                'key_points' => [
                    'These terms apply to all digital inquiries, preliminary design consultations, site visits, structural engineering contracts, and turnkey executions.',
                    'Specific project agreements, scope proposals, and fee schedules shall supplement these Terms of Service.',
                    'Any modification or waiver of these terms must be in writing and signed by principal architects Ar. Abhishek Malhotra or Ar. Sunil Sharma.'
                ]
            ],
            [
                'id' => 'section-ip',
                'number' => '02',
                'title' => 'Intellectual Property & Drawings',
                'summary' => 'Ownership of blueprints, CAD drawings, 3D renderings, BIM models, and custom joinery designs.',
                'content' => 'All architectural concepts, floor plans, structural calculations, 3D computer visualizations, physical scale models, interior mood boards, custom joinery details, and specifications created by Gilt Edge Architects remain the exclusive intellectual property of Gilt Edge Architects under Indian Copyright Act, 1957 and international copyright conventions.',
                'key_points' => [
                    'License to Build: Upon full payment of agreed professional fees, the Client receives a non-exclusive, non-transferable license to use the drawings solely for the specific site location identified in the contract.',
                    'Prohibition of Reuse: Drawings and design assets cannot be reused for additional construction sites, resold, republished, or transferred to third parties without prior written authorization.',
                    'Digital Rendering & Trademarks: All website content, photography, firm logos, and brand assets are protected trademarks of Gilt Edge Architects.'
                ]
            ],
            [
                'id' => 'section-client-obligations',
                'number' => '03',
                'title' => 'Client Obligations & Site Access',
                'summary' => 'Prerequisites for accurate site survey, municipal permissions, and inspection access.',
                'content' => 'To enable smooth execution and architectural integrity, the Client agrees to fulfill all operational and statutory prerequisites required for project completion.',
                'key_points' => [
                    'Site Data Accuracy: Client must provide accurate plot dimensions, land title deeds, soil test reports, boundary markings, and utility mapping.',
                    'Statutory Approvals: Unless explicitly contracted as part of turnkey clearance, obtaining municipal building permits, environmental clearances, and zoning approvals remains the Client’s statutory responsibility with firm documentation assistance.',
                    'Site Access: Client shall guarantee unrestricted, safe site access to Gilt Edge Architects’ consultants, structural engineers, and authorized vendors for inspections and quality supervision.'
                ]
            ],
            [
                'id' => 'section-fees-payment',
                'number' => '04',
                'title' => 'Professional Fees & Payments',
                'summary' => 'Structure of stage payments, retainers, turnkey vendor disbursements, and late interest.',
                'content' => 'Professional fees for architectural and interior consultancy are structured into milestone stages (e.g., Concept Design, Schematic Development, Municipal Approval Set, Working Drawings, Site Execution, and Handover). All fee quotes exclude statutory taxes (such as GST at 18%), municipal sanction fees, and third-party specialist consultant fees (e.g., MEP, Geotechnical, HVAC, Acoustic).',
                'key_points' => [
                    'Advance Retainer: An initial non-refundable consultancy retainer is payable upon signing to initiate project feasibility and spatial studies.',
                    'Stage Invoicing: Invoices are issued upon completion of each stage deliverable and are payable within 14 calendar days of issuance.',
                    'Turnkey Vendor Payments: Payments for raw materials, custom millwork, natural stone, and vendor procurement must be cleared as per the agreed turnkey schedule before factory dispatch.',
                    'Late Payment Charge: Invoices unpaid beyond 30 days shall attract an interest charge of 1.5% per month until settled.'
                ]
            ],
            [
                'id' => 'section-execution-revisions',
                'number' => '05',
                'title' => 'Project Execution & Variations',
                'summary' => 'Design iteration cycles, change orders, construction tolerance, and material variations.',
                'content' => 'Architecture and interior design are iterative processes. Gilt Edge Architects includes up to two (2) major design revisions during the Concept and Schematic design stages.',
                'key_points' => [
                    'Scope Variations: Any structural alterations, area expansions, or major floor plan redesigns requested after schematic approval will be treated as extra work and billed as per standard hourly/percentage rates.',
                    'Material Variations: Natural materials including natural marble, granite, timber veneer, brass, and terracotta inherently contain tone, grain, and vein variations. Sample approvals represent general aesthetic character.',
                    'Construction Tolerances: Architectural drawings specify high-precision standards; minor field adjustments required due to civil site conditions are managed during supervision.'
                ]
            ],
            [
                'id' => 'section-liability-indemnity',
                'number' => '06',
                'title' => 'Limitation of Liability',
                'summary' => 'Firm liability boundaries, contractor performance, and force majeure exclusions.',
                'content' => 'Gilt Edge Architects performs all consulting services with reasonable professional skill, diligence, and adherence to Council of Architecture standards. However, the Firm shall not be held liable for civil construction delays, contractor negligence, defective workmanship by unapproved third-party laborers, or force majeure events.',
                'key_points' => [
                    'Contractor Execution: The Firm acts as design consultant and supervisor. Independent civil contractors remain directly responsible for structural execution, worker safety, and site material standards.',
                    'Financial Cap: In no event shall Gilt Edge Architects’ aggregate financial liability for any claims exceed the total professional fee actually received by the Firm for that specific project.',
                    'Force Majeure: Neither party shall be liable for delays or non-performance caused by acts of God, natural disasters, municipal strikes, government lockdowns, or supply chain blockades.'
                ]
            ],
            [
                'id' => 'section-confidentiality-media',
                'number' => '07',
                'title' => 'Confidentiality & Media Rights',
                'summary' => 'Protection of non-public project data and rights for portfolio publication.',
                'content' => 'We respect client privacy and confidentiality. Proprietary financial data, private residential layouts, and security schematics disclosed during engagement shall remain strictly confidential.',
                'key_points' => [
                    'Portfolio & Publication Rights: Gilt Edge Architects reserves the right to photograph, film, and publish completed architectural facades, interiors, and spatial designs in architectural journals, books, digital media, and firm awards entries.',
                    'Client Anonymity: Client identities, exact plot street numbers, and sensitive personal details shall be anonymized upon request.'
                ]
            ],
            [
                'id' => 'section-termination',
                'number' => '08',
                'title' => 'Termination & Suspension',
                'summary' => 'Procedures for contract termination, notice periods, and stage deliverable handovers.',
                'content' => 'Either party may terminate a consultancy engagement by providing fifteen (15) days written notice to the other party.',
                'key_points' => [
                    'Payment for Work Done: Upon termination, the Client shall pay for all professional services rendered and reimbursable expenses incurred up to the effective termination date.',
                    'Deliverables Handover: Completed stage drawings and documentation will be handed over to the Client only after all outstanding balances are fully cleared.',
                    'Firm Suspension Right: Gilt Edge Architects reserves the right to suspend site visits and drawing releases if invoice payments are delayed beyond 30 days.'
                ]
            ],
            [
                'id' => 'section-jurisdiction',
                'number' => '09',
                'title' => 'Governing Law & Disputes',
                'summary' => 'Jurisdiction of Jaipur courts and arbitration mechanisms under Indian Law.',
                'content' => 'These Terms of Service, project agreements, and any disputes arising out of or related to our professional engagements shall be governed by and construed in accordance with the laws of India.',
                'key_points' => [
                    'Amicable Settlement: In the event of a dispute, parties shall first attempt in good faith to resolve the issue through direct negotiation between principal architects and client representatives.',
                    'Arbitration: If unresolved within 30 days, disputes shall be referred to a sole arbitrator appointed mutually under the Arbitration and Conciliation Act, 1996. Venue shall be Jaipur, Rajasthan.',
                    'Exclusive Jurisdiction: The courts of Jaipur, Rajasthan, India shall have exclusive jurisdiction over any legal proceedings.'
                ]
            ],
            [
                'id' => 'section-contact',
                'number' => '10',
                'title' => 'Contact & Legal Inquiries',
                'summary' => 'Official channels for legal notices, contract inquiries, and terms clarification.',
                'content' => 'If you have any questions regarding these Terms of Service, wish to request project-specific terms modification, or need legal clarification, please contact our legal and administrative office:',
                'key_points' => [
                    'Firm Name: Gilt Edge Architects (Partnership Firm)',
                    'Principal Architects: Ar. Abhishek Malhotra & Ar. Sunil Sharma',
                    'Corporate Office: D-8 Kalwar Scheme, Gopal Bari, Near Railway Station, Jaipur Rajasthan-302001',
                    'Email: giltdesign@gmail.com',
                    'Phone: +91 9001991271 / +91 9001991272 / 0141-2378558',
                    'PAN / GSTIN: PAN AAGFG0767Q | GST 08AAGFG0767Q1ZT'
                ]
            ]
        ];
    }

    public function getCareersHeroData() {
        return $this->fetchHeroDataFromDb('careers', [
            'eyebrow' => 'CAREERS • JOIN OUR ARCHITECTURAL PRACTICE',
            'headline_line1' => 'SHAPE THE FUTURE',
            'headline_line2' => 'OF BESPOKE',
            'headline_accent' => 'ARCHITECTURE.',
            'description' => 'We are continually seeking exceptional architects, interior designers, CGI visualization artists, and site managers passionate about structural innovation and timeless design.',
            'cta_text' => 'EXPLORE OPENINGS',
            'cta_link' => '#openings',
            'image_path' => 'assets/images/architecture/architecture_service.jpg'
        ]);
    }

    public function getJobEnquiryHeroData() {
        return $this->fetchHeroDataFromDb('job-enquiry', [
            'eyebrow' => 'JOB ENQUIRY • CANDIDATE APPLICATION',
            'headline_line1' => 'SUBMIT YOUR',
            'headline_line2' => 'CAREER',
            'headline_accent' => 'ENQUIRY.',
            'description' => 'Share your design portfolio, structural achievements, and professional background with our practice leadership team for immediate evaluation.',
            'cta_text' => 'APPLICATION FORM',
            'cta_link' => '#enquiry-form',
            'image_path' => 'assets/images/hero/hero_banner.jpg'
        ]);
    }

    public function ensureJobTablesSchema() {
        if (!$this->db) return false;
        try {
            $this->db->exec("CREATE TABLE IF NOT EXISTS `tbl_job_postings` (
              `id` INT AUTO_INCREMENT PRIMARY KEY,
              `job_code` VARCHAR(50) NOT NULL UNIQUE,
              `title` VARCHAR(255) NOT NULL,
              `department` VARCHAR(100) NOT NULL,
              `location` VARCHAR(150) NOT NULL,
              `job_type` VARCHAR(50) DEFAULT 'Full-time',
              `experience` VARCHAR(50) NOT NULL,
              `overview` TEXT NOT NULL,
              `responsibilities` TEXT NOT NULL,
              `requirements` TEXT NOT NULL,
              `display_order` INT DEFAULT 0,
              `is_active` TINYINT(1) DEFAULT 1,
              `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

            $this->db->exec("CREATE TABLE IF NOT EXISTS `tbl_job_enquiries` (
              `id` INT AUTO_INCREMENT PRIMARY KEY,
              `job_posting_id` INT DEFAULT NULL,
              `applicant_name` VARCHAR(150) NOT NULL,
              `email` VARCHAR(150) NOT NULL,
              `phone` VARCHAR(50) NOT NULL,
              `position_applied` VARCHAR(255) NOT NULL,
              `experience_years` VARCHAR(50) NOT NULL,
              `portfolio_url` VARCHAR(255) DEFAULT NULL,
              `message` TEXT NOT NULL,
              `status` VARCHAR(50) DEFAULT 'New',
              `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

            $count = $this->db->query("SELECT COUNT(*) FROM `tbl_job_postings`")->fetchColumn();
            if ($count == 0) {
                $this->db->exec("INSERT IGNORE INTO `tbl_job_postings` (`job_code`, `title`, `department`, `location`, `job_type`, `experience`, `overview`, `responsibilities`, `requirements`, `display_order`, `is_active`) VALUES
                ('GEA-ARCH-01', 'Senior Architectural Designer', 'Architecture', 'Jaipur Studio / Hybrid', 'Full-time', '6 - 10 Years', 'We are seeking a visionary Senior Architectural Designer to lead high-end residential estates, luxury hospitality developments, and institutional landmarks.', 'Lead conceptual design and master planning phases for luxury private residences.\nManage structural coordination and BIM model development with engineering teams.\nOversee client presentations and material specification approvals.\nDirect junior architectural designers and draftspersons.', 'Master’s or Bachelor’s degree in Architecture (B.Arch / M.Arch).\nProficiency in Revit, AutoCAD, Rhino 3D, SketchUp, and Lumion/V-Ray.\nProven track record of delivering high-end residential and commercial projects.\nStrong client leadership and project management capabilities.', 1, 1),
                ('GEA-INT-02', 'Luxury Interior Architect', 'Interior Design', 'Jaipur Studio', 'Full-time', '4 - 8 Years', 'Join our interior art direction team conceiving bespoke living environments, custom joinery systems, and curated furniture compositions.', 'Curate interior space plans, elevation drawings, and millwork detail packages.\nSelect luxury finishes, natural marbles, rare woods, and bespoke textiles.\nCoordinate with master carpenters, stone artisans, and international suppliers.\nConduct site inspections to ensure millwork execution matches design intent.', 'Degree in Interior Architecture or Interior Design.\nExpertise in AutoCAD, 3D Rendering (V-Ray/Corona), and Material Board Curation.\nDeep knowledge of joinery details, lighting design, and FF&E specification.\nExtensive supplier network for luxury stone, fabrics, and artisanal fixtures.', 2, 1),
                ('GEA-VIS-03', '3D Visualizer & Architectural CGI Artist', 'Design & Visualization', 'Jaipur Studio', 'Full-time', '3 - 6 Years', 'Translate complex architectural drafts into emotive, photorealistic visual atmospheres and cinematic spatial sequences.', 'Create photorealistic exterior and interior renderings from Revit/AutoCAD drafts.\nSculpt digital lighting atmospheres representing morning daylight, golden hour, and twilight.\nCurate bespoke 3D asset libraries, procedural materials, and natural foliage scatter.\nProduce high-resolution presentation stills and architectural flythrough animations.', 'Expertise in 3ds Max, Corona Renderer / V-Ray, Unreal Engine 5, and Photoshop.\nDeep understanding of architectural camera focal lengths, photographic composition, and exposure.\nPortfolio demonstrating photorealistic luxury residential and hospitality projects.\nStrong eye for materiality, cloth simulation, and photorealistic lighting balance.', 3, 1),
                ('GEA-PM-04', 'Project Architect & Site Execution Lead', 'Project Delivery & Construction', 'Jaipur / On-Site', 'Full-time', '5 - 9 Years', 'Bridge the boundary between studio vision and reality, orchestrating site quality, engineering tolerances, and artisanal craftsmanship.', 'Oversee on-site construction execution and architectural drawing compliance.\nCoordinate weekly site reviews with MEP engineers, structural consultants, and landscape teams.\nManage material procurement timelines, mock-up approvals, and finishes verification.\nResolve real-time site clashes and maintain quality audit documentation.', 'Degree in Architecture or Civil Engineering with architectural focus.\nExtensive field experience delivering high-end residential or boutique commercial projects.\nAuthoritative understanding of IS codes, structural coordination, and finishing quality.\nExcellent communication skills across contractor crews, master artisans, and studio leadership.', 4, 1)");
            }
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public function getJobPostings($onlyActive = true) {
        $this->ensureJobTablesSchema();
        if ($this->db) {
            try {
                $sql = "SELECT * FROM tbl_job_postings";
                if ($onlyActive) {
                    $sql .= " WHERE is_active = 1";
                }
                $sql .= " ORDER BY display_order ASC, id DESC";
                $stmt = $this->db->prepare($sql);
                $stmt->execute();
                $result = $stmt->fetchAll();
                if (!empty($result)) return $result;
            } catch (Exception $e) {}
        }
        
        $defaultOpenings = [
            [
                'id' => 1,
                'job_code' => 'GEA-ARCH-01',
                'title' => 'Senior Architectural Designer',
                'department' => 'Architecture',
                'location' => 'Jaipur Studio / Hybrid',
                'job_type' => 'Full-time',
                'experience' => '6 - 10 Years',
                'overview' => 'We are seeking a visionary Senior Architectural Designer to lead high-end residential estates, luxury hospitality developments, and institutional landmarks.',
                'responsibilities' => "Lead conceptual design and master planning phases for luxury private residences.\nManage structural coordination and BIM model development with engineering teams.\nOversee client presentations and material specification approvals.\nDirect junior architectural designers and draftspersons.",
                'requirements' => "Master’s or Bachelor’s degree in Architecture (B.Arch / M.Arch).\nProficiency in Revit, AutoCAD, Rhino 3D, SketchUp, and Lumion/V-Ray.\nProven track record of delivering high-end residential and commercial projects.\nStrong client leadership and project management capabilities.",
                'display_order' => 1,
                'is_active' => 1
            ],
            [
                'id' => 2,
                'job_code' => 'GEA-INT-02',
                'title' => 'Luxury Interior Architect',
                'department' => 'Interior Design',
                'location' => 'Jaipur Studio',
                'job_type' => 'Full-time',
                'experience' => '4 - 8 Years',
                'overview' => 'Join our interior art direction team conceiving bespoke living environments, custom joinery systems, and curated furniture compositions.',
                'responsibilities' => "Curate interior space plans, elevation drawings, and millwork detail packages.\nSelect luxury finishes, natural marbles, rare woods, and bespoke textiles.\nCoordinate with master carpenters, stone artisans, and international suppliers.\nConduct site inspections to ensure millwork execution matches design intent.",
                'requirements' => "Degree in Interior Architecture or Interior Design.\nExpertise in AutoCAD, 3D Rendering (V-Ray/Corona), and Material Board Curation.\nDeep knowledge of joinery details, lighting design, and FF&E specification.\nExtensive supplier network for luxury stone, fabrics, and artisanal fixtures.",
                'display_order' => 2,
                'is_active' => 1
            ],
            [
                'id' => 3,
                'job_code' => 'GEA-VIS-03',
                'title' => '3D Visualizer & Architectural CGI Artist',
                'department' => 'Design & Visualization',
                'location' => 'Jaipur Studio / Remote',
                'job_type' => 'Full-time',
                'experience' => '3 - 6 Years',
                'overview' => 'We are hiring an exceptional 3D Visualizer capable of creating photorealistic CGI renderings, immersive walk-throughs, and atmospheric mood visuals.',
                'responsibilities' => "Translate architectural blueprints into ultra-photorealistic 3D interior & exterior renders.\nSet up complex lighting environments, PBR materials, and camera compositions.\nPost-process renders in Adobe Photoshop & After Effects for studio portfolios.\nCollaborate closely with design directors on aesthetic lighting and texturing.",
                'requirements' => "Portfolio demonstrating high-end photorealistic architectural visualizations.\nExpertise in 3ds Max, V-Ray, Corona Renderer, Photoshop, and Unreal Engine / Lumion.\nKeen eye for lighting composition, texturing, atmospheric depth, and spatial realism.",
                'display_order' => 3,
                'is_active' => 1
            ],
            [
                'id' => 4,
                'job_code' => 'GEA-PM-04',
                'title' => 'Site Construction & Project Manager',
                'department' => 'Project Execution',
                'location' => 'Jaipur Studio / On-site',
                'job_type' => 'Full-time',
                'experience' => '5 - 9 Years',
                'overview' => 'Looking for a disciplined Project Manager to oversee luxury site execution, quality assurance, vendor scheduling, and budget compliance.',
                'responsibilities' => "Manage daily construction progress across luxury residential and commercial sites.\nEnforce rigorous craftsmanship standards and architectural tolerances.\nCoordinate site contractors, MEP engineers, and client representatives.\nPrepare progress reports, quality audits, and site safety schedules.",
                'requirements' => "Degree in Civil Engineering or Construction Management.\nMinimum 5 years managing high-end residential or hospitality construction.\nStrong negotiation, contractor supervision, and safety management skills.\nAbility to interpret complex architectural drawings and structural details.",
                'display_order' => 4,
                'is_active' => 1
            ]
        ];

        return $onlyActive ? array_filter($defaultOpenings, fn($item) => $item['is_active'] == 1) : $defaultOpenings;
    }

    public function getJobPostingById($id) {
        $postings = $this->getJobPostings(false);
        foreach ($postings as $posting) {
            if ($posting['id'] == $id) {
                return $posting;
            }
        }
        return null;
    }

    public function saveJobEnquiry($data) {
        $name            = trim($data['applicant_name'] ?? '');
        $email           = trim($data['email'] ?? '');
        $phone           = trim($data['phone'] ?? '');
        $positionApplied = trim($data['position_applied'] ?? 'General Application');
        $jobPostingId    = !empty($data['job_posting_id']) ? intval($data['job_posting_id']) : null;
        $experience      = trim($data['experience_years'] ?? '');
        $portfolioUrl    = trim($data['portfolio_url'] ?? '');
        $message         = trim($data['message'] ?? '');

        if (empty($name) || empty($email) || empty($phone) || empty($experience) || empty($message)) {
            return ['success' => false, 'message' => 'Please complete all required fields.'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Please provide a valid email address.'];
        }

        $this->ensureJobTablesSchema();
        if ($this->db) {
            try {
                $stmt = $this->db->prepare("INSERT INTO tbl_job_enquiries (job_posting_id, applicant_name, email, phone, position_applied, experience_years, portfolio_url, message, status) VALUES (:posting_id, :name, :email, :phone, :position, :exp, :portfolio, :message, 'New')");
                $stmt->execute([
                    ':posting_id' => $jobPostingId,
                    ':name'       => $name,
                    ':email'      => $email,
                    ':phone'      => $phone,
                    ':position'   => $positionApplied,
                    ':exp'        => $experience,
                    ':portfolio'  => $portfolioUrl,
                    ':message'    => $message
                ]);
                return ['success' => true, 'message' => 'Thank you! Your job enquiry and portfolio details have been successfully submitted to Gilt Edge Architects. Our talent team will review your application shortly.'];
            } catch (Exception $e) {
                error_log("Job enquiry DB error: " . $e->getMessage());
                return ['success' => false, 'message' => 'Unable to record your application at this time. Please email our studio directly or try again later.'];
            }
        }

        return ['success' => false, 'message' => 'Database connection unavailable to record application. Please contact our studio directly.'];
    }

    public function getJobEnquiries() {
        $this->ensureJobTablesSchema();
        if ($this->db) {
            try {
                $stmt = $this->db->prepare("SELECT * FROM tbl_job_enquiries ORDER BY id DESC");
                $stmt->execute();
                return $stmt->fetchAll();
            } catch (Exception $e) {}
        }
        return [];
    }

    public function ensureContactInquiriesSchema() {
        if (!$this->db) return false;
        try {
            $this->db->exec("CREATE TABLE IF NOT EXISTS `tbl_contact_inquiries` (
              `id` INT AUTO_INCREMENT PRIMARY KEY,
              `client_name` VARCHAR(150) NOT NULL,
              `email` VARCHAR(150) NOT NULL,
              `phone` VARCHAR(50) NOT NULL,
              `service_type` VARCHAR(150) NOT NULL,
              `budget_range` VARCHAR(100) DEFAULT NULL,
              `project_location` VARCHAR(150) DEFAULT NULL,
              `project_message` TEXT NOT NULL,
              `source_page` VARCHAR(50) DEFAULT 'Contact Page',
              `status` VARCHAR(50) DEFAULT 'New',
              `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
              `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public function saveContactInquiry($data) {
        $name     = trim($data['client_name'] ?? $data['name'] ?? '');
        $email    = trim($data['client_email'] ?? $data['email'] ?? '');
        $phone    = trim($data['client_phone'] ?? $data['phone'] ?? '');
        $service  = trim($data['service_type'] ?? $data['service'] ?? 'Architectural Consultation');
        $budget   = trim($data['budget_range'] ?? $data['budget'] ?? 'Unspecified');
        $location = trim($data['project_location'] ?? $data['location'] ?? 'Not Specified');
        $message  = trim($data['project_message'] ?? $data['message'] ?? '');
        $source   = trim($data['source_page'] ?? $data['form_type'] ?? 'Contact Page');

        if (empty($name) || empty($email) || empty($phone)) {
            return ['success' => false, 'message' => 'Please provide your name, email address, and contact number.'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Please provide a valid email address.'];
        }

        $this->ensureContactInquiriesSchema();
        if ($this->db) {
            try {
                $stmt = $this->db->prepare("INSERT INTO tbl_contact_inquiries 
                    (client_name, email, phone, service_type, budget_range, project_location, project_message, source_page, status) 
                    VALUES (:name, :email, :phone, :service, :budget, :location, :message, :source, 'New')");
                $stmt->execute([
                    ':name'     => $name,
                    ':email'    => $email,
                    ':phone'    => $phone,
                    ':service'  => $service,
                    ':budget'   => $budget,
                    ':location' => $location,
                    ':message'  => $message,
                    ':source'   => $source
                ]);
                return ['success' => true, 'message' => 'Thank you! Your architectural project inquiry has been received. Our directors will review your brief and contact you shortly.'];
            } catch (Exception $e) {
                error_log("Contact inquiry DB error: " . $e->getMessage());
                return ['success' => false, 'message' => 'Unable to record your consultation inquiry at this moment. Please call or WhatsApp our studio directly.'];
            }
        }
        return ['success' => false, 'message' => 'Database connection unavailable to record inquiry. Please call or WhatsApp our studio directly.'];
    }

    public function getContactInquiries($status = null) {
        $this->ensureContactInquiriesSchema();
        if ($this->db) {
            try {
                if ($status && $status !== 'all') {
                    $stmt = $this->db->prepare("SELECT * FROM tbl_contact_inquiries WHERE status = :status ORDER BY id DESC");
                    $stmt->execute([':status' => $status]);
                } else {
                    $stmt = $this->db->prepare("SELECT * FROM tbl_contact_inquiries ORDER BY id DESC");
                    $stmt->execute();
                }
                return $stmt->fetchAll();
            } catch (Exception $e) {}
        }
        return [];
    }

    public function updateContactInquiryStatus($id, $status) {
        $this->ensureContactInquiriesSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("UPDATE tbl_contact_inquiries SET status = :status WHERE id = :id");
            return $stmt->execute([
                ':status' => trim($status),
                ':id'     => intval($id)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function deleteContactInquiry($id) {
        $this->ensureContactInquiriesSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("DELETE FROM tbl_contact_inquiries WHERE id = :id");
            return $stmt->execute([':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function createJobPosting($data) {
        $this->ensureJobTablesSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("INSERT INTO tbl_job_postings (job_code, title, department, location, job_type, experience, overview, responsibilities, requirements, display_order, is_active) VALUES (:job_code, :title, :dept, :location, :type, :exp, :overview, :resp, :req, :order, 1)");
            return $stmt->execute([
                ':job_code'   => trim($data['job_code']),
                ':title'      => trim($data['title']),
                ':dept'       => trim($data['department']),
                ':location'   => trim($data['location']),
                ':type'       => trim($data['job_type'] ?? 'Full-time'),
                ':exp'        => trim($data['experience']),
                ':overview'   => trim($data['overview']),
                ':resp'       => trim($data['responsibilities']),
                ':req'        => trim($data['requirements']),
                ':order'      => intval($data['display_order'] ?? 0)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function updateJobPosting($id, $data) {
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("UPDATE tbl_job_postings SET job_code = :job_code, title = :title, department = :dept, location = :location, job_type = :type, experience = :exp, overview = :overview, responsibilities = :resp, requirements = :req, display_order = :order WHERE id = :id");
            return $stmt->execute([
                ':job_code'   => trim($data['job_code']),
                ':title'      => trim($data['title']),
                ':dept'       => trim($data['department']),
                ':location'   => trim($data['location']),
                ':type'       => trim($data['job_type'] ?? 'Full-time'),
                ':exp'        => trim($data['experience']),
                ':overview'   => trim($data['overview']),
                ':resp'       => trim($data['responsibilities']),
                ':req'        => trim($data['requirements']),
                ':order'      => intval($data['display_order'] ?? 0),
                ':id'         => intval($id)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function updateJobPostingStatus($id, $status) {
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("UPDATE tbl_job_postings SET is_active = :status WHERE id = :id");
            return $stmt->execute([':status' => intval($status), ':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function deleteJobPosting($id) {
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("DELETE FROM tbl_job_postings WHERE id = :id");
            return $stmt->execute([':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function getAllPageHeroes() {
        if ($this->db) {
            try {
                $stmt = $this->db->prepare("SELECT * FROM tbl_page_heroes ORDER BY id ASC");
                $stmt->execute();
                return $stmt->fetchAll();
            } catch (Exception $e) {}
        }
        return [];
    }

    public function updatePageHero($slug, $data) {
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("INSERT INTO tbl_page_heroes (page_slug, eyebrow, headline_line1, headline_line2, headline_accent, description, cta_text, cta_link, image_path, image_alt, stats_json, is_active) VALUES (:slug, :eyebrow, :h1, :h2, :accent, :desc, :cta_text, :cta_link, :image_path, :image_alt, :stats_json, 1) ON DUPLICATE KEY UPDATE eyebrow = VALUES(eyebrow), headline_line1 = VALUES(headline_line1), headline_line2 = VALUES(headline_line2), headline_accent = VALUES(headline_accent), description = VALUES(description), cta_text = VALUES(cta_text), cta_link = VALUES(cta_link), image_path = VALUES(image_path), image_alt = VALUES(image_alt), stats_json = VALUES(stats_json)");
            return $stmt->execute([
                ':slug'       => trim($slug),
                ':eyebrow'    => trim($data['eyebrow']),
                ':h1'         => trim($data['headline_line1']),
                ':h2'         => trim($data['headline_line2']),
                ':accent'     => trim($data['headline_accent']),
                ':desc'       => trim($data['description']),
                ':cta_text'   => trim($data['cta_text'] ?? ''),
                ':cta_link'   => trim($data['cta_link'] ?? ''),
                ':image_path' => trim($data['image_path'] ?? ''),
                ':image_alt'  => trim($data['image_alt'] ?? ''),
                ':stats_json' => !empty($data['stats_json']) ? trim($data['stats_json']) : null
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function updateJobEnquiryStatus($id, $status) {
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("UPDATE tbl_job_enquiries SET status = :status WHERE id = :id");
            return $stmt->execute([':status' => trim($status), ':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function deleteJobEnquiry($id) {
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("DELETE FROM tbl_job_enquiries WHERE id = :id");
            return $stmt->execute([':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function getHomeStats() {
        if ($this->db) {
            try {
                $stmt = $this->db->prepare("SELECT * FROM tbl_home_stats WHERE is_active = 1 ORDER BY display_order ASC");
                $stmt->execute();
                $items = $stmt->fetchAll();
                if (!empty($items)) return $items;
            } catch (Exception $e) {}
        }
        return [
            [
                'number' => '36+',
                'unit' => 'YEARS',
                'label' => 'Combined Practice',
                'subtext' => 'Decades of multi-vertical consulting excellence',
                'icon' => 'fa-award'
            ],
            [
                'number' => '250+',
                'unit' => 'PROJECTS',
                'label' => 'Bespoke Estates & Landmarks',
                'subtext' => 'High-end residential villas & commercial hubs',
                'icon' => 'fa-building'
            ],
            [
                'number' => '28',
                'unit' => 'HONORS',
                'label' => 'International Design Awards',
                'subtext' => 'Recognized globally for spatial innovation',
                'icon' => 'fa-trophy'
            ],
            [
                'number' => '16',
                'unit' => 'COUNTRIES',
                'label' => 'Global Footprint',
                'subtext' => 'Curated commissions delivered worldwide',
                'icon' => 'fa-earth-americas'
            ]
        ];
    }

    public function getHomeProcessSteps() {
        if ($this->db) {
            try {
                $stmt = $this->db->prepare("SELECT * FROM tbl_home_process WHERE is_active = 1 ORDER BY display_order ASC");
                $stmt->execute();
                $items = $stmt->fetchAll();
                if (!empty($items)) return $items;
            } catch (Exception $e) {}
        }
        return [
            [
                'step' => '01',
                'tag' => 'FEASIBILITY & VISION',
                'title' => 'Site Briefing & Topographical Mapping',
                'description' => 'We perform exhaustive micro-climate analysis, solar trajectory modeling, and client lifestyle briefing to ground the design concept.',
                'icon' => 'fa-compass-drafting'
            ],
            [
                'step' => '02',
                'tag' => 'CONCEPT & BIM MODULARITY',
                'title' => 'Volumetric Massing & 3D Spatial Flow',
                'description' => 'Developing 3D physical and digital models, load-bearing glass structures, and structural proportions to maximize natural light.',
                'icon' => 'fa-cube'
            ],
            [
                'step' => '03',
                'tag' => 'CURATION & MILLWORK',
                'title' => 'Material Sourcing & Bespoke Joinery',
                'description' => 'Procuring rare bookmatched Italian travertine, patinated brass, and engineering custom millwork for sensory interior warmth.',
                'icon' => 'fa-gem'
            ],
            [
                'step' => '04',
                'tag' => 'EXECUTION & HANDOVER',
                'title' => 'Turnkey Site Supervision & Handover',
                'description' => 'White-glove site administration, daily architectural tolerance verification, and final lighting calibration prior to handover.',
                'icon' => 'fa-key'
            ]
        ];
    }

    public function createFaq($data) {
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("INSERT INTO tbl_faqs (question, answer, category, display_order, is_active) VALUES (:question, :answer, :category, :order, 1)");
            return $stmt->execute([
                ':question' => trim($data['question']),
                ':answer'   => trim($data['answer']),
                ':category' => trim($data['category'] ?? 'General'),
                ':order'    => intval($data['display_order'] ?? 0)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function updateFaqStatus($id, $status) {
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("UPDATE tbl_faqs SET is_active = :status WHERE id = :id");
            return $stmt->execute([':status' => intval($status), ':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function deleteFaq($id) {
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("DELETE FROM tbl_faqs WHERE id = :id");
            return $stmt->execute([':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function updateFaq($id, $data) {
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("UPDATE tbl_faqs SET question = :question, answer = :answer, category = :category, display_order = :order WHERE id = :id");
            return $stmt->execute([
                ':question' => trim($data['question']),
                ':answer'   => trim($data['answer']),
                ':category' => trim($data['category'] ?? 'General'),
                ':order'    => intval($data['display_order'] ?? 0),
                ':id'       => intval($id)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    /* =========================================================================
       ABOUT & CONTACT DYNAMIC CRUD & SCHEMA METHODS
       ========================================================================= */

    public function ensureAboutContactSchema() {
        if (!$this->db) return false;
        try {
            // 1. tbl_founders
            $this->db->exec("CREATE TABLE IF NOT EXISTS tbl_founders (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(150) NOT NULL,
                designation VARCHAR(150) NOT NULL,
                education VARCHAR(150) NOT NULL,
                experience VARCHAR(100) NOT NULL,
                image_path VARCHAR(255) NOT NULL,
                image_alt VARCHAR(255) DEFAULT '',
                bio TEXT NOT NULL,
                display_order INT DEFAULT 0,
                is_active TINYINT(1) DEFAULT 1
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            try {
                $this->db->exec("ALTER TABLE tbl_founders ADD COLUMN image_alt VARCHAR(255) DEFAULT ''");
            } catch (Exception $ex) {}

            $chkFounders = $this->db->query("SELECT COUNT(*) FROM tbl_founders")->fetchColumn();
            if ($chkFounders == 0) {
                $this->db->exec("INSERT INTO tbl_founders (name, designation, education, experience, image_path, image_alt, bio, display_order, is_active) VALUES
                ('Ar. Sunil Sharma', 'Co-Founder & Principal Architect', 'B.Arch — MNIT, Jaipur', '20+ Years Experience', 'assets/images/team/sunil_sharma.jpg', 'Ar. Sunil Sharma — Co-Founder & Principal Architect | Gilt Edge Architects', 'Co-founder of Gilt-Edge Architects with ~20 years of consulting experience. Graduated in Bachelor of Arch. from MNIT Jaipur, initiating the firm in 2003 with a focus on spatial innovation and technical integrity.', 1, 1),
                ('Ar. Abhishek Malhotra', 'Co-Founder & Principal Architect', 'B.Arch — MNIT, Jaipur', '20+ Years Experience', 'assets/images/team/abhishek_malhotra.jpg', 'Ar. Abhishek Malhotra — Co-Founder & Principal Architect | Gilt Edge Architects', 'Co-founder of Gilt-Edge Architects with ~20 years of consulting experience. Completed B.Arch from MNIT Jaipur, co-founding the practice in 2003 to build an industry-defining consultancy brand.', 2, 1)");
            }

            // 2. tbl_verticals
            $this->db->exec("CREATE TABLE IF NOT EXISTS tbl_verticals (
                id INT AUTO_INCREMENT PRIMARY KEY,
                icon VARCHAR(100) NOT NULL,
                title VARCHAR(150) NOT NULL,
                description TEXT NOT NULL,
                display_order INT DEFAULT 0,
                is_active TINYINT(1) DEFAULT 1
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $chkVert = $this->db->query("SELECT COUNT(*) FROM tbl_verticals")->fetchColumn();
            if ($chkVert == 0) {
                $this->db->exec("INSERT INTO tbl_verticals (icon, title, description, display_order, is_active) VALUES
                ('fa-hotel', 'Hospitality', 'Luxury boutique hotels, fine dining destinations, and experiential resort environments.', 1, 1),
                ('fa-tower-cell', 'Telecom', 'High-performance tech centers, control infrastructure, and modern office hubs.', 2, 1),
                ('fa-graduation-cap', 'Education', 'Inspiring educational campuses, academic facilities, and progressive learning environments.', 3, 1),
                ('fa-industry', 'Manufacturing', 'State-of-the-art factory premises, industrial complexes, and administrative buildings.', 4, 1),
                ('fa-building', 'Real Estate', 'Bespoke residential developments, master planning, and landmark commercial complexes.', 5, 1),
                ('fa-coins', 'Finance', 'Prestigious banking halls, corporate finance headquarters, and private wealth centers.', 6, 1),
                ('fa-hand-holding-heart', 'Trusts & NGOs', 'Civic institutions, community centers, and non-profit development projects.', 7, 1),
                ('fa-crown', 'HNIs', 'Bespoke private luxury estates, high-end penthouses, and custom residences for HNIs.', 8, 1)");
            }

            // 3. tbl_expertise
            $this->db->exec("CREATE TABLE IF NOT EXISTS tbl_expertise (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(255) NOT NULL,
                tag VARCHAR(150) NOT NULL,
                description TEXT NOT NULL,
                display_order INT DEFAULT 0,
                is_active TINYINT(1) DEFAULT 1
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $chkExp = $this->db->query("SELECT COUNT(*) FROM tbl_expertise")->fetchColumn();
            if ($chkExp == 0) {
                $this->db->exec("INSERT INTO tbl_expertise (title, tag, description, display_order, is_active) VALUES
                ('Residential Developments', 'ARCHITECTURE & INTERIORS', 'Tailored luxury residences and private estates crafted around client lifestyle and context.', 1, 1),
                ('Corporate Offices & Workspaces', 'STRATEGIC SPACE PLANNING', 'Modern, productive work environments that reflect company culture and operational efficiency.', 2, 1),
                ('Factory Premises & Industrial', 'MASTER PLANNING', 'Functional, efficient, and robust manufacturing facilities built to high technical standards.', 3, 1),
                ('Hotels, Restaurants & Hospitality', 'EXPERIENTIAL DESIGN', 'Sensory dining, lodging, and leisure spaces engineered for memorable visitor experiences.', 4, 1),
                ('Hospitals & Healthcare Facilities', 'CIVIC & HEALTHCARE', 'Human-centered medical environments prioritizing wellness, patient flow, and sterile precision.', 5, 1),
                ('Educational Campuses', 'ACADEMIC ARCHITECTURE', 'Future-focused learning spaces designed for collaboration, innovation, and campus harmony.', 6, 1),
                ('Civic & Institutional Projects', 'COMMUNITY IMPACT', 'Public structures and community facilities built for timeless aesthetic and social value.', 7, 1)");
            }

            // 4. tbl_about_meta
            $this->db->exec("CREATE TABLE IF NOT EXISTS tbl_about_meta (
                id INT AUTO_INCREMENT PRIMARY KEY,
                meta_key VARCHAR(100) NOT NULL UNIQUE,
                meta_value TEXT NOT NULL,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $chkMeta = $this->db->query("SELECT COUNT(*) FROM tbl_about_meta")->fetchColumn();
            if ($chkMeta == 0) {
                $this->db->exec("INSERT INTO tbl_about_meta (meta_key, meta_value) VALUES
                ('intro_heading', 'INTRODUCTION.'),
                ('intro_badge', 'FOUNDING STORY • EST. 2003'),
                ('story_title', 'From Garage Vision to Industry Icon'),
                ('story_p1', 'With around 20 years of experience each in the field of Architecture Consulting – Ar. Sunil Sharma & Ar. Abhishek Malhotra are the founders of Gilt-Edge Architects. They completed Bachelor of Arch. from MNIT, Jaipur & with a passion and vision of making it big in the field of Architecture started the Consulting Business from the House Garage in 2003.'),
                ('story_p2', 'Now together with a team of 15+ highly qualified consultants and designers, they have built a well-known brand Gilt-Edge in the industry and earned a prominent name for themselves. Their clients vouch for the quality & credibility they bring to the table.'),
                ('team_count', '15+'),
                ('team_label', 'Consultants & Designers'),
                ('senior_name', 'Shyam'),
                ('senior_title', 'Senior Consultant'),
                ('senior_badge', 'ASSOCIATED SINCE INCEPTION (2003)'),
                ('senior_bio', 'Senior consultant – Shyam has been associated with Gilt Edge Architects since inception and played a key role in the success of the Organization. He is known among customers for his in-depth knowledge on designing & executing high quality Projects.'),
                ('philosophy_quote', 'At Gilt Edge Architects, we believe great design is created through the balance of vision, functionality, aesthetics, and thoughtful execution.'),
                ('objective_text', 'To understand your vision, add creative design thinking, and transform your dreams into meaningful spaces.'),
                ('consultancy_note', 'Consultancy has remained at the core of our practice since our inception. We believe that every successful project begins with a clear understanding of its purpose, context, people, and possibilities.'),
                ('transform_note', 'Exterior remodelling and architectural facelift form an integral part of our design expertise. Our architects, designers, and consultants bring together technical knowledge and creative vision to transform both new and existing spaces—enhancing their character, functionality, and visual identity.'),
                ('personal_note', 'We understand that design is deeply personal. Every client brings a unique perspective, aspiration, and way of experiencing a space. Our role is to understand that thought process and translate it into design solutions that are both distinctive and purposeful.')");
            }

            // 5. tbl_company_details
            $this->db->exec("CREATE TABLE IF NOT EXISTS tbl_company_details (
                id INT AUTO_INCREMENT PRIMARY KEY,
                company_name VARCHAR(255) NOT NULL,
                tagline VARCHAR(255) NOT NULL,
                website VARCHAR(150) NOT NULL,
                contact_persons VARCHAR(255) NOT NULL,
                contact_numbers VARCHAR(255) NOT NULL,
                email VARCHAR(150) NOT NULL,
                corporate_address TEXT NOT NULL,
                company_status VARCHAR(100) NOT NULL,
                pan VARCHAR(50) NOT NULL,
                gst_number VARCHAR(50) NOT NULL,
                financial_with VARCHAR(150) NOT NULL,
                whatsapp_number VARCHAR(50) DEFAULT '+919001991271',
                working_hours VARCHAR(150) DEFAULT 'Mon - Sat: 10:00 AM - 7:00 PM',
                map_embed_url TEXT DEFAULT NULL,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $chkComp = $this->db->query("SELECT COUNT(*) FROM tbl_company_details")->fetchColumn();
            if ($chkComp == 0) {
                $this->db->exec("INSERT INTO tbl_company_details (id, company_name, tagline, website, contact_persons, contact_numbers, email, corporate_address, company_status, pan, gst_number, financial_with, whatsapp_number, working_hours, map_embed_url) VALUES
                (1, 'Gilt Edge Architects', 'Architects, Interior Designers, Landscape Designers, Turn key Vendor', 'www.giltedgearchitects.com', 'Ar. Abhishek Malhotra, Ar. Sunil Sharma', '9001991271, 9001991272, 91-141-2378558', 'giltdesign@gmail.com', 'D-8 Kalwar Scheme, Gopal Bari, Near Railway Station, Jaipur Rajasthan-302001', 'Partnership', 'AAGFG0767Q', '08AAGFG0767Q1ZT', 'Punjab National Bank', '+919001991271', 'Mon - Sat: 10:00 AM - 7:00 PM', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3557.7346124443916!2d75.790938!3d26.920257!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396db3e4776e0bc1%3A0x6b4ef84c7a6bca2b!2sGilt%20Edge%20Architects!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin')");
            }

            // 6. Ensure tbl_page_heroes entries for about and contact
            $this->db->exec("CREATE TABLE IF NOT EXISTS tbl_page_heroes (
                id INT AUTO_INCREMENT PRIMARY KEY,
                page_slug VARCHAR(50) NOT NULL UNIQUE,
                eyebrow VARCHAR(255) NOT NULL,
                headline_line1 VARCHAR(255) NOT NULL,
                headline_line2 VARCHAR(255) NOT NULL,
                headline_accent VARCHAR(255) NOT NULL,
                description TEXT NOT NULL,
                cta_text VARCHAR(100) DEFAULT NULL,
                cta_link VARCHAR(255) DEFAULT NULL,
                image_path VARCHAR(255) NOT NULL,
                image_alt VARCHAR(255) DEFAULT '',
                stats_json TEXT DEFAULT NULL,
                is_active TINYINT(1) DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            try {
                $this->db->exec("ALTER TABLE tbl_page_heroes ADD COLUMN image_alt VARCHAR(255) DEFAULT ''");
            } catch (Exception $ex) {}

            $chkAboutHero = $this->db->query("SELECT COUNT(*) FROM tbl_page_heroes WHERE page_slug = 'about'")->fetchColumn();
            if ($chkAboutHero == 0) {
                $aboutStats = json_encode([
                    ['value' => '20+', 'label' => 'Years Combined Experience'],
                    ['value' => '8+', 'label' => 'Industry Verticals'],
                    ['value' => '100%', 'label' => 'Client-Centric Vision'],
                    ['value' => '360°', 'label' => 'Design & Consultancy']
                ]);
                $stmt = $this->db->prepare("INSERT INTO tbl_page_heroes (page_slug, eyebrow, headline_line1, headline_line2, headline_accent, description, cta_text, cta_link, image_path, stats_json, is_active) VALUES ('about', 'SERVICE-ORIENTED CONSULTING • 36 YEARS COMBINED EXPERIENCE', 'CRAFTING', 'THOUGHTFUL &', 'DISTINCTIVE SPACES.', 'Gilt Edge Architects is a service-oriented architectural consulting firm dedicated to creating thoughtful, functional, and distinctive spaces through architecture, interior design, landscape development, and strategic space planning.', 'OUR EXPERTISE', '#about-expertise', 'assets/images/hero/hero_banner.jpg', ?, 1)");
                $stmt->execute([$aboutStats]);
            }

            $chkContactHero = $this->db->query("SELECT COUNT(*) FROM tbl_page_heroes WHERE page_slug = 'contact'")->fetchColumn();
            if ($chkContactHero == 0) {
                $contactStats = json_encode([
                    ['value' => '24-48 Hours', 'label' => 'Response Time'],
                    ['value' => '20+', 'label' => 'Years Experience'],
                    ['value' => 'Jaipur, India', 'label' => 'Head Office Location'],
                    ['value' => '100%', 'label' => 'Bespoke Support']
                ]);
                $stmt = $this->db->prepare("INSERT INTO tbl_page_heroes (page_slug, eyebrow, headline_line1, headline_line2, headline_accent, description, cta_text, cta_link, image_path, stats_json, is_active) VALUES ('contact', 'GET IN TOUCH • CONSULTANCY & PROJECT INQUIRIES', 'CONNECT WITH OUR', 'ARCHITECTURAL', 'STUDIO.', 'Whether you are planning a bespoke residence, commercial landmark, luxury interior, or strategic master plan, our principal architects and consultants are here to discuss your vision.', 'INQUIRE PROJECT', '#contact-inquiry-form', 'assets/images/hero/hero_banner.jpg', ?, 1)");
                $stmt->execute([$contactStats]);
            }

            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public function updateAboutHero($data, $files = []) {
        $this->ensureAboutContactSchema();
        if (!$this->db) return false;
        try {
            $currentHero = $this->getAboutPageHero();
            $imagePath = $currentHero['image_path'] ?? 'assets/images/hero/hero_banner.jpg';

            if (isset($files['hero_image']) && validateUploadedMedia($files['hero_image'], ['jpg', 'jpeg', 'png', 'webp'], 15728640)) {
                $file = $files['hero_image'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $uploadDir = __DIR__ . '/../assets/images/hero/';
                if (!is_dir($uploadDir)) @mkdir($uploadDir, 0755, true);
                $filename = 'about_hero_' . time() . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
                    $imagePath = 'assets/images/hero/' . $filename;
                }
            } elseif (!empty($data['image_path'])) {
                $imagePath = trim($data['image_path']);
            }

            $stats = [];
            for ($i = 1; $i <= 4; $i++) {
                if (isset($data["stat_{$i}_value"]) || isset($data["stat_{$i}_label"])) {
                    $stats[] = [
                        'value' => trim($data["stat_{$i}_value"] ?? ''),
                        'label' => trim($data["stat_{$i}_label"] ?? '')
                    ];
                }
            }
            $statsJson = !empty($stats) ? json_encode($stats) : null;

            $stmt = $this->db->prepare("INSERT INTO tbl_page_heroes 
                (page_slug, eyebrow, headline_line1, headline_line2, headline_accent, description, cta_text, cta_link, image_path, image_alt, stats_json, is_active)
                VALUES ('about', :eyebrow, :line1, :line2, :accent, :desc, :cta_text, :cta_link, :img, :image_alt, :stats, 1)
                ON DUPLICATE KEY UPDATE
                    eyebrow = VALUES(eyebrow),
                    headline_line1 = VALUES(headline_line1),
                    headline_line2 = VALUES(headline_line2),
                    headline_accent = VALUES(headline_accent),
                    description = VALUES(description),
                    cta_text = VALUES(cta_text),
                    cta_link = VALUES(cta_link),
                    image_path = VALUES(image_path),
                    image_alt = VALUES(image_alt),
                    stats_json = VALUES(stats_json)");

            return $stmt->execute([
                ':eyebrow'   => trim($data['eyebrow'] ?? ''),
                ':line1'     => trim($data['headline_line1'] ?? ''),
                ':line2'     => trim($data['headline_line2'] ?? ''),
                ':accent'    => trim($data['headline_accent'] ?? ''),
                ':desc'      => trim($data['description'] ?? ''),
                ':cta_text'  => trim($data['cta_text'] ?? 'OUR EXPERTISE'),
                ':cta_link'  => trim($data['cta_link'] ?? '#about-expertise'),
                ':img'       => $imagePath,
                ':image_alt' => trim($data['image_alt'] ?? ($currentHero['image_alt'] ?? '')),
                ':stats'     => $statsJson
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function updateContactHero($data, $files = []) {
        $this->ensureAboutContactSchema();
        if (!$this->db) return false;
        try {
            $currentHero = $this->getContactPageHero();
            $imagePath = $currentHero['image_path'] ?? 'assets/images/hero/hero_banner.jpg';

            if (isset($files['contact_hero_image']) && validateUploadedMedia($files['contact_hero_image'], ['jpg', 'jpeg', 'png', 'webp'], 15728640)) {
                $file = $files['contact_hero_image'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $uploadDir = __DIR__ . '/../assets/images/hero/';
                if (!is_dir($uploadDir)) @mkdir($uploadDir, 0755, true);
                $filename = 'contact_hero_' . time() . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
                    $imagePath = 'assets/images/hero/' . $filename;
                }
            } elseif (!empty($data['image_path'])) {
                $imagePath = trim($data['image_path']);
            }

            $stats = [];
            for ($i = 1; $i <= 4; $i++) {
                if (isset($data["stat_{$i}_value"]) || isset($data["stat_{$i}_label"])) {
                    $stats[] = [
                        'value' => trim($data["stat_{$i}_value"] ?? ''),
                        'label' => trim($data["stat_{$i}_label"] ?? '')
                    ];
                }
            }
            $statsJson = !empty($stats) ? json_encode($stats) : null;

            $stmt = $this->db->prepare("INSERT INTO tbl_page_heroes 
                (page_slug, eyebrow, headline_line1, headline_line2, headline_accent, description, cta_text, cta_link, image_path, image_alt, stats_json, is_active)
                VALUES ('contact', :eyebrow, :line1, :line2, :accent, :desc, :cta_text, :cta_link, :img, :image_alt, :stats, 1)
                ON DUPLICATE KEY UPDATE
                    eyebrow = VALUES(eyebrow),
                    headline_line1 = VALUES(headline_line1),
                    headline_line2 = VALUES(headline_line2),
                    headline_accent = VALUES(headline_accent),
                    description = VALUES(description),
                    cta_text = VALUES(cta_text),
                    cta_link = VALUES(cta_link),
                    image_path = VALUES(image_path),
                    image_alt = VALUES(image_alt),
                    stats_json = VALUES(stats_json)");

            return $stmt->execute([
                ':eyebrow'   => trim($data['eyebrow'] ?? ''),
                ':line1'     => trim($data['headline_line1'] ?? ''),
                ':line2'     => trim($data['headline_line2'] ?? ''),
                ':accent'    => trim($data['headline_accent'] ?? ''),
                ':desc'      => trim($data['description'] ?? ''),
                ':cta_text'  => trim($data['cta_text'] ?? 'INQUIRE PROJECT'),
                ':cta_link'  => trim($data['cta_link'] ?? '#contact-inquiry-form'),
                ':img'       => $imagePath,
                ':image_alt' => trim($data['image_alt'] ?? ($currentHero['image_alt'] ?? '')),
                ':stats'     => $statsJson
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function createFounder($data, $files = []) {
        $this->ensureAboutContactSchema();
        if (!$this->db) return false;
        try {
            $imagePath = 'assets/images/team/sunil_sharma.jpg';
            if (isset($files['founder_image']) && validateUploadedMedia($files['founder_image'], ['jpg', 'jpeg', 'png', 'webp'], 15728640)) {
                $file = $files['founder_image'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $uploadDir = __DIR__ . '/../assets/images/team/';
                if (!is_dir($uploadDir)) @mkdir($uploadDir, 0755, true);
                $filename = 'founder_' . time() . '_' . rand(100, 999) . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
                    $imagePath = 'assets/images/team/' . $filename;
                }
            } elseif (!empty($data['image_path'])) {
                $imagePath = trim($data['image_path']);
            }

            $stmt = $this->db->prepare("INSERT INTO tbl_founders (name, designation, education, experience, image_path, bio, display_order, is_active, image_alt)
                VALUES (:name, :designation, :education, :experience, :img, :bio, :display_order, 1, :image_alt)");

            return $stmt->execute([
                ':name'          => trim($data['name']),
                ':designation'   => trim($data['designation'] ?? 'Co-Founder & Principal Architect'),
                ':education'     => trim($data['education'] ?? 'B.Arch — MNIT, Jaipur'),
                ':experience'    => trim($data['experience'] ?? '20+ Years Experience'),
                ':img'           => $imagePath,
                ':bio'           => trim($data['bio']),
                ':display_order' => intval($data['display_order'] ?? 0),
                ':image_alt'     => trim($data['image_alt'] ?? '')
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function updateFounder($id, $data, $files = []) {
        $this->ensureAboutContactSchema();
        if (!$this->db) return false;
        try {
            $imageSql = "";
            $params = [
                ':id'            => intval($id),
                ':name'          => trim($data['name']),
                ':designation'   => trim($data['designation']),
                ':education'     => trim($data['education']),
                ':experience'    => trim($data['experience']),
                ':bio'           => trim($data['bio']),
                ':display_order' => intval($data['display_order'] ?? 0),
                ':image_alt'     => trim($data['image_alt'] ?? '')
            ];

            if (isset($files['founder_image']) && validateUploadedMedia($files['founder_image'], ['jpg', 'jpeg', 'png', 'webp'], 15728640)) {
                $file = $files['founder_image'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $uploadDir = __DIR__ . '/../assets/images/team/';
                if (!is_dir($uploadDir)) @mkdir($uploadDir, 0755, true);
                $filename = 'founder_' . time() . '_' . rand(100, 999) . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
                    $imageSql = ", image_path = :img";
                    $params[':img'] = 'assets/images/team/' . $filename;
                }
            } elseif (!empty($data['image_path'])) {
                $imageSql = ", image_path = :img";
                $params[':img'] = trim($data['image_path']);
            }

            $sql = "UPDATE tbl_founders SET name = :name, designation = :designation, education = :education, experience = :experience, bio = :bio, display_order = :display_order, image_alt = :image_alt {$imageSql} WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute($params);
        } catch (Exception $e) {
            return false;
        }
    }

    public function deleteFounder($id) {
        $this->ensureAboutContactSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("DELETE FROM tbl_founders WHERE id = :id");
            return $stmt->execute([':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function toggleFounderStatus($id, $status) {
        $this->ensureAboutContactSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("UPDATE tbl_founders SET is_active = :status WHERE id = :id");
            return $stmt->execute([':status' => intval($status), ':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function updateAboutNarrative($data) {
        $this->ensureAboutContactSchema();
        if (!$this->db) return false;
        try {
            $fields = [
                'intro_heading' => trim($data['intro_heading'] ?? 'INTRODUCTION.'),
                'intro_badge'   => trim($data['intro_badge'] ?? 'FOUNDING STORY • EST. 2003'),
                'story_title'   => trim($data['story_title'] ?? 'From Garage Vision to Industry Icon'),
                'story_p1'      => trim($data['story_p1'] ?? ''),
                'story_p2'      => trim($data['story_p2'] ?? ''),
                'team_count'    => trim($data['team_count'] ?? '15+'),
                'team_label'    => trim($data['team_label'] ?? 'Consultants & Designers'),
                'senior_name'   => trim($data['senior_name'] ?? 'Shyam'),
                'senior_title'  => trim($data['senior_title'] ?? 'Senior Consultant'),
                'senior_badge'  => trim($data['senior_badge'] ?? 'ASSOCIATED SINCE INCEPTION (2003)'),
                'senior_bio'    => trim($data['senior_bio'] ?? '')
            ];

            $stmt = $this->db->prepare("INSERT INTO tbl_about_meta (meta_key, meta_value) VALUES (:k, :v) ON DUPLICATE KEY UPDATE meta_value = VALUES(meta_value)");
            foreach ($fields as $k => $v) {
                $stmt->execute([':k' => $k, ':v' => $v]);
            }
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public function updateAboutPhilosophy($data) {
        $this->ensureAboutContactSchema();
        if (!$this->db) return false;
        try {
            $fields = [
                'philosophy_quote' => trim($data['philosophy_quote'] ?? ''),
                'objective_text'   => trim($data['objective_text'] ?? ''),
                'consultancy_note' => trim($data['consultancy_note'] ?? ''),
                'transform_note'   => trim($data['transform_note'] ?? ''),
                'personal_note'    => trim($data['personal_note'] ?? '')
            ];

            $stmt = $this->db->prepare("INSERT INTO tbl_about_meta (meta_key, meta_value) VALUES (:k, :v) ON DUPLICATE KEY UPDATE meta_value = VALUES(meta_value)");
            foreach ($fields as $k => $v) {
                $stmt->execute([':k' => $k, ':v' => $v]);
            }
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public function createVertical($data) {
        $this->ensureAboutContactSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("INSERT INTO tbl_verticals (icon, title, description, display_order, is_active)
                VALUES (:icon, :title, :description, :display_order, 1)");
            return $stmt->execute([
                ':icon'          => trim($data['icon'] ?? 'fa-building'),
                ':title'         => trim($data['title']),
                ':description'   => trim($data['description']),
                ':display_order' => intval($data['display_order'] ?? 0)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function updateVertical($id, $data) {
        $this->ensureAboutContactSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("UPDATE tbl_verticals SET icon = :icon, title = :title, description = :description, display_order = :display_order WHERE id = :id");
            return $stmt->execute([
                ':id'            => intval($id),
                ':icon'          => trim($data['icon'] ?? 'fa-building'),
                ':title'         => trim($data['title']),
                ':description'   => trim($data['description']),
                ':display_order' => intval($data['display_order'] ?? 0)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function deleteVertical($id) {
        $this->ensureAboutContactSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("DELETE FROM tbl_verticals WHERE id = :id");
            return $stmt->execute([':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function toggleVerticalStatus($id, $status) {
        $this->ensureAboutContactSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("UPDATE tbl_verticals SET is_active = :status WHERE id = :id");
            return $stmt->execute([':status' => intval($status), ':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function createExpertise($data) {
        $this->ensureAboutContactSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("INSERT INTO tbl_expertise (title, tag, description, display_order, is_active)
                VALUES (:title, :tag, :description, :display_order, 1)");
            return $stmt->execute([
                ':title'         => trim($data['title']),
                ':tag'           => trim($data['tag'] ?? 'ARCHITECTURE & INTERIORS'),
                ':description'   => trim($data['description']),
                ':display_order' => intval($data['display_order'] ?? 0)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function updateExpertise($id, $data) {
        $this->ensureAboutContactSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("UPDATE tbl_expertise SET title = :title, tag = :tag, description = :description, display_order = :display_order WHERE id = :id");
            return $stmt->execute([
                ':id'            => intval($id),
                ':title'         => trim($data['title']),
                ':tag'           => trim($data['tag'] ?? 'ARCHITECTURE & INTERIORS'),
                ':description'   => trim($data['description']),
                ':display_order' => intval($data['display_order'] ?? 0)
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function deleteExpertise($id) {
        $this->ensureAboutContactSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("DELETE FROM tbl_expertise WHERE id = :id");
            return $stmt->execute([':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function toggleExpertiseStatus($id, $status) {
        $this->ensureAboutContactSchema();
        if (!$this->db) return false;
        try {
            $stmt = $this->db->prepare("UPDATE tbl_expertise SET is_active = :status WHERE id = :id");
            return $stmt->execute([':status' => intval($status), ':id' => intval($id)]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function updateCompanyDetails($data) {
        $this->ensureAboutContactSchema();
        if (!$this->db) return false;
        try {
            $contactPersons = trim($data['contact_persons'] ?? '');
            $contactNumbers = trim($data['contact_numbers'] ?? '');
            $email          = trim($data['email'] ?? '');
            $corpAddress    = trim($data['corporate_address'] ?? '');
            $whatsapp       = trim($data['whatsapp_number'] ?? '');

            $stmt = $this->db->prepare("INSERT INTO tbl_company_details 
                (id, company_name, tagline, website, contact_persons, contact_numbers, email, corporate_address, company_status, pan, gst_number, financial_with, whatsapp_number, working_hours, map_embed_url)
                VALUES (1, :name, :tagline, :website, :persons, :numbers, :email, :addr, :status, :pan, :gst, :bank, :whatsapp, :hours, :map)
                ON DUPLICATE KEY UPDATE
                    company_name = VALUES(company_name),
                    tagline = VALUES(tagline),
                    website = VALUES(website),
                    contact_persons = VALUES(contact_persons),
                    contact_numbers = VALUES(contact_numbers),
                    email = VALUES(email),
                    corporate_address = VALUES(corporate_address),
                    company_status = VALUES(company_status),
                    pan = VALUES(pan),
                    gst_number = VALUES(gst_number),
                    financial_with = VALUES(financial_with),
                    whatsapp_number = VALUES(whatsapp_number),
                    working_hours = VALUES(working_hours),
                    map_embed_url = VALUES(map_embed_url)");

            $success = $stmt->execute([
                ':name'     => trim($data['company_name'] ?? 'Gilt Edge Architects'),
                ':tagline'  => trim($data['tagline'] ?? ''),
                ':website'  => trim($data['website'] ?? ''),
                ':persons'  => $contactPersons,
                ':numbers'  => $contactNumbers,
                ':email'    => $email,
                ':addr'     => $corpAddress,
                ':status'   => trim($data['company_status'] ?? 'Partnership'),
                ':pan'      => trim($data['pan'] ?? ''),
                ':gst'      => trim($data['gst_number'] ?? ''),
                ':bank'     => trim($data['financial_with'] ?? ''),
                ':whatsapp' => $whatsapp,
                ':hours'    => trim($data['working_hours'] ?? 'Mon - Sat: 10:00 AM - 7:00 PM'),
                ':map'      => trim($data['map_embed_url'] ?? '')
            ]);

            // Sync with tbl_site_settings as well for global header & footer consistency
            if ($success) {
                try {
                    $firstPhone = explode(',', $contactNumbers)[0] ?? '';
                    $syncStmt = $this->db->prepare("UPDATE tbl_site_settings SET 
                        contact_email = :email, 
                        contact_phone = :phone, 
                        office_address = :addr, 
                        whatsapp_number = :wa 
                        ORDER BY id ASC LIMIT 1");
                    $syncStmt->execute([
                        ':email' => $email,
                        ':phone' => trim($firstPhone),
                        ':addr'  => $corpAddress,
                        ':wa'    => $whatsapp
                    ]);
                } catch (Exception $e) {}
            }

            return $success;
        } catch (Exception $e) {
            return false;
        }
    }
}






