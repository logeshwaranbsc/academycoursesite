<?php

namespace App\Services;

use PDO;

class SeoMigrationService
{
    private static bool $checked = false;

    public static function ensureTablesExist(): void
    {
        if (self::$checked) {
            return;
        }
        self::$checked = true;

        $pdo = DatabaseService::getConnection();
        $exists = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='seo_page_metadata'")->fetch();

        if (!$exists) {
            $schemaFile = dirname(__DIR__, 2) . '/database/seo_schema_sqlite.sql';
            if (file_exists($schemaFile)) {
                $pdo->exec(file_get_contents($schemaFile));
            }
        }

        // Ensure page_sections_json column exists on seo_page_metadata
        $cols = $pdo->query("PRAGMA table_info(seo_page_metadata)")->fetchAll(PDO::FETCH_COLUMN, 1);
        if (is_array($cols) && !in_array('page_sections_json', $cols, true)) {
            $pdo->exec("ALTER TABLE seo_page_metadata ADD COLUMN page_sections_json TEXT");
        }

        $secExists = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='seo_homepage_sections'")->fetch();
        if (!$secExists) {
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS seo_homepage_sections (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    section_key VARCHAR(60) NOT NULL UNIQUE,
                    section_label VARCHAR(120) NOT NULL,
                    sort_order INTEGER NOT NULL DEFAULT 0,
                    is_enabled INTEGER NOT NULL DEFAULT 1,
                    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
                );
            ");
        }

        self::seedDefaults($pdo);
    }

    private static function seedDefaults(PDO $pdo): void
    {
        if ((int)$pdo->query("SELECT COUNT(*) FROM seo_global_settings")->fetchColumn() === 0) {
            $stmt = $pdo->prepare("INSERT INTO seo_global_settings (website_name, website_title, default_meta_description, default_meta_keywords, canonical_url, default_robots, favicon_url) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                'Digital Teenz Academy',
                'Digital Teenz Academy — Best Digital Marketing & Career Training Institute',
                'Digital Teenz Academy offers industry-relevant Digital Marketing, SEO, Google Ads, Social Media, and Performance Marketing courses with 100% practical training and placement support.',
                'digital marketing course, seo training, google ads course, social media marketing, digital teenz academy',
                'https://digitalteenzacademy.com',
                'index, follow',
                '/assets/images/favicon.svg',
            ]);
        }

        if ((int)$pdo->query("SELECT COUNT(*) FROM seo_page_metadata")->fetchColumn() === 0) {
            $defaultPages = [
                ['Home', '/', 'Digital Teenz Academy — Build Your Career With Confidence', 'Master Digital Marketing, SEO, Google Ads, and Performance Marketing with hands-on live projects and dedicated placement support at Digital Teenz Academy.', 'digital marketing academy', 'seo training, google ads, placement support', '0.9', 'daily'],
                ['About Us', '/about', 'About Digital Teenz Academy — Our Mission & Mentors', 'Learn about Digital Teenz Academy, our practical training methodology, industry mentors, and 120+ corporate hiring partners.', 'about digital teenz academy', 'career training institute, digital marketing mentors', '0.8', 'monthly'],
                ['Digital Marketing Course', '/courses/digital-marketing', 'AI-Powered Digital Marketing Course | Digital Teenz Academy', 'Comprehensive Digital Marketing certification covering SEO, SEM, Social Media, Content Marketing, and Analytics with live client campaigns.', 'digital marketing course', 'digital marketing certification, practical training', '0.9', 'weekly'],
                ['SEO Course', '/courses/seo', 'Advanced SEO Training Course | Digital Teenz Academy', 'Master technical SEO, keyword research, on-page optimization, link building, and Google Search Console analytics.', 'seo course', 'search engine optimization training, technical seo', '0.8', 'weekly'],
                ['Google Ads Course', '/courses/google-ads', 'Google Ads & PPC Mastery Course | Digital Teenz Academy', 'Learn Search, Display, Shopping, and YouTube Ads with real campaign budgeting, bidding strategies, and conversion tracking.', 'google ads course', 'ppc training, sem certification', '0.8', 'weekly'],
                ['Social Media Marketing Course', '/courses/social-media-marketing', 'Social Media Marketing Course | Digital Teenz Academy', 'Build high-converting campaigns across Instagram, Facebook, LinkedIn, and YouTube with content calendars and paid social strategies.', 'social media marketing course', 'smm training, instagram marketing', '0.8', 'weekly'],
                ['Content Marketing Course', '/courses/content-marketing', 'Content Marketing & Copywriting Course | Digital Teenz Academy', 'Create persuasive copy, SEO blogs, video scripts, and brand storytelling funnels that drive organic traffic and leads.', 'content marketing course', 'copywriting course, content strategy', '0.8', 'weekly'],
                ['Performance Marketing Course', '/courses/performance-marketing', 'Performance Marketing Course | Digital Teenz Academy', 'Scale ROI with Meta Ads, Google Ads, attribution modeling, landing page optimization, and funnel analytics.', 'performance marketing course', 'paid media training, roas optimization', '0.8', 'weekly'],
                ['Course Curriculum', '/courses', 'Industry-Aligned Courses & Curriculum | Digital Teenz Academy', 'Explore our complete catalog of Digital Marketing and technology programs with hands-on capstone projects.', 'digital marketing curriculum', 'course catalog, syllabus', '0.9', 'weekly'],
                ['Student Testimonials', '/testimonials', 'Student Reviews & Testimonials | Digital Teenz Academy', 'Read verified reviews and watch video testimonials from Digital Teenz Academy graduates working at top companies.', 'student testimonials', 'digital teenz reviews, alumni feedback', '0.7', 'weekly'],
                ['Placement Assistance', '/placements', 'Student Placements & Hiring Partners | Digital Teenz Academy', 'See where Digital Teenz Academy alumni are placed and explore our dedicated career and interview preparation support.', 'placement assistance', 'placed students, digital marketing jobs', '0.8', 'weekly'],
                ['Student Success Stories', '/success-stories', 'Student Success Stories | Digital Teenz Academy', 'Watch real transformation stories of students who launched high-growth careers through Digital Teenz Academy.', 'student success stories', 'career transformation, alumni stories', '0.8', 'weekly'],
                ['Blog', '/blog', 'Digital Marketing Blog & Career Guides | Digital Teenz Academy', 'Stay updated with the latest SEO trends, Google Ads strategies, and digital marketing career insights.', 'digital marketing blog', 'seo tips, marketing guides', '0.7', 'daily'],
                ['Contact Us', '/contact', 'Contact Digital Teenz Academy — Book Free Counselling', 'Visit our campus, call our admissions desk, or submit an enquiry to schedule a free demo session.', 'contact digital teenz academy', 'admissions enquiry, free counselling', '0.8', 'monthly'],
                ['Admission / Enquiry', '/enquiry', 'Admissions & Course Enquiry | Digital Teenz Academy', 'Apply for upcoming batches at Digital Teenz Academy and speak with an experienced career counselor.', 'digital teenz admission', 'course enquiry, batch registration', '0.8', 'monthly'],
            ];

            $ins = $pdo->prepare("
                INSERT INTO seo_page_metadata
                (page_name, page_url, seo_title, meta_description, focus_keyword, secondary_keywords, meta_robots, og_title, og_description, twitter_title, twitter_description, seo_score, status, sitemap_priority, sitemap_changefreq)
                VALUES (?, ?, ?, ?, ?, ?, 'index, follow', ?, ?, ?, ?, 85, 'active', ?, ?)
            ");
            foreach ($defaultPages as $p) {
                $ins->execute([$p[0], $p[1], $p[2], $p[3], $p[4], $p[5], $p[2], $p[3], $p[2], $p[3], $p[6], $p[7]]);
            }
        }

        if ((int)$pdo->query("SELECT COUNT(*) FROM seo_robots_settings")->fetchColumn() === 0) {
            $defaultRobots = "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /api/\n\nSitemap: https://digitalteenzacademy.com/sitemap.xml";
            $pdo->prepare("INSERT INTO seo_robots_settings (content, status) VALUES (?, 'active')")->execute([$defaultRobots]);
        }

        if ((int)$pdo->query("SELECT COUNT(*) FROM seo_schema_markup")->fetchColumn() === 0) {
            $orgSchema = json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'EducationalOrganization',
                'name' => 'Digital Teenz Academy',
                'url' => 'https://digitalteenzacademy.com',
                'description' => 'Career-focused Digital Marketing & Technology Training Institute.',
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

            $pdo->prepare("INSERT INTO seo_schema_markup (name, schema_type, page_url, json_ld, is_enabled) VALUES (?, ?, ?, ?, 1)")
                ->execute(['Digital Teenz Academy Organization', 'EducationalOrganization', '*', $orgSchema]);
        }

        if ((int)$pdo->query("SELECT COUNT(*) FROM seo_google_integrations")->fetchColumn() === 0) {
            $pdo->exec("INSERT INTO seo_google_integrations (connection_status) VALUES ('disconnected')");
        }

        if ((int)$pdo->query("SELECT COUNT(*) FROM seo_homepage_sections")->fetchColumn() === 0) {
            $defaultSections = [
                ['hero-slider', 'Hero Banner Slider', 1],
                ['placements-grid', 'Placed Students (Marquee)', 2],
                ['success-stories-grid', 'Our Success Stories (Video Reels)', 3],
                ['testimonials-grid', 'Video Testimonials & Reviews', 4],
                ['courses-grid', 'Course Catalog Grid', 5],
                ['highlights', '4 Pillars Highlights', 6],
                ['culture-videos-grid', 'Life & Culture Collage', 7],
                ['gallery-grid', 'Campus Photo Gallery', 8],
                ['batches-table', 'Upcoming Course Batches', 9],
                ['why-choose-us', 'Why Choose Us & Stats', 10],
                ['enquiry-form', 'Course Enquiry & Counselling Form', 11],
            ];
            $insSec = $pdo->prepare("INSERT INTO seo_homepage_sections (section_key, section_label, sort_order, is_enabled) VALUES (?, ?, ?, 1)");
            foreach ($defaultSections as $s) {
                $insSec->execute($s);
            }
        }

        // Seed sample custom page if not already present (or upgrade legacy schema)
        $sampleUrl = '/best-digitalmarketing-courses-in-coimbatore';
        $checkSample = $pdo->prepare("SELECT id, page_sections_json FROM seo_page_metadata WHERE page_url = ? LIMIT 1");
        $checkSample->execute([$sampleUrl]);
        $existingSample = $checkSample->fetch(PDO::FETCH_ASSOC);

        if (!$existingSample) {
            $sampleSections = \App\Controllers\Admin\SeoController::defaultPageSections();
            $sampleSections[0]['data']['badge'] = 'Coimbatore Campus • Live Practical Training';
            $sampleSections[0]['data']['headline'] = 'Best Digital Marketing Courses in Coimbatore';
            $sampleSections[0]['data']['subheadline'] = 'Join Digital Teenz Academy in Coimbatore to master AI-Powered Digital Marketing, SEO, Google Ads, and Performance Marketing with live client projects and 100% placement support.';

            $pdo->prepare("
                INSERT INTO seo_page_metadata
                (page_name, page_url, seo_title, meta_description, focus_keyword, secondary_keywords, meta_robots, og_title, og_description, twitter_title, twitter_description, page_sections_json, seo_score, status, sitemap_priority, sitemap_changefreq)
                VALUES (?, ?, ?, ?, ?, ?, 'index, follow', ?, ?, ?, ?, ?, 90, 'active', '0.9', 'weekly')
            ")->execute([
                'Best Digital Marketing Courses in Coimbatore',
                $sampleUrl,
                'Best Digital Marketing Courses in Coimbatore | Digital Teenz Academy',
                'Looking for the best digital marketing courses in Coimbatore? Learn SEO, Google Ads, Meta Ads, and AI marketing with live projects and placement support at Digital Teenz Academy.',
                'best digital marketing courses in coimbatore',
                'digital marketing training coimbatore, seo course coimbatore, ppc training coimbatore',
                'Best Digital Marketing Courses in Coimbatore | Digital Teenz Academy',
                'Learn SEO, Google Ads, Meta Ads, and AI marketing with live projects and placement support in Coimbatore.',
                'Best Digital Marketing Courses in Coimbatore | Digital Teenz Academy',
                'Learn SEO, Google Ads, Meta Ads, and AI marketing with live projects and placement support in Coimbatore.',
                json_encode($sampleSections, JSON_UNESCAPED_UNICODE),
            ]);
        } elseif (str_contains((string)($existingSample['page_sections_json'] ?? ''), '"promo_banner"')) {
            $sampleSections = \App\Controllers\Admin\SeoController::defaultPageSections();
            $sampleSections[0]['data']['badge'] = 'Coimbatore Campus • Live Practical Training';
            $sampleSections[0]['data']['headline'] = 'Best Digital Marketing Courses in Coimbatore';
            $sampleSections[0]['data']['subheadline'] = 'Join Digital Teenz Academy in Coimbatore to master AI-Powered Digital Marketing, SEO, Google Ads, and Performance Marketing with live client projects and 100% placement support.';

            $pdo->prepare("UPDATE seo_page_metadata SET page_sections_json = ? WHERE id = ?")
                ->execute([json_encode($sampleSections, JSON_UNESCAPED_UNICODE), (int)$existingSample['id']]);
        }
    }
}
