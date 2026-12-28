<?php
/** @var array $settings */
$academyName = $settings['academy_name'] ?? 'Digital Teenz Academy';
$logoUrl = $settings['logo_url'] ?? '';
$email = $settings['email'] ?? '';
$phone = $settings['phone'] ?? '';
$whatsapp = $settings['whatsapp'] ?? '';
$address = $settings['address'] ?? '';
$facebook = $settings['facebook_url'] ?? '';
$instagram = $settings['instagram_url'] ?? '';
$linkedin = $settings['linkedin_url'] ?? '';
$youtube = $settings['youtube_url'] ?? '';

$trustStrip = !empty($settings['trust_strip_json'])
    ? (json_decode((string)$settings['trust_strip_json'], true) ?: \App\Repositories\SettingsRepository::defaultTrustStrip())
    : \App\Repositories\SettingsRepository::defaultTrustStrip();
$trustEnabled = (bool)($trustStrip['enabled'] ?? true);
$trustCards = is_array($trustStrip['cards'] ?? null) ? $trustStrip['cards'] : [];

$reviewsSummary = !empty($settings['reviews_summary_json'])
    ? (json_decode((string)$settings['reviews_summary_json'], true) ?: \App\Repositories\SettingsRepository::defaultReviewsSummary())
    : \App\Repositories\SettingsRepository::defaultReviewsSummary();
$defRev = \App\Repositories\SettingsRepository::defaultReviewsSummary();

$defFounder = \App\Repositories\SettingsRepository::defaultFounder();
$founder = !empty($settings['founder_json'])
    ? (json_decode((string)$settings['founder_json'], true) ?: $defFounder)
    : $defFounder;
$founderEnabled = (bool)($founder['enabled'] ?? true);
$founderImage = (string)($founder['image_url'] ?? '');

$defStory = \App\Repositories\SettingsRepository::defaultStory();
$story = !empty($settings['about_story_json'])
    ? (json_decode((string)$settings['about_story_json'], true) ?: $defStory)
    : $defStory;
$storyEnabled = (bool)($story['enabled'] ?? true);
$storyImage = (string)($story['image_url'] ?? $defStory['image_url']);
?>
<div class="card" style="max-width: 800px; padding: 2.25rem;">
    <div style="margin-bottom: 2rem;">
        <h3 style="font-size: 1.25rem; color: var(--color-navy); margin-bottom: 0.35rem;">Academy & Website Settings</h3>
        <p style="font-size: 0.875rem; color: #6B7280; margin: 0;">
            Updates made here immediately reflect on the public website header, announcement bar, footer, and contact desk.
        </p>
    </div>

    <form action="<?= base_url('admin/settings') ?>" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <!-- Brand Details -->
        <div style="margin-bottom: 1.5rem;">
            <label class="form-label">Academy Name <span style="color:red;">*</span></label>
            <input type="text" name="academy_name" value="<?= e($academyName) ?>" class="form-input" required>
        </div>

        <!-- Logo Upload -->
        <div style="margin-bottom: 1.5rem; padding: 1.25rem; background: #f9fafb; border: 1px dashed var(--color-gray-300); border-radius: 6px;">
            <label class="form-label">Academy Logo</label>
            <div class="flex items-center gap-6" style="margin-top: 0.5rem;">
                <div style="width: 120px; height: 50px; background: #fff; border: 1px solid var(--color-gray-200); border-radius: 4px; display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 0.25rem;">
                    <?php if (!empty($logoUrl)): ?>
                        <img id="logo-preview-img" src="<?= upload_url($logoUrl) ?>" alt="Logo" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                    <?php else: ?>
                        <span id="logo-placeholder" style="font-size: 0.75rem; color: #9CA3AF;">No logo</span>
                        <img id="logo-preview-img" src="" alt="Preview" style="display: none; max-height: 100%; max-width: 100%; object-fit: contain;">
                    <?php endif; ?>
                </div>
                <div class="flex-1">
                    <input type="file" name="logo" accept="image/*" class="form-input" data-preview="logo-preview-img">
                    <p style="font-size: 0.75rem; color: #6B7280; margin-top: 0.25rem;">PNG, SVG, or WEBP recommended. Max 2MB.</p>
                </div>
            </div>
        </div>

        <!-- Contact Information -->
        <h4 style="font-size: 1rem; color: var(--color-navy); margin-bottom: 1rem; padding-top: 1rem; border-top: 1px solid var(--color-gray-200);">
            Contact Coordinates
        </h4>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4" style="margin-bottom: 1rem;">
            <div>
                <label class="form-label">Official Email</label>
                <input type="email" name="email" value="<?= e($email) ?>" class="form-input" placeholder="info@academy.com">
            </div>
            <div>
                <label class="form-label">Contact Phone</label>
                <input type="text" name="phone" value="<?= e($phone) ?>" class="form-input" placeholder="+91 98765 43210">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4" style="margin-bottom: 1rem;">
            <div>
                <label class="form-label">WhatsApp Number</label>
                <input type="text" name="whatsapp" value="<?= e($whatsapp) ?>" class="form-input" placeholder="+91 98765 43210">
            </div>
            <div>
                <label class="form-label">Physical Campus Address</label>
                <input type="text" name="address" value="<?= e($address) ?>" class="form-input" placeholder="Building, Street, City, Pincode">
            </div>
        </div>

        <!-- Social Media Links -->
        <h4 style="font-size: 1rem; color: var(--color-navy); margin-bottom: 1rem; padding-top: 1rem; border-top: 1px solid var(--color-gray-200);">
            Social Media Handles
        </h4>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4" style="margin-bottom: 1rem;">
            <div>
                <label class="form-label">Facebook URL</label>
                <input type="url" name="facebook_url" value="<?= e($facebook) ?>" class="form-input" placeholder="https://facebook.com/...">
            </div>
            <div>
                <label class="form-label">Instagram URL</label>
                <input type="url" name="instagram_url" value="<?= e($instagram) ?>" class="form-input" placeholder="https://instagram.com/...">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4" style="margin-bottom: 2rem;">
            <div>
                <label class="form-label">LinkedIn URL</label>
                <input type="url" name="linkedin_url" value="<?= e($linkedin) ?>" class="form-input" placeholder="https://linkedin.com/company/...">
            </div>
            <div>
                <label class="form-label">YouTube URL</label>
                <input type="url" name="youtube_url" value="<?= e($youtube) ?>" class="form-input" placeholder="https://youtube.com/@...">
            </div>
        </div>

        <!-- Home Page Trust Strip (Below Hero) -->
        <div style="padding-top: 1.25rem; border-top: 1px solid var(--color-gray-200); margin-bottom: 2rem;">
            <div class="flex items-center justify-between gap-4 flex-wrap" style="margin-bottom: 1rem;">
                <div>
                    <h4 style="font-size: 1rem; color: var(--color-navy); margin: 0 0 0.2rem 0;">
                        Home Page Trust Strip (Below Hero Section)
                    </h4>
                    <p style="font-size: 0.8125rem; color: #6B7280; margin: 0;">
                        5 highlight cards displayed immediately below the home page hero section.
                    </p>
                </div>
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <label for="trust-strip-enabled" style="font-size: 0.8125rem; font-weight: 600; color: var(--color-navy); margin: 0;">Section Status:</label>
                    <select id="trust-strip-enabled" name="trust_strip_enabled" class="form-input" style="width: auto; padding: 0.35rem 0.75rem; font-size: 0.875rem; font-weight: 600;">
                        <option value="1" <?= $trustEnabled ? 'selected' : '' ?>>Enabled (Show on Home Page)</option>
                        <option value="0" <?= !$trustEnabled ? 'selected' : '' ?>>Disabled (Hidden)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php
                $defaultCards = \App\Repositories\SettingsRepository::defaultTrustStrip()['cards'];
                for ($i = 1; $i <= 5; $i++):
                    $card = $trustCards[$i - 1] ?? [];
                    $def = $defaultCards[$i - 1];
                    $valTitle = array_key_exists('title', $card) ? (string)$card['title'] : $def['title'];
                    $valSub = array_key_exists('subtitle', $card) ? (string)$card['subtitle'] : $def['subtitle'];
                    $valStars = array_key_exists('show_stars', $card) ? (bool)$card['show_stars'] : (bool)$def['show_stars'];
                ?>
                    <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 6px; padding: 0.9rem;">
                        <div class="flex items-center justify-between" style="margin-bottom: 0.5rem;">
                            <span style="font-size: 0.75rem; font-weight: 700; color: var(--color-navy);">Card <?= $i ?></span>
                            <label style="display: inline-flex; align-items: center; gap: 0.35rem; font-size: 0.75rem; color: #B45309; cursor: pointer;">
                                <input type="checkbox" name="trust_card_<?= $i ?>_stars" value="1" <?= $valStars ? 'checked' : '' ?>>
                                ★★★★★ Stars
                            </label>
                        </div>
                        <input type="text" name="trust_card_<?= $i ?>_title" value="<?= e($valTitle) ?>" class="form-input" placeholder="<?= e($def['title']) ?>" style="margin-bottom: 0.45rem; padding: 0.4rem 0.65rem;">
                        <input type="text" name="trust_card_<?= $i ?>_subtitle" value="<?= e($valSub) ?>" class="form-input" placeholder="<?= e($def['subtitle']) ?>" style="padding: 0.4rem 0.65rem; font-size: 0.8125rem;">
                    </div>
                <?php endfor; ?>
            </div>
        </div>

        <!-- Google Reviews Summary Card -->
        <div style="padding-top: 1.25rem; border-top: 1px solid var(--color-gray-200); margin-bottom: 2rem;">
            <div style="margin-bottom: 1rem;">
                <h4 style="font-size: 1rem; color: var(--color-navy); margin: 0 0 0.2rem 0;">
                    Google Reviews Section (Summary Card)
                </h4>
                <p style="font-size: 0.8125rem; color: #6B7280; margin: 0;">
                    Controls the heading and dark-navy Google rating summary card shown next to your testimonials.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4" style="margin-bottom: 0.85rem;">
                <div>
                    <label class="form-label">Section Eyebrow</label>
                    <input type="text" name="reviews_eyebrow" value="<?= e($reviewsSummary['eyebrow'] ?? $defRev['eyebrow']) ?>" class="form-input" placeholder="REVIEWS">
                </div>
                <div>
                    <label class="form-label">Section Heading</label>
                    <input type="text" name="reviews_heading" value="<?= e($reviewsSummary['heading'] ?? $defRev['heading']) ?>" class="form-input" placeholder="What learners say on Google">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="form-label">Google Rating</label>
                    <input type="text" name="reviews_rating" value="<?= e($reviewsSummary['rating'] ?? $defRev['rating']) ?>" class="form-input" placeholder="4.9">
                </div>
                <div>
                    <label class="form-label">Review Count Text</label>
                    <input type="text" name="reviews_count_text" value="<?= e($reviewsSummary['review_count_text'] ?? $defRev['review_count_text']) ?>" class="form-input" placeholder="Based on 150+ reviews">
                </div>
                <div>
                    <label class="form-label">Google Reviews URL</label>
                    <input type="url" name="reviews_google_url" value="<?= e($reviewsSummary['google_url'] ?? '') ?>" class="form-input" placeholder="https://g.page/r/...">
                </div>
            </div>
        </div>

        <!-- About Page: Founder Section -->
        <div style="padding-top: 1.25rem; border-top: 1px solid var(--color-gray-200); margin-bottom: 2rem;">
            <div class="flex items-center justify-between gap-4 flex-wrap" style="margin-bottom: 1rem;">
                <div>
                    <h4 style="font-size: 1rem; color: var(--color-navy); margin: 0 0 0.2rem 0;">
                        About Page — Founder Section
                    </h4>
                    <p style="font-size: 0.8125rem; color: #6B7280; margin: 0;">
                        Founder photo, bio, and quote displayed on the About Us page.
                    </p>
                </div>
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <label for="founder-enabled" style="font-size: 0.8125rem; font-weight: 600; color: var(--color-navy); margin: 0;">Section Status:</label>
                    <select id="founder-enabled" name="founder_enabled" class="form-input" style="width: auto; padding: 0.35rem 0.75rem; font-size: 0.875rem; font-weight: 600;">
                        <option value="1" <?= $founderEnabled ? 'selected' : '' ?>>Enabled (Show on About Page)</option>
                        <option value="0" <?= !$founderEnabled ? 'selected' : '' ?>>Disabled (Hidden)</option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom: 1rem; padding: 1rem; background: #f9fafb; border: 1px dashed var(--color-gray-300); border-radius: 6px;">
                <label class="form-label">Founder Photo</label>
                <div class="flex items-center gap-5" style="margin-top: 0.4rem;">
                    <div style="width: 72px; height: 72px; background: #fff; border: 1px solid var(--color-gray-200); border-radius: 8px; display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0;">
                        <?php if ($founderImage !== ''): ?>
                            <img id="founder-preview-img" src="<?= upload_url($founderImage) ?>" alt="Founder" style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <span style="font-size: 0.7rem; color: #9CA3AF;">No photo</span>
                            <img id="founder-preview-img" src="" alt="Preview" style="display: none; width: 100%; height: 100%; object-fit: cover;">
                        <?php endif; ?>
                    </div>
                    <div class="flex-1">
                        <input type="file" name="founder_image" accept="image/*" class="form-input" data-preview="founder-preview-img">
                        <?php if ($founderImage !== ''): ?>
                            <label style="display: inline-flex; align-items: center; gap: 0.4rem; margin-top: 0.45rem; font-size: 0.75rem; color: #B91C1C; cursor: pointer;">
                                <input type="checkbox" name="clear_founder_image" value="1">
                                Remove current founder photo
                            </label>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4" style="margin-bottom: 0.85rem;">
                <div>
                    <label class="form-label">Section Eyebrow</label>
                    <input type="text" name="founder_eyebrow" value="<?= e($founder['eyebrow'] ?? $defFounder['eyebrow']) ?>" class="form-input" placeholder="A NOTE FROM OUR FOUNDER">
                </div>
                <div>
                    <label class="form-label">Founder Name</label>
                    <input type="text" name="founder_name" value="<?= e($founder['name'] ?? $defFounder['name']) ?>" class="form-input" placeholder="e.g. Karthik Raja">
                </div>
                <div>
                    <label class="form-label">Role &amp; Experience Line</label>
                    <input type="text" name="founder_role" value="<?= e($founder['role'] ?? $defFounder['role']) ?>" class="form-input" placeholder="Founder &amp; Lead Trainer · 8+ years in digital marketing">
                </div>
            </div>

            <div style="margin-bottom: 0.85rem;">
                <label class="form-label">Founder's Note / Quote (2–3 sentences)</label>
                <textarea name="founder_quote" rows="3" class="form-input" placeholder="Why Digital Teenz exists, and the promise made to every learner..."><?= e($founder['quote'] ?? $defFounder['quote']) ?></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="form-label">Direct Email</label>
                    <input type="email" name="founder_email" value="<?= e($founder['email'] ?? $defFounder['email']) ?>" class="form-input" placeholder="founder@yourdomain.com">
                </div>
                <div>
                    <label class="form-label">LinkedIn Profile URL</label>
                    <input type="url" name="founder_linkedin_url" value="<?= e($founder['linkedin_url'] ?? '') ?>" class="form-input" placeholder="https://linkedin.com/in/...">
                </div>
                <div>
                    <label class="form-label">Founder's Talk / Video URL</label>
                    <input type="url" name="founder_talk_url" value="<?= e($founder['talk_url'] ?? '') ?>" class="form-input" placeholder="https://youtube.com/...">
                </div>
            </div>
        </div>

        <!-- About Page: Our Story Section -->
        <div style="padding-top: 1.25rem; border-top: 1px solid var(--color-gray-200); margin-bottom: 2rem;">
            <div class="flex items-center justify-between gap-4 flex-wrap" style="margin-bottom: 1rem;">
                <div>
                    <h4 style="font-size: 1rem; color: var(--color-navy); margin: 0 0 0.2rem 0;">
                        About Page — Our Story Section
                    </h4>
                    <p style="font-size: 0.8125rem; color: #6B7280; margin: 0;">
                        Story heading, narrative paragraphs, and classroom/team photo shown on the About Us page.
                    </p>
                </div>
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <label for="story-enabled" style="font-size: 0.8125rem; font-weight: 600; color: var(--color-navy); margin: 0;">Section Status:</label>
                    <select id="story-enabled" name="story_enabled" class="form-input" style="width: auto; padding: 0.35rem 0.75rem; font-size: 0.875rem; font-weight: 600;">
                        <option value="1" <?= $storyEnabled ? 'selected' : '' ?>>Enabled (Show on About Page)</option>
                        <option value="0" <?= !$storyEnabled ? 'selected' : '' ?>>Disabled (Hidden)</option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom: 1rem; padding: 1rem; background: #f9fafb; border: 1px dashed var(--color-gray-300); border-radius: 6px;">
                <label class="form-label">Classroom / Team Photo</label>
                <div class="flex items-center gap-5" style="margin-top: 0.4rem;">
                    <div style="width: 110px; height: 72px; background: #fff; border: 1px solid var(--color-gray-200); border-radius: 8px; display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0;">
                        <?php if ($storyImage !== ''): ?>
                            <img id="story-preview-img" src="<?= upload_url($storyImage) ?>" alt="Our Story" style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <span style="font-size: 0.7rem; color: #9CA3AF;">No photo</span>
                            <img id="story-preview-img" src="" alt="Preview" style="display: none; width: 100%; height: 100%; object-fit: cover;">
                        <?php endif; ?>
                    </div>
                    <div class="flex-1">
                        <input type="file" name="story_image" accept="image/*" class="form-input" data-preview="story-preview-img">
                        <?php if ($storyImage !== ''): ?>
                            <label style="display: inline-flex; align-items: center; gap: 0.4rem; margin-top: 0.45rem; font-size: 0.75rem; color: #B91C1C; cursor: pointer;">
                                <input type="checkbox" name="clear_story_image" value="1">
                                Remove current photo
                            </label>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4" style="margin-bottom: 0.85rem;">
                <div>
                    <label class="form-label">Section Eyebrow</label>
                    <input type="text" name="story_eyebrow" value="<?= e($story['eyebrow'] ?? $defStory['eyebrow']) ?>" class="form-input" placeholder="OUR STORY">
                </div>
                <div>
                    <label class="form-label">Section Heading</label>
                    <input type="text" name="story_heading" value="<?= e($story['heading'] ?? $defStory['heading']) ?>" class="form-input" placeholder="Started to close the gap between courses and jobs">
                </div>
            </div>

            <div>
                <label class="form-label">Story Content (Separate paragraphs with a blank line)</label>
                <textarea name="story_content" rows="6" class="form-input" placeholder="Write your academy story..."><?= e($story['content'] ?? $defStory['content']) ?></textarea>
            </div>
        </div>

        <div class="flex items-center justify-end">
            <button type="submit" class="btn-primary" style="padding: 0.75rem 2rem;">
                Save Settings
            </button>
        </div>
    </form>
</div>
