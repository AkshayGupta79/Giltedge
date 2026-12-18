<?php
/**
 * Dynamic XML Sitemap Generator with Google Image Sitemap Extension
 * Gilt Edge Architects — Ultra-High Ranking Google SEO
 */

require_once __DIR__ . '/config/database.php';

header('Content-Type: application/xml; charset=utf-8');

$baseUrl = getBaseUrl();
$repository = new ContentRepository();
$galleryProjects = $repository->getGalleryProjects(true);

$pages = [
    [
        'slug' => '',
        'priority' => '1.0',
        'changefreq' => 'weekly',
        'lastmod' => date('Y-m-d')
    ],
    [
        'slug' => 'about',
        'priority' => '0.9',
        'changefreq' => 'monthly',
        'lastmod' => date('Y-m-d')
    ],
    [
        'slug' => 'architecture',
        'priority' => '0.9',
        'changefreq' => 'weekly',
        'lastmod' => date('Y-m-d')
    ],
    [
        'slug' => 'interior-design',
        'priority' => '0.9',
        'changefreq' => 'weekly',
        'lastmod' => date('Y-m-d')
    ],
    [
        'slug' => 'gallery',
        'priority' => '0.9',
        'changefreq' => 'weekly',
        'lastmod' => date('Y-m-d'),
        'has_images' => true
    ],
    [
        'slug' => 'contact',
        'priority' => '0.8',
        'changefreq' => 'monthly',
        'lastmod' => date('Y-m-d')
    ],
    [
        'slug' => 'testimonials',
        'priority' => '0.8',
        'changefreq' => 'weekly',
        'lastmod' => date('Y-m-d')
    ],
    [
        'slug' => 'careers',
        'priority' => '0.8',
        'changefreq' => 'weekly',
        'lastmod' => date('Y-m-d')
    ],
    [
        'slug' => 'job-enquiry',
        'priority' => '0.8',
        'changefreq' => 'weekly',
        'lastmod' => date('Y-m-d')
    ],
    [
        'slug' => 'privacy-policy',
        'priority' => '0.3',
        'changefreq' => 'yearly',
        'lastmod' => date('Y-m-d')
    ],
    [
        'slug' => 'terms-of-service',
        'priority' => '0.3',
        'changefreq' => 'yearly',
        'lastmod' => date('Y-m-d')
    ]
];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"
        xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
        xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9
                            http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd
                            http://www.google.com/schemas/sitemap-image/1.1
                            http://www.google.com/schemas/sitemap-image/1.1/sitemap-image.xsd">
<?php foreach ($pages as $page): ?>
    <url>
        <loc><?= htmlspecialchars($baseUrl . ($page['slug'] ? '/' . $page['slug'] : '/')); ?></loc>
        <lastmod><?= $page['lastmod']; ?></lastmod>
        <changefreq><?= $page['changefreq']; ?></changefreq>
        <priority><?= $page['priority']; ?></priority>
        <?php if (!empty($page['has_images']) && !empty($galleryProjects)): ?>
            <?php foreach ($galleryProjects as $project): ?>
                <?php 
                    $imgRelPath = !empty($project['image_path']) ? $project['image_path'] : '';
                    if (!empty($imgRelPath)):
                        $imgLoc = preg_match('~^https?://~i', $imgRelPath) ? $imgRelPath : rtrim($baseUrl, '/') . '/' . ltrim($imgRelPath, '/');
                ?>
                <image:image>
                    <image:loc><?= htmlspecialchars($imgLoc); ?></image:loc>
                    <image:title><?= htmlspecialchars($project['title'] ?? 'Luxury Architectural Project'); ?></image:title>
                    <image:caption><?= htmlspecialchars(($project['title'] ?? '') . ' — ' . ($project['category'] ?? 'Architecture') . ' in ' . ($project['location'] ?? 'Jaipur, India')); ?></image:caption>
                </image:image>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </url>
<?php endforeach; ?>
</urlset>
