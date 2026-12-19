<?php
/** @var array $settings */
$trustStrip = !empty($settings['trust_strip_json'])
    ? (json_decode((string)$settings['trust_strip_json'], true) ?: \App\Repositories\SettingsRepository::defaultTrustStrip())
    : \App\Repositories\SettingsRepository::defaultTrustStrip();

$enabled = (bool)($trustStrip['enabled'] ?? true);
$cards = is_array($trustStrip['cards'] ?? null) ? $trustStrip['cards'] : [];

if (!$enabled || empty($cards)) {
    return;
}
?>
<section class="trust-strip-section">
    <div class="container-main">
        <div class="trust-strip-grid" style="grid-template-columns: repeat(<?= min(5, max(1, count($cards))) ?>, minmax(0, 1fr));">
            <?php foreach ($cards as $card): ?>
                <div class="trust-strip-card">
                    <?php if (!empty($card['show_stars'])): ?>
                        <div class="trust-strip-stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <?php endif; ?>
                    <?php if (!empty($card['title'])): ?>
                        <div class="trust-strip-title"><?= e($card['title']) ?></div>
                    <?php endif; ?>
                    <?php if (!empty($card['subtitle'])): ?>
                        <div class="trust-strip-subtitle"><?= e($card['subtitle']) ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
