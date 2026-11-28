<?php
/** @var array $settings */
/** @var array $courses */
use App\Core\View;

$phone = $settings['phone'] ?? '+91 98765 43210';
$email = $settings['email'] ?? 'info@Digital Teenz Academyacademy.com';
$address = $settings['address'] ?? '123, Education Hub, Koramangala, Bangalore – 560 095';
$whatsapp = $settings['whatsapp'] ?? '+91 98765 43210';
?>
<!-- Page Hero Banner -->
<div style="background-color: var(--color-navy); color: #fff; padding: 4.5rem 0 3.5rem;">
    <div class="container-main">
        <span class="section-label" style="color: var(--color-gold);">Admissions & Counselling</span>
        <h1 style="color: #fff; margin-bottom: 1rem;">Get In Touch With Our Career Advisors</h1>
        <div class="section-divider" style="background-color: var(--color-gold);"></div>
        <p style="color: #D1D5DB; font-size: 1.125rem; max-width: 750px; line-height: 1.8;">
            Have questions about our curriculums, batch schedules, fees, or job placement assistance? Reach out to our expert academic advisors today.
        </p>
    </div>
</div>

<!-- Contact Information Cards -->
<section class="section" style="background-color: var(--color-cream); padding: 4rem 0 2rem;">
    <div class="container-main">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Campus Address -->
            <div class="card" style="padding: 1.75rem;">
                <div style="width: 2.75rem; height: 2.75rem; border-radius: 10px; background: rgba(15, 35, 71, 0.07); color: var(--color-navy); display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                </div>
                <h4 style="font-size: 1rem; color: var(--color-navy); margin-bottom: 0.35rem;">Visit Campus</h4>
                <p style="font-size: 0.875rem; color: #4B5563; line-height: 1.6; margin: 0;">
                    <?= e($address) ?>
                </p>
            </div>

            <!-- Phone Counselling -->
            <div class="card" style="padding: 1.75rem;">
                <div style="width: 2.75rem; height: 2.75rem; border-radius: 10px; background: rgba(15, 35, 71, 0.07); color: var(--color-navy); display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                </div>
                <h4 style="font-size: 1rem; color: var(--color-navy); margin-bottom: 0.35rem;">Call Admissions</h4>
                <p style="font-size: 0.875rem; color: #4B5563; line-height: 1.6; margin: 0;">
                    <a href="tel:<?= e($phone) ?>" style="color: var(--color-navy); font-weight: 600;"><?= e($phone) ?></a><br>
                    Mon - Sat: 9:00 AM - 7:00 PM
                </p>
            </div>

            <!-- Email Inquiries -->
            <div class="card" style="padding: 1.75rem;">
                <div style="width: 2.75rem; height: 2.75rem; border-radius: 10px; background: rgba(15, 35, 71, 0.07); color: var(--color-navy); display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                </div>
                <h4 style="font-size: 1rem; color: var(--color-navy); margin-bottom: 0.35rem;">Email Support</h4>
                <p style="font-size: 0.875rem; color: #4B5563; line-height: 1.6; margin: 0;">
                    <a href="mailto:<?= e($email) ?>" style="color: var(--color-navy); font-weight: 600;"><?= e($email) ?></a><br>
                    Quick response within 24 hours
                </p>
            </div>

            <!-- WhatsApp Chat -->
            <div class="card" style="padding: 1.75rem;">
                <div style="width: 2.75rem; height: 2.75rem; border-radius: 10px; background: rgba(212, 167, 44, 0.14); color: var(--color-gold-dark); display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                </div>
                <h4 style="font-size: 1rem; color: var(--color-navy); margin-bottom: 0.35rem;">WhatsApp Chat</h4>
                <p style="font-size: 0.875rem; color: #4B5563; line-height: 1.6; margin: 0;">
                    <a href="https://wa.me/<?= preg_replace('/\D/', '', $whatsapp) ?>" target="_blank" rel="noopener" style="color: var(--color-gold-dark); font-weight: 600;">Instant WhatsApp Chat</a><br>
                    Direct advisor assistance
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Public Enquiry Form Component -->
<?= View::component('enquiry-form', ['courses' => $courses ?? []]) ?>
