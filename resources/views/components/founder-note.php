<?php
/** @var array $settings */
$resolvedSettings = $settings ?? [];
if (empty($resolvedSettings)) {
    try {
        $resolvedSettings = (new \App\Repositories\SettingsRepository())->get();
    } catch (\Throwable $ignored) {
    }
}

$defFounder = \App\Repositories\SettingsRepository::defaultFounder();
$founder = !empty($resolvedSettings['founder_json'])
    ? (json_decode((string)$resolvedSettings['founder_json'], true) ?: $defFounder)
    : $defFounder;

$founderEnabled = (bool)($founder['enabled'] ?? true);
if (!$founderEnabled) {
    return;
}

$founderEyebrow = trim((string)($founder['eyebrow'] ?? '')) ?: $defFounder['eyebrow'];
$founderName = trim((string)($founder['name'] ?? '')) ?: $defFounder['name'];
$founderRole = trim((string)($founder['role'] ?? '')) ?: $defFounder['role'];
$founderImage = trim((string)($founder['image_url'] ?? ''));
$founderQuote = trim((string)($founder['quote'] ?? '')) ?: $defFounder['quote'];
$founderEmail = trim((string)($founder['email'] ?? '')) ?: $defFounder['email'];
$founderLinkedin = trim((string)($founder['linkedin_url'] ?? ''));
$founderTalk = trim((string)($founder['talk_url'] ?? ''));
?>
<section class="founder-section" id="founder-note">
    <div class="container-main">
        <div class="founder-grid">
            <div class="founder-photo-wrap">
                <?php if ($founderImage !== ''): ?>
                    <img src="<?= upload_url($founderImage) ?>" alt="<?= e($founderName) ?>" class="founder-photo">
                <?php else: ?>
                    <div class="founder-photo-placeholder">
                        Founder photo
                    </div>
                <?php endif; ?>
            </div>

            <div class="founder-content">
                <div style="color: #1d4ed8; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; margin-bottom: 0.85rem;">
                    <?= e($founderEyebrow) ?>
                </div>

                <h2 style="font-size: clamp(1.5rem, 2.6vw, 2rem); color: #0b1437; font-weight: 700; line-height: 1.35; margin: 0 0 1.35rem 0;">
                    &ldquo;<?= e($founderQuote) ?>&rdquo;
                </h2>

                <div style="margin-bottom: 1.25rem;">
                    <div style="color: #0b1437; font-size: 1rem; font-weight: 700; margin-bottom: 0.2rem;">
                        <?= e($founderName) ?>
                    </div>
                    <div style="color: #4b5563; font-size: 0.9375rem; line-height: 1.55;">
                        <?= e($founderRole) ?>
                    </div>
                </div>

                <?php if ($founderEmail !== ''): ?>
                    <p style="color: #4b5563; font-size: 0.9375rem; line-height: 1.65; margin: 0 0 1.25rem 0;">
                        Have a question or a concern? Write to me directly at
                        <a href="mailto:<?= e($founderEmail) ?>" style="color: #1d4ed8; font-weight: 500; text-decoration: underline; text-underline-offset: 3px;"><?= e($founderEmail) ?></a>
                        &ndash; I read every email.
                    </p>
                <?php endif; ?>

                <div class="flex items-center gap-6 flex-wrap">
                    <a href="<?= e($founderLinkedin !== '' ? $founderLinkedin : '#') ?>" <?= $founderLinkedin !== '' ? 'target="_blank" rel="noopener noreferrer"' : '' ?> style="color: #1d4ed8; font-size: 0.9375rem; font-weight: 600; text-decoration: underline; text-underline-offset: 4px;">
                        LinkedIn profile &rarr;
                    </a>
                    <a href="<?= e($founderTalk !== '' ? $founderTalk : '#') ?>" <?= $founderTalk !== '' ? 'target="_blank" rel="noopener noreferrer"' : '' ?> style="color: #1d4ed8; font-size: 0.9375rem; font-weight: 600; text-decoration: underline; text-underline-offset: 4px;">
                        Watch the founder&rsquo;s talk &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
