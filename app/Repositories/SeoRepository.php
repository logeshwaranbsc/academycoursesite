<?php

namespace App\Repositories;

use App\Services\DatabaseService;
use App\Services\SeoMigrationService;
use PDO;

class SeoRepository
{
    private function db(): PDO
    {
        SeoMigrationService::ensureTablesExist();
        return DatabaseService::getConnection();
    }

    public function getDashboardStats(): array
    {
        $db = $this->db();
        $totalPages = (int)$db->query("SELECT COUNT(*) FROM seo_page_metadata")->fetchColumn();
        $indexedPages = (int)$db->query("SELECT COUNT(*) FROM seo_page_metadata WHERE LOWER(meta_robots) LIKE '%index%' AND LOWER(meta_robots) NOT LIKE '%noindex%'")->fetchColumn();
        $missingDescriptions = (int)$db->query("SELECT COUNT(*) FROM seo_page_metadata WHERE meta_description IS NULL OR TRIM(meta_description) = ''")->fetchColumn();
        $avgScore = (int)round((float)$db->query("SELECT COALESCE(AVG(seo_score), 0) FROM seo_page_metadata")->fetchColumn());
        $missingAlt = (int)$db->query("SELECT COUNT(*) FROM seo_image_metadata WHERE alt_text IS NULL OR TRIM(alt_text) = ''")->fetchColumn();

        $latestReport = $db->query("SELECT * FROM seo_audit_reports ORDER BY id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC) ?: null;
        $openIssuesCount = (int)$db->query("SELECT COUNT(*) FROM seo_audit_issues WHERE status = 'open'")->fetchColumn();
        $pagesWithIssues = (int)$db->query("SELECT COUNT(DISTINCT affected_page) FROM seo_audit_issues WHERE status = 'open'")->fetchColumn();
        $latestSitemap = $db->query("SELECT * FROM seo_sitemaps ORDER BY id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC) ?: null;
        $google = $this->getGoogleIntegration();

        $healthPct = $latestReport ? (int)$latestReport['health_percentage'] : max(0, min(100, $avgScore));

        return [
            'total_pages' => $totalPages,
            'indexed_pages' => $indexedPages,
            'pages_with_issues' => $pagesWithIssues,
            'open_issues' => $openIssuesCount,
            'missing_descriptions' => $missingDescriptions,
            'missing_alt_text' => $missingAlt,
            'average_score' => $avgScore,
            'health_percentage' => $healthPct,
            'last_audit_at' => $latestReport['created_at'] ?? null,
            'sitemap_updated_at' => $latestSitemap['last_generated'] ?? null,
            'google_status' => $google['connection_status'] ?? 'disconnected',
        ];
    }

    public function getGlobalSettings(): array
    {
        return $this->db()->query("SELECT * FROM seo_global_settings ORDER BY id ASC LIMIT 1")->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    public function saveGlobalSettings(array $data): void
    {
        $db = $this->db();
        $existing = $this->getGlobalSettings();
        $fields = [
            'website_name' => $data['website_name'] ?? 'Digital Teenz Academy',
            'website_title' => $data['website_title'] ?? 'Digital Teenz Academy',
            'default_meta_description' => $data['default_meta_description'] ?? '',
            'default_meta_keywords' => $data['default_meta_keywords'] ?? '',
            'canonical_url' => $data['canonical_url'] ?? '',
            'default_og_image' => $data['default_og_image'] ?? '',
            'default_robots' => $data['default_robots'] ?? 'index, follow',
            'gsc_verification_code' => $data['gsc_verification_code'] ?? '',
            'ga4_measurement_id' => $data['ga4_measurement_id'] ?? '',
            'gtm_id' => $data['gtm_id'] ?? '',
            'favicon_url' => $data['favicon_url'] ?? '',
        ];

        if ($existing) {
            $fields['id'] = $existing['id'];
            $db->prepare("
                UPDATE seo_global_settings SET
                    website_name = :website_name, website_title = :website_title,
                    default_meta_description = :default_meta_description, default_meta_keywords = :default_meta_keywords,
                    canonical_url = :canonical_url, default_og_image = :default_og_image,
                    default_robots = :default_robots, gsc_verification_code = :gsc_verification_code,
                    ga4_measurement_id = :ga4_measurement_id, gtm_id = :gtm_id,
                    favicon_url = :favicon_url, updated_at = CURRENT_TIMESTAMP
                WHERE id = :id
            ")->execute($fields);
        } else {
            $db->prepare("
                INSERT INTO seo_global_settings (website_name, website_title, default_meta_description, default_meta_keywords, canonical_url, default_og_image, default_robots, gsc_verification_code, ga4_measurement_id, gtm_id, favicon_url)
                VALUES (:website_name, :website_title, :default_meta_description, :default_meta_keywords, :canonical_url, :default_og_image, :default_robots, :gsc_verification_code, :ga4_measurement_id, :gtm_id, :favicon_url)
            ")->execute($fields);
        }
    }

    public function getPages(string $search = '', string $status = '', string $sort = 'id', string $dir = 'ASC', int $page = 1, int $perPage = 15): array
    {
        $db = $this->db();
        $allowedSort = ['id', 'page_name', 'page_url', 'seo_score', 'status', 'updated_at'];
        $sortCol = in_array($sort, $allowedSort, true) ? $sort : 'id';
        $sortDir = strtoupper($dir) === 'DESC' ? 'DESC' : 'ASC';

        $where = [];
        $params = [];
        if ($search !== '') {
            $where[] = "(page_name LIKE :q OR page_url LIKE :q OR seo_title LIKE :q OR focus_keyword LIKE :q)";
            $params[':q'] = "%{$search}%";
        }
        if ($status !== '') {
            $where[] = "status = :status";
            $params[':status'] = $status;
        }
        $whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

        $countStmt = $db->prepare("SELECT COUNT(*) FROM seo_page_metadata {$whereSql}");
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        $offset = ($page - 1) * $perPage;
        $stmt = $db->prepare("SELECT * FROM seo_page_metadata {$whereSql} ORDER BY {$sortCol} {$sortDir} LIMIT {$perPage} OFFSET {$offset}");
        $stmt->execute($params);

        return [
            'data' => $stmt->fetchAll(PDO::FETCH_ASSOC),
            'total' => $total,
            'current_page' => $page,
            'last_page' => max(1, (int)ceil($total / $perPage)),
        ];
    }

    public function getAllPages(): array
    {
        return $this->db()->query("SELECT * FROM seo_page_metadata ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCustomPages(): array
    {
        return $this->db()->query("SELECT * FROM seo_page_metadata WHERE page_sections_json IS NOT NULL AND TRIM(page_sections_json) != '' ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findPageById(int $id): ?array
    {
        $stmt = $this->db()->prepare("SELECT * FROM seo_page_metadata WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function findPageByUrl(string $url): ?array
    {
        $stmt = $this->db()->prepare("SELECT * FROM seo_page_metadata WHERE page_url = :url AND status = 'active' LIMIT 1");
        $stmt->execute([':url' => $url]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function createPage(array $data): int
    {
        $this->db()->prepare("
            INSERT INTO seo_page_metadata (
                page_name, page_url, seo_title, meta_description, meta_keywords, focus_keyword, secondary_keywords,
                canonical_url, meta_robots, og_title, og_description, og_image,
                twitter_title, twitter_description, twitter_image, custom_header_scripts, page_sections_json,
                seo_score, status, include_in_sitemap, sitemap_priority, sitemap_changefreq
            ) VALUES (
                :page_name, :page_url, :seo_title, :meta_description, :meta_keywords, :focus_keyword, :secondary_keywords,
                :canonical_url, :meta_robots, :og_title, :og_description, :og_image,
                :twitter_title, :twitter_description, :twitter_image, :custom_header_scripts, :page_sections_json,
                :seo_score, :status, :include_in_sitemap, :sitemap_priority, :sitemap_changefreq
            )
        ")->execute($data);
        return (int)$this->db()->lastInsertId();
    }

    public function updatePage(int $id, array $data): bool
    {
        $data['id'] = $id;
        return $this->db()->prepare("
            UPDATE seo_page_metadata SET
                page_name = :page_name, page_url = :page_url, seo_title = :seo_title, meta_description = :meta_description,
                meta_keywords = :meta_keywords, focus_keyword = :focus_keyword, secondary_keywords = :secondary_keywords,
                canonical_url = :canonical_url, meta_robots = :meta_robots,
                og_title = :og_title, og_description = :og_description, og_image = :og_image,
                twitter_title = :twitter_title, twitter_description = :twitter_description, twitter_image = :twitter_image,
                custom_header_scripts = :custom_header_scripts, page_sections_json = :page_sections_json, seo_score = :seo_score, status = :status,
                include_in_sitemap = :include_in_sitemap, sitemap_priority = :sitemap_priority, sitemap_changefreq = :sitemap_changefreq,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id
        ")->execute($data);
    }

    public function updatePageSitemapConfig(int $id, int $include, string $priority, string $changefreq): bool
    {
        return $this->db()->prepare("UPDATE seo_page_metadata SET include_in_sitemap = ?, sitemap_priority = ?, sitemap_changefreq = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?")
            ->execute([$include, $priority, $changefreq, $id]);
    }

    public function deletePage(int $id): bool
    {
        return $this->db()->prepare("DELETE FROM seo_page_metadata WHERE id = ?")->execute([$id]);
    }

    public function createAuditReport(array $summary, array $issues): int
    {
        $db = $this->db();
        $db->prepare("
            INSERT INTO seo_audit_reports (total_pages, total_issues, critical_count, warning_count, info_count, average_score, health_percentage)
            VALUES (:total_pages, :total_issues, :critical_count, :warning_count, :info_count, :average_score, :health_percentage)
        ")->execute($summary);
        $reportId = (int)$db->lastInsertId();

        $db->exec("DELETE FROM seo_audit_issues WHERE status = 'open'");
        $issueStmt = $db->prepare("
            INSERT INTO seo_audit_issues (report_id, page_id, affected_page, issue_name, severity, description, suggested_solution, status)
            VALUES (:report_id, :page_id, :affected_page, :issue_name, :severity, :description, :suggested_solution, 'open')
        ");
        foreach ($issues as $issue) {
            $issueStmt->execute([
                ':report_id' => $reportId,
                ':page_id' => $issue['page_id'] ?? null,
                ':affected_page' => $issue['affected_page'],
                ':issue_name' => $issue['issue_name'],
                ':severity' => $issue['severity'],
                ':description' => $issue['description'],
                ':suggested_solution' => $issue['suggested_solution'],
            ]);
        }

        $db->prepare("INSERT INTO seo_audit_history (report_id, action_summary, average_score, total_issues) VALUES (?, ?, ?, ?)")
            ->execute([$reportId, 'Full SEO Audit Completed', $summary['average_score'], $summary['total_issues']]);

        return $reportId;
    }

    public function getAuditIssues(string $severity = '', string $page = '', string $status = ''): array
    {
        $db = $this->db();
        $where = [];
        $params = [];
        if ($severity !== '') { $where[] = "severity = :severity"; $params[':severity'] = $severity; }
        if ($page !== '') { $where[] = "affected_page = :page"; $params[':page'] = $page; }
        if ($status !== '') { $where[] = "status = :status"; $params[':status'] = $status; }
        $whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';
        $stmt = $db->prepare("SELECT * FROM seo_audit_issues {$whereSql} ORDER BY CASE severity WHEN 'Critical' THEN 1 WHEN 'Warning' THEN 2 ELSE 3 END, id DESC");
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateIssueStatus(int $id, string $status): bool
    {
        return $this->db()->prepare("UPDATE seo_audit_issues SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?")->execute([$status, $id]);
    }

    public function getAuditHistory(int $limit = 10): array
    {
        $stmt = $this->db()->prepare("SELECT * FROM seo_audit_history ORDER BY id DESC LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLatestSitemap(): ?array
    {
        return $this->db()->query("SELECT * FROM seo_sitemaps ORDER BY id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function saveSitemap(string $url, int $totalUrls, string $xml): void
    {
        $db = $this->db();
        $existing = $this->getLatestSitemap();
        if ($existing) {
            $db->prepare("UPDATE seo_sitemaps SET sitemap_url = ?, total_urls = ?, xml_content = ?, last_generated = CURRENT_TIMESTAMP, updated_at = CURRENT_TIMESTAMP WHERE id = ?")
                ->execute([$url, $totalUrls, $xml, $existing['id']]);
        } else {
            $db->prepare("INSERT INTO seo_sitemaps (sitemap_url, total_urls, xml_content, last_generated) VALUES (?, ?, ?, CURRENT_TIMESTAMP)")
                ->execute([$url, $totalUrls, $xml]);
        }
    }

    public function getRobots(): string
    {
        $row = $this->db()->query("SELECT content FROM seo_robots_settings ORDER BY id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        return $row['content'] ?? "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /api/";
    }

    public function saveRobots(string $content): void
    {
        $db = $this->db();
        $existing = $db->query("SELECT id FROM seo_robots_settings ORDER BY id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        if ($existing) {
            $db->prepare("UPDATE seo_robots_settings SET content = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?")->execute([$content, $existing['id']]);
        } else {
            $db->prepare("INSERT INTO seo_robots_settings (content, status) VALUES (?, 'active')")->execute([$content]);
        }
    }

    public function getSchemas(): array
    {
        return $this->db()->query("SELECT * FROM seo_schema_markup ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getActiveSchemasForPage(string $path): array
    {
        $stmt = $this->db()->prepare("SELECT * FROM seo_schema_markup WHERE is_enabled = 1 AND (page_url = '*' OR page_url = :path) ORDER BY id ASC");
        $stmt->execute([':path' => $path]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createSchema(array $data): int
    {
        $this->db()->prepare("INSERT INTO seo_schema_markup (name, schema_type, page_url, json_ld, is_enabled) VALUES (:name, :schema_type, :page_url, :json_ld, :is_enabled)")->execute($data);
        return (int)$this->db()->lastInsertId();
    }

    public function toggleSchema(int $id): bool
    {
        return $this->db()->prepare("UPDATE seo_schema_markup SET is_enabled = CASE WHEN is_enabled = 1 THEN 0 ELSE 1 END, updated_at = CURRENT_TIMESTAMP WHERE id = ?")->execute([$id]);
    }

    public function deleteSchema(int $id): bool
    {
        return $this->db()->prepare("DELETE FROM seo_schema_markup WHERE id = ?")->execute([$id]);
    }

    public function getImages(string $pageFilter = '', string $issueFilter = ''): array
    {
        $db = $this->db();
        $where = [];
        $params = [];
        if ($pageFilter !== '') { $where[] = "associated_page = :page"; $params[':page'] = $pageFilter; }
        if ($issueFilter === 'missing_alt') { $where[] = "(alt_text IS NULL OR TRIM(alt_text) = '')"; }
        elseif ($issueFilter === 'large') { $where[] = "file_size_bytes > 512000"; }
        $whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';
        $stmt = $db->prepare("SELECT * FROM seo_image_metadata {$whereSql} ORDER BY id DESC");
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function upsertImage(array $data): void
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT id, alt_text FROM seo_image_metadata WHERE image_url = ? LIMIT 1");
        $stmt->execute([$data['image_url']]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing) {
            $alt = !empty($existing['alt_text']) ? $existing['alt_text'] : ($data['alt_text'] ?? '');
            $status = trim((string)$alt) === '' ? 'missing_alt' : ($data['file_size_bytes'] > 512000 ? 'large_file' : 'ok');
            $db->prepare("UPDATE seo_image_metadata SET image_name = ?, file_size_bytes = ?, associated_page = ?, status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?")
                ->execute([$data['image_name'], $data['file_size_bytes'], $data['associated_page'], $status, $existing['id']]);
        } else {
            $status = trim((string)($data['alt_text'] ?? '')) === '' ? 'missing_alt' : ($data['file_size_bytes'] > 512000 ? 'large_file' : 'ok');
            $db->prepare("INSERT INTO seo_image_metadata (image_name, image_url, alt_text, title_attr, file_size_bytes, associated_page, status) VALUES (?, ?, ?, ?, ?, ?, ?)")
                ->execute([$data['image_name'], $data['image_url'], $data['alt_text'] ?? '', $data['title_attr'] ?? '', $data['file_size_bytes'], $data['associated_page'], $status]);
        }
    }

    public function updateImageMeta(int $id, string $altText, string $titleAttr): bool
    {
        $db = $this->db();
        $row = $db->prepare("SELECT file_size_bytes FROM seo_image_metadata WHERE id = ?");
        $row->execute([$id]);
        $bytes = (int)$row->fetchColumn();
        $status = trim($altText) === '' ? 'missing_alt' : ($bytes > 512000 ? 'large_file' : 'ok');
        return $db->prepare("UPDATE seo_image_metadata SET alt_text = ?, title_attr = ?, status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?")
            ->execute([$altText, $titleAttr, $status, $id]);
    }

    public function getRedirects(string $search = ''): array
    {
        $db = $this->db();
        if ($search !== '') {
            $stmt = $db->prepare("SELECT * FROM seo_redirects WHERE old_url LIKE :q OR new_url LIKE :q ORDER BY id DESC");
            $stmt->execute([':q' => "%{$search}%"]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return $db->query("SELECT * FROM seo_redirects ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findActiveRedirect(string $oldUrl): ?array
    {
        $stmt = $this->db()->prepare("SELECT * FROM seo_redirects WHERE old_url = :old AND status = 'active' LIMIT 1");
        $stmt->execute([':old' => $oldUrl]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function createRedirect(array $data): int
    {
        $this->db()->prepare("INSERT INTO seo_redirects (old_url, new_url, redirect_type, status) VALUES (:old_url, :new_url, :redirect_type, :status)")->execute($data);
        return (int)$this->db()->lastInsertId();
    }

    public function deleteRedirect(int $id): bool
    {
        return $this->db()->prepare("DELETE FROM seo_redirects WHERE id = ?")->execute([$id]);
    }

    public function getGoogleIntegration(): array
    {
        return $this->db()->query("SELECT * FROM seo_google_integrations ORDER BY id ASC LIMIT 1")->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    public function saveGoogleIntegration(array $data): void
    {
        $db = $this->db();
        $existing = $this->getGoogleIntegration();
        $hasCreds = !empty($data['oauth_client_id']) && !empty($data['oauth_client_secret']) && !empty($data['oauth_refresh_token']);
        $status = $hasCreds ? 'connected' : (!empty($data['ga4_measurement_id']) || !empty($data['gsc_verification_code']) ? 'partial' : 'disconnected');

        $fields = [
            'gsc_property_url' => $data['gsc_property_url'] ?? '',
            'gsc_verification_code' => $data['gsc_verification_code'] ?? '',
            'ga4_measurement_id' => $data['ga4_measurement_id'] ?? '',
            'gtm_id' => $data['gtm_id'] ?? '',
            'oauth_client_id' => $data['oauth_client_id'] ?? '',
            'oauth_client_secret' => $data['oauth_client_secret'] ?? '',
            'oauth_refresh_token' => $data['oauth_refresh_token'] ?? '',
            'connection_status' => $status,
        ];

        if ($existing) {
            $fields['id'] = $existing['id'];
            $db->prepare("
                UPDATE seo_google_integrations SET
                    gsc_property_url = :gsc_property_url, gsc_verification_code = :gsc_verification_code,
                    ga4_measurement_id = :ga4_measurement_id, gtm_id = :gtm_id,
                    oauth_client_id = :oauth_client_id, oauth_client_secret = :oauth_client_secret,
                    oauth_refresh_token = :oauth_refresh_token, connection_status = :connection_status,
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = :id
            ")->execute($fields);
        } else {
            $db->prepare("
                INSERT INTO seo_google_integrations (gsc_property_url, gsc_verification_code, ga4_measurement_id, gtm_id, oauth_client_id, oauth_client_secret, oauth_refresh_token, connection_status)
                VALUES (:gsc_property_url, :gsc_verification_code, :ga4_measurement_id, :gtm_id, :oauth_client_id, :oauth_client_secret, :oauth_refresh_token, :connection_status)
            ")->execute($fields);
        }
    }

    public function getHomepageSections(): array
    {
        return $this->db()->query("SELECT * FROM seo_homepage_sections ORDER BY sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function saveHomepageSections(array $orders, array $enabledIds): void
    {
        $db = $this->db();
        $stmt = $db->prepare("UPDATE seo_homepage_sections SET sort_order = ?, is_enabled = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
        foreach ($orders as $id => $order) {
            $isEnabled = in_array((string)$id, $enabledIds, true) ? 1 : 0;
            $stmt->execute([(int)$order, $isEnabled, (int)$id]);
        }
    }
}
