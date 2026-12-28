<?php
use App\Core\View;
use App\Repositories\SeoRepository;

$sectionRenderers = [
    'hero-slider' => fn() => View::component('hero-slider', ['heroBanners' => $heroBanners])
        . View::component('trust-strip', ['settings' => $settings ?? []]),
    'placements-grid' => fn() => View::component('placements-grid', ['placements' => $placements, 'limit' => 12, 'showAllLink' => true]),
    'success-stories-grid' => fn() => View::component('success-stories-grid', ['successStories' => $successStories, 'limit' => 15, 'showAllLink' => true]),
    'testimonials-grid' => fn() => View::component('testimonials-grid', ['testimonials' => $testimonials, 'limit' => 3, 'settings' => $settings ?? []])
        . View::component('founder-note', ['settings' => $settings ?? []]),
    'courses-grid' => fn() => View::component('courses-grid', ['courses' => $courses, 'limit' => 6, 'showAllLink' => true])
        . View::component('internship-eligibility'),
    'highlights' => fn() => View::component('highlights'),
    'culture-videos-grid' => fn() => View::component('culture-videos-grid', ['cultureVideos' => $cultureVideos, 'limit' => 15]),
    'gallery-grid' => fn() => View::component('gallery-grid', ['galleryItems' => $galleryItems, 'galleryCategories' => $galleryCategories, 'limit' => 8]),
    'batches-table' => fn() => View::component('batches-table', ['upcomingBatches' => $upcomingBatches]),
    'why-choose-us' => fn() => View::component('why-choose-us'),
    'enquiry-form' => fn() => View::component('enquiry-form', ['courses' => $courses]),
];

$orderedSections = [];
try {
    $orderedSections = (new SeoRepository())->getHomepageSections();
} catch (\Throwable $ignored) {
}

if (!empty($orderedSections)) {
    foreach ($orderedSections as $sec) {
        if ((int)($sec['is_enabled'] ?? 1) !== 1) continue;
        $key = $sec['section_key'] ?? '';
        if (isset($sectionRenderers[$key])) {
            echo $sectionRenderers[$key]();
        }
    }
} else {
    foreach ($sectionRenderers as $render) {
        echo $render();
    }
}
