<?php
use App\Core\View;

// 1. Hero Banner Slider
echo View::component('hero-slider', ['heroBanners' => $heroBanners]);

// 2. Placed Students (Right after Hero, single-row auto-scrolling marquee)
echo View::component('placements-grid', [
    'placements' => $placements,
    'limit' => 12,
    'showAllLink' => true,
]);

// 3. Success Stories (5-per-row vertical reel video carousel)
echo View::component('success-stories-grid', [
    'successStories' => $successStories,
    'limit' => 15,
    'showAllLink' => true,
]);

// 4. Video Testimonials & Student Reviews
echo View::component('testimonials-grid', [
    'testimonials' => $testimonials,
    'limit' => 3,
]);

// 5. Course Catalog Grid (Show top 6 on homepage)
echo View::component('courses-grid', [
    'courses' => $courses,
    'limit' => 6,
    'showAllLink' => true,
]);

// 6. 4 Pillars Highlights (After Courses)
echo View::component('highlights');

// Culture Videos Grid (Show top 3 on homepage)
echo View::component('culture-videos-grid', [
    'cultureVideos' => $cultureVideos,
    'limit' => 3,
]);

// Campus Gallery
echo View::component('gallery-grid', [
    'galleryItems' => $galleryItems,
    'galleryCategories' => $galleryCategories,
    'limit' => 8,
]);

// Upcoming Batches Table
echo View::component('batches-table', [
    'upcomingBatches' => $upcomingBatches,
]);

// Why Choose Us Section
echo View::component('why-choose-us');

// Public Enquiry Section
echo View::component('enquiry-form', [
    'courses' => $courses,
]);
