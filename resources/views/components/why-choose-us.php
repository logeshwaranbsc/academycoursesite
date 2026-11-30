<?php
$cd = $customData ?? [];
$wLabel = !empty($cd['label']) ? $cd['label'] : 'Why Choose Digital Teenz Academy';
$wTitle = !empty($cd['title']) ? $cd['title'] : 'An Education Built For The Real World';
$wDesc = !empty($cd['description']) ? $cd['description'] : 'We don’t simply teach theoretical slides. We engineer immersive learning environments where students build production-grade projects, practice code quality standards, and receive 1-on-1 mentorship until placed.';
$wStats = !empty($cd['stats']) && is_array($cd['stats']) ? $cd['stats'] : [
    ['value' => '500+', 'label' => 'Students Placed'],
    ['value' => '6+', 'label' => 'Years of Excellence'],
    ['value' => '95%', 'label' => 'Placement Rate'],
];
$reasons = !empty($cd['reasons']) && is_array($cd['reasons']) ? $cd['reasons'] : [
    ['title' => 'Industry Expert Trainers', 'description' => 'Instructors are active senior developers and technology architects with years of production expertise.'],
    ['title' => 'Hands-On Practical Lab Training', 'description' => 'Every concept is paired with real code implementation, architectural design, and live problem-solving.'],
    ['title' => 'Live Commercial Client Projects', 'description' => 'Graduate with a tangible GitHub portfolio showcasing real deliverables rather than generic toy tutorials.'],
    ['title' => 'Dedicated Career & Soft Skills Coaching', 'description' => 'Mock behavioral interviews, technical screening preparation, resume optimization, and salary negotiation guidance.'],
    ['title' => 'Direct Corporate Placement Referrals', 'description' => 'Our corporate partnership network guarantees interviews with fast-growing tech startups and MNCs.'],
    ['title' => 'Lifelong Learning Alumni Network', 'description' => 'Continuous access to community updates, refresher workshops, and peer developer circles.'],
];
?>
<section class="section" id="why-us" style="background-color: var(--color-white);">
    <div class="container-main">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
            <!-- Left: Headline & Stats (Aligned & Sticky to fit right side) -->
            <div style="position: sticky; top: 6rem;">
                <span class="section-label"><?= e($wLabel) ?></span>
                <h2 class="section-title"><?= e($wTitle) ?></h2>
                <div class="section-divider"></div>
                <p style="font-size: 1rem; color: #4B5563; line-height: 1.8; margin-bottom: 2rem;">
                    <?= e($wDesc) ?>
                </p>

                <!-- Metrics Counter -->
                <div class="grid grid-cols-3 gap-6" style="padding-top: 1.5rem; border-top: 1px solid var(--color-gray-200);">
                    <?php foreach ($wStats as $sIdx => $st): ?>
                        <div>
                            <div style="font-family: var(--font-heading); font-size: 2rem; font-weight: 700; color: <?= $sIdx === count($wStats) - 1 ? 'var(--color-gold)' : 'var(--color-navy)' ?>; line-height: 1;">
                                <?= e($st['value'] ?? '') ?>
                            </div>
                            <span style="font-size: 0.75rem; text-transform: uppercase; color: #6B7280; font-weight: 600; letter-spacing: 0.05em; display: block; margin-top: 0.35rem;">
                                <?= e($st['label'] ?? '') ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Right: Reasons Checklist -->
            <div class="flex flex-col gap-5">
                <?php foreach ($reasons as $r): ?>
                    <div class="flex items-start gap-4" style="background: var(--color-cream); padding: 1.25rem 1.5rem; border-radius: 6px;">
                        <span style="color: var(--color-gold); font-size: 1.25rem; font-weight: bold; line-height: 1;">✔</span>
                        <div>
                            <h4 style="font-size: 1rem; font-weight: 700; color: var(--color-navy); margin-bottom: 0.25rem;">
                                <?= e($r['title'] ?? '') ?>
                            </h4>
                            <p style="font-size: 0.875rem; color: #4B5563; line-height: 1.6; margin: 0;">
                                <?= e($r['description'] ?? ($r['desc'] ?? '')) ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
