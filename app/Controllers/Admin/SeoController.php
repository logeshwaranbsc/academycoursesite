<?php

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Repositories\BatchRepository;
use App\Repositories\CourseRepository;
use App\Repositories\CultureVideoRepository;
use App\Repositories\GalleryRepository;
use App\Repositories\HeroBannerRepository;
use App\Repositories\PlacementRepository;
use App\Repositories\SeoRepository;
use App\Repositories\SuccessStoryRepository;
use App\Repositories\TestimonialRepository;
use App\Services\ImageUploadService;
use App\Services\SeoService;

class SeoController
{
    private SeoRepository $repo;
    private SeoService $service;

    public function __construct()
    {
        $this->repo = new SeoRepository();
        $this->service = new SeoService();
    }

    public function index(Request $request): Response
    {
        $allPages = $this->repo->getCustomPages();
        $isNewMode = $request->input('mode') === 'new' || empty($allPages);
        $requestedId = (int)$request->input('page_id', 0);

        $selectedPage = null;
        if (!$isNewMode && !empty($allPages)) {
            if ($requestedId > 0) {
                foreach ($allPages as $p) {
                    if ((int)$p['id'] === $requestedId) {
                        $selectedPage = $p;
                        break;
                    }
                }
            }
            if ($selectedPage === null) {
                $selectedPage = $allPages[0];
            }
        }

        $defaultSections = self::defaultPageSections();
        $pageSections = $defaultSections;
        if (!$isNewMode && !empty($selectedPage['page_sections_json'])) {
            $decoded = json_decode((string)$selectedPage['page_sections_json'], true);
            if (is_array($decoded) && !empty($decoded)) {
                $pageSections = $decoded;
                $hasCtaBlocks = false;
                foreach ($pageSections as $s) {
                    if (($s['key'] ?? '') === 'cta_blocks') {
                        $hasCtaBlocks = true;
                        break;
                    }
                }
                if (!$hasCtaBlocks) {
                    foreach ($defaultSections as $ds) {
                        if ($ds['key'] === 'cta_blocks') {
                            array_splice($pageSections, min(5, count($pageSections)), 0, [$ds]);
                            break;
                        }
                    }
                }
                $defaultByKey = [];
                foreach ($defaultSections as $ds) {
                    $defaultByKey[$ds['key']] = $ds;
                }
                foreach ($pageSections as &$ps) {
                    $k = $ps['key'] ?? '';
                    if (in_array($k, ['highlights', 'why_choose_us'], true) && empty($ps['data']) && isset($defaultByKey[$k])) {
                        $ps['data'] = $defaultByKey[$k]['data'];
                    }
                }
                unset($ps);
            }
        }

        return new Response(View::render('admin.seo.index', [
            'title' => 'Page Builder & Customization — Digital Teenz Academy Admin',
            'currentNav' => 'seo',
            'allPages' => $allPages,
            'selectedPage' => $selectedPage,
            'isNewMode' => $isNewMode,
            'global' => $this->repo->getGlobalSettings(),
            'homepageSections' => $this->repo->getHomepageSections(),
            'pageSections' => $pageSections,
            'defaultSections' => $defaultSections,
            'mediaLibrary' => $this->loadMediaLibrary(),
        ], 'admin-layout'));
    }

    public function uploadImage(Request $request): Response
    {
        $file = $request->file('image');
        if (!$file || empty($file['tmp_name'])) {
            return Response::json(['error' => 'No file provided.'], 422);
        }

        $ext = strtolower(pathinfo((string)($file['name'] ?? ''), PATHINFO_EXTENSION));
        if (in_array($ext, ['mp4', 'webm', 'mov', 'm4v'], true)) {
            if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                return Response::json(['error' => 'Video upload error code: ' . ($file['error'] ?? 'UNKNOWN')], 422);
            }
            $baseDir = dirname(__DIR__, 3) . '/public/uploads/settings';
            if (!is_dir($baseDir)) {
                mkdir($baseDir, 0755, true);
            }
            $filename = bin2hex(random_bytes(16)) . '.' . $ext;
            $dest = $baseDir . DIRECTORY_SEPARATOR . $filename;
            if (!move_uploaded_file($file['tmp_name'], $dest) && !copy($file['tmp_name'], $dest)) {
                return Response::json(['error' => 'Failed to save uploaded video.'], 500);
            }
            $path = 'uploads/settings/' . $filename;
            return Response::json(['url' => $path, 'full_url' => upload_url($path), 'type' => 'video']);
        }

        try {
            $uploader = new ImageUploadService();
            $path = $uploader->upload($file, 'settings');
            return Response::json(['url' => $path, 'full_url' => upload_url($path), 'type' => 'image']);
        } catch (\Throwable $e) {
            return Response::json(['error' => $e->getMessage()], 422);
        }
    }

    private function loadMediaLibrary(): array
    {
        $safe = static function (callable $fn): array {
            try {
                return (array)$fn();
            } catch (\Throwable $ignored) {
                return [];
            }
        };

        return [
            'banners' => $safe(fn() => (new HeroBannerRepository())->getActive()),
            'placements' => $safe(fn() => (new PlacementRepository())->getActive()),
            'success_stories' => $safe(fn() => (new SuccessStoryRepository())->getActive()),
            'testimonials' => $safe(fn() => (new TestimonialRepository())->getActive()),
            'courses' => $safe(fn() => (new CourseRepository())->getActive()),
            'culture_videos' => $safe(fn() => (new CultureVideoRepository())->getActive()),
            'gallery' => $safe(fn() => (new GalleryRepository())->getActive()),
            'batches' => $safe(fn() => (new BatchRepository())->getUpcomingActive()),
        ];
    }

    public function saveSections(Request $request): Response
    {
        $orders = (array)$request->input('orders', []);
        $enabled = array_map('strval', (array)$request->input('enabled', []));
        $this->repo->saveHomepageSections($orders, $enabled);
        flash('success', 'Homepage section order and visibility updated.');
        $pageId = (int)$request->input('page_id', 0);
        return Response::redirect($pageId > 0 ? "/admin/seo?page_id={$pageId}" : '/admin/seo');
    }

    public function saveGlobal(Request $request): Response
    {
        $websiteName = trim((string)$request->input('website_name'));
        $websiteTitle = trim((string)$request->input('website_title'));
        if ($websiteName === '' || $websiteTitle === '') {
            flash('error', 'Website Name and Website Title are required.', 'error');
            return Response::redirect('/admin/seo#sec-global');
        }

        $this->repo->saveGlobalSettings([
            'website_name' => $websiteName,
            'website_title' => $websiteTitle,
            'default_meta_description' => trim((string)$request->input('default_meta_description')),
            'default_meta_keywords' => trim((string)$request->input('default_meta_keywords')),
            'canonical_url' => trim((string)$request->input('canonical_url')),
            'default_og_image' => trim((string)$request->input('default_og_image')),
            'default_robots' => trim((string)$request->input('default_robots', 'index, follow')),
            'gsc_verification_code' => trim((string)$request->input('gsc_verification_code')),
            'ga4_measurement_id' => trim((string)$request->input('ga4_measurement_id')),
            'gtm_id' => trim((string)$request->input('gtm_id')),
            'favicon_url' => trim((string)$request->input('favicon_url')),
        ]);

        flash('success', 'Global SEO settings saved.');
        return Response::redirect('/admin/seo#sec-global');
    }

    public function storePage(Request $request): Response
    {
        $payload = $this->extractPagePayload($request);
        if ($payload['page_name'] === '' || $payload['page_url'] === '') {
            flash('error', 'Page Name and Page URL are required.', 'error');
            return Response::redirect('/admin/seo?mode=new');
        }
        $payload['seo_score'] = $this->service->calculatePageScore($payload);

        try {
            $newId = $this->repo->createPage($payload);
            flash('success', "Page \"{$payload['page_name']}\" created.");
            return Response::redirect("/admin/seo?page_id={$newId}");
        } catch (\Throwable $e) {
            flash('error', 'Could not create page record (URL may already exist).', 'error');
            return Response::redirect('/admin/seo?mode=new');
        }
    }

    public function updatePage(Request $request, string|int $id): Response
    {
        $id = (int)$id;
        if (!$this->repo->findPageById($id)) {
            flash('error', 'Page record not found.', 'error');
            return Response::redirect('/admin/seo');
        }

        $payload = $this->extractPagePayload($request);
        if ($payload['page_name'] === '' || $payload['page_url'] === '') {
            flash('error', 'Page Name and Page URL are required.', 'error');
            return Response::redirect("/admin/seo?page_id={$id}");
        }
        $payload['seo_score'] = $this->service->calculatePageScore($payload);
        $this->repo->updatePage($id, $payload);

        flash('success', "Customization for \"{$payload['page_name']}\" saved.");
        return Response::redirect("/admin/seo?page_id={$id}");
    }

    public function deletePage(Request $request, string|int $id): Response
    {
        $this->repo->deletePage((int)$id);
        flash('success', 'Page record deleted.');
        return Response::redirect('/admin/seo');
    }

    public function runAudit(Request $request): Response
    {
        $this->service->runAudit();
        flash('success', 'Full SEO audit completed and scores updated.');
        return Response::redirect('/admin/seo#sec-audit');
    }

    public function updateIssueStatus(Request $request, string|int $id): Response
    {
        $status = in_array($request->input('status'), ['open', 'resolved', 'ignored'], true) ? $request->input('status') : 'resolved';
        $this->repo->updateIssueStatus((int)$id, $status);
        flash('success', 'Audit issue status updated.');
        return Response::redirect('/admin/seo#sec-audit');
    }

    public function generateSitemap(Request $request): Response
    {
        $global = $this->repo->getGlobalSettings();
        $base = !empty($global['canonical_url']) ? $global['canonical_url'] : base_url();
        $this->service->generateSitemapXml($base);
        flash('success', 'XML Sitemap regenerated.');
        return Response::redirect('/admin/seo#sec-sitemap');
    }

    public function updateSitemapPage(Request $request, string|int $id): Response
    {
        $include = $request->input('include_in_sitemap') ? 1 : 0;
        $priority = trim((string)$request->input('sitemap_priority', '0.8'));
        $freq = trim((string)$request->input('sitemap_changefreq', 'weekly'));
        $this->repo->updatePageSitemapConfig((int)$id, $include, $priority, $freq);
        flash('success', 'Sitemap configuration updated.');
        return Response::redirect('/admin/seo#sec-sitemap');
    }

    public function downloadSitemap(Request $request): Response
    {
        $sitemap = $this->repo->getLatestSitemap();
        $xml = $sitemap['xml_content'] ?? $this->service->generateSitemapXml(base_url());
        return new Response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="sitemap.xml"',
        ]);
    }

    public function saveRobots(Request $request): Response
    {
        $content = (string)$request->input('content', '');
        $err = $this->service->validateRobots($content);
        if ($err !== null) {
            flash('error', $err, 'error');
            return Response::redirect('/admin/seo#sec-robots');
        }
        $this->repo->saveRobots($content);
        flash('success', 'robots.txt saved.');
        return Response::redirect('/admin/seo#sec-robots');
    }

    public function resetRobots(Request $request): Response
    {
        $global = $this->repo->getGlobalSettings();
        $base = rtrim(!empty($global['canonical_url']) ? $global['canonical_url'] : base_url(), '/');
        $default = "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /api/\n\nSitemap: {$base}/sitemap.xml";
        $this->repo->saveRobots($default);
        flash('success', 'robots.txt reset to default.');
        return Response::redirect('/admin/seo#sec-robots');
    }

    public function storeSchema(Request $request): Response
    {
        $name = trim((string)$request->input('name'));
        $type = trim((string)$request->input('schema_type'));
        $pageUrl = trim((string)$request->input('page_url', '*')) ?: '*';
        $jsonLd = trim((string)$request->input('json_ld'));
        $enabled = $request->input('is_enabled') ? 1 : 0;

        json_decode($jsonLd, true);
        if ($name === '' || $type === '' || json_last_error() !== JSON_ERROR_NONE) {
            flash('error', 'Schema name, type, and valid JSON-LD are required.', 'error');
            return Response::redirect('/admin/seo#sec-schema');
        }

        $this->repo->createSchema([
            'name' => $name,
            'schema_type' => $type,
            'page_url' => $pageUrl,
            'json_ld' => $jsonLd,
            'is_enabled' => $enabled,
        ]);
        flash('success', 'Schema markup added.');
        return Response::redirect('/admin/seo#sec-schema');
    }

    public function toggleSchema(Request $request, string|int $id): Response
    {
        $this->repo->toggleSchema((int)$id);
        flash('success', 'Schema status toggled.');
        return Response::redirect('/admin/seo#sec-schema');
    }

    public function deleteSchema(Request $request, string|int $id): Response
    {
        $this->repo->deleteSchema((int)$id);
        flash('success', 'Schema markup deleted.');
        return Response::redirect('/admin/seo#sec-schema');
    }

    public function syncImages(Request $request): Response
    {
        $count = $this->service->syncImages();
        flash('success', "Synced {$count} images.");
        return Response::redirect('/admin/seo#sec-images');
    }

    public function updateImage(Request $request, string|int $id): Response
    {
        $this->repo->updateImageMeta((int)$id, trim((string)$request->input('alt_text')), trim((string)$request->input('title_attr')));
        flash('success', 'Image SEO attributes updated.');
        return Response::redirect('/admin/seo#sec-images');
    }

    public function storeRedirect(Request $request): Response
    {
        $old = '/' . ltrim(trim((string)$request->input('old_url')), '/');
        $new = trim((string)$request->input('new_url'));
        if (!str_starts_with($new, 'http')) $new = '/' . ltrim($new, '/');
        $type = (int)$request->input('redirect_type', 301) === 302 ? 302 : 301;
        $status = in_array($request->input('status'), ['active', 'inactive'], true) ? $request->input('status') : 'active';

        if ($old === '/' || $new === '') {
            flash('error', 'Valid Old URL and New URL are required.', 'error');
            return Response::redirect('/admin/seo#sec-redirects');
        }
        $conflict = $this->service->detectRedirectConflict($old, $new);
        if ($conflict !== null) {
            flash('error', $conflict, 'error');
            return Response::redirect('/admin/seo#sec-redirects');
        }

        $this->repo->createRedirect(['old_url' => $old, 'new_url' => $new, 'redirect_type' => $type, 'status' => $status]);
        flash('success', 'Redirect rule added.');
        return Response::redirect('/admin/seo#sec-redirects');
    }

    public function deleteRedirect(Request $request, string|int $id): Response
    {
        $this->repo->deleteRedirect((int)$id);
        flash('success', 'Redirect deleted.');
        return Response::redirect('/admin/seo#sec-redirects');
    }

    public function saveGoogle(Request $request): Response
    {
        $this->repo->saveGoogleIntegration([
            'gsc_property_url' => trim((string)$request->input('gsc_property_url')),
            'gsc_verification_code' => trim((string)$request->input('gsc_verification_code')),
            'ga4_measurement_id' => trim((string)$request->input('ga4_measurement_id')),
            'gtm_id' => trim((string)$request->input('gtm_id')),
            'oauth_client_id' => trim((string)$request->input('oauth_client_id')),
            'oauth_client_secret' => trim((string)$request->input('oauth_client_secret')),
            'oauth_refresh_token' => trim((string)$request->input('oauth_refresh_token')),
        ]);
        flash('success', 'Google Integration settings saved.');
        return Response::redirect('/admin/seo#sec-google');
    }

    private function extractPagePayload(Request $request): array
    {
        $url = trim((string)$request->input('page_url'));
        if ($url !== '') {
            $url = preg_replace('/\s+/', '-', $url);
            if (!str_starts_with($url, '/')) $url = '/' . $url;
        }
        return [
            'page_name' => trim((string)$request->input('page_name')),
            'page_url' => $url,
            'seo_title' => trim((string)$request->input('seo_title')),
            'meta_description' => trim((string)$request->input('meta_description')),
            'meta_keywords' => trim((string)$request->input('meta_keywords')),
            'focus_keyword' => trim((string)$request->input('focus_keyword')),
            'secondary_keywords' => trim((string)$request->input('secondary_keywords')),
            'canonical_url' => trim((string)$request->input('canonical_url')),
            'meta_robots' => trim((string)$request->input('meta_robots', 'index, follow')),
            'og_title' => trim((string)$request->input('og_title')),
            'og_description' => trim((string)$request->input('og_description')),
            'og_image' => trim((string)$request->input('og_image')),
            'twitter_title' => trim((string)$request->input('twitter_title')),
            'twitter_description' => trim((string)$request->input('twitter_description')),
            'twitter_image' => trim((string)$request->input('twitter_image')),
            'custom_header_scripts' => trim((string)$request->input('custom_header_scripts')),
            'page_sections_json' => trim((string)$request->input('page_sections_json', '')),
            'status' => in_array($request->input('status'), ['active', 'inactive'], true) ? $request->input('status') : 'active',
            'include_in_sitemap' => $request->input('include_in_sitemap') !== null ? ((int)$request->input('include_in_sitemap') ? 1 : 0) : 1,
            'sitemap_priority' => trim((string)$request->input('sitemap_priority', '0.8')),
            'sitemap_changefreq' => trim((string)$request->input('sitemap_changefreq', 'weekly')),
        ];
    }

    public static function defaultPageSections(): array
    {
        return [
            [
                'key' => 'hero',
                'label' => 'Hero Banner Slider / Header',
                'enabled' => true,
                'data' => [
                    'badge' => 'Digital Teenz Academy • Practical Career Training',
                    'headline' => 'Empowering Careers Through Practical Excellence',
                    'subheadline' => 'Master Digital Marketing, SEO, Google Ads, and Performance Marketing with hands-on live projects and dedicated placement support.',
                    'primary_cta_text' => 'Explore Courses',
                    'primary_cta_url' => '/courses',
                    'secondary_cta_text' => 'Book Free Counselling',
                    'secondary_cta_url' => '/contact',
                    'image_url' => '',
                    'selected_ids' => [],
                ],
            ],
            [
                'key' => 'placements',
                'label' => 'Placed Students (Marquee & Grid)',
                'enabled' => true,
                'data' => [
                    'selected_ids' => [],
                ],
            ],
            [
                'key' => 'success_stories',
                'label' => 'Success Stories (Uploaded Video Reels)',
                'enabled' => true,
                'data' => [
                    'selected_ids' => [],
                ],
            ],
            [
                'key' => 'testimonials',
                'label' => 'Student Testimonials (Videos & Reviews)',
                'enabled' => true,
                'data' => [
                    'selected_ids' => [],
                ],
            ],
            [
                'key' => 'courses',
                'label' => 'Featured Courses',
                'enabled' => true,
                'data' => [
                    'selected_ids' => [],
                ],
            ],
            [
                'key' => 'cta_blocks',
                'label' => 'Content & CTA Blocks (Alternating Image / Text)',
                'enabled' => true,
                'data' => [
                    'items' => [
                        [
                            'badge' => '100% Practical Training',
                            'title' => 'Learn by Working on Live Client Campaigns',
                            'description' => "Gain real-world experience managing live SEO audits, Google Ads budgets, and Meta performance campaigns under senior industry mentors.\n\nBuild an authentic portfolio of measurable results before you graduate.",
                            'cta_text' => 'Book Free Demo Class',
                            'cta_url' => '/contact',
                            'image_url' => '',
                        ],
                        [
                            'badge' => 'Dedicated Placement Cell',
                            'title' => '120+ Hiring Partners & Mock Interview Prep',
                            'description' => "From resume building and LinkedIn optimization to 1-on-1 mock interviews, our career cell prepares you for top digital marketing roles.\n\nGet direct interview referrals with fast-growing agencies and MNCs.",
                            'cta_text' => 'Explore Placed Alumni',
                            'cta_url' => '/placements',
                            'image_url' => '',
                        ],
                    ],
                ],
            ],
            [
                'key' => 'highlights',
                'label' => '4 Pillars Highlights',
                'enabled' => true,
                'data' => [
                    'title' => 'Engineered For Peak Performance',
                    'subtitle' => 'Four foundational pillars engineered to bridge academic learning and high-impact enterprise engineering.',
                    'items' => [
                        [
                            'tag' => 'CURRICULUM 4.0',
                            'title' => 'Industry-Relevant Training',
                            'description' => 'Our curriculum is continuously updated in collaboration with top tech employers to ensure you learn what the market actually demands.',
                            'badge1' => 'Enterprise Stacks',
                            'badge2' => 'Live Revisions',
                        ],
                        [
                            'tag' => '1-ON-1 GUIDANCE',
                            'title' => 'Expert Mentorship',
                            'description' => 'Learn directly from seasoned practitioners with years of hands-on production experience in enterprise software and product companies.',
                            'badge1' => 'Senior Staff Tech',
                            'badge2' => 'Weekly Code Reviews',
                        ],
                        [
                            'tag' => 'HANDS-ON LABS',
                            'title' => 'Practical Learning',
                            'description' => 'Real-world projects, architectural design reviews, and portfolio assignments prepare you for the actual demands of day-to-day engineering.',
                            'badge1' => 'Live Architectures',
                            'badge2' => 'Portfolio Repos',
                        ],
                        [
                            'tag' => 'CAREER ACCELERATOR',
                            'title' => 'Career Support',
                            'description' => 'From resume engineering and LinkedIn profiling to technical mock interviews and direct placement referrals with hiring partners.',
                            'badge1' => '100+ Hiring Partners',
                            'badge2' => 'Mock Interviews',
                        ],
                    ],
                ],
            ],
            [
                'key' => 'culture_videos',
                'label' => 'Life & Culture Videos',
                'enabled' => true,
                'data' => [
                    'selected_ids' => [],
                ],
            ],
            [
                'key' => 'gallery',
                'label' => 'Campus Photo Gallery',
                'enabled' => true,
                'data' => [
                    'selected_ids' => [],
                ],
            ],
            [
                'key' => 'batches',
                'label' => 'Upcoming Course Batches',
                'enabled' => true,
                'data' => [
                    'selected_ids' => [],
                ],
            ],
            [
                'key' => 'why_choose_us',
                'label' => 'Why Choose Us & Stats',
                'enabled' => true,
                'data' => [
                    'label' => 'Why Choose Digital Teenz Academy',
                    'title' => 'An Education Built For The Real World',
                    'description' => 'We don’t simply teach theoretical slides. We engineer immersive learning environments where students build production-grade projects, practice code quality standards, and receive 1-on-1 mentorship until placed.',
                    'stats' => [
                        ['value' => '500+', 'label' => 'Students Placed'],
                        ['value' => '6+', 'label' => 'Years of Excellence'],
                        ['value' => '95%', 'label' => 'Placement Rate'],
                    ],
                    'reasons' => [
                        ['title' => 'Industry Expert Trainers', 'description' => 'Instructors are active senior developers and technology architects with years of production expertise.'],
                        ['title' => 'Hands-On Practical Lab Training', 'description' => 'Every concept is paired with real code implementation, architectural design, and live problem-solving.'],
                        ['title' => 'Live Commercial Client Projects', 'description' => 'Graduate with a tangible GitHub portfolio showcasing real deliverables rather than generic toy tutorials.'],
                        ['title' => 'Dedicated Career & Soft Skills Coaching', 'description' => 'Mock behavioral interviews, technical screening preparation, resume optimization, and salary negotiation guidance.'],
                        ['title' => 'Direct Corporate Placement Referrals', 'description' => 'Our corporate partnership network guarantees interviews with fast-growing tech startups and MNCs.'],
                        ['title' => 'Lifelong Learning Alumni Network', 'description' => 'Continuous access to community updates, refresher workshops, and peer developer circles.'],
                    ],
                ],
            ],
            [
                'key' => 'enquiry_form',
                'label' => 'Course Enquiry & Counselling Form',
                'enabled' => true,
                'data' => [],
            ],
        ];
    }
}
