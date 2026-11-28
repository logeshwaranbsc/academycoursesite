<?php
/** @var array $placements */
$placementList = $placements ?? [];
$limit = $limit ?? null;
if ($limit !== null) {
    $placementList = array_slice($placementList, 0, $limit);
}
$useMarquee = !empty($showAllLink);
?>
<style>
    .placements-grid-bg {
        background-color: #ffffff;
        background-image:
            linear-gradient(to right, rgba(7, 0, 73, 0.04) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(7, 0, 73, 0.04) 1px, transparent 1px);
        background-size: 44px 44px;
    }
    .placement-marquee-wrap {
        overflow: hidden;
        width: 100%;
        padding: 0.75rem 0 1.25rem;
        -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 5%, #000 95%, transparent 100%);
        mask-image: linear-gradient(to right, transparent 0%, #000 5%, #000 95%, transparent 100%);
    }
    .placement-marquee-track {
        display: flex;
        align-items: stretch;
        gap: 1.75rem;
        width: max-content;
        animation: dtPlacementMarquee 32s linear infinite;
        will-change: transform;
    }
    .placement-marquee-wrap:hover .placement-marquee-track {
        animation-play-state: paused;
    }
    @keyframes dtPlacementMarquee {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    @media (prefers-reduced-motion: reduce) {
        .placement-marquee-wrap {
            overflow-x: auto;
            -webkit-mask-image: none;
            mask-image: none;
        }
        .placement-marquee-track {
            animation: none;
        }
    }
    .placement-showcase-card {
        background: #ffffff;
        border: 1px solid #E5E7EB;
        border-radius: 16px;
        padding: 1.75rem 1.35rem 1.5rem;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        box-shadow: 0 8px 24px rgba(7, 0, 73, 0.05);
        position: relative;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .placement-marquee-track .placement-showcase-card {
        width: 300px;
        flex-shrink: 0;
    }
    @media (max-width: 639px) {
        .placement-marquee-track {
            gap: 1rem;
        }
        .placement-marquee-track .placement-showcase-card {
            width: 240px;
            padding: 1.35rem 1rem 1.25rem;
        }
        .placement-stage {
            height: 185px;
        }
        .placement-photo {
            width: 126px;
            height: 162px;
        }
    }
    .placement-showcase-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 32px rgba(7, 0, 73, 0.1);
    }
    .placement-stage {
        position: relative;
        width: 100%;
        height: 220px;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        margin-bottom: 1.15rem;
    }
    .placement-placed-stack {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        line-height: 0.88;
        font-family: var(--font-heading);
        font-weight: 800;
        font-size: 3.45rem;
        letter-spacing: 0.02em;
        color: rgba(37, 99, 235, 0.24);
        user-select: none;
        pointer-events: none;
        z-index: 1;
    }
    .placement-placed-stack span:nth-child(1) { color: rgba(37, 99, 235, 0.40); }
    .placement-placed-stack span:nth-child(2) { color: rgba(37, 99, 235, 0.25); }
    .placement-placed-stack span:nth-child(3) { color: rgba(37, 99, 235, 0.14); }
    .placement-confetti {
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 1;
        background-image:
            radial-gradient(circle at 16% 28%, #f59e0b 3px, transparent 3.5px),
            radial-gradient(circle at 84% 24%, #10b981 3px, transparent 3.5px),
            radial-gradient(circle at 12% 58%, #3b82f6 2.5px, transparent 3px),
            radial-gradient(circle at 88% 52%, #ec4899 2.5px, transparent 3px),
            radial-gradient(circle at 20% 76%, #eab308 3px, transparent 3.5px),
            radial-gradient(circle at 80% 74%, #6366f1 2.5px, transparent 3px);
    }
    .placement-photo {
        position: relative;
        z-index: 2;
        width: 148px;
        height: 190px;
        border-radius: 14px 14px 10px 10px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(7, 0, 73, 0.14);
        background-color: var(--color-navy);
    }
    .placement-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top center;
    }
</style>

<section class="section placements-grid-bg" id="placements" style="padding-bottom: 2.5rem;">
    <div class="container-main">
        <div style="text-align: center; max-width: 680px; margin: 0 auto 2.5rem;">
            <span class="section-label">Proven Track Record</span>
            <h2 class="section-title">Maximizing Your Career Potential: Proven Placements</h2>
            <div class="section-divider-center"></div>
            <p style="color: #4B5563;">
                Our alumni build outstanding careers at leading technology companies, startups, and multinational corporations worldwide.
            </p>
        </div>

        <?php if (!empty($placementList)): ?>
            <?php if ($useMarquee): ?>
                <div class="placement-marquee-wrap">
                    <div class="placement-marquee-track">
                        <?php for ($loop = 0; $loop < 2; $loop++): ?>
                            <?php foreach ($placementList as $p): ?>
                                <article class="placement-showcase-card" <?= $loop === 1 ? 'aria-hidden="true"' : '' ?>>
                                    <div class="placement-stage">
                                        <div class="placement-placed-stack" aria-hidden="true">
                                            <span>PLACED</span>
                                            <span>PLACED</span>
                                            <span>PLACED</span>
                                        </div>
                                        <div class="placement-confetti" aria-hidden="true"></div>
                                        <div class="placement-photo">
                                            <?php if (!empty($p['image_url'])): ?>
                                                <img src="<?= upload_url($p['image_url']) ?>" alt="<?= $loop === 0 ? e($p['student_name']) : '' ?>">
                                            <?php else: ?>
                                                <div style="width: 100%; height: 100%; background: linear-gradient(145deg, var(--color-navy), var(--color-navy-light)); color: #fff; font-weight: 700; font-size: 2.25rem; display: flex; align-items: center; justify-content: center;">
                                                    <?= e(get_initials($p['student_name'])) ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <h4 style="font-size: 1.15rem; font-weight: 800; color: var(--color-navy); text-transform: uppercase; letter-spacing: 0.02em; margin-bottom: 0.3rem;">
                                        <?= e($p['student_name']) ?>
                                    </h4>
                                    <span style="font-size: 0.75rem; color: #6B7280; display: block;">
                                        Placed At
                                    </span>
                                    <div style="font-size: 0.9375rem; font-weight: 700; color: var(--color-navy); margin-top: 0.15rem;">
                                        <?= e($p['company']) ?>
                                    </div>
                                    <p style="font-size: 0.75rem; color: var(--color-gold-dark); font-weight: 600; margin-top: 0.45rem; margin-bottom: 0;">
                                        <?= e($p['designation']) ?><?= !empty($p['course']) ? ' · ' . e($p['course']) : '' ?>
                                    </p>
                                </article>
                            <?php endforeach; ?>
                        <?php endfor; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <?php foreach ($placementList as $p): ?>
                        <article class="card placement-showcase-card">
                            <div class="placement-stage">
                                <div class="placement-placed-stack" aria-hidden="true">
                                    <span>PLACED</span>
                                    <span>PLACED</span>
                                    <span>PLACED</span>
                                </div>
                                <div class="placement-confetti" aria-hidden="true"></div>
                                <div class="placement-photo">
                                    <?php if (!empty($p['image_url'])): ?>
                                        <img src="<?= upload_url($p['image_url']) ?>" alt="<?= e($p['student_name']) ?>">
                                    <?php else: ?>
                                        <div style="width: 100%; height: 100%; background: linear-gradient(145deg, var(--color-navy), var(--color-navy-light)); color: #fff; font-weight: 700; font-size: 2.25rem; display: flex; align-items: center; justify-content: center;">
                                            <?= e(get_initials($p['student_name'])) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <h4 style="font-size: 1.2rem; font-weight: 800; color: var(--color-navy); text-transform: uppercase; letter-spacing: 0.02em; margin-bottom: 0.35rem;">
                                <?= e($p['student_name']) ?>
                            </h4>
                            <span style="font-size: 0.75rem; color: #6B7280; display: block;">
                                Placed At
                            </span>
                            <div style="font-size: 0.9375rem; font-weight: 700; color: var(--color-navy); margin-top: 0.15rem;">
                                <?= e($p['company']) ?>
                            </div>
                            <p style="font-size: 0.75rem; color: var(--color-gold-dark); font-weight: 600; margin-top: 0.5rem; margin-bottom: 0;">
                                <?= e($p['designation']) ?><?= !empty($p['course']) ? ' · ' . e($p['course']) : '' ?>
                            </p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($showAllLink)): ?>
                <div style="text-align: center; margin-top: 1.25rem;">
                    <a href="<?= base_url('placements') ?>" class="btn-viewall">
                        <span>View More Placements</span>
                        <span class="btn-viewall-arrow" aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div style="text-align: center; padding: 3rem; background: var(--color-cream); border-radius: 6px;">
                <p style="color: #6B7280; margin: 0;">Placement records will be updated shortly.</p>
            </div>
        <?php endif; ?>
    </div>
</section>
