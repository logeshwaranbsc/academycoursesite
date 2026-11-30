<?php
$cd = $customData ?? [];
$hTitle = !empty($cd['title']) ? $cd['title'] : '';
$hSubtitle = !empty($cd['subtitle']) ? $cd['subtitle'] : 'Four foundational pillars engineered to bridge academic learning and high-impact enterprise engineering.';
$customItems = (!empty($cd['items']) && is_array($cd['items'])) ? $cd['items'] : null;
$accents = ['cyan', 'gold', 'purple', 'emerald'];
?>
<section id="highlights" class="freaky-highlights-section">
    <!-- Ambient Dynamic Background & Cyber Grid -->
    <div class="freaky-bg-grid"></div>
    <canvas id="freaky-particle-canvas" class="freaky-canvas"></canvas>
    <div class="freaky-aurora-orb orb-1"></div>
    <div class="freaky-aurora-orb orb-2"></div>
    <div class="freaky-aurora-orb orb-3"></div>

    <div class="container-main">
        <!-- Section Header with Pulsing Beacon Badge -->
        <div class="freaky-header">
            <h2 class="freaky-title">
                <?php if ($hTitle !== ''): ?>
                    <?= e($hTitle) ?>
                <?php else: ?>
                    Engineered For <span class="text-gradient-gold">Peak Performance</span>
                <?php endif; ?>
            </h2>
            <p class="freaky-subtitle">
                <?= e($hSubtitle) ?>
            </p>
        </div>

        <?php if ($customItems !== null): ?>
            <div class="freaky-cards-grid" id="freaky-cards-container">
                <?php foreach ($customItems as $idx => $item):
                    $accent = $accents[$idx % count($accents)];
                    $num = str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT);
                ?>
                    <div class="freaky-card reveal-init" data-accent="<?= $accent ?>">
                        <div class="freaky-card-glow"></div>
                        <div class="freaky-card-inner">
                            <span class="card-number"><?= $num ?></span>
                            <?php if (!empty($item['tag'])): ?>
                                <div class="card-tag"><?= e($item['tag']) ?></div>
                            <?php endif; ?>
                            <h3 class="card-title"><?= e($item['title'] ?? '') ?></h3>
                            <p class="card-desc"><?= e($item['description'] ?? '') ?></p>
                            <div class="card-footer">
                                <?php if (!empty($item['badge1'])): ?><span class="badge-micro"><?= e($item['badge1']) ?></span><?php endif; ?>
                                <?php if (!empty($item['badge2'])): ?><span class="badge-micro"><?= e($item['badge2']) ?></span><?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
        <!-- 4 3D Holographic Interactive Cards -->
        <div class="freaky-cards-grid" id="freaky-cards-container">
            <!-- 01. Industry-Relevant Training -->
            <div class="freaky-card reveal-init" data-accent="cyan">
                <div class="freaky-card-glow"></div>
                <div class="freaky-card-inner">
                    <span class="card-number">01</span>
                    <div class="icon-wrapper">
                        <div class="icon-pulse-ring"></div>
                        <div class="icon-box">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="16 18 22 12 16 6"></polyline>
                                <polyline points="8 6 2 12 8 18"></polyline>
                                <line x1="14" y1="4" x2="10" y2="20"></line>
                            </svg>
                        </div>
                    </div>
                    <div class="card-tag">CURRICULUM 4.0</div>
                    <h3 class="card-title">Industry-Relevant Training</h3>
                    <p class="card-desc">
                        Our curriculum is continuously updated in collaboration with top tech employers to ensure you learn what the market actually demands.
                    </p>
                    <div class="card-footer">
                        <span class="badge-micro">Enterprise Stacks</span>
                        <span class="badge-micro">Live Revisions</span>
                    </div>
                </div>
            </div>

            <!-- 02. Expert Mentorship -->
            <div class="freaky-card reveal-init" data-accent="gold">
                <div class="freaky-card-glow"></div>
                <div class="freaky-card-inner">
                    <span class="card-number">02</span>
                    <div class="icon-wrapper">
                        <div class="icon-pulse-ring"></div>
                        <div class="icon-box">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="card-tag">1-ON-1 GUIDANCE</div>
                    <h3 class="card-title">Expert Mentorship</h3>
                    <p class="card-desc">
                        Learn directly from seasoned practitioners with years of hands-on production experience in enterprise software and product companies.
                    </p>
                    <div class="card-footer">
                        <span class="badge-micro">Senior Staff Tech</span>
                        <span class="badge-micro">Weekly Code Reviews</span>
                    </div>
                </div>
            </div>

            <!-- 03. Practical Learning -->
            <div class="freaky-card reveal-init" data-accent="purple">
                <div class="freaky-card-glow"></div>
                <div class="freaky-card-inner">
                    <span class="card-number">03</span>
                    <div class="icon-wrapper">
                        <div class="icon-pulse-ring"></div>
                        <div class="icon-box">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="card-tag">HANDS-ON LABS</div>
                    <h3 class="card-title">Practical Learning</h3>
                    <p class="card-desc">
                        Real-world projects, architectural design reviews, and portfolio assignments prepare you for the actual demands of day-to-day engineering.
                    </p>
                    <div class="card-footer">
                        <span class="badge-micro">Live Architectures</span>
                        <span class="badge-micro">Portfolio Repos</span>
                    </div>
                </div>
            </div>

            <!-- 04. Career Support -->
            <div class="freaky-card reveal-init" data-accent="emerald">
                <div class="freaky-card-glow"></div>
                <div class="freaky-card-inner">
                    <span class="card-number">04</span>
                    <div class="icon-wrapper">
                        <div class="icon-pulse-ring"></div>
                        <div class="icon-box">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="20" x2="18" y2="10"></line>
                                <line x1="12" y1="20" x2="12" y2="4"></line>
                                <line x1="6" y1="20" x2="6" y2="14"></line>
                                <polyline points="3 8 9 2 15 8"></polyline>
                            </svg>
                        </div>
                    </div>
                    <div class="card-tag">CAREER ACCELERATOR</div>
                    <h3 class="card-title">Career Support</h3>
                    <p class="card-desc">
                        From resume engineering and LinkedIn profiling to technical mock interviews and direct placement referrals with hiring partners.
                    </p>
                    <div class="card-footer">
                        <span class="badge-micro">100+ Hiring Partners</span>
                        <span class="badge-micro">Mock Interviews</span>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>
