<?php
/** @var array $testimonials */
/** @var array $settings */
$testimonialList = $testimonials ?? [];
$limit = $limit ?? null;
if ($limit !== null) {
    $testimonialList = array_slice($testimonialList, 0, $limit);
}

$resolvedSettings = $settings ?? [];
if (empty($resolvedSettings)) {
    try {
        $resolvedSettings = (new \App\Repositories\SettingsRepository())->get();
    } catch (\Throwable $ignored) {
    }
}

$defRev = \App\Repositories\SettingsRepository::defaultReviewsSummary();
$reviewsSummary = !empty($resolvedSettings['reviews_summary_json'])
    ? (json_decode((string)$resolvedSettings['reviews_summary_json'], true) ?: $defRev)
    : $defRev;

$eyebrow = trim((string)($reviewsSummary['eyebrow'] ?? '')) ?: $defRev['eyebrow'];
$heading = trim((string)($reviewsSummary['heading'] ?? '')) ?: $defRev['heading'];
$ratingVal = trim((string)($reviewsSummary['rating'] ?? '')) ?: $defRev['rating'];
$countText = trim((string)($reviewsSummary['review_count_text'] ?? '')) ?: $defRev['review_count_text'];
$googleUrl = trim((string)($reviewsSummary['google_url'] ?? ''));
?>
<section class="reviews-section" id="testimonials">
    <div class="container-main">
        <div class="reviews-header">
            <div class="reviews-eyebrow"><?= e($eyebrow) ?></div>
            <h2 class="reviews-heading"><?= e($heading) ?></h2>
        </div>

        <div class="reviews-grid">
            <!-- Left Dark Navy Google Rating Summary Card -->
            <div class="reviews-summary-card">
                <div class="reviews-summary-top">
                    <div class="reviews-summary-label">Google rating</div>
                    <div class="reviews-summary-score"><?= e($ratingVal) ?></div>
                    <div class="reviews-stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <div class="reviews-summary-count"><?= e($countText) ?></div>
                </div>

                <?php if ($googleUrl !== ''): ?>
                    <a href="<?= e($googleUrl) ?>" target="_blank" rel="noopener noreferrer" class="reviews-summary-link">
                        Read all reviews on Google &rarr;
                    </a>
                <?php else: ?>
                    <a href="<?= base_url('testimonials') ?>" class="reviews-summary-link">
                        Read all reviews on Google &rarr;
                    </a>
                <?php endif; ?>
            </div>

            <!-- Review Cards -->
            <?php if (!empty($testimonialList)): ?>
                <?php foreach ($testimonialList as $t):
                    $rating = max(1, min(5, (int)($t['rating'] ?? 5)));
                    $hasVideo = !empty($t['video_url']);
                    $embed = $hasVideo ? youtube_embed_url($t['video_url']) : '';
                    $dateLabel = !empty($t['created_at']) ? date('M Y', strtotime((string)$t['created_at'])) : '';
                    $metaParts = array_filter([
                        'Google review',
                        !empty($t['course']) ? $t['course'] : $dateLabel,
                    ]);
                ?>
                    <article class="reviews-card">
                        <div>
                            <div class="reviews-stars" aria-label="<?= $rating ?> out of 5 stars">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <span style="color: <?= $i <= $rating ? '#f5a623' : '#e5e7eb' ?>;">&#9733;</span>
                                <?php endfor; ?>
                            </div>

                            <p class="reviews-quote">
                                &ldquo;<?= e($t['testimonial']) ?>&rdquo;
                            </p>
                        </div>

                        <div class="reviews-author-wrap">
                            <div class="reviews-author-name"><?= e($t['student_name']) ?></div>
                            <div class="reviews-author-meta"><?= e(implode(' · ', $metaParts)) ?></div>
                            <?php if ($hasVideo && $embed !== ''): ?>
                                <button type="button" class="video-play-btn reviews-video-trigger" data-embed="<?= e($embed) ?>">
                                    &#9654; Watch video review
                                </button>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <article class="reviews-card" style="grid-column: span 3; align-items: center; justify-content: center; text-align: center; color: #6B7280;">
                    Reviews will appear here once added in Admin &rarr; Testimonials.
                </article>
            <?php endif; ?>
        </div>
    </div>
</section>
