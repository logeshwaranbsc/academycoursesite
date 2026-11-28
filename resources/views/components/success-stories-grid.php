<?php
/** @var array $successStories */
$stories = $successStories ?? [];
$limit = $limit ?? null;
if ($limit !== null) {
    $stories = array_slice($stories, 0, $limit);
}
?>
<section class="section-alt" id="success-stories">
    <div class="container-main">
        <div style="text-align: center; max-width: 680px; margin: 0 auto 3rem;">
            <span class="section-label">Real Transformations</span>
            <h2 class="section-title">Our Success Stories</h2>
            <div class="section-divider-center"></div>
            <p style="color: #4B5563;">
                From non-technical backgrounds and career gaps to engineering leads at high-growth tech firms.
            </p>
        </div>

        <?php if (!empty($stories)): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach ($stories as $story):
                    $hasVideo = !empty($story['video_url']);
                    $embed = $hasVideo ? youtube_embed_url($story['video_url']) : '';
                    $thumb = !empty($story['image_url'])
                        ? upload_url($story['image_url'])
                        : ($hasVideo ? youtube_thumbnail($story['video_url']) : '');
                ?>
                    <article class="card" style="padding: 0; overflow: hidden; border-radius: 12px; position: relative; aspect-ratio: 3/4; background-color: var(--color-navy); display: flex; flex-direction: column; justify-content: flex-end;">
                        <!-- Portrait Media / Video Container -->
                        <div class="<?= $hasVideo ? 'video-container' : '' ?>" style="position: absolute; inset: 0; background-color: var(--color-navy); overflow: hidden;">
                            <?php if (!empty($thumb)): ?>
                                <img src="<?= e($thumb) ?>" alt="<?= e($story['student_name']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: rgba(255,255,255,0.2); font-size: 4rem; font-weight: 700;">
                                    <?= e(get_initials($story['student_name'])) ?>
                                </div>
                            <?php endif; ?>

                            <!-- Gradient Overlay -->
                            <div style="position: absolute; inset: 0; background: linear-gradient(180deg, rgba(16,36,62,0.1) 0%, rgba(16,36,62,0.35) 55%, rgba(10,24,40,0.92) 100%); pointer-events: none;"></div>

                            <?php if ($hasVideo): ?>
                                <button type="button" class="video-play-btn" data-embed="<?= e($embed) ?>" aria-label="Play story of <?= e($story['student_name']) ?>" style="position: absolute; inset: 0; background: transparent; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 2;">
                                    <span style="width: 3.5rem; height: 3.5rem; background: rgba(255,255,255,0.92); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; color: var(--color-navy); box-shadow: 0 8px 20px rgba(0,0,0,0.35);">
                                        ▶
                                    </span>
                                </button>
                            <?php endif; ?>
                        </div>

                        <!-- Bottom Caption Overlay -->
                        <div style="position: relative; z-index: 3; padding: 1.25rem; color: #fff; pointer-events: none;">
                            <span style="display: inline-block; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: var(--color-gold); margin-bottom: 0.35rem; letter-spacing: 0.06em;">
                                <?= e($story['student_name']) ?>
                            </span>
                            <h3 style="font-size: 1.05rem; font-weight: 700; color: #fff; margin-bottom: 0.35rem; line-height: 1.3;">
                                <?= e($story['title']) ?>
                            </h3>
                            <p style="font-size: 0.8125rem; color: #D1D5DB; line-height: 1.5; margin: 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                <?= e($story['description']) ?>
                            </p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if (!empty($showAllLink)): ?>
                <div style="text-align: center; margin-top: 2.5rem;">
                    <a href="<?= base_url('success-stories') ?>" class="btn-outline btn-sm">
                        View All Stories &rarr;
                    </a>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div style="text-align: center; padding: 3rem; background: #fff; border-radius: 6px;">
                <p style="color: #6B7280; margin: 0;">Success stories will be shared soon.</p>
            </div>
        <?php endif; ?>
    </div>
</section>
