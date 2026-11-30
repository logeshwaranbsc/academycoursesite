<?php
/** @var array $settings */
$academyName = $settings['academy_name'] ?? 'Digital Teenz Academy';
$logoUrl = $settings['logo_url'] ?? '';
$phone = $settings['phone'] ?? '+91 98765 43210';
$email = $settings['email'] ?? 'info@Digital Teenz Academyacademy.com';
$address = $settings['address'] ?? '123, Education Hub, Koramangala, Bangalore – 560 095';
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

$seoData = [];
try {
    $seoService = new \App\Services\SeoService();
    $seoData = $seoService->resolvePageSeo($currentPath ?: '/', [
        'title' => $title ?? "{$academyName} — Build Your Career With Confidence",
        'metaDescription' => $metaDescription ?? "{$academyName} offers industry-relevant professional courses with expert mentorship, practical training, and dedicated career support.",
    ]);
} catch (\Throwable $ignored) {
    $seoData = [
        'title' => $title ?? "{$academyName} — Build Your Career With Confidence",
        'description' => $metaDescription ?? '',
        'keywords' => '',
        'canonical' => '',
        'robots' => 'index, follow',
        'og_title' => $title ?? $academyName,
        'og_description' => $metaDescription ?? '',
        'og_image' => '',
        'twitter_title' => $title ?? $academyName,
        'twitter_description' => $metaDescription ?? '',
        'twitter_image' => '',
        'favicon_url' => '',
        'gsc_verification' => '',
        'ga4_id' => '',
        'gtm_id' => '',
        'custom_scripts' => '',
        'schemas' => [],
    ];
}
$resolvedFavicon = !empty($seoData['favicon_url']) ? upload_url($seoData['favicon_url']) : asset('images/favicon.svg');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#070049">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">

    <title><?= e($seoData['title']) ?></title>
    <?php if (!empty($seoData['description'])): ?>
        <meta name="description" content="<?= e($seoData['description']) ?>">
    <?php endif; ?>
    <?php if (!empty($seoData['keywords'])): ?>
        <meta name="keywords" content="<?= e($seoData['keywords']) ?>">
    <?php endif; ?>
    <?php if (!empty($seoData['robots'])): ?>
        <meta name="robots" content="<?= e($seoData['robots']) ?>">
    <?php endif; ?>
    <?php if (!empty($seoData['canonical'])): ?>
        <link rel="canonical" href="<?= e($seoData['canonical']) ?>">
    <?php endif; ?>
    <?php if (!empty($seoData['gsc_verification'])): ?>
        <meta name="google-site-verification" content="<?= e($seoData['gsc_verification']) ?>">
    <?php endif; ?>

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= e($seoData['og_title']) ?>">
    <?php if (!empty($seoData['og_description'])): ?>
        <meta property="og:description" content="<?= e($seoData['og_description']) ?>">
    <?php endif; ?>
    <?php if (!empty($seoData['canonical'])): ?>
        <meta property="og:url" content="<?= e($seoData['canonical']) ?>">
    <?php endif; ?>
    <?php if (!empty($seoData['og_image'])): ?>
        <meta property="og:image" content="<?= e(upload_url($seoData['og_image'])) ?>">
    <?php endif; ?>

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($seoData['twitter_title']) ?>">
    <?php if (!empty($seoData['twitter_description'])): ?>
        <meta name="twitter:description" content="<?= e($seoData['twitter_description']) ?>">
    <?php endif; ?>
    <?php if (!empty($seoData['twitter_image'])): ?>
        <meta name="twitter:image" content="<?= e(upload_url($seoData['twitter_image'])) ?>">
    <?php endif; ?>

    <!-- Google Fonts: IBM Plex Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="<?= e($resolvedFavicon) ?>">

    <!-- Core Stylesheet -->
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>?v=<?= @filemtime(ROOT_PATH . '/public/assets/css/style.css') ?: '1' ?>">

    <?php foreach ($seoData['schemas'] ?? [] as $schemaRow): ?>
        <script type="application/ld+json"><?= $schemaRow['json_ld'] ?></script>
    <?php endforeach; ?>

    <?php if (!empty($seoData['ga4_id'])): ?>
        <script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($seoData['ga4_id']) ?>"></script>
        <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?= e($seoData['ga4_id']) ?>');</script>
    <?php endif; ?>
    <?php if (!empty($seoData['gtm_id'])): ?>
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','<?= e($seoData['gtm_id']) ?>');</script>
    <?php endif; ?>
    <?php if (!empty($seoData['custom_scripts'])): ?>
        <?= $seoData['custom_scripts'] ?>
    <?php endif; ?>
</head>
<body class="bg-white">

    <!-- Floating Glass Pill Navbar -->
    <header class="pill-navbar" id="main-navbar">
        <nav class="pill-nav-inner" aria-label="Main navigation">
            <!-- Brand / Logo -->
            <a href="<?= base_url() ?>" class="pill-brand">
                <?php if (!empty($logoUrl)): ?>
                    <img src="<?= upload_url($logoUrl) ?>" alt="<?= e($academyName) ?>" style="height: 2.25rem; width: auto; object-fit: contain;">
                <?php else: ?>
                    <div style="width: 2rem; height: 2rem; background-color: #070049; color: #fff; font-weight: bold; font-size: 1rem; display: flex; align-items: center; justify-content: center; border-radius: 9999px;">
                        <?= e(mb_substr($academyName, 0, 1)) ?>
                    </div>
                    <span style="font-family: var(--font-heading); font-size: 1.05rem; font-weight: 700; color: #070049; letter-spacing: -0.01em;">
                        <?= e($academyName) ?>
                    </span>
                <?php endif; ?>
            </a>

            <!-- Centered Navigation Links -->
            <?php
            $links = [
                '/' => ['label' => 'Home', 'section' => 'hero'],
                '/about' => ['label' => 'About', 'section' => 'highlights'],
                '/courses' => ['label' => 'Courses', 'section' => 'courses'],
                '/placements' => ['label' => 'Placements', 'section' => 'placements'],
                '/success-stories' => ['label' => 'Success Stories', 'section' => 'success-stories'],
                '/gallery' => ['label' => 'Gallery', 'section' => 'gallery'],
                '/contact' => ['label' => 'Contact', 'section' => 'enquiry'],
            ];
            ?>
            <div class="pill-nav-links">
                <?php foreach ($links as $href => $item):
                    $isActive = ($href === '/' && $currentPath === '/') || ($href !== '/' && str_starts_with($currentPath, $href));
                ?>
                    <a href="<?= base_url(ltrim($href, '/')) ?>"
                       data-section="<?= e($item['section']) ?>"
                       class="pill-nav-link <?= $isActive ? 'is-active' : '' ?>">
                        <?= e($item['label']) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Right CTA & Mobile Hamburger -->
            <div class="pill-nav-actions">
                <a href="<?= base_url('contact') ?>" class="pill-enquire-btn">
                    Enquire Now
                </a>

                <button id="mobile-menu-btn" type="button" class="pill-hamburger" aria-label="Toggle menu" aria-expanded="false">
                    ☰
                </button>
            </div>
        </nav>

        <!-- Mobile Dropdown Card Below Pill -->
        <div id="mobile-menu" class="pill-mobile-dropdown">
            <div class="pill-mobile-links">
                <?php foreach ($links as $href => $item):
                    $isActive = ($href === '/' && $currentPath === '/') || ($href !== '/' && str_starts_with($currentPath, $href));
                ?>
                    <a href="<?= base_url(ltrim($href, '/')) ?>"
                       data-section="<?= e($item['section']) ?>"
                       class="pill-nav-link <?= $isActive ? 'is-active' : '' ?>">
                        <?= e($item['label']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="pill-mobile-meta">
                <?php if (!empty($address)): ?>
                    <span><strong style="color: #070049;">Address:</strong> <?= e($address) ?></span>
                <?php endif; ?>
                <?php if (!empty($phone)): ?>
                    <a href="tel:<?= e($phone) ?>">Phone: <?= e($phone) ?></a>
                <?php endif; ?>
                <?php if (!empty($email)): ?>
                    <a href="mailto:<?= e($email) ?>">Email: <?= e($email) ?></a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Global Toast / Flash Messages -->
    <?php if (has_flash('success')): $f = get_flash('success'); ?>
        <div class="toast-container">
            <div class="toast toast-success"><?= e($f['message']) ?></div>
        </div>
    <?php endif; ?>
    <?php if (has_flash('error')): $f = get_flash('error'); ?>
        <div class="toast-container">
            <div class="toast toast-error"><?= e($f['message']) ?></div>
        </div>
    <?php endif; ?>

    <!-- Main Page Content -->
    <main>
        <?= $content ?>
    </main>

    <!-- Global Footer -->
    <footer style="background-color: var(--color-navy); color: #fff; padding-top: 4rem; padding-bottom: 2rem;">
        <div class="container-main">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10" style="margin-bottom: 3rem;">
                <!-- Column 1: Brand & Bio -->
                <div>
                    <div class="flex items-center gap-2.5" style="margin-bottom: 1.25rem;">
                        <?php if (!empty($logoUrl)): ?>
                            <a href="<?= base_url() ?>" style="display: inline-flex; align-items: center; background: rgba(255,255,255,0.95); padding: 0.35rem 0.75rem; border-radius: 8px;">
                                <img src="<?= upload_url($logoUrl) ?>" alt="<?= e($academyName) ?>" style="height: 2.25rem; width: auto; object-fit: contain;">
                            </a>
                        <?php else: ?>
                            <div style="width: 2.25rem; height: 2.25rem; background-color: var(--color-gold); color: #fff; font-weight: bold; font-size: 1.125rem; display: flex; align-items: center; justify-content: center; border-radius: 4px;">
                                <?= e(mb_substr($academyName, 0, 1)) ?>
                            </div>
                            <span style="font-family: var(--font-heading); font-size: 1.25rem; font-weight: 700; color: #fff;">
                                <?= e($academyName) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <p style="font-size: 0.875rem; color: #9CA3AF; line-height: 1.7; margin-bottom: 1.5rem;">
                        Building confident professionals through industry-relevant education, expert mentorship, and hands-on training.
                    </p>
                    <!-- Social Links -->
                    <div class="flex items-center gap-3">
                        <?php if (!empty($settings['facebook_url'])): ?>
                            <a href="<?= e($settings['facebook_url']) ?>" target="_blank" rel="noopener" style="width: 2rem; height: 2rem; display: inline-flex; align-items: center; justify-content: center; border: 1px solid #374151; color: #D1D5DB; border-radius: 4px;" aria-label="Facebook">fb</a>
                        <?php endif; ?>
                        <?php if (!empty($settings['instagram_url'])): ?>
                            <a href="<?= e($settings['instagram_url']) ?>" target="_blank" rel="noopener" style="width: 2rem; height: 2rem; display: inline-flex; align-items: center; justify-content: center; border: 1px solid #374151; color: #D1D5DB; border-radius: 4px;" aria-label="Instagram">ig</a>
                        <?php endif; ?>
                        <?php if (!empty($settings['linkedin_url'])): ?>
                            <a href="<?= e($settings['linkedin_url']) ?>" target="_blank" rel="noopener" style="width: 2rem; height: 2rem; display: inline-flex; align-items: center; justify-content: center; border: 1px solid #374151; color: #D1D5DB; border-radius: 4px;" aria-label="LinkedIn">in</a>
                        <?php endif; ?>
                        <?php if (!empty($settings['youtube_url'])): ?>
                            <a href="<?= e($settings['youtube_url']) ?>" target="_blank" rel="noopener" style="width: 2rem; height: 2rem; display: inline-flex; align-items: center; justify-content: center; border: 1px solid #374151; color: #D1D5DB; border-radius: 4px;" aria-label="YouTube">yt</a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Column 2: Quick Links -->
                <div>
                    <h4 style="color: #fff; font-size: 1rem; font-weight: 700; margin-bottom: 1.25rem;">Quick Links</h4>
                    <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.6rem; font-size: 0.875rem; color: #9CA3AF;">
                        <li><a href="<?= base_url() ?>" class="hover:text-white">Home</a></li>
                        <li><a href="<?= base_url('about') ?>" class="hover:text-white">About Us</a></li>
                        <li><a href="<?= base_url('courses') ?>" class="hover:text-white">Course Catalog</a></li>
                        <li><a href="<?= base_url('placements') ?>" class="hover:text-white">Placement Record</a></li>
                        <li><a href="<?= base_url('success-stories') ?>" class="hover:text-white">Success Stories</a></li>
                        <li><a href="<?= base_url('gallery') ?>" class="hover:text-white">Campus Gallery</a></li>
                    </ul>
                </div>

                <!-- Column 3: Contact Details -->
                <div>
                    <h4 style="color: #fff; font-size: 1rem; font-weight: 700; margin-bottom: 1.25rem;">Contact Us</h4>
                    <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.75rem; font-size: 0.875rem; color: #9CA3AF;">
                        <li class="flex items-start gap-2.5">
                            <span style="color: var(--color-gold); display: inline-flex; margin-top: 2px;">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            </span>
                            <span><?= e($address) ?></span>
                        </li>
                        <?php if (!empty($phone)): ?>
                            <li class="flex items-center gap-2.5">
                                <span style="color: var(--color-gold); display: inline-flex;">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                                </span>
                                <a href="tel:<?= e($phone) ?>" class="hover:text-white"><?= e($phone) ?></a>
                            </li>
                        <?php endif; ?>
                        <?php if (!empty($email)): ?>
                            <li class="flex items-center gap-2.5">
                                <span style="color: var(--color-gold); display: inline-flex;">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                                </span>
                                <a href="mailto:<?= e($email) ?>" class="hover:text-white"><?= e($email) ?></a>
                            </li>
                        <?php endif; ?>
                        <?php if (!empty($settings['whatsapp'])): ?>
                            <li class="flex items-center gap-2.5">
                                <span style="color: var(--color-gold); display: inline-flex;">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                                </span>
                                <a href="https://wa.me/<?= preg_replace('/\D/', '', $settings['whatsapp']) ?>" target="_blank" rel="noopener" class="hover:text-white">WhatsApp Counselling</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Column 4: Admissions -->
                <div>
                    <h4 style="color: #fff; font-size: 1rem; font-weight: 700; margin-bottom: 1.25rem;">Admissions Desk</h4>
                    <p style="font-size: 0.875rem; color: #9CA3AF; line-height: 1.7; margin-bottom: 1.25rem;">
                        New batches start every month. Speak with our career counselor to reserve your seat.
                    </p>
                    <a href="<?= base_url('contact') ?>" class="btn-outline-gold btn-sm" style="width: 100%; text-align: center; display: inline-block;">
                        Speak With An Advisor
                    </a>
                </div>
            </div>

            <!-- Bottom Copyright & Admin link -->
            <div style="border-top: 1px solid rgba(255,255,255,0.08); padding-top: 1.5rem; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; font-size: 0.8125rem; color: #6B7280;">
                <p>&copy; <?= date('Y') ?> <?= e($academyName) ?>. All rights reserved.</p>
                <a href="<?= base_url('admin/login') ?>" class="hover:text-gray-300" style="font-size: 0.75rem;">Admin Access</a>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="<?= asset('js/main.js') ?>?v=<?= @filemtime(ROOT_PATH . '/public/assets/js/main.js') ?: '1' ?>"></script>
    <?php include __DIR__ . '/../includes/animations.php'; ?>
</body>
</html>
