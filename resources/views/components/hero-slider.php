<?php
/** @var array $heroBanners */
$banners = $heroBanners ?? [];
$isVideoFile = static function (?string $path): bool {
    if (empty($path)) return false;
    $ext = strtolower(pathinfo(parse_url($path, PHP_URL_PATH) ?? $path, PATHINFO_EXTENSION));
    return in_array($ext, ['mp4', 'webm', 'mov', 'm4v'], true) || str_contains($path, '/video/upload/');
};
?>
<section class="hero-slider">
    <!-- Slides Container -->
    <div style="position: absolute; inset: 0; z-index: 1;">
        <?php if (!empty($banners)): ?>
            <?php foreach ($banners as $index => $banner):
                $mediaUrl = $banner['image_url'] ?? '';
                $isVideo = $isVideoFile($mediaUrl);
                $btnText = !empty($banner['button_text']) ? $banner['button_text'] : 'Explore Programmes';
                $btnLink = !empty($banner['button_link']) ? $banner['button_link'] : base_url('courses');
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
                    <?php elseif (!empty($mediaUrl)): ?>
                        <img src="<?= upload_url($mediaUrl) ?>" alt="<?= e($banner['title'] ?? 'Hero Banner') ?>">
                    <?php else: ?>
                        <div style="position: absolute; inset: 0; background-color: var(--color-navy); z-index: 1;"></div>
                    <?php endif; ?>

                    <!-- Single Navigation CTA Button -->
                    <div style="position: absolute; bottom: 2.5rem; left: 0; right: 0; z-index: 20; display: flex; justify-content: center; padding: 0 1rem;">
                        <a href="<?= e($btnLink) ?>" class="btn-secondary">
                            <?= e($btnText) ?> &rarr;
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="hero-slide active">
                <div style="position: absolute; inset: 0; background-color: var(--color-navy); z-index: 1;"></div>
                <div style="position: absolute; bottom: 2.5rem; left: 0; right: 0; z-index: 20; display: flex; justify-content: center; padding: 0 1rem;">
                    <a href="<?= base_url('courses') ?>" class="btn-secondary">
                        Explore Programmes &rarr;
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>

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
