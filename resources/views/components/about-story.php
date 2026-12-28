<?php
/** @var array $settings */
$resolvedSettings = $settings ?? [];
if (empty($resolvedSettings)) {
    try {
        $resolvedSettings = (new \App\Repositories\SettingsRepository())->get();
    } catch (\Throwable $ignored) {
    }
}

$defStory = \App\Repositories\SettingsRepository::defaultStory();
$story = !empty($resolvedSettings['about_story_json'])
    ? (json_decode((string)$resolvedSettings['about_story_json'], true) ?: $defStory)
    : $defStory;

$storyEnabled = (bool)($story['enabled'] ?? true);
if (!$storyEnabled) {
    return;
}

$eyebrow = trim((string)($story['eyebrow'] ?? '')) ?: $defStory['eyebrow'];
$heading = trim((string)($story['heading'] ?? '')) ?: $defStory['heading'];
$imageUrl = array_key_exists('image_url', $story) ? trim((string)$story['image_url']) : $defStory['image_url'];
$content = trim((string)($story['content'] ?? '')) ?: $defStory['content'];
$paragraphs = array_values(array_filter(
    array_map('trim', preg_split("/\r\n\r\n|\n\n|\r\r/", $content) ?: []),
    static fn(string $p): bool => $p !== ''
));
?>
<section class="story-section" id="our-story">
    <div class="container-main">
        <div class="story-grid">
            <div class="story-copy">
                <div class="story-eyebrow"><?= e($eyebrow) ?></div>
                <h2 class="story-heading"><?= e($heading) ?></h2>

                <div class="story-paragraphs">
                    <?php foreach ($paragraphs as $para): ?>
                        <p><?= nl2br(e($para)) ?></p>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="story-media-wrap">
                <?php if ($imageUrl !== ''): ?>
                    <img src="<?= upload_url($imageUrl) ?>" alt="<?= e($heading) ?>" class="story-photo">
                <?php else: ?>
                    <div class="story-photo-placeholder">
                        Classroom or team photo
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
