<?php
/** @var array $course */
/** @var array $batches */
use App\Core\View;
?>
<style>
    .course-detail-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 2.5rem;
        align-items: start;
    }
    @media (min-width: 1024px) {
        .course-detail-grid {
            grid-template-columns: minmax(0, 1.55fr) minmax(320px, 1fr);
            gap: 3rem;
        }
    }
    .course-learn-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 0.75rem;
        margin-bottom: 2rem;
    }
    @media (min-width: 640px) {
        .course-learn-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    .course-learn-item {
        display: flex;
        align-items: flex-start;
        gap: 0.65rem;
        padding: 0.85rem 1rem;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 8px;
        font-size: 0.875rem;
        color: #E5E7EB;
        line-height: 1.5;
    }
</style>

<!-- Course Header Banner -->
<div style="background-color: var(--color-navy); color: #fff; padding: 7.5rem 0 4rem;">
    <div class="container-main">
        <a href="<?= base_url('courses') ?>" style="display: inline-flex; align-items: center; gap: 0.5rem; color: var(--color-gold); font-size: 0.875rem; font-weight: 600; margin-bottom: 1.5rem; text-decoration: none;">
            &larr; Back to All Courses
        </a>

        <div class="course-detail-grid">
            <div>
                <span class="badge-gold" style="margin-bottom: 1rem; display: inline-block;">
                    <?= e($course['mode']) ?> Program
                </span>
                <h1 style="color: #fff; margin-bottom: 1rem;">
                    <?= e($course['title']) ?>
                </h1>
                <p style="color: #D1D5DB; font-size: 1.0625rem; line-height: 1.8; margin-bottom: 1.75rem;">
                    <?= nl2br(e($course['description'])) ?>
                </p>

                <!-- Key Outcomes & Curriculum Highlights -->
                <div class="course-learn-grid">
                    <div class="course-learn-item">
                        <span style="color: var(--color-gold); flex-shrink: 0; margin-top: 2px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        </span>
                        <span>Hands-on live industry projects &amp; practical assignments</span>
                    </div>
                    <div class="course-learn-item">
                        <span style="color: var(--color-gold); flex-shrink: 0; margin-top: 2px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        </span>
                        <span>1-on-1 mentorship from active industry practitioners</span>
                    </div>
                    <div class="course-learn-item">
                        <span style="color: var(--color-gold); flex-shrink: 0; margin-top: 2px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        </span>
                        <span>Resume building, mock interviews &amp; placement support</span>
                    </div>
                    <div class="course-learn-item">
                        <span style="color: var(--color-gold); flex-shrink: 0; margin-top: 2px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        </span>
                        <span>Industry-recognized completion certificate &amp; alumni access</span>
                    </div>
                </div>

                <!-- Program Highlights Meta -->
                <div class="flex items-center gap-6 flex-wrap" style="font-size: 0.875rem; color: #E5E7EB; padding-top: 1.25rem; border-top: 1px solid rgba(255,255,255,0.12);">
                    <div class="flex items-center gap-2">
                        <span style="color: var(--color-gold); display: inline-flex;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        </span>
                        <span>Duration: <strong><?= e($course['duration']) ?></strong></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span style="color: var(--color-gold); display: inline-flex;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
                        </span>
                        <span>Delivery: <strong><?= e($course['mode']) ?></strong></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span style="color: var(--color-gold); display: inline-flex;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
                        </span>
                        <span>Placement Assistance: <strong>Included</strong></span>
                    </div>
                </div>
            </div>

            <!-- Course Card & Fee Box -->
            <div class="card" style="padding: 1.75rem; border-radius: 12px; background: #fff;">
                <?php if (!empty($course['image_url'])): ?>
                    <img src="<?= upload_url($course['image_url']) ?>" alt="<?= e($course['title']) ?>" style="width: 100%; height: 13rem; object-fit: cover; border-radius: 8px; margin-bottom: 1.25rem;">
                <?php endif; ?>

                <div style="margin-bottom: 1.25rem;">
                    <span style="font-size: 0.75rem; color: #6B7280; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em;">Course Fee</span>
                    <div style="font-family: var(--font-heading); font-size: 1.85rem; font-weight: 700; color: var(--color-navy); margin-top: 0.25rem;">
                        <?= format_price($course['price']) ?>
                    </div>
                </div>

                <a href="#course-enquiry" class="btn-secondary w-full" style="display: block; text-align: center; width: 100%; margin-bottom: 0.75rem;">
                    Enrol / Enquire Now
                </a>
                <p style="font-size: 0.75rem; color: #6B7280; text-align: center; margin: 0;">
                    Instalment plans and corporate scholarships available.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Upcoming Batches for this Course -->
<section class="section" style="background-color: var(--color-cream);">
    <div class="container-main">
        <div style="margin-bottom: 2rem;">
            <span class="section-label">Enrollment Schedule</span>
            <h2 class="section-title">Upcoming Batches for <?= e($course['title']) ?></h2>
            <div class="section-divider"></div>
        </div>

        <?php if (!empty($batches)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($batches as $b): ?>
                    <div class="card" style="padding: 1.5rem; background: #fff;">
                        <h4 style="font-size: 1.125rem; font-weight: 700; color: var(--color-navy); margin-bottom: 0.75rem;">
                            <?= e($b['batch_name']) ?>
                        </h4>
                        <div class="flex flex-col gap-2" style="font-size: 0.875rem; color: #4B5563; margin-bottom: 1.25rem;">
                            <div>Starts: <strong><?= format_date($b['start_date']) ?></strong> at <?= format_time($b['start_time']) ?></div>
                            <div>Duration: <?= e($b['duration']) ?></div>
                            <div>Location: <?= e($b['location']) ?></div>
                        </div>

                        <div class="flex items-center justify-between" style="padding-top: 1rem; border-top: 1px solid var(--color-gray-200);">
                            <?php if ($b['available_seats'] > 5): ?>
                                <span class="badge-green"><?= e($b['available_seats']) ?> seats</span>
                            <?php else: ?>
                                <span class="badge-gold"><?= e($b['available_seats']) ?> seats left</span>
                            <?php endif; ?>

                            <a href="#course-enquiry" class="btn-primary btn-sm">
                                Reserve Seat
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 2.5rem; background: #fff; border-radius: 6px;">
                <p style="color: #6B7280; margin-bottom: 1rem;">No public scheduled batches right now for this program.</p>
                <a href="#course-enquiry" class="btn-secondary btn-sm">Request Batch Schedule</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Course Enquiry Form -->
<div id="course-enquiry">
    <?= View::component('enquiry-form', [
        'courses' => [$course['title']],
        'defaultCourse' => $course['title'],
    ]) ?>
</div>
