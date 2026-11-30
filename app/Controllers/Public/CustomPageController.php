<?php

namespace App\Controllers\Public;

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
use App\Repositories\SettingsRepository;
use App\Repositories\SuccessStoryRepository;
use App\Repositories\TestimonialRepository;

class CustomPageController
{
    public function show(Request $request, string $slug = ''): Response
    {
        $path = '/' . ltrim($slug, '/');
        $repo = new SeoRepository();
        $page = $repo->findPageByUrl($path);

        if (!$page) {
            return new Response(View::render('public.404', [
                'title' => 'Page Not Found — Digital Teenz Academy',
            ], 'public-layout'), 404);
        }

        $sections = [];
        if (!empty($page['page_sections_json'])) {
            $decoded = json_decode((string)$page['page_sections_json'], true);
            if (is_array($decoded)) {
                $sections = $decoded;
            }
        }

        $safe = static function (callable $fn): array {
            try {
                return (array)$fn();
            } catch (\Throwable $ignored) {
                return [];
            }
        };

        return new Response(View::render('public.custom-page', [
            'title' => $page['seo_title'] ?: ($page['page_name'] . ' — Digital Teenz Academy'),
            'metaDescription' => $page['meta_description'] ?? '',
            'page' => $page,
            'sections' => $sections,
            'settings' => $safe(fn() => (new SettingsRepository())->get()),
            'heroBanners' => $safe(fn() => (new HeroBannerRepository())->getActive()),
            'placements' => $safe(fn() => (new PlacementRepository())->getActive()),
            'successStories' => $safe(fn() => (new SuccessStoryRepository())->getActive()),
            'testimonials' => $safe(fn() => (new TestimonialRepository())->getActive()),
            'courses' => $safe(fn() => (new CourseRepository())->getActive()),
            'cultureVideos' => $safe(fn() => (new CultureVideoRepository())->getActive()),
            'galleryItems' => $safe(fn() => (new GalleryRepository())->getActive()),
            'galleryCategories' => $safe(fn() => (new GalleryRepository())->getCategories()),
            'upcomingBatches' => $safe(fn() => (new BatchRepository())->getUpcomingActive()),
        ], 'public-layout'));
    }
}
