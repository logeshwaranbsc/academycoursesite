<?php
/** @var array $courses */
$courses = $courses ?? [];
$selectedCourse = $defaultCourse ?? ($_GET['course'] ?? old('course', ''));
?>
<style>
    .enquiry-modern-card {
        background: #ffffff;
        padding: 2.25rem;
        border-radius: 16px;
        box-shadow: 0 24px 50px -12px rgba(0, 0, 0, 0.38);
        color: var(--color-charcoal);
        border: 1px solid rgba(255, 255, 255, 0.15);
    }
    @media (max-width: 639px) {
        .enquiry-modern-card {
            padding: 1.35rem;
        }
    }
    .enquiry-row-2 {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1rem;
        margin-bottom: 1rem;
    }
    @media (min-width: 640px) {
        .enquiry-row-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    .enquiry-label {
        display: block;
        font-size: 0.8125rem;
        font-weight: 600;
        color: #1E293B;
        margin-bottom: 0.4rem;
    }
    .enquiry-modern-card .form-input {
        width: 100%;
        background-color: #F8FAFC;
        border: 1.5px solid #E2E8F0;
        border-radius: 10px;
        padding: 0.72rem 0.95rem;
        font-size: 0.9375rem;
        color: #070049;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
    }
    .enquiry-modern-card .form-input:focus {
        background-color: #ffffff;
        border-color: #d4a72c;
        box-shadow: 0 0 0 3px rgba(212, 167, 44, 0.18);
        outline: none;
    }
    .enquiry-modern-card .form-input.error {
        border-color: #dc2626;
        background-color: #fef2f2;
    }
    .enquiry-submit-btn {
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.9rem 1.5rem;
        border: none;
        border-radius: 9999px;
        background: linear-gradient(135deg, #d4a72c, #b8871b);
        color: #ffffff;
        font-size: 0.95rem;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 8px 22px rgba(212, 167, 44, 0.35);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .enquiry-submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(212, 167, 44, 0.45);
    }
    .enquiry-submit-btn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none;
    }
</style>

<section class="section" id="enquiry" style="background-color: var(--color-navy); color: #fff;">
    <div class="container-main">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
            <!-- Left: Info Column -->
            <div>
                <span class="section-label" style="color: var(--color-gold);">Get In Touch</span>
                <h2 class="section-title-white">Start Your Career Journey Today</h2>
                <div class="section-divider" style="background-color: var(--color-gold);"></div>
                <p style="color: #D1D5DB; font-size: 1rem; line-height: 1.8; margin-bottom: 2rem;">
                    Submit your details and an experienced admissions counsellor will get in touch with you within one business day to discuss syllabus details, fee structures, and batch availability.
                </p>

                <div class="flex flex-col gap-4">
                    <?php
                    $points = [
                        'Personalised course advisory based on your career goals',
                        'Detailed fee breakdown & flexible instalment options',
                        'Upcoming batch schedule & seat reservations',
                        'Free trial session & demo lecture scheduling'
                    ];
                    foreach ($points as $p):
                    ?>
                        <div class="flex items-center gap-3">
                            <span style="color: var(--color-gold); display: inline-flex; flex-shrink: 0;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                            </span>
                            <span style="font-size: 0.9375rem; color: #E5E7EB;"><?= e($p) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Right: Modern Interactive Form -->
            <div class="enquiry-modern-card">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; margin-bottom: 0.5rem;">
                    <h3 style="font-size: 1.35rem; font-weight: 700; color: var(--color-navy); margin: 0;">
                        Course Enquiry &amp; Counselling
                    </h3>
                </div>
                <p style="font-size: 0.85rem; color: #64748B; margin-bottom: 1.5rem;">
                    Fill in your details below and our academic advisor will call you back.
                </p>

                <div id="enquiry-feedback"></div>

                <form id="public-enquiry-form" action="<?= base_url('contact') ?>" method="POST" novalidate>
                    <?= csrf_field() ?>

                    <!-- Honeypot Field (Hidden from humans, traps automated spam bots) -->
                    <div style="display: none !important;">
                        <input type="text" name="website_url" tabindex="-1" autocomplete="off">
                    </div>

                    <!-- Row 1: Full Name + Phone Number -->
                    <div class="enquiry-row-2">
                        <div>
                            <label for="enquiry-name" class="enquiry-label">Full Name <span style="color: #dc2626;">*</span></label>
                            <input type="text" id="enquiry-name" name="name" class="form-input" placeholder="e.g. Rahul Sharma" value="<?= e(old('name')) ?>" required>
                            <span class="field-error error-name form-error"></span>
                        </div>

                        <div>
                            <label for="enquiry-phone" class="enquiry-label">Phone Number <span style="color: #dc2626;">*</span></label>
                            <input type="tel" id="enquiry-phone" name="phone" class="form-input" placeholder="e.g. +91 98765 43210" value="<?= e(old('phone')) ?>" required>
                            <span class="field-error error-phone form-error"></span>
                        </div>
                    </div>

                    <!-- Row 2: Email + Interested Program -->
                    <div class="enquiry-row-2">
                        <div>
                            <label for="enquiry-email" class="enquiry-label">Email Address (Optional)</label>
                            <input type="email" id="enquiry-email" name="email" class="form-input" placeholder="e.g. rahul@example.com" value="<?= e(old('email')) ?>">
                            <span class="field-error error-email form-error"></span>
                        </div>

                        <div>
                            <label for="enquiry-course" class="enquiry-label">Interested Program</label>
                            <select id="enquiry-course" name="course" class="form-input">
                                <option value="">Select a Course Program</option>
                                <?php foreach ($courses as $c):
                                    $title = is_array($c) ? $c['title'] : (string)$c;
                                    $isSelected = ($title === $selectedCourse);
                                ?>
                                    <option value="<?= e($title) ?>" <?= $isSelected ? 'selected' : '' ?>>
                                        <?= e($title) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <span class="field-error error-course form-error"></span>
                        </div>
                    </div>

                    <!-- Row 3: Message -->
                    <div style="margin-bottom: 1.5rem;">
                        <label for="enquiry-message" class="enquiry-label">Message / Questions (Optional)</label>
                        <textarea id="enquiry-message" name="message" class="form-input" rows="3" placeholder="Tell us about your background, career goals, or any specific questions..."><?= e(old('message')) ?></textarea>
                        <span class="field-error error-message form-error"></span>
                    </div>

                    <button type="submit" class="enquiry-submit-btn">
                        Submit Enquiry &rarr;
                    </button>

                    <p style="font-size: 0.75rem; color: #64748B; text-align: center; margin-top: 0.85rem; margin-bottom: 0;">
                        Response within 1 business day · We respect your privacy
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>
