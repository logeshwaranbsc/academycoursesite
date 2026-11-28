<?php
/** @var array $successStories */
$stories = $successStories ?? [];
$limit = $limit ?? null;
if ($limit !== null) {
    $stories = array_slice($stories, 0, $limit);
}
$useCarousel = !empty($showAllLink);
?>
<style>
    .story-reels-wrapper {
        position: relative;
    }
    .story-reels-track {
        display: flex;
        gap: 0.875rem;
        overflow-x: auto;
        scroll-behavior: smooth;
        scroll-snap-type: x mandatory;
        scrollbar-width: none;
        -ms-overflow-style: none;
        padding: 0.25rem 0;
    }
    .story-reels-track::-webkit-scrollbar {
        display: none;
    }
    .story-reels-track .story-reel-card {
        flex: 0 0 calc((100% - 0.875rem) / 2);
        scroll-snap-align: start;
    }
    @media (min-width: 640px) {
        .story-reels-track .story-reel-card {
            flex: 0 0 calc((100% - 1.75rem) / 3);
        }
    }
    @media (min-width: 1024px) {
        .story-reels-track {
            gap: 1rem;
        }
        .story-reels-track .story-reel-card {
            flex: 0 0 calc((100% - 4rem) / 5);
        }
    }
    .story-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 8;
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 50%;
        background: #ffffff;
        color: var(--color-navy);
        border: 1px solid #E5E7EB;
        box-shadow: 0 6px 18px rgba(7, 0, 73, 0.16);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        line-height: 1;
        cursor: pointer;
        transition: transform 0.2s ease, background-color 0.2s ease, color 0.2s ease;
    }
    .story-arrow:hover {
        background-color: var(--color-navy);
        color: #ffffff;
        transform: translateY(-50%) scale(1.06);
    }
    .story-arrow-prev { left: -0.75rem; }
    .story-arrow-next { right: -0.75rem; }
    @media (max-width: 639px) {
        .story-reels-track .story-reel-card {
            max-height: 280px;
        }
        .story-arrow {
            width: 2rem;
            height: 2rem;
            font-size: 1.15rem;
        }
        .story-arrow-prev { left: 0.25rem; }
        .story-arrow-next { right: 0.25rem; }
    }
    .story-reels-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.875rem;
    }
    @media (min-width: 640px) {
        .story-reels-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }
    @media (min-width: 1024px) {
        .story-reels-grid {
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 1rem;
        }
    }
    .story-reel-card {
        position: relative;
        width: 100%;
        aspect-ratio: 9 / 16;
        max-height: 360px;
        border-radius: 14px;
        overflow: hidden;
        background-color: #04002e;
        box-shadow: 0 8px 20px rgba(7, 0, 73, 0.10);
        cursor: pointer;
        transition: transform 0.35s cubic-bezier(0.2, 0.7, 0.2, 1), box-shadow 0.35s ease;
    }
    .story-reel-card video,
    .story-reel-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.55s cubic-bezier(0.2, 0.7, 0.2, 1);
    }
    .story-play-circle {
        transition: transform 0.3s cubic-bezier(0.2, 0.7, 0.2, 1), box-shadow 0.3s ease;
    }
    @media (hover: hover) {
        .story-reel-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 34px rgba(7, 0, 73, 0.22);
        }
        .story-reel-card:hover img,
        .story-reel-card:not(.is-playing):hover video {
            transform: scale(1.04);
        }
        .story-reel-card:hover .story-play-circle {
            transform: scale(1.1);
            box-shadow: 0 10px 26px rgba(7, 0, 73, 0.35);
        }
    }
    @media (prefers-reduced-motion: reduce) {
        .story-reel-card,
        .story-reel-card video,
        .story-reel-card img,
        .story-play-circle {
            transition: none !important;
        }
    }
    .story-play-overlay {
        position: absolute;
        inset: 0;
        z-index: 4;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(10, 24, 40, 0.22);
        transition: opacity 0.2s ease, background 0.2s ease;
    }
    .story-reel-card.is-playing .story-play-overlay {
        opacity: 0;
        pointer-events: none;
    }
    .story-play-circle {
        width: 3.25rem;
        height: 3.25rem;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.92);
        color: var(--color-navy);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35);
        padding-left: 2px;
    }
    .story-mute-btn {
        position: absolute;
        top: 0.65rem;
        right: 0.65rem;
        z-index: 6;
        width: 2rem;
        height: 2rem;
        border-radius: 50%;
        background: rgba(17, 24, 39, 0.68);
        backdrop-filter: blur(4px);
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.2s ease, transform 0.2s ease;
    }
    .story-mute-btn:hover {
        background: rgba(17, 24, 39, 0.88);
        transform: scale(1.06);
    }
</style>

<section class="section-alt" id="success-stories" style="padding-top: 2.5rem;">
    <div class="container-main">
        <div style="text-align: center; max-width: 680px; margin: 0 auto 2rem;">
            <span class="section-label">Real Transformations</span>
            <h2 class="section-title">Our Success Stories</h2>
            <div class="section-divider-center"></div>
            <p style="color: #4B5563;">
                From non-technical backgrounds and career gaps to engineering leads at high-growth tech firms.
            </p>
        </div>

        <?php if (!empty($stories)): ?>
            <?php if ($useCarousel): ?>
                <div class="story-reels-wrapper">
                    <button type="button" class="story-arrow story-arrow-prev" aria-label="Previous stories">&lsaquo;</button>
                    <div class="story-reels-track" id="story-reels-track">
            <?php else: ?>
                <div class="story-reels-grid">
            <?php endif; ?>
                <?php foreach ($stories as $story):
                    $videoUrl = trim((string)($story['video_url'] ?? ''));
                    $hasVideo = $videoUrl !== '';
                    $isYoutubeOrVimeo = $hasVideo && (str_contains($videoUrl, 'youtube.com') || str_contains($videoUrl, 'youtu.be') || str_contains($videoUrl, 'vimeo.com'));
                    $isDirectVideo = $hasVideo && !$isYoutubeOrVimeo;
                    $embed = $isYoutubeOrVimeo ? youtube_embed_url($videoUrl) : '';
                    $thumb = !empty($story['image_url'])
                        ? upload_url($story['image_url'])
                        : ($isYoutubeOrVimeo ? youtube_thumbnail($videoUrl) : '');
                ?>
                    <article class="story-reel-card">
                        <?php if ($isDirectVideo): ?>
                            <video
                                class="story-reel-video"
                                src="<?= e($videoUrl) ?>"
                                loop
                                playsinline
                                preload="metadata"
                                <?= !empty($thumb) ? 'poster="' . e($thumb) . '"' : '' ?>>
                            </video>
                            <div class="story-play-overlay" aria-label="Play story of <?= e($story['student_name']) ?>">
                                <span class="story-play-circle">▶</span>
                            </div>
                            <button type="button" class="story-mute-btn" aria-label="Mute or unmute <?= e($story['student_name']) ?>" title="Mute / Unmute">
                                <svg class="icon-muted" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                                    <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                                    <line x1="23" y1="9" x2="17" y2="15"></line>
                                    <line x1="17" y1="9" x2="23" y2="15"></line>
                                </svg>
                                <svg class="icon-unmuted" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                                    <path d="M15.54 8.46a5 5 0 0 1 0 7.07"></path>
                                    <path d="M19.07 4.93a10 10 0 0 1 0 14.14"></path>
                                </svg>
                            </button>
                        <?php elseif ($isYoutubeOrVimeo): ?>
                            <div class="video-container" style="position: relative; width: 100%; height: 100%;">
                                <?php if (!empty($thumb)): ?>
                                    <img src="<?= e($thumb) ?>" alt="<?= e($story['student_name']) ?>">
                                <?php endif; ?>
                                <button type="button" class="video-play-btn" data-embed="<?= e($embed) ?>" aria-label="Play story of <?= e($story['student_name']) ?>" style="position: absolute; inset: 0; background: rgba(0,0,0,0.25); border: none; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                                    <span class="story-play-circle">▶</span>
                                </button>
                            </div>
                        <?php else: ?>
                            <?php if (!empty($thumb)): ?>
                                <img src="<?= e($thumb) ?>" alt="<?= e($story['student_name']) ?>">
                            <?php else: ?>
                                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: rgba(255,255,255,0.25); font-size: 3rem; font-weight: 700;">
                                    <?= e(get_initials($story['student_name'])) ?>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            <?php if ($useCarousel): ?>
                    </div>
                    <button type="button" class="story-arrow story-arrow-next" aria-label="Next stories">&rsaquo;</button>
                </div>
            <?php else: ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($showAllLink)): ?>
                <div style="text-align: center; margin-top: 2.25rem;">
                    <a href="<?= base_url('success-stories') ?>" class="btn-viewall">
                        <span>View All Stories</span>
                        <span class="btn-viewall-arrow" aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div style="text-align: center; padding: 3rem; background: #fff; border-radius: 6px;">
                <p style="color: #6B7280; margin: 0;">Success stories will be shared soon.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const track = document.getElementById('story-reels-track');
    const prevBtn = document.querySelector('.story-arrow-prev');
    const nextBtn = document.querySelector('.story-arrow-next');

    if (track && prevBtn && nextBtn) {
        const scrollStep = () => {
            const firstCard = track.querySelector('.story-reel-card');
            return firstCard ? firstCard.getBoundingClientRect().width + 16 : 260;
        };
        prevBtn.addEventListener('click', () => {
            track.scrollBy({ left: -scrollStep(), behavior: 'smooth' });
        });
        nextBtn.addEventListener('click', () => {
            track.scrollBy({ left: scrollStep(), behavior: 'smooth' });
        });
    }

    const cards = document.querySelectorAll('.story-reel-card');

    cards.forEach(card => {
        const video = card.querySelector('.story-reel-video');
        if (!video) return;

        // Play / Pause when clicking the card
        card.addEventListener('click', () => {
            if (video.paused) {
                document.querySelectorAll('.story-reel-video').forEach(v => {
                    if (v !== video && !v.paused) {
                        v.pause();
                        v.closest('.story-reel-card')?.classList.remove('is-playing');
                    }
                });
                video.volume = 1;
                video.play();
                card.classList.add('is-playing');
            } else {
                video.pause();
                card.classList.remove('is-playing');
            }
        });

        video.addEventListener('pause', () => card.classList.remove('is-playing'));
        video.addEventListener('play', () => card.classList.add('is-playing'));

        // Mute / Unmute toggle
        const muteBtn = card.querySelector('.story-mute-btn');
        if (muteBtn) {
            const syncMuteIcon = () => {
                muteBtn.querySelector('.icon-muted').style.display = video.muted ? 'block' : 'none';
                muteBtn.querySelector('.icon-unmuted').style.display = video.muted ? 'none' : 'block';
            };
            syncMuteIcon();

            muteBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                video.muted = !video.muted;
                if (!video.muted) {
                    video.volume = 1;
                }
                syncMuteIcon();
            });
        }
    });
});
</script>
