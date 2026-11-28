<?php
/** @var array $cultureVideos */
$videos = $cultureVideos ?? [];
$limit = $limit ?? null;
if ($limit !== null) {
    $videos = array_slice($videos, 0, $limit);
}
?>
<style>
    .culture-masonry {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 6px;
    }
    .culture-masonry-item {
        position: relative;
        aspect-ratio: 4 / 3;
        overflow: hidden;
        background-color: var(--color-navy);
    }
    .culture-masonry-item img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .culture-masonry-item:hover img {
        transform: scale(1.04);
    }
</style>

<section class="section" id="culture-videos" style="background-color: var(--color-white); padding-bottom: 3rem;">
    <div class="container-main">
        <div style="margin-bottom: 2.5rem; text-align: center;">
            <span class="section-label">Beyond The Books</span>
            <h2 class="section-title">Life & Culture At Digital Teenz Academy</h2>
            <div class="section-divider-center"></div>
            <p style="color: #4B5563; max-width: 650px; margin: 0 auto;">
                Experience our vibrant campus energy: hackathons, industry project showcases, technical meetups, and graduation ceremonies.
            </p>
        </div>

        <?php if (!empty($videos)): ?>
            <div class="culture-masonry">
                <?php foreach ($videos as $v):
                    $thumb = !empty($v['thumbnail_url']) ? upload_url($v['thumbnail_url']) : '';
                    if (empty($thumb)) continue;
                ?>
                    <div class="culture-masonry-item">
                        <img src="<?= e($thumb) ?>" alt="<?= e($v['title']) ?>" loading="lazy">
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 3rem; background: var(--color-cream); border-radius: 6px;">
                <p style="color: #6B7280; margin: 0;">Campus life photos will be uploaded soon.</p>
            </div>
        <?php endif; ?>
    </div>
</section>
