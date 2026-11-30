<?php
use App\Core\View;

/** @var array $page */
/** @var array $sections */
/** @var array $heroBanners */
/** @var array $placements */
/** @var array $successStories */
/** @var array $testimonials */
/** @var array $courses */
/** @var array $cultureVideos */
/** @var array $galleryItems */
/** @var array $galleryCategories */
/** @var array $upcomingBatches */

$filterBySelected = static function (array $items, array $secData): array {
    $selectedIds = $secData['selected_ids'] ?? [];
    if (!is_array($selectedIds) || empty($selectedIds)) {
        return $items;
    }
    $idMap = array_flip(array_map('intval', $selectedIds));
    return array_values(array_filter($items, static fn($row) => isset($idMap[(int)($row['id'] ?? 0)])));
};

$isVideoMedia = static function (?string $url): bool {
    if (empty($url)) return false;
    $u = strtolower($url);
    return (bool)preg_match('/\.(mp4|webm|mov|m4v)(\?|$)/', $u) || (str_contains($u, 'cloudinary.com') && str_contains($u, '/video/'));
};
?>

<?php foreach ($sections as $sec): ?>
    <?php
    if (empty($sec['enabled'])) continue;
    $key = $sec['key'] ?? '';
    $d = $sec['data'] ?? [];
    ?>

    <?php if ($key === 'hero'): ?>
        <?php
        $selectedBanners = $filterBySelected($heroBanners, $d);
        $hasCustomHero = !empty($d['headline']) || !empty($d['image_url']);
        ?>
        <?php if (!empty($d['selected_ids']) && !empty($selectedBanners)): ?>
            <?= View::component('hero-slider', ['heroBanners' => $selectedBanners]) ?>
        <?php elseif ($hasCustomHero): ?>
            <section style="background: var(--color-navy); color: #fff; padding: 4.5rem 0 3.5rem; position: relative; overflow: hidden;">
                <?php if (!empty($d['image_url'])): ?>
                    <?php if ($isVideoMedia($d['image_url'])): ?>
                        <video src="<?= e(upload_url($d['image_url'])) ?>" autoplay muted loop playsinline style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0.35;"></video>
                    <?php else: ?>
                        <div style="position: absolute; inset: 0; background: url('<?= e(upload_url($d['image_url'])) ?>') center/cover no-repeat; opacity: 0.2;"></div>
                    <?php endif; ?>
                <?php endif; ?>
                <div class="container-main" style="position: relative; z-index: 1;">
                    <?php if (!empty($d['badge'])): ?>
                        <span class="section-label" style="color: var(--color-gold);"><?= e($d['badge']) ?></span>
                    <?php endif; ?>
                    <h1 style="color: #fff; margin-bottom: 1rem;"><?= e($d['headline'] ?? $page['page_name'] ?? '') ?></h1>
                    <div class="section-divider" style="background-color: var(--color-gold);"></div>
                    <?php if (!empty($d['subheadline'])): ?>
                        <p style="color: #D1D5DB; font-size: 1.125rem; max-width: 760px; line-height: 1.8; margin-bottom: 1.75rem;">
                            <?= e($d['subheadline']) ?>
                        </p>
                    <?php endif; ?>
                    <div class="flex items-center gap-4 flex-wrap">
                        <?php if (!empty($d['primary_cta_text'])): ?>
                            <a href="<?= e(base_url(ltrim((string)($d['primary_cta_url'] ?? '/courses'), '/'))) ?>" class="btn-primary">
                                <?= e($d['primary_cta_text']) ?>
                            </a>
                        <?php endif; ?>
                        <?php if (!empty($d['secondary_cta_text'])): ?>
                            <a href="<?= e(base_url(ltrim((string)($d['secondary_cta_url'] ?? '/contact'), '/'))) ?>" class="btn-outline" style="color: #fff; border-color: rgba(255,255,255,0.4);">
                                <?= e($d['secondary_cta_text']) ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        <?php else: ?>
            <?= View::component('hero-slider', ['heroBanners' => $heroBanners]) ?>
        <?php endif; ?>

    <?php elseif ($key === 'placements'): ?>
        <?= View::component('placements-grid', ['placements' => $filterBySelected($placements, $d), 'limit' => 24, 'showAllLink' => true]) ?>

    <?php elseif ($key === 'success_stories'): ?>
        <?= View::component('success-stories-grid', ['successStories' => $filterBySelected($successStories, $d), 'limit' => 24, 'showAllLink' => true]) ?>

    <?php elseif ($key === 'testimonials'): ?>
        <?= View::component('testimonials-grid', ['testimonials' => $filterBySelected($testimonials, $d), 'limit' => 24]) ?>

    <?php elseif ($key === 'courses'): ?>
        <?= View::component('courses-grid', ['courses' => $filterBySelected($courses, $d), 'limit' => 24, 'showAllLink' => true]) ?>

    <?php elseif ($key === 'cta_blocks'): ?>
        <?php $blocks = is_array($d['items'] ?? null) ? $d['items'] : []; ?>
        <?php if (!empty($blocks)): ?>
            <section class="section" style="background: #fff;">
                <div class="container-main" style="display: flex; flex-direction: column; gap: 4rem;">
                    <?php foreach ($blocks as $bIdx => $blk):
                        $imageFirst = ($bIdx % 2 === 1);
                        $rawDesc = (string)($blk['description'] ?? '');
                        $safeDesc = nl2br(strip_tags($rawDesc, '<strong><b><em><i><br><ul><li><p>'));
                        $imgHtml = '';
                        if (!empty($blk['image_url'])) {
                            if ($isVideoMedia($blk['image_url'])) {
                                $imgHtml = '<div style="border-radius: 12px; overflow: hidden; border: 1px solid var(--color-gray-200); box-shadow: 0 10px 25px rgba(7, 0, 73, 0.08);">'
                                    . '<video src="' . e(upload_url($blk['image_url'])) . '" autoplay muted loop playsinline controls style="width: 100%; height: auto; display: block; object-fit: cover;"></video>'
                                    . '</div>';
                            } else {
                                $imgHtml = '<div style="border-radius: 12px; overflow: hidden; border: 1px solid var(--color-gray-200); box-shadow: 0 10px 25px rgba(7, 0, 73, 0.08);">'
                                    . '<img src="' . e(upload_url($blk['image_url'])) . '" alt="' . e($blk['title'] ?? '') . '" style="width: 100%; height: auto; display: block; object-fit: cover;">'
                                    . '</div>';
                            }
                        } else {
                            $imgHtml = '<div style="border-radius: 12px; background: var(--color-cream); border: 1px dashed var(--color-gray-300); min-height: 280px; display: flex; align-items: center; justify-content: center; color: #9CA3AF; font-size: 0.9rem;">Upload an image in Page Builder</div>';
                        }
                        ob_start();
                    ?>
                        <div>
                            <?php if (!empty($blk['badge'])): ?>
                                <span class="section-label"><?= e($blk['badge']) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($blk['title'])): ?>
                                <h2 class="section-title" style="margin-bottom: 0.75rem;"><?= e($blk['title']) ?></h2>
                                <div class="section-divider"></div>
                            <?php endif; ?>
                            <?php if ($safeDesc !== ''): ?>
                                <div style="font-size: 1rem; color: #4B5563; line-height: 1.8; margin-bottom: 1.5rem;">
                                    <?= $safeDesc ?>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($blk['cta_text'])): ?>
                                <a href="<?= e(base_url(ltrim((string)($blk['cta_url'] ?? '/contact'), '/'))) ?>" class="btn-primary">
                                    <?= e($blk['cta_text']) ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php
                        $contentHtml = ob_get_clean();
                    ?>
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                            <?= $imageFirst ? ($imgHtml . $contentHtml) : ($contentHtml . $imgHtml) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

    <?php elseif ($key === 'highlights'): ?>
        <?= View::component('highlights', ['customData' => $d]) ?>

    <?php elseif ($key === 'culture_videos'): ?>
        <?= View::component('culture-videos-grid', ['cultureVideos' => $filterBySelected($cultureVideos, $d), 'limit' => 24]) ?>

    <?php elseif ($key === 'gallery'): ?>
        <?= View::component('gallery-grid', ['galleryItems' => $filterBySelected($galleryItems, $d), 'galleryCategories' => $galleryCategories, 'limit' => 24]) ?>

    <?php elseif ($key === 'batches'): ?>
        <?= View::component('batches-table', ['upcomingBatches' => $filterBySelected($upcomingBatches, $d)]) ?>

    <?php elseif ($key === 'why_choose_us'): ?>
        <?= View::component('why-choose-us', ['customData' => $d]) ?>

    <?php elseif ($key === 'enquiry_form'): ?>
        <?= View::component('enquiry-form', ['courses' => $courses]) ?>

    <?php endif; ?>
<?php endforeach; ?>
