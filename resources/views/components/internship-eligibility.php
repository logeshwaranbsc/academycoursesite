<?php
$bullets = [
    'Internship completion letter based on assessed work',
    'Portfolio and LinkedIn profile review',
    'Mock interviews and resume support',
    'Interview referrals where openings are available',
    'Freelancing guidance: pricing, proposals, first clients',
];

$audiences = [
    ['title' => 'Students (Class 12 and college)', 'desc' => 'learn a job skill alongside your studies.'],
    ['title' => 'Graduates & career switchers', 'desc' => 'move into a digital marketing role.'],
    ['title' => 'Business owners', 'desc' => 'grow your own shop, clinic or brand online.'],
    ['title' => 'Freelancers & homemakers', 'desc' => 'build flexible, skill-based income.'],
];
?>
<section class="internship-section" id="internship-eligibility">
    <div class="container-main">
        <div class="internship-grid">
            <!-- Left Column: Internship & Career Support -->
            <div>
                <div class="internship-eyebrow">INTERNSHIP &amp; CAREER SUPPORT</div>
                <h2 class="internship-heading">One month of supervised, real-world practice</h2>
                <p class="internship-intro">
                    After training, you work in a small team on business briefs under a mentor: planning, executing, reporting and presenting to a &ldquo;client&rdquo;, the way an agency does.
                </p>

                <ul class="internship-bullets">
                    <?php foreach ($bullets as $item): ?>
                        <li><?= e($item) ?></li>
                    <?php endforeach; ?>
                </ul>

                <div class="internship-disclaimer">
                    We support your job search honestly: we do not promise jobs, salaries or guaranteed income.
                </div>
            </div>

            <!-- Right Column: Who Can Join -->
            <div>
                <div class="internship-eyebrow">WHO CAN JOIN</div>
                <h2 class="internship-heading">No marketing background needed</h2>

                <div class="eligibility-cards">
                    <?php foreach ($audiences as $aud): ?>
                        <div class="eligibility-card">
                            <strong><?= e($aud['title']) ?></strong> &ndash; <?= e($aud['desc']) ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <p class="eligibility-note">
                    You only need a laptop and basic computer skills. Classes in English with Tamil support, at our Coimbatore centre or live online.
                </p>
            </div>
        </div>
    </div>
</section>
