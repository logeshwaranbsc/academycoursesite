<?php
/** @var array $heroBanners */
$banners = $heroBanners ?? [];
$isVideoFile = static function (?string $path): bool {
    if (empty($path)) return false;
    $ext = strtolower(pathinfo(parse_url($path, PHP_URL_PATH) ?? $path, PATHINFO_EXTENSION));
    return in_array($ext, ['mp4', 'webm', 'mov', 'm4v'], true) || str_contains($path, '/video/upload/');
};

$resolveLink = static function (?string $link, string $fallback = '#'): string {
    $link = trim((string)$link);
    if ($link === '') {
        return $fallback;
    }
    if (preg_match('/^(https?:\/\/|#|mailto:|tel:)/i', $link)) {
        return $link;
    }
    return base_url(ltrim($link, '/'));
};
?>
<section class="hero-slider">
    <?php if (!empty($banners)): ?>
        <?php foreach ($banners as $index => $banner):
            $mediaUrl = $banner['image_url'] ?? '';
            $isVideo = $isVideoFile($mediaUrl);
            $content = !empty($banner['content_json']) ? (json_decode((string)$banner['content_json'], true) ?: []) : [];

            $eyebrow = trim((string)($content['eyebrow'] ?? ''));
            $headline = trim((string)($banner['title'] ?? ''));
            $description = trim((string)($banner['subtitle'] ?? ''));

            $btnText = trim((string)($banner['button_text'] ?? ''));
            $btnLink = $resolveLink($banner['button_link'] ?? '', base_url('courses'));

            $secBtnText = trim((string)($content['secondary_button_text'] ?? ''));
            $secBtnLink = $resolveLink($content['secondary_button_link'] ?? '', base_url('courses'));

            $terLinkText = trim((string)($content['tertiary_link_text'] ?? ''));
            $terLinkUrl = $resolveLink($content['tertiary_link_url'] ?? '', base_url('courses'));

            $stats = is_array($content['stats'] ?? null) ? $content['stats'] : [];
            $hasRichHero = $eyebrow !== '' || $headline !== '' || $description !== '' || $secBtnText !== '' || $terLinkText !== '' || !empty($stats);
        ?>
            <div class="hero-slide <?= $index === 0 ? 'active' : '' ?>">
                <?php if (!empty($mediaUrl) && $isVideo): ?>
                    <video
                        src="<?= upload_url($mediaUrl) ?>"
                        autoplay
                        muted
                        loop
                        playsinline
                        style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; z-index: 1;">
                    </video>
                    <div class="hero-overlay" style="<?= $hasRichHero ? '' : 'background: rgba(11, 20, 55, 0.35);' ?>"></div>
                <?php elseif (!empty($mediaUrl)): ?>
                    <img src="<?= upload_url($mediaUrl) ?>" alt="<?= e($headline ?: 'Hero Banner') ?>">
                    <?php if ($hasRichHero): ?>
                        <div class="hero-overlay"></div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="hero-navy-bg"></div>
                <?php endif; ?>

                <?php if ($hasRichHero): ?>
                    <div class="container-main hero-content-wrap">
                        <div class="hero-grid <?= empty($stats) ? 'hero-grid-single' : '' ?>">
                            <div class="hero-copy">
                                <?php if ($eyebrow !== ''): ?>
                                    <div class="hero-eyebrow"><?= e($eyebrow) ?></div>
                                <?php endif; ?>

                                <?php if ($headline !== ''): ?>
                                    <h1 class="hero-headline"><?= e($headline) ?></h1>
                                <?php endif; ?>

                                <?php if ($description !== ''): ?>
                                    <p class="hero-description"><?= e($description) ?></p>
                                <?php endif; ?>

                                <?php if ($btnText !== '' || $secBtnText !== '' || $terLinkText !== ''): ?>
                                    <div class="hero-actions">
                                        <?php if ($btnText !== ''): ?>
                                            <a href="<?= e($btnLink) ?>" class="hero-btn-primary">
                                                <?= e($btnText) ?>
                                            </a>
                                        <?php endif; ?>

                                        <?php if ($secBtnText !== ''): ?>
                                            <a href="<?= e($secBtnLink) ?>" class="hero-btn-secondary">
                                                <?= e($secBtnText) ?>
                                            </a>
                                        <?php endif; ?>

                                        <?php if ($terLinkText !== ''): ?>
                                            <a href="<?= e($terLinkUrl) ?>" class="hero-text-link">
                                                <?= e($terLinkText) ?> &rarr;
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($stats)): ?>
                                <div class="hero-stats-grid">
                                    <?php foreach ($stats as $stat): ?>
                                        <div class="hero-stat-card">
                                            <?php if (!empty($stat['value'])): ?>
                                                <div class="hero-stat-value"><?= e($stat['value']) ?></div>
                                            <?php endif; ?>
                                            <?php if (!empty($stat['label'])): ?>
                                                <div class="hero-stat-label"><?= e($stat['label']) ?></div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Legacy Single Navigation CTA Button -->
                    <div style="position: absolute; bottom: 2.5rem; left: 0; right: 0; z-index: 20; display: flex; justify-content: center; padding: 0 1rem;">
                        <a href="<?= e($btnLink) ?>" class="btn-secondary">
                            <?= e($btnText !== '' ? $btnText : 'Explore Programmes') ?> &rarr;
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="hero-slide active">
            <div class="hero-navy-bg"></div>
            <div class="container-main hero-content-wrap">
                <div class="hero-grid hero-grid-single">
                    <div class="hero-copy">
                        <div class="hero-eyebrow">DIGITAL TEENZ ACADEMY</div>
                        <h1 class="hero-headline">Practical Training That Prepares You For Real-World Careers.</h1>
                        <p class="hero-description">Hands-on projects, industry mentorship, and dedicated placement support.</p>
                        <div class="hero-actions">
                            <a href="<?= base_url('courses') ?>" class="hero-btn-primary">Explore Programmes</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Prev / Next Slider Controls -->
    <?php if (count($banners) > 1): ?>
        <button id="hero-prev" style="position: absolute; left: 1.5rem; top: 50%; transform: translateY(-50%); z-index: 30; width: 2.75rem; height: 2.75rem; border-radius: 50%; background: rgba(0,0,0,0.5); border: 1px solid rgba(255,255,255,0.2); color: #fff; font-size: 1.25rem; cursor: pointer; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(4px);" aria-label="Previous Slide">
            &lsaquo;
        </button>
        <button id="hero-next" style="position: absolute; right: 1.5rem; top: 50%; transform: translateY(-50%); z-index: 30; width: 2.75rem; height: 2.75rem; border-radius: 50%; background: rgba(0,0,0,0.5); border: 1px solid rgba(255,255,255,0.2); color: #fff; font-size: 1.25rem; cursor: pointer; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(4px);" aria-label="Next Slide">
            &rsaquo;
        </button>
    <?php endif; ?>
</section>
