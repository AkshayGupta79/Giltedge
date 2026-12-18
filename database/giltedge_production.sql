-- ==============================================================================
-- GILT EDGE ARCHITECTS & INTERIOR DESIGN STUDIO
-- Production Database Dump for Live Cloud Hosting (Hostinger MySQL / cPanel)
-- Database Target: Any (e.g. u323851671_giltdb)
-- Compatible with MySQL 5.7+ / 8.0+ / MariaDB 10.3+
-- ==============================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------
-- Table structure for `tbl_admin`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `tbl_admin` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` VARCHAR(50) DEFAULT 'Super Admin',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default login: 'admin' / 'Admin@123' (bcrypt hash)
INSERT INTO `tbl_admin` (`username`, `email`, `password`, `role`) VALUES
('admin', 'admin@gmail.com', '$2y$10$p5HPEpuB1hHmA/XrA0M7NOQGJihn5BK15sHPOBnZpqhSGZ7/p71jC', 'Super Admin')
ON DUPLICATE KEY UPDATE `email` = VALUES(`email`);

-- --------------------------------------------------------
-- Table structure for `tbl_site_settings`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `tbl_site_settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `site_title` VARCHAR(255) NOT NULL,
  `brand_name` VARCHAR(100) NOT NULL,
  `sub_brand` VARCHAR(100) NOT NULL,
  `contact_email` VARCHAR(150) NOT NULL,
  `contact_phone` VARCHAR(50) NOT NULL,
  `office_address` TEXT NOT NULL,
  `whatsapp_number` VARCHAR(50) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_site_settings` (`site_title`, `brand_name`, `sub_brand`, `contact_email`, `contact_phone`, `office_address`, `whatsapp_number`) VALUES
('GILT EDGE ARCHITECTS — High-End Luxury Architecture & Interior Design Studio', 'GILT EDGE', 'ARCHITECTS', 'giltdesign@gmail.com', '+91-141-2378558', 'D-8 Kalwar Scheme, Gopal Bari, Near Railway Station, Jaipur, Rajasthan 302001', '+911412378558')
ON DUPLICATE KEY UPDATE `contact_email` = VALUES(`contact_email`);

-- --------------------------------------------------------
-- Table structure for `tbl_hero`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `tbl_hero` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `eyebrow` VARCHAR(255) NOT NULL,
  `headline_line1` VARCHAR(255) NOT NULL,
  `headline_line2` VARCHAR(255) NOT NULL,
  `headline_accent` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `cta_text` VARCHAR(100) NOT NULL,
  `cta_link` VARCHAR(255) NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `image_alt` VARCHAR(255) DEFAULT 'Gilt Edge Architects Luxury Master Planning',
  `video_path` VARCHAR(255) DEFAULT 'assets/video/banner.mp4',
  `is_active` TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_hero` (`eyebrow`, `headline_line1`, `headline_line2`, `headline_accent`, `description`, `cta_text`, `cta_link`, `image_path`, `image_alt`, `video_path`, `is_active`) VALUES
('ARCHITECTURE • INTERIOR • BESPOKE SPACES', 'DESIGNING SPACES', 'THAT DEFINE', 'LIVING.', 'We curate timeless residential and commercial environments where architectural precision meets refined interior art direction.', 'EXPLORE OUR WORK', '#gallery', 'assets/images/hero/hero_banner.jpg', 'Gilt Edge Architects Luxury Master Planning', 'assets/video/banner.mp4', 1)
ON DUPLICATE KEY UPDATE `eyebrow` = VALUES(`eyebrow`);

-- --------------------------------------------------------
-- Table structure for `tbl_marquee`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `tbl_marquee` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `item_text` VARCHAR(100) NOT NULL,
  `display_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_marquee` (`item_text`, `display_order`, `is_active`) VALUES
('ARCHITECTURE', 1, 1),
('INTERIOR DESIGN', 2, 1),
('BESPOKE RESIDENCES', 3, 1),
('CONTEMPORARY LIVING', 4, 1),
('MATERIAL MASTERY', 5, 1),
('URBAN PLANNING', 6, 1),
('SUSTAINABLE LUXURY', 7, 1);

-- --------------------------------------------------------
-- Table structure for `tbl_architecture_services`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `tbl_architecture_services` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `number` VARCHAR(10) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `link` VARCHAR(255) DEFAULT '#contact',
  `display_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_architecture_services` (`number`, `title`, `description`, `link`, `display_order`, `is_active`) VALUES
('01', 'Residential Architecture', 'Bespoke private estates and modern villas conceived around site topography, natural light, and climate resilience.', '#contact', 1, 1),
('02', 'Commercial Architecture', 'Flagship corporate headquarters, boutique retail spaces, and mixed-use cultural landmarks designed for impact.', '#contact', 2, 1),
('03', 'Master Planning & Urban Design', 'Comprehensive master plans synthesizing ecological sensitivity with high-density architectural harmony.', '#contact', 3, 1),
('04', 'Adaptive Renovation & Restorations', 'Reimagining historic structures through sensitive contemporary interventions and structural reinvention.', '#contact', 4, 1);

-- --------------------------------------------------------
-- Table structure for `tbl_interior_services`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `tbl_interior_services` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `number` VARCHAR(10) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `link` VARCHAR(255) DEFAULT '#contact',
  `display_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_interior_services` (`number`, `title`, `description`, `link`, `display_order`, `is_active`) VALUES
('01', 'Residential Interiors', 'Curated living spaces customized with bespoke cabinetry, layered textures, and tailored lighting design.', '#contact', 1, 1),
('02', 'Hospitality & Boutique Interiors', 'Sensory interior environments for luxury hotels, private member clubs, and fine dining destinations.', '#contact', 2, 1),
('03', 'Custom Furniture & Joinery', 'Exclusive millwork, custom furniture pieces, and artisanal metalwork fabricated to exacting standards.', '#contact', 3, 1),
('04', 'Material & Art Curation', 'Sourcing rare stone, tactile fabrics, and fine art pieces to impart character and soul to every room.', '#contact', 4, 1),
('05', 'Turnkey Interior Styling', 'Comprehensive white-glove interior execution from initial mood board through final decorative placement.', '#contact', 5, 1);

-- --------------------------------------------------------
-- Table structure for `tbl_gallery`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `tbl_gallery` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `number` VARCHAR(10) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `category` VARCHAR(150) NOT NULL,
  `service` VARCHAR(150) DEFAULT 'Residential Architecture',
  `product_type` VARCHAR(150) DEFAULT 'Glass Monoliths',
  `location` VARCHAR(150) NOT NULL,
  `year` VARCHAR(20) DEFAULT '2025',
  `area` VARCHAR(50) DEFAULT '5,000 sq ft',
  `image_path` VARCHAR(255) NOT NULL,
  `image_alt` VARCHAR(255) DEFAULT '',
  `size_class` VARCHAR(50) DEFAULT 'col-lg-6 col-md-6',
  `description` TEXT DEFAULT NULL,
  `display_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_gallery` (`number`, `title`, `category`, `service`, `product_type`, `location`, `year`, `area`, `image_path`, `image_alt`, `size_class`, `description`, `display_order`, `is_active`) VALUES
('01', 'THE GLASS VILLA', 'Architecture', 'Residential Architecture', 'Glass Monoliths', 'Malibu, USA', '2025', '12,500 sq ft', 'assets/images/gallery/gallery_2.jpg', 'Modernist Glass Monolith Villa Perched on Ocean Bluffs', 'col-lg-8 col-md-12', 'A floating glass and board-formed concrete pavilion perched over coastal cliffs, engineered for seamless indoor-outdoor living.', 1, 1),
('02', 'MONOLITH RESIDENCE', 'Architecture', 'Residential Architecture', 'Travertine & Stone', 'Zurich, Switzerland', '2025', '9,800 sq ft', 'assets/images/architecture/architecture_service.jpg', 'Brutalist Travertine & Raw Granite Mountain Residence', 'col-lg-4 col-md-6', 'Scandic brutalist residence utilizing raw granite massing and thermal glass curtains integrated into mountain topography.', 2, 1),
('03', 'TRAVERTINE SKY PENTHOUSE', 'Interior Design', 'Material & Art Curation', 'Travertine & Stone', 'New York, USA', '2026', '6,400 sq ft', 'assets/images/gallery/gallery_3.jpg', 'Double-Height Penthouse Interior with Bookmatched Italian Travertine', 'col-lg-4 col-md-6', 'Double-height luxury penthouse lined with bookmatched Italian travertine stone, organic curved seating, and brass pendants.', 3, 1),
('04', 'LUMEN SCULPTURAL STAIRWAY', 'Bespoke Spaces', 'Custom Furniture & Joinery', 'Sculptural Stairways', 'Kyoto, Japan', '2024', '3,200 sq ft', 'assets/images/gallery/gallery_1.jpg', 'Helical Micro-Cement & Bronzed Steel Sculptural Staircase', 'col-lg-8 col-md-12', 'Helical micro-cement and bronzed steel staircase bathed in dynamic zenith skylighting.', 4, 1),
('05', 'TERRACOTTA & BOUCLÉ APARTMENT', 'Interior Design', 'Hospitality Interiors', 'Custom Joinery', 'Milan, Italy', '2026', '4,500 sq ft', 'assets/images/interior/interior_service.jpg', 'Sensory Terracotta Plaster Living Room with Bouclé Furniture', 'col-lg-6 col-md-6', 'Sensory apartment interior combining hand-finished terracotta plasters with organic white bouclé upholstery.', 5, 1),
('06', 'ALPINE MINIMALIST CHALET', 'Architecture', 'Residential Architecture', 'Steel & Metalwork', 'Aspen, USA', '2025', '8,100 sq ft', 'assets/images/gallery/gallery_4.jpg', 'Charcoal Timber Mountain Chalet with Infinity Plunge Pool', 'col-lg-6 col-md-6', 'Charcoal timber slatted mountain pavilion featuring heated infinity plunge deck overlooking alpine panoramas.', 6, 1),
('07', 'SMOKED OAK & MARBLE KITCHEN MONOLITH', 'Bespoke Spaces', 'Custom Furniture & Joinery', 'Custom Joinery', 'London, UK', '2026', '1,800 sq ft', 'assets/images/gallery/gallery_5.jpg', 'Fluted Smoked Oak Culinary Island with Statuary Marble', 'col-lg-12 col-md-12', 'Bespoke culinary studio featuring a 4-meter solid dark statuary marble island and fluted smoked oak joinery.', 7, 1);

-- --------------------------------------------------------
-- Table structure for `tbl_partners`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `tbl_partners` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `tagline` VARCHAR(255) NOT NULL,
  `display_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_partners` (`name`, `tagline`, `display_order`, `is_active`) VALUES
('VITRA ARCHITECTURE', 'Furniture & Structural Systems', 1, 1),
('MARAZZI GROUP', 'Italian Porcelain & Marble', 2, 1),
('FLOS LIGHTING', 'Architectural Illuminations', 3, 1),
('POLIFORM', 'Bespoke Joinery Systems', 4, 1),
('GAGGENAU', 'Luxury Built-In Kitchens', 5, 1);

-- --------------------------------------------------------
-- Table structure for `tbl_testimonials`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `tbl_testimonials` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `quote` TEXT NOT NULL,
  `author` VARCHAR(150) NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `project_type` VARCHAR(150) NOT NULL,
  `category` VARCHAR(50) DEFAULT 'architecture',
  `category_label` VARCHAR(100) DEFAULT 'Residential Architecture',
  `location` VARCHAR(150) DEFAULT 'Jaipur, India',
  `year` VARCHAR(10) DEFAULT '2025',
  `rating` INT DEFAULT 5,
  `is_verified` TINYINT(1) DEFAULT 1,
  `is_spotlight` TINYINT(1) DEFAULT 0,
  `project_image` VARCHAR(255) DEFAULT 'assets/images/gallery/gallery_2.jpg',
  `image_alt` VARCHAR(255) DEFAULT '',
  `display_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_testimonials` (`id`, `quote`, `author`, `title`, `project_type`, `category`, `category_label`, `location`, `year`, `rating`, `is_verified`, `is_spotlight`, `project_image`, `image_alt`, `display_order`, `is_active`) VALUES
(1, 'Working with Gilt Edge Architects transformed our original ideas into a home that feels like a living sculpture. Their command over spatial balance, shadow interplay, and natural light is extraordinary.', 'Marcus Vance', 'Founder & Chairman, Vance Global Holdings', 'Private Cliffside Estate', 'architecture', 'Residential Architecture', 'Malibu, California', '2025', 5, 1, 1, 'assets/images/gallery/gallery_2.jpg', 'Private Cliffside Luxury Villa Architecture', 1, 1),
(2, 'Every corner of our flagship studio reflects meticulous craft. Their interior design team seamlessly integrated custom travertine elements with organic warmth, creating an atmosphere our clients constantly praise.', 'Evelyn St. Claire', 'Creative Director, St. Claire Atelier', 'Heritage Penthouse Interior', 'interior', 'Luxury Interiors', 'New York, USA', '2026', 5, 1, 0, 'assets/images/gallery/gallery_3.jpg', 'Heritage Penthouse Interior Design', 2, 1),
(3, 'From initial site analysis to final furniture placement, Gilt Edge Architects demonstrated profound architectural vision and relentless commitment to structural quality and spatial harmony.', 'Dr. Henrik Lindqvist', 'Collector & Philanthropist', 'Modern Art Foundation & Residence', 'architecture', 'Residential Architecture', 'Zurich, Switzerland', '2025', 5, 1, 0, 'assets/images/architecture/architecture_service.jpg', 'Modern Art Foundation Architecture', 3, 1),
(4, 'The fluted smoked oak joinery and bookmatched marble island crafted for our culinary suite exceeded all expectations. The level of precision in their custom millwork is simply world-class.', 'Alistair Sterling', 'Managing Director, Sterling Capital', 'Bespoke Culinary Suite & Joinery', 'joinery', 'Bespoke Joinery', 'London, UK', '2026', 5, 1, 0, 'assets/images/gallery/gallery_5.jpg', 'Bespoke Oak Joinery & Marble Kitchen', 4, 1),
(5, 'Gilt Edge Architects reimagined our resort property with incredible ecological sensitivity and high-density luxury. Their turnkey execution and site supervision gave us complete peace of mind.', 'Sophia Rodriguez', 'Vice President, Solstice Luxury Hospitality Group', 'Boutique Eco-Resort & Spa', 'commercial', 'Hospitality & Commercial', 'Kyoto, Japan', '2024', 5, 1, 0, 'assets/images/gallery/gallery_1.jpg', 'Boutique Luxury Hospitality Architecture', 5, 1),
(6, 'Our mountain chalet slatted timber pavilion is a masterclass in thermal glass integration and alpine minimalism. Ar. Sunil Sharma and Ar. Abhishek Malhotra brought boundless creativity.', 'Jonathan & Elena Hayes', 'Private Estate Owners', 'Alpine Minimalist Chalet', 'architecture', 'Residential Architecture', 'Aspen, Colorado', '2025', 5, 1, 0, 'assets/images/gallery/gallery_4.jpg', 'Alpine Minimalist Timber Chalet Architecture', 6, 1),
(7, 'Sensory apartment interior combining hand-finished terracotta plasters with organic bouclé upholstery. They understood our lifestyle nuances perfectly.', 'Matteo Rossi', 'Design Collector & Private Investor', 'Terracotta & Bouclé Luxury Residence', 'interior', 'Luxury Interiors', 'Milan, Italy', '2026', 5, 1, 0, 'assets/images/interior/interior_service.jpg', 'Terracotta & Bouclé Luxury Interior Design', 7, 1),
(8, 'Their 36 years of combined consultancy experience shines through in every phase—from preliminary feasibility to statutory clearances and final white-glove handover.', 'Rajeshwar Singhania', 'Chairman, Singhania Heritage Group', 'Corporate Campus & Master Plan', 'commercial', 'Hospitality & Commercial', 'Jaipur, India', '2025', 5, 1, 0, 'assets/images/hero/hero_banner.jpg', 'Corporate Campus Architectural Master Plan', 8, 1)
ON DUPLICATE KEY UPDATE `quote` = VALUES(`quote`);

-- --------------------------------------------------------
-- Table structure for `tbl_job_postings`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `tbl_job_postings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `job_code` VARCHAR(50) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `department` VARCHAR(150) NOT NULL,
  `location` VARCHAR(150) NOT NULL,
  `job_type` VARCHAR(50) DEFAULT 'Full-time',
  `experience` VARCHAR(100) NOT NULL,
  `overview` TEXT NOT NULL,
  `responsibilities` TEXT NOT NULL,
  `requirements` TEXT NOT NULL,
  `display_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_job_postings` (`job_code`, `title`, `department`, `location`, `job_type`, `experience`, `overview`, `responsibilities`, `requirements`, `display_order`, `is_active`) VALUES
('GEA-ARCH-01', 'Senior Architectural Designer', 'Architecture', 'Jaipur Studio / Hybrid', 'Full-time', '6 - 10 Years', 'We are seeking a visionary Senior Architectural Designer to lead high-end residential estates, luxury hospitality developments, and institutional landmarks.', 'Lead conceptual design and master planning phases for luxury private residences.\nManage structural coordination and BIM model development with engineering teams.\nOversee client presentations and material specification approvals.\nDirect junior architectural designers and draftspersons.', 'Master’s or Bachelor’s degree in Architecture (B.Arch / M.Arch).\nProficiency in Revit, AutoCAD, Rhino 3D, SketchUp, and Lumion/V-Ray.\nProven track record of delivering high-end residential and commercial projects.\nStrong client leadership and project management capabilities.', 1, 1),
('GEA-INT-02', 'Luxury Interior Architect', 'Interior Design', 'Jaipur Studio', 'Full-time', '4 - 8 Years', 'Join our interior art direction team conceiving bespoke living environments, custom joinery systems, and curated furniture compositions.', 'Curate interior space plans, elevation drawings, and millwork detail packages.\nSelect luxury finishes, natural marbles, rare woods, and bespoke textiles.\nCoordinate with master carpenters, stone artisans, and international suppliers.\nConduct site inspections to ensure millwork execution matches design intent.', 'Degree in Interior Architecture or Interior Design.\nExpertise in AutoCAD, 3D Rendering (V-Ray/Corona), and Material Board Curation.\nDeep knowledge of joinery details, lighting design, and FF&E specification.\nExtensive supplier network for luxury stone, fabrics, and artisanal fixtures.', 2, 1),
('GEA-VIS-03', '3D Visualizer & Architectural CGI Artist', 'Design & Visualization', 'Jaipur Studio / Remote', 'Full-time', '3 - 6 Years', 'We are hiring an exceptional 3D Visualizer capable of creating photorealistic CGI renderings, immersive walk-throughs, and atmospheric mood visuals.', 'Translate architectural blueprints into ultra-photorealistic 3D interior & exterior renders.\nSet up complex lighting environments, PBR materials, and camera compositions.\nPost-process renders in Adobe Photoshop & After Effects for studio portfolios.\nCollaborate closely with design directors on aesthetic lighting and texturing.', 'Portfolio demonstrating high-end photorealistic architectural visualizations.\nExpertise in 3ds Max, V-Ray, Corona Renderer, Photoshop, and Unreal Engine / Lumion.\nKeen eye for lighting composition, texturing, atmospheric depth, and spatial realism.', 3, 1),
('GEA-PM-04', 'Site Construction & Project Manager', 'Project Execution', 'Jaipur Studio / On-site', 'Full-time', '5 - 9 Years', 'Looking for a disciplined Project Manager to oversee luxury site execution, quality assurance, vendor scheduling, and budget compliance.', 'Manage daily construction progress across luxury residential and commercial sites.\nEnforce rigorous craftsmanship standards and architectural tolerances.\nCoordinate site contractors, MEP engineers, and client representatives.\nPrepare progress reports, quality audits, and site safety schedules.', 'Degree in Civil Engineering or Construction Management.\nMinimum 5 years managing high-end residential or hospitality construction.\nStrong negotiation, contractor supervision, and safety management skills.\nAbility to interpret complex architectural drawings and structural details.', 4, 1);

-- --------------------------------------------------------
-- Table structure for `tbl_job_enquiries`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `tbl_job_enquiries` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `tbl_contact_inquiries`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `tbl_contact_inquiries` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `tbl_page_heroes`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `tbl_page_heroes` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `page_slug` VARCHAR(50) NOT NULL UNIQUE,
  `eyebrow` VARCHAR(255) NOT NULL,
  `headline_line1` VARCHAR(255) NOT NULL,
  `headline_line2` VARCHAR(255) NOT NULL,
  `headline_accent` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `cta_text` VARCHAR(100) DEFAULT NULL,
  `cta_link` VARCHAR(255) DEFAULT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `image_alt` VARCHAR(255) DEFAULT '',
  `stats_json` TEXT DEFAULT NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_page_heroes` (`page_slug`, `eyebrow`, `headline_line1`, `headline_line2`, `headline_accent`, `description`, `cta_text`, `cta_link`, `image_path`, `image_alt`, `stats_json`, `is_active`) VALUES
('testimonials', 'CLIENT ENDORSEMENTS • UNCOMPROMISING TRUST & CREATIVE VISION', 'VOICES OF OUR', 'ARCHITECTURAL', 'PATRONS.', 'Discover authentic stories and project experiences shared by estate owners, luxury brand executives, art collectors, and institutional leaders who entrusted Gilt Edge Architects with their flagship spaces.', 'EXPLORE CLIENT STORIES', '#testimonials-grid', 'assets/images/gallery/gallery_2.jpg', 'Client Reviews & Endorsements', '[{\"value\":\"100%\",\"label\":\"Client Satisfaction\"},{\"value\":\"250+\",\"label\":\"Estates Delivered\"},{\"value\":\"4.9/5\",\"label\":\"Average Rating\"},{\"value\":\"36 Yrs\",\"label\":\"Combined Practice\"}]', 1),
('architecture', 'STRUCTURAL PRECISION • SPATIAL MASTER-PLANNING', 'ARCHITECTURAL', 'MASTERY &', 'INNOVATION.', 'Sculpting iconic residential monoliths, sustainable corporate landmarks, and timeless master plans rooted in site topography and raw materiality.', 'VIEW ARCHITECTURE PORTFOLIO', '#architecture-portfolio', 'assets/images/architecture/architecture_service.jpg', 'Residential Architecture & Cantilevered Villas', '[{\"value\":\"150+\",\"label\":\"Estates Delivered\"},{\"value\":\"14\",\"label\":\"Design Awards\"},{\"value\":\"100%\",\"label\":\"Sustainable Focus\"},{\"value\":\"18\",\"label\":\"Global Cities\"}]', 1),
('interior', 'BESPOKE INTERIORS • ART DIRECTION • MATERIAL CURATION', 'TACTILE &', 'ATMOSPHERIC', 'INTERIORS.', 'Crafting sensory living environments where artisanal custom millwork, tactile natural stone, bespoke illumination, and fine art curation harmonize into timeless luxury.', 'VIEW INTERIOR PORTFOLIO', '#interior-portfolio', 'assets/images/interior/interior_service.jpg', 'Luxury Interior Art Direction & Custom Joinery', '[{\"value\":\"200+\",\"label\":\"Bespoke Residences\"},{\"value\":\"100%\",\"label\":\"Tailored Joinery\"},{\"value\":\"16\",\"label\":\"Artisan Collaborations\"},{\"value\":\"4.9/5\",\"label\":\"Client Satisfaction\"}]', 1),
('about', 'SERVICE-ORIENTED CONSULTING • 36 YEARS COMBINED EXPERIENCE', 'CRAFTING', 'THOUGHTFUL &', 'DISTINCTIVE SPACES.', 'Gilt Edge Architects is a service-oriented architectural consulting firm dedicated to creating thoughtful, functional, and distinctive spaces through architecture, interior design, landscape development, and strategic space planning.', 'OUR EXPERTISE', '#about-expertise', 'assets/images/hero/hero_banner.jpg', 'Gilt Edge Architects Heritage & Founding Story', '[{\"value\":\"20+\",\"label\":\"Years Combined Experience\"},{\"value\":\"8+\",\"label\":\"Industry Verticals\"},{\"value\":\"100%\",\"label\":\"Client-Centric Vision\"},{\"value\":\"360°\",\"label\":\"Design & Consultancy\"}]', 1),
('contact', 'GET IN TOUCH • CONSULTANCY & PROJECT INQUIRIES', 'CONNECT WITH OUR', 'ARCHITECTURAL', 'STUDIO.', 'Whether you are planning a bespoke residence, commercial landmark, luxury interior, or strategic master plan, our principal architects and consultants are here to discuss your vision.', 'INQUIRE PROJECT', '#contact-inquiry-form', 'assets/images/hero/hero_banner.jpg', 'Gilt Edge Architects Studio Consultations', '[{\"value\":\"24-48 Hours\",\"label\":\"Response Time\"},{\"value\":\"20+\",\"label\":\"Years Experience\"},{\"value\":\"Jaipur, India\",\"label\":\"Head Office Location\"},{\"value\":\"100%\",\"label\":\"Bespoke Support\"}]', 1),
('careers', 'CAREERS • JOIN OUR ARCHITECTURAL PRACTICE', 'SHAPE THE FUTURE', 'OF BESPOKE', 'ARCHITECTURE.', 'We are continually seeking exceptional architects, interior designers, CGI visualization artists, and site managers passionate about structural innovation and timeless design.', 'EXPLORE OPENINGS', '#openings', 'assets/images/architecture/architecture_service.jpg', 'Careers at Gilt Edge Architects', '[{\"value\":\"BESPOKE\",\"label\":\"Creative Autonomy\"},{\"value\":\"GLOBAL\",\"label\":\"Luxury Portfolio\"},{\"value\":\"BIM & CGI\",\"label\":\"Advanced Workflows\"},{\"value\":\"100%\",\"label\":\"Craft Integrity\"}]', 1),
('job-enquiry', 'JOB ENQUIRY • CANDIDATE APPLICATION', 'SUBMIT YOUR', 'CAREER', 'ENQUIRY.', 'Share your design portfolio, structural achievements, and professional background with our practice leadership team for immediate evaluation.', 'APPLICATION FORM', '#enquiry-form', 'assets/images/hero/hero_banner.jpg', 'Candidate Career Submission Gilt Edge', '[{\"value\":\"DIRECT\",\"label\":\"Portfolio Review\"},{\"value\":\"CONFIDENTIAL\",\"label\":\"Candidate Privacy\"},{\"value\":\"100%\",\"label\":\"Practice Evaluation\"},{\"value\":\"FAST-TRACK\",\"label\":\"Talent Onboarding\"}]', 1)
ON DUPLICATE KEY UPDATE `eyebrow` = VALUES(`eyebrow`);

-- --------------------------------------------------------
-- Table structure for `tbl_philosophy`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `tbl_philosophy` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category` VARCHAR(50) NOT NULL,
  `icon` VARCHAR(100) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `display_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_philosophy` (`category`, `icon`, `title`, `description`, `display_order`, `is_active`) VALUES
('architecture', 'fa-compass-drafting', 'Contextual Integration', 'Every design emerges organically from its surrounding landscape, topography, and solar orientation.', 1, 1),
('architecture', 'fa-cubes', 'Tectonic & Material Truth', 'Honoring raw board-formed concrete, weathered steel, travertine, and glass without superficial facade ornament.', 2, 1),
('architecture', 'fa-leaf', 'Net-Zero Passive Engineering', 'Synthesizing passive solar design, geothermal regulation, and rainwater harvesting into high-end architecture.', 3, 1),
('architecture', 'fa-layer-group', 'Volumetric Flow & Light', 'Engineering soaring ceiling heights, shadow lines, and double-height glass envelopes for uninhibited movement.', 4, 1);

-- --------------------------------------------------------
-- Table structure for `tbl_process_steps`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `tbl_process_steps` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category` VARCHAR(50) NOT NULL,
  `step` VARCHAR(10) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `display_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_process_steps` (`category`, `step`, `title`, `description`, `display_order`, `is_active`) VALUES
('architecture', '01', 'Feasibility & Site Analysis', 'Environmental impact assessments, topographical LiDAR mapping, solar trajectory analysis, and client lifestyle briefing.', 1, 1),
('architecture', '02', 'Concept & Massing Strategy', 'Volumetric physical models, 3D spatial flow diagrams, and preliminary materiality studies.', 2, 1),
('architecture', '03', 'Detailed Structural Engineering', 'BIM modeling, load-bearing glass specifications, bespoke steel joinery detailing, and municipal permit clearance.', 3, 1),
('architecture', '04', 'Execution & Craft Supervision', 'Daily site supervision, precision tolerance management, and white-glove architectural handover.', 4, 1);

-- --------------------------------------------------------
-- Table structure for `tbl_founders`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `tbl_founders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `designation` VARCHAR(150) NOT NULL,
  `education` VARCHAR(150) NOT NULL,
  `experience` VARCHAR(100) NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `image_alt` VARCHAR(255) DEFAULT '',
  `bio` TEXT NOT NULL,
  `display_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_founders` (`name`, `designation`, `education`, `experience`, `image_path`, `image_alt`, `bio`, `display_order`, `is_active`) VALUES
('Ar. Sunil Sharma', 'Co-Founder & Principal Architect', 'B.Arch — MNIT, Jaipur', '20+ Years Experience', 'assets/images/team/sunil_sharma.jpg', 'Ar. Sunil Sharma Principal Architect', 'Co-founder of Gilt-Edge Architects with ~20 years of consulting experience. Graduated in Bachelor of Arch. from MNIT Jaipur, initiating the firm in 2003 with a focus on spatial innovation and technical integrity.', 1, 1),
('Ar. Abhishek Malhotra', 'Co-Founder & Principal Architect', 'B.Arch — MNIT, Jaipur', '20+ Years Experience', 'assets/images/team/abhishek_malhotra.jpg', 'Ar. Abhishek Malhotra Principal Architect', 'Co-founder of Gilt-Edge Architects with ~20 years of consulting experience. Completed B.Arch from MNIT Jaipur, co-founding the practice in 2003 to build an industry-defining consultancy brand.', 2, 1);

-- --------------------------------------------------------
-- Table structure for `tbl_verticals`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `tbl_verticals` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `icon` VARCHAR(100) NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `description` TEXT NOT NULL,
  `display_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_verticals` (`icon`, `title`, `description`, `display_order`, `is_active`) VALUES
('fa-hotel', 'Hospitality', 'Luxury boutique hotels, fine dining destinations, and experiential resort environments.', 1, 1),
('fa-tower-cell', 'Telecom', 'High-performance tech centers, control infrastructure, and modern office hubs.', 2, 1),
('fa-graduation-cap', 'Education', 'Inspiring educational campuses, academic facilities, and progressive learning environments.', 3, 1),
('fa-industry', 'Manufacturing', 'State-of-the-art factory premises, industrial complexes, and administrative buildings.', 4, 1),
('fa-building', 'Real Estate', 'Bespoke residential developments, master planning, and landmark commercial complexes.', 5, 1),
('fa-coins', 'Finance', 'Prestigious banking halls, corporate finance headquarters, and private wealth centers.', 6, 1),
('fa-hand-holding-heart', 'Trusts & NGOs', 'Civic institutions, community centers, and non-profit development projects.', 7, 1),
('fa-crown', 'HNIs', 'Bespoke private luxury estates, high-end penthouses, and custom residences for HNIs.', 8, 1);

-- --------------------------------------------------------
-- Table structure for `tbl_expertise`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `tbl_expertise` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `tag` VARCHAR(150) NOT NULL,
  `description` TEXT NOT NULL,
  `display_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_expertise` (`title`, `tag`, `description`, `display_order`, `is_active`) VALUES
('Residential Developments', 'ARCHITECTURE & INTERIORS', 'Tailored luxury residences and private estates crafted around client lifestyle and context.', 1, 1),
('Corporate Offices & Workspaces', 'STRATEGIC SPACE PLANNING', 'Modern, productive work environments that reflect company culture and operational efficiency.', 2, 1),
('Factory Premises & Industrial', 'MASTER PLANNING', 'Functional, efficient, and robust manufacturing facilities built to high technical standards.', 3, 1),
('Hotels, Restaurants & Hospitality', 'EXPERIENTIAL DESIGN', 'Sensory dining, lodging, and leisure spaces engineered for memorable visitor experiences.', 4, 1),
('Hospitals & Healthcare Facilities', 'CIVIC & HEALTHCARE', 'Human-centered medical environments prioritizing wellness, patient flow, and sterile precision.', 5, 1),
('Educational Campuses', 'ACADEMIC ARCHITECTURE', 'Future-focused learning spaces designed for collaboration, innovation, and campus harmony.', 6, 1),
('Civic & Institutional Projects', 'COMMUNITY IMPACT', 'Public structures and community facilities built for timeless aesthetic and social value.', 7, 1);

-- --------------------------------------------------------
-- Table structure for `tbl_about_meta`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `tbl_about_meta` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `meta_key` VARCHAR(100) NOT NULL UNIQUE,
  `meta_value` TEXT NOT NULL,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_about_meta` (`meta_key`, `meta_value`) VALUES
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
('personal_note', 'We understand that design is deeply personal. Every client brings a unique perspective, aspiration, and way of experiencing a space. Our role is to understand that thought process and translate it into design solutions that are both distinctive and purposeful.')
ON DUPLICATE KEY UPDATE `meta_value` = VALUES(`meta_value`);

-- --------------------------------------------------------
-- Table structure for `tbl_company_details`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `tbl_company_details` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `company_name` VARCHAR(255) NOT NULL,
  `tagline` VARCHAR(255) NOT NULL,
  `website` VARCHAR(150) NOT NULL,
  `contact_persons` VARCHAR(255) NOT NULL,
  `contact_numbers` VARCHAR(255) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `corporate_address` TEXT NOT NULL,
  `company_status` VARCHAR(100) NOT NULL,
  `pan` VARCHAR(50) NOT NULL,
  `gst_number` VARCHAR(50) NOT NULL,
  `financial_with` VARCHAR(150) NOT NULL,
  `whatsapp_number` VARCHAR(50) DEFAULT '+919001991271',
  `working_hours` VARCHAR(150) DEFAULT 'Mon - Sat: 10:00 AM - 7:00 PM',
  `map_embed_url` TEXT DEFAULT NULL,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_company_details` (`id`, `company_name`, `tagline`, `website`, `contact_persons`, `contact_numbers`, `email`, `corporate_address`, `company_status`, `pan`, `gst_number`, `financial_with`, `whatsapp_number`, `working_hours`, `map_embed_url`) VALUES
(1, 'Gilt Edge Architects', 'Architects, Interior Designers, Landscape Designers, Turn key Vendor', 'www.giltedgearchitects.com', 'Ar. Abhishek Malhotra, Ar. Sunil Sharma', '9001991271, 9001991272, 91-141-2378558', 'giltdesign@gmail.com', 'D-8 Kalwar Scheme, Gopal Bari, Near Railway Station, Jaipur Rajasthan-302001', 'Partnership', 'AAGFG0767Q', '08AAGFG0767Q1ZT', 'Punjab National Bank', '+919001991271', 'Mon - Sat: 10:00 AM - 7:00 PM', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3557.7346124443916!2d75.790938!3d26.920257!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396db3e4776e0bc1%3A0x6b4ef84c7a6bca2b!2sGilt%20Edge%20Architects!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin')
ON DUPLICATE KEY UPDATE `company_name` = VALUES(`company_name`);

-- --------------------------------------------------------
-- Table structure for `tbl_faqs`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `tbl_faqs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `question` VARCHAR(500) NOT NULL,
  `answer` TEXT NOT NULL,
  `category` VARCHAR(100) DEFAULT 'General',
  `display_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_faqs` (`question`, `answer`, `category`, `display_order`, `is_active`) VALUES
('What architectural and design services does Gilt Edge Architects offer?', 'We provide end-to-end architectural consultancy, bespoke residential villa architecture, turnkey luxury interior design, sustainable master planning, structural coordination, and white-glove site construction supervision.', 'General', 1, 1),
('How does your practice approach bespoke residential villa architecture?', 'Every private estate begins with detailed topographical and solar trajectory analysis. We blend volumetric spatial flow, double-height envelopes, and authentic material palettes (travertine, exposed concrete, weathered metals, glass) to craft timeless sanctuaries.', 'Architecture', 2, 1),
('Do you offer turnkey interior design and custom joinery execution?', 'Yes. Our dedicated interior art direction team conceives custom space plans, selects bookmatched natural stone, and coordinates with master craftsmen to fabricate bespoke cabinetry, architectural illuminations, and curated furniture compositions.', 'Interior Design', 3, 1),
('How can we initiate an architectural consultation for our project?', 'You can submit your project brief through our online inquiry console on the Contact page, or contact our directors directly via WhatsApp or telephone (+91-141-2378558). Our team will schedule an initial consultation within 24 to 48 hours.', 'Consultation', 4, 1)
ON DUPLICATE KEY UPDATE `question` = VALUES(`question`);

-- --------------------------------------------------------
-- Table structure for `tbl_terms_sections`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `tbl_terms_sections` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `section_id` VARCHAR(100) NOT NULL,
  `number` VARCHAR(10) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `summary` VARCHAR(255) NOT NULL,
  `content` TEXT NOT NULL,
  `key_points_json` TEXT DEFAULT NULL,
  `display_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
