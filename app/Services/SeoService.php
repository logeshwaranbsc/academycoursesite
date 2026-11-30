<?php

namespace App\Services;

use App\Repositories\SeoRepository;
use App\Repositories\CourseRepository;
use PDO;

class SeoService
{
    private SeoRepository $repo;

    public function __construct()
    {
        $this->repo = new SeoRepository();
    }

    public function resolvePageSeo(string $path, array $fallbacks = []): array
    {
        $normalized = '/' . trim($path, '/');
        if ($normalized === '') $normalized = '/';

        $global = $this->repo->getGlobalSettings();
        $page = $this->repo->findPageByUrl($normalized);
        $schemas = $this->repo->getActiveSchemasForPage($normalized);
        $google = $this->repo->getGoogleIntegration();

        $title = !empty($page['seo_title']) ? $page['seo_title'] : ($fallbacks['title'] ?? ($global['website_title'] ?? 'Digital Teenz Academy'));
        $description = !empty($page['meta_description']) ? $page['meta_description'] : ($fallbacks['metaDescription'] ?? ($global['default_meta_description'] ?? ''));
        $keywords = !empty($page['meta_keywords']) ? $page['meta_keywords'] : ($global['default_meta_keywords'] ?? '');
        $baseCanonical = rtrim((string)($global['canonical_url'] ?? base_url()), '/');
        $canonical = !empty($page['canonical_url']) ? $page['canonical_url'] : ($baseCanonical . ($normalized === '/' ? '' : $normalized));
        $robots = !empty($page['meta_robots']) ? $page['meta_robots'] : ($global['default_robots'] ?? 'index, follow');

        $ogTitle = !empty($page['og_title']) ? $page['og_title'] : $title;
        $ogDesc = !empty($page['og_description']) ? $page['og_description'] : $description;
        $ogImage = !empty($page['og_image']) ? $page['og_image'] : ($global['default_og_image'] ?? '');

        return [
            'title' => $title,
            'description' => $description,
            'keywords' => $keywords,
            'canonical' => $canonical,
            'robots' => $robots,
            'og_title' => $ogTitle,
            'og_description' => $ogDesc,
            'og_image' => $ogImage,
            'twitter_title' => !empty($page['twitter_title']) ? $page['twitter_title'] : $ogTitle,
            'twitter_description' => !empty($page['twitter_description']) ? $page['twitter_description'] : $ogDesc,
            'twitter_image' => !empty($page['twitter_image']) ? $page['twitter_image'] : $ogImage,
            'favicon_url' => $global['favicon_url'] ?? '',
            'gsc_verification' => $google['gsc_verification_code'] ?: ($global['gsc_verification_code'] ?? ''),
            'ga4_id' => $google['ga4_measurement_id'] ?: ($global['ga4_measurement_id'] ?? ''),
            'gtm_id' => $google['gtm_id'] ?: ($global['gtm_id'] ?? ''),
            'custom_scripts' => $page['custom_header_scripts'] ?? '',
            'schemas' => $schemas,
        ];
    }

    public function calculatePageScore(array $p): int
    {
        $score = 0;
        $title = trim((string)($p['seo_title'] ?? ''));
        $desc = trim((string)($p['meta_description'] ?? ''));
        $focus = trim((string)($p['focus_keyword'] ?? ''));

        if ($title !== '') {
            $score += 20;
            $len = mb_strlen($title);
            if ($len >= 30 && $len <= 65) $score += 10;
        }
        if ($desc !== '') {
            $score += 20;
            $len = mb_strlen($desc);
            if ($len >= 100 && $len <= 165) $score += 10;
        }
        if ($focus !== '') {
            $score += 10;
            if ($title !== '' && stripos($title, $focus) !== false) $score += 5;
            if ($desc !== '' && stripos($desc, $focus) !== false) $score += 5;
        }
        if (!empty($p['canonical_url'])) $score += 5;
        if (stripos((string)($p['meta_robots'] ?? 'index'), 'noindex') === false) $score += 5;
        if (!empty($p['og_title']) && !empty($p['og_description'])) $score += 5;
        if (!empty($p['twitter_title']) && !empty($p['twitter_description'])) $score += 5;

        return min(100, $score);
    }

    public function runAudit(): int
    {
        $pages = $this->repo->getAllPages();
        $images = $this->repo->getImages();
        $sitemap = $this->repo->getLatestSitemap();
        $robots = $this->repo->getRobots();
        $issues = [];
        $titleMap = [];
        $descMap = [];
        $totalScore = 0;

        foreach ($pages as $p) {
            $score = $this->calculatePageScore($p);
            $totalScore += $score;
            $this->repo->updatePage((int)$p['id'], [
                'page_name' => $p['page_name'],
                'page_url' => $p['page_url'],
                'seo_title' => $p['seo_title'] ?? '',
                'meta_description' => $p['meta_description'] ?? '',
                'meta_keywords' => $p['meta_keywords'] ?? '',
                'focus_keyword' => $p['focus_keyword'] ?? '',
                'secondary_keywords' => $p['secondary_keywords'] ?? '',
                'canonical_url' => $p['canonical_url'] ?? '',
                'meta_robots' => $p['meta_robots'] ?? 'index, follow',
                'og_title' => $p['og_title'] ?? '',
                'og_description' => $p['og_description'] ?? '',
                'og_image' => $p['og_image'] ?? '',
                'twitter_title' => $p['twitter_title'] ?? '',
                'twitter_description' => $p['twitter_description'] ?? '',
                'twitter_image' => $p['twitter_image'] ?? '',
                'custom_header_scripts' => $p['custom_header_scripts'] ?? '',
                'seo_score' => $score,
                'status' => $p['status'] ?? 'active',
                'include_in_sitemap' => (int)($p['include_in_sitemap'] ?? 1),
                'sitemap_priority' => $p['sitemap_priority'] ?? '0.8',
                'sitemap_changefreq' => $p['sitemap_changefreq'] ?? 'weekly',
            ]);

            $url = $p['page_url'];
            $title = trim((string)($p['seo_title'] ?? ''));
            $desc = trim((string)($p['meta_description'] ?? ''));

            if ($title === '') $issues[] = ['page_id' => $p['id'], 'affected_page' => $url, 'issue_name' => 'Missing SEO Title', 'severity' => 'Critical', 'description' => "Page {$url} has no SEO title.", 'suggested_solution' => 'Add a unique 50–60 character SEO title.'];
            else $titleMap[mb_strtolower($title)][] = $url;

            if ($desc === '') $issues[] = ['page_id' => $p['id'], 'affected_page' => $url, 'issue_name' => 'Missing Meta Description', 'severity' => 'Critical', 'description' => "Page {$url} is missing a meta description.", 'suggested_solution' => 'Write a 120–155 character meta description.'];
            else $descMap[mb_strtolower($desc)][] = $url;

            if (empty($p['canonical_url'])) $issues[] = ['page_id' => $p['id'], 'affected_page' => $url, 'issue_name' => 'Missing Canonical URL', 'severity' => 'Warning', 'description' => "No explicit canonical URL set for {$url}.", 'suggested_solution' => 'Set an HTTPS canonical URL.'];
            elseif (str_starts_with($p['canonical_url'], 'http://') && !str_contains($p['canonical_url'], 'localhost')) $issues[] = ['page_id' => $p['id'], 'affected_page' => $url, 'issue_name' => 'Non-HTTPS Canonical URL', 'severity' => 'Warning', 'description' => "Canonical URL on {$url} uses HTTP.", 'suggested_solution' => 'Update canonical URL to https://.'];

            if (stripos((string)($p['meta_robots'] ?? ''), 'noindex') !== false) $issues[] = ['page_id' => $p['id'], 'affected_page' => $url, 'issue_name' => 'Page Set to Noindex', 'severity' => 'Info', 'description' => "Robots directive for {$url} includes noindex.", 'suggested_solution' => 'Set meta robots to index, follow if public.'];
            if (empty($p['og_title']) || empty($p['og_description'])) $issues[] = ['page_id' => $p['id'], 'affected_page' => $url, 'issue_name' => 'Missing Open Graph Metadata', 'severity' => 'Warning', 'description' => "Open Graph title/description missing on {$url}.", 'suggested_solution' => 'Add Open Graph title and description.'];
            if (empty($p['twitter_title']) || empty($p['twitter_description'])) $issues[] = ['page_id' => $p['id'], 'affected_page' => $url, 'issue_name' => 'Missing Twitter Card Metadata', 'severity' => 'Info', 'description' => "Twitter Card metadata missing on {$url}.", 'suggested_solution' => 'Add Twitter Card title and description.'];
            if ((int)($p['include_in_sitemap'] ?? 1) === 0) $issues[] = ['page_id' => $p['id'], 'affected_page' => $url, 'issue_name' => 'Excluded from Sitemap', 'severity' => 'Info', 'description' => "{$url} is excluded from sitemap.xml.", 'suggested_solution' => 'Enable sitemap inclusion if public.'];
        }

        foreach ($titleMap as $dupTitle => $urls) {
            if (count($urls) > 1) $issues[] = ['affected_page' => implode(', ', $urls), 'issue_name' => 'Duplicate SEO Title', 'severity' => 'Critical', 'description' => 'Multiple pages share the same SEO title.', 'suggested_solution' => 'Assign a unique SEO title to each page.'];
        }
        foreach ($descMap as $dupDesc => $urls) {
            if (count($urls) > 1) $issues[] = ['affected_page' => implode(', ', $urls), 'issue_name' => 'Duplicate Meta Description', 'severity' => 'Warning', 'description' => 'Multiple pages share the same meta description.', 'suggested_solution' => 'Write distinct meta descriptions.'];
        }
        foreach ($images as $img) {
            if (trim((string)($img['alt_text'] ?? '')) === '') $issues[] = ['affected_page' => $img['associated_page'], 'issue_name' => 'Missing Image ALT Attribute', 'severity' => 'Warning', 'description' => "Image {$img['image_name']} has no ALT text.", 'suggested_solution' => 'Add descriptive ALT text in Image SEO.'];
            if ((int)$img['file_size_bytes'] > 512000) $issues[] = ['affected_page' => $img['associated_page'], 'issue_name' => 'Large Image File Size', 'severity' => 'Warning', 'description' => "Image {$img['image_name']} is over 500 KB.", 'suggested_solution' => 'Compress image to WebP.'];
        }
        if (!$sitemap) $issues[] = ['affected_page' => '/sitemap.xml', 'issue_name' => 'Missing XML Sitemap', 'severity' => 'Critical', 'description' => 'sitemap.xml has not been generated yet.', 'suggested_solution' => 'Click Regenerate Sitemap.'];
        if (stripos($robots, "Disallow: /\n") !== false) $issues[] = ['affected_page' => '/robots.txt', 'issue_name' => 'Robots.txt Blocks Entire Site', 'severity' => 'Critical', 'description' => 'robots.txt contains Disallow: /.', 'suggested_solution' => 'Allow / and disallow /admin/ and /api/.'];

        $totalPages = count($pages);
        $avgScore = $totalPages > 0 ? (int)round($totalScore / $totalPages) : 0;
        $critical = count(array_filter($issues, fn($i) => $i['severity'] === 'Critical'));
        $warning = count(array_filter($issues, fn($i) => $i['severity'] === 'Warning'));
        $info = count(array_filter($issues, fn($i) => $i['severity'] === 'Info'));
        $health = max(0, min(100, $avgScore - ($critical * 5)));

        return $this->repo->createAuditReport([
            'total_pages' => $totalPages,
            'total_issues' => count($issues),
            'critical_count' => $critical,
            'warning_count' => $warning,
            'info_count' => $info,
            'average_score' => $avgScore,
            'health_percentage' => $health,
        ], $issues);
    }

    public function generateSitemapXml(string $baseUrl): string
    {
        $base = rtrim($baseUrl, '/');
        $pages = $this->repo->getAllPages();
        $courses = (new CourseRepository())->getActive();
        $images = $this->repo->getImages();
        $imagesByPage = [];
        foreach ($images as $img) $imagesByPage[$img['associated_page']][] = $img;

        $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\" xmlns:image=\"http://www.google.com/schemas/sitemap-image/1.1\">\n";
        $urlCount = 0;
        $seen = [];

        foreach ($pages as $p) {
            if ((int)($p['include_in_sitemap'] ?? 1) !== 1 || ($p['status'] ?? 'active') !== 'active') continue;
            $loc = $base . ($p['page_url'] === '/' ? '/' : $p['page_url']);
            $seen[$loc] = true;
            $lastmod = !empty($p['updated_at']) ? date('Y-m-d', strtotime($p['updated_at'])) : date('Y-m-d');
            $xml .= "  <url>\n    <loc>" . htmlspecialchars($loc, ENT_XML1) . "</loc>\n    <lastmod>{$lastmod}</lastmod>\n    <changefreq>" . htmlspecialchars($p['sitemap_changefreq'] ?? 'weekly', ENT_XML1) . "</changefreq>\n    <priority>" . htmlspecialchars($p['sitemap_priority'] ?? '0.8', ENT_XML1) . "</priority>\n";
            foreach ($imagesByPage[$p['page_url']] ?? [] as $img) {
                $imgLoc = str_starts_with($img['image_url'], 'http') ? $img['image_url'] : ($base . '/' . ltrim($img['image_url'], '/'));
                $xml .= "    <image:image><image:loc>" . htmlspecialchars($imgLoc, ENT_XML1) . "</image:loc></image:image>\n";
            }
            $xml .= "  </url>\n";
            $urlCount++;
        }
        foreach ($courses as $c) {
            $loc = $base . '/courses/' . $c['id'];
            if (isset($seen[$loc])) continue;
            $xml .= "  <url>\n    <loc>" . htmlspecialchars($loc, ENT_XML1) . "</loc>\n    <lastmod>" . date('Y-m-d') . "</lastmod>\n    <changefreq>weekly</changefreq>\n    <priority>0.8</priority>\n  </url>\n";
            $urlCount++;
        }
        $xml .= "</urlset>\n";

        $this->repo->saveSitemap($base . '/sitemap.xml', $urlCount, $xml);
        @file_put_contents(dirname(__DIR__, 2) . '/public/sitemap.xml', $xml);
        return $xml;
    }

    public function syncImages(): int
    {
        SeoMigrationService::ensureTablesExist();
        $db = DatabaseService::getConnection();
        $publicDir = dirname(__DIR__, 2) . '/public';
        $count = 0;

        $sources = [
            ['sql' => "SELECT title AS label, image_url FROM hero_banners WHERE image_url IS NOT NULL AND image_url != ''", 'page' => '/'],
            ['sql' => "SELECT title AS label, image_url FROM courses WHERE image_url IS NOT NULL AND image_url != ''", 'page' => '/courses'],
            ['sql' => "SELECT student_name AS label, image_url FROM placed_students WHERE image_url IS NOT NULL AND image_url != ''", 'page' => '/placements'],
            ['sql' => "SELECT title AS label, image_url FROM success_stories WHERE image_url IS NOT NULL AND image_url != ''", 'page' => '/success-stories'],
            ['sql' => "SELECT title AS label, thumbnail_url AS image_url FROM culture_videos WHERE thumbnail_url IS NOT NULL AND thumbnail_url != ''", 'page' => '/'],
            ['sql' => "SELECT title AS label, image_url FROM gallery WHERE image_url IS NOT NULL AND image_url != ''", 'page' => '/gallery'],
        ];

        foreach ($sources as $src) {
            foreach ($db->query($src['sql'])->fetchAll(PDO::FETCH_ASSOC) as $r) {
                $url = $r['image_url'];
                $ext = strtolower(pathinfo(parse_url($url, PHP_URL_PATH) ?? $url, PATHINFO_EXTENSION));
                if (in_array($ext, ['mp4', 'webm', 'mov', 'm4v'], true) || str_contains($url, '/video/upload/')) continue;
                $bytes = 0;
                if (!str_starts_with($url, 'http')) {
                    $localPath = $publicDir . '/' . ltrim($url, '/');
                    if (file_exists($localPath)) $bytes = (int)filesize($localPath);
                }
                $this->repo->upsertImage([
                    'image_name' => basename(parse_url($url, PHP_URL_PATH) ?? $url) ?: ($r['label'] ?? 'image'),
                    'image_url' => $url,
                    'alt_text' => '',
                    'title_attr' => $r['label'] ?? '',
                    'file_size_bytes' => $bytes,
                    'associated_page' => $src['page'],
                ]);
                $count++;
            }
        }
        return $count;
    }

    public function validateRobots(string $content): ?string
    {
        if (trim($content) === '') return 'robots.txt content cannot be empty.';
        if (stripos($content, 'User-agent:') === false) return 'robots.txt must include at least one "User-agent:" directive.';
        return null;
    }

    public function detectRedirectConflict(string $oldUrl, string $newUrl, ?int $excludeId = null): ?string
    {
        if ($oldUrl === $newUrl) return 'Redirect loop detected: Old URL and New URL cannot be identical.';
        foreach ($this->repo->getRedirects() as $r) {
            if ($excludeId !== null && (int)$r['id'] === $excludeId) continue;
            if ($r['old_url'] === $oldUrl) return "Conflict: A redirect for {$oldUrl} already exists.";
            if ($r['old_url'] === $newUrl && $r['new_url'] === $oldUrl) return "Redirect loop detected between {$oldUrl} and {$newUrl}.";
        }
        return null;
    }
}
