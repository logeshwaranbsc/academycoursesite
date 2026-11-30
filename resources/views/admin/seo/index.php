<?php
/** @var array $allPages */
/** @var array|null $selectedPage */
/** @var bool $isNewMode */
/** @var array $global */
/** @var array $pageSections */
/** @var array $defaultSections */
/** @var array $mediaLibrary */

$page = $isNewMode ? [] : ($selectedPage ?? []);
$pageId = (int)($page['id'] ?? 0);
$isHome = !$isNewMode && (($page['page_url'] ?? '') === '/');
$formAction = $isNewMode || $pageId === 0
    ? base_url('admin/seo/pages')
    : base_url("admin/seo/pages/{$pageId}");

// Normalize media items with full upload URLs for JS preview
$jsMedia = [
    'banners' => array_map(fn($b) => [
        'id' => (int)$b['id'],
        'title' => $b['title'] ?? 'Banner',
        'subtitle' => $b['subtitle'] ?? '',
        'image' => !empty($b['image_url']) ? upload_url($b['image_url']) : '',
        'raw_image' => $b['image_url'] ?? '',
    ], $mediaLibrary['banners'] ?? []),
    'placements' => array_map(fn($p) => [
        'id' => (int)$p['id'],
        'title' => $p['student_name'] ?? '',
        'subtitle' => trim(($p['designation'] ?? '') . (!empty($p['company']) ? ' @ ' . $p['company'] : '')),
        'image' => !empty($p['image_url']) ? upload_url($p['image_url']) : '',
    ], $mediaLibrary['placements'] ?? []),
    'success_stories' => array_map(fn($s) => [
        'id' => (int)$s['id'],
        'title' => $s['student_name'] ?? ($s['title'] ?? 'Success Story'),
        'subtitle' => $s['title'] ?? '',
        'image' => !empty($s['image_url']) ? upload_url($s['image_url']) : '',
        'has_video' => !empty($s['video_url']),
    ], $mediaLibrary['success_stories'] ?? []),
    'testimonials' => array_map(fn($t) => [
        'id' => (int)$t['id'],
        'title' => $t['student_name'] ?? '',
        'subtitle' => $t['course'] ?? '',
        'image' => !empty($t['student_image']) ? upload_url($t['student_image']) : '',
        'has_video' => !empty($t['video_url']),
    ], $mediaLibrary['testimonials'] ?? []),
    'courses' => array_map(fn($c) => [
        'id' => (int)$c['id'],
        'title' => $c['title'] ?? '',
        'subtitle' => trim(($c['duration'] ?? '') . (!empty($c['mode']) ? ' • ' . $c['mode'] : '')),
        'image' => !empty($c['image_url']) ? upload_url($c['image_url']) : '',
    ], $mediaLibrary['courses'] ?? []),
    'culture_videos' => array_map(fn($v) => [
        'id' => (int)$v['id'],
        'title' => $v['title'] ?? 'Culture Video',
        'subtitle' => $v['description'] ?? '',
        'image' => !empty($v['thumbnail_url']) ? upload_url($v['thumbnail_url']) : '',
        'has_video' => !empty($v['video_url']),
    ], $mediaLibrary['culture_videos'] ?? []),
    'gallery' => array_map(fn($g) => [
        'id' => (int)$g['id'],
        'title' => $g['title'] ?? 'Gallery Photo',
        'subtitle' => $g['category'] ?? '',
        'image' => !empty($g['image_url']) ? upload_url($g['image_url']) : '',
    ], $mediaLibrary['gallery'] ?? []),
    'batches' => array_map(fn($b) => [
        'id' => (int)$b['id'],
        'title' => $b['batch_name'] ?? 'Batch',
        'subtitle' => trim(($b['start_date'] ?? '') . (!empty($b['start_time']) ? ' • ' . $b['start_time'] : '')),
        'image' => '',
    ], $mediaLibrary['batches'] ?? []),
];
?>

<style>
    .pb-shell { max-width: 1040px; }
    .pb-card {
        background: #fff;
        border: 1px solid var(--color-gray-200);
        border-radius: 10px;
        margin-bottom: 1rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        overflow: hidden;
    }
    .pb-section-header {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem;
        padding: 0.9rem 1.25rem; background: #f8fafc; border-bottom: 1px solid var(--color-gray-200);
        cursor: pointer; user-select: none;
    }
    .pb-section-body { padding: 1.25rem; }
    .pb-badge {
        width: 1.75rem; height: 1.75rem; border-radius: 9999px;
        background: var(--color-navy); color: #fff; font-size: 0.78rem; font-weight: 700;
        display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .pb-picker-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(195px, 1fr));
        gap: 0.75rem;
        margin-top: 0.75rem;
    }
    .pb-pick-card {
        border: 2px solid var(--color-gray-200);
        border-radius: 8px;
        padding: 0.6rem;
        background: #fff;
        cursor: pointer;
        transition: border-color 0.15s ease, background 0.15s ease;
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
    }
    .pb-pick-card.selected {
        border-color: var(--color-navy);
        background: #eff6ff;
    }
    .pb-pick-thumb {
        width: 100%; height: 96px; border-radius: 6px; overflow: hidden;
        background: #f1f5f9; display: flex; align-items: center; justify-content: center;
        position: relative;
    }
    .pb-pick-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .pb-video-pill {
        position: absolute; bottom: 6px; right: 6px;
        background: rgba(15, 23, 42, 0.85); color: #fff;
        font-size: 0.68rem; font-weight: 600; padding: 0.15rem 0.45rem; border-radius: 4px;
    }
    .pb-sticky-save {
        position: sticky; bottom: 1rem; z-index: 20;
        background: rgba(255, 255, 255, 0.96); backdrop-filter: blur(8px);
        border: 1px solid var(--color-gray-200); border-radius: 10px;
        padding: 0.85rem 1.25rem; display: flex; align-items: center; justify-content: space-between; gap: 1rem;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12); margin-top: 1.25rem;
    }
</style>

<div class="pb-shell">
    <!-- Top Bar -->
    <div class="pb-card" style="padding: 1.25rem 1.5rem;">
        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;">
            <div>
                <h3 style="font-size: 1.2rem; color: var(--color-navy); margin: 0 0 0.2rem;">
                    <?= $isNewMode ? 'Create New Page' : 'Page Builder &amp; Customization' ?>
                </h3>
                <p style="font-size: 0.85rem; color: #6B7280; margin: 0;">
                    Build a page like the Home page by selecting from your uploaded videos, placed students, testimonials, courses, and images.
                </p>
            </div>
            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.5rem;">
                <?php if (!$isNewMode && !empty($allPages)): ?>
                    <select
                        aria-label="Select page"
                        class="form-input"
                        style="min-width: 240px;"
                        onchange="if (this.value) window.location.href = '<?= base_url('admin/seo') ?>?page_id=' + this.value;"
                    >
                        <?php foreach ($allPages as $p): ?>
                            <option value="<?= (int)$p['id'] ?>" <?= ((int)$p['id'] === $pageId) ? 'selected' : '' ?>>
                                <?= e($p['page_name']) ?> (<?= e($p['page_url']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>
                <?php if (!$isNewMode && !empty($page['page_url'])): ?>
                    <a href="<?= base_url(ltrim($page['page_url'], '/')) ?>" target="_blank" class="btn-outline btn-sm">View Page ↗</a>
                <?php endif; ?>
                <?php if ($isNewMode): ?>
                    <a href="<?= base_url('admin/seo') ?>" class="btn-outline btn-sm">Cancel</a>
                <?php else: ?>
                    <a href="<?= base_url('admin/seo?mode=new') ?>" class="btn-primary btn-sm">+ Create New Page</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- All Created Pages Table -->
    <details class="pb-card" open>
        <summary class="pb-section-header">
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <span class="pb-badge" style="background: #059669;">📄</span>
                <div>
                    <strong style="color: var(--color-navy); font-size: 0.95rem;">All Created Pages (<?= count($allPages) ?>)</strong>
                    <div style="font-size: 0.78rem; color: #6B7280;">View, edit, preview, or delete any page</div>
                </div>
            </div>
            <span style="font-size: 0.75rem; color: #6B7280;">Click to toggle</span>
        </summary>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; font-size: 0.85rem;">
                <thead>
                    <tr style="background: #f8fafc; border-bottom: 1px solid var(--color-gray-200); text-align: left; color: #475569;">
                        <th style="padding: 0.75rem 1rem;">#</th>
                        <th style="padding: 0.75rem 1rem;">Page Name</th>
                        <th style="padding: 0.75rem 1rem;">Slug / URL</th>
                        <th style="padding: 0.75rem 1rem;">SEO Title</th>
                        <th style="padding: 0.75rem 1rem;">Status</th>
                        <th style="padding: 0.75rem 1rem; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($allPages)): ?>
                        <tr><td colspan="6" style="padding: 1.5rem; text-align: center; color: #6B7280;">No pages created yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($allPages as $idx => $p):
                            $isSelectedRow = !$isNewMode && (int)$p['id'] === $pageId;
                            $isActiveStatus = ($p['status'] ?? 'active') === 'active';
                        ?>
                            <tr style="border-bottom: 1px solid var(--color-gray-200); <?= $isSelectedRow ? 'background: #eff6ff;' : '' ?>">
                                <td style="padding: 0.7rem 1rem; color: #6B7280;"><?= $idx + 1 ?></td>
                                <td style="padding: 0.7rem 1rem; font-weight: 600; color: var(--color-navy);">
                                    <?= e($p['page_name']) ?>
                                    <?php if ($isSelectedRow): ?>
                                        <span style="font-size: 0.7rem; background: #dbeafe; color: #1d4ed8; padding: 0.1rem 0.45rem; border-radius: 9999px; margin-left: 0.35rem;">Editing</span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 0.7rem 1rem;">
                                    <code style="background: #f1f5f9; padding: 0.15rem 0.45rem; border-radius: 4px; color: #0f172a; font-size: 0.8rem;"><?= e($p['page_url']) ?></code>
                                </td>
                                <td style="padding: 0.7rem 1rem; color: #475569; max-width: 260px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    <?= e($p['seo_title'] ?? '') ?>
                                </td>
                                <td style="padding: 0.7rem 1rem;">
                                    <span style="font-size: 0.75rem; font-weight: 600; padding: 0.2rem 0.55rem; border-radius: 9999px; background: <?= $isActiveStatus ? '#dcfce7' : '#fef3c7' ?>; color: <?= $isActiveStatus ? '#166534' : '#92400e' ?>;">
                                        <?= e(ucfirst($p['status'] ?? 'active')) ?>
                                    </span>
                                </td>
                                <td style="padding: 0.7rem 1rem; text-align: right; white-space: nowrap;">
                                    <a href="<?= base_url('admin/seo?page_id=' . (int)$p['id']) ?>" class="btn-primary btn-sm" style="padding: 0.25rem 0.6rem;">Edit</a>
                                    <a href="<?= base_url(ltrim((string)$p['page_url'], '/')) ?>" target="_blank" class="btn-outline btn-sm" style="padding: 0.25rem 0.6rem;">View ↗</a>
                                    <?php if (($p['page_url'] ?? '') !== '/'): ?>
                                        <button type="button" onclick="confirmDelete('<?= base_url('admin/seo/pages/' . (int)$p['id'] . '/delete') ?>', '<?= e($p['page_name']) ?>')" class="btn-danger btn-sm" style="padding: 0.25rem 0.6rem;">Delete</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </details>

    <form id="page-builder-form" action="<?= $formAction ?>" method="POST" onsubmit="serializePageSections()">
        <?= csrf_field() ?>
        <input type="hidden" id="page-sections-json" name="page_sections_json" value="">

        <!-- Page Details & SEO -->
        <details class="pb-card" open>
            <summary class="pb-section-header">
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <span class="pb-badge" style="background: var(--color-gold);">⚙</span>
                    <div>
                        <strong style="color: var(--color-navy); font-size: 0.95rem;">Page Settings &amp; SEO Metadata</strong>
                        <div style="font-size: 0.78rem; color: #6B7280;">Page name, URL slug, status, and search engine tags</div>
                    </div>
                </div>
                <span style="font-size: 0.75rem; color: #6B7280;">Click to toggle</span>
            </summary>
            <div class="pb-section-body">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4" style="margin-bottom: 1rem;">
                    <div>
                        <label class="form-label" for="sp-name">Page Name <span style="color: #dc2626;">*</span></label>
                        <input type="text" id="sp-name" name="page_name" value="<?= e($page['page_name'] ?? '') ?>" class="form-input" placeholder="e.g. Digital Marketing in Coimbatore" required>
                    </div>
                    <div>
                        <label class="form-label" for="sp-url">Page URL <span style="color: #dc2626;">*</span></label>
                        <input type="text" id="sp-url" name="page_url" value="<?= e($page['page_url'] ?? '') ?>" class="form-input" placeholder="e.g. /best-digitalmarketing-courses-in-coimbatore" required>
                    </div>
                    <div>
                        <label class="form-label" for="sp-status">Status</label>
                        <select id="sp-status" name="status" class="form-input">
                            <option value="active" <?= ($page['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active (Published)</option>
                            <option value="inactive" <?= ($page['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive (Draft)</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4" style="margin-bottom: 1rem;">
                    <div>
                        <label class="form-label" for="sp-title">SEO Title</label>
                        <input type="text" id="sp-title" name="seo_title" value="<?= e($page['seo_title'] ?? '') ?>" class="form-input">
                    </div>
                    <div>
                        <label class="form-label" for="sp-focus">Focus Keyword</label>
                        <input type="text" id="sp-focus" name="focus_keyword" value="<?= e($page['focus_keyword'] ?? '') ?>" class="form-input">
                    </div>
                </div>
                <div style="margin-bottom: 1rem;">
                    <label class="form-label" for="sp-desc">Meta Description</label>
                    <textarea id="sp-desc" name="meta_description" rows="2" class="form-input"><?= e($page['meta_description'] ?? '') ?></textarea>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div><label class="form-label" for="sp-kw">Meta Keywords</label><input type="text" id="sp-kw" name="meta_keywords" value="<?= e($page['meta_keywords'] ?? '') ?>" class="form-input"></div>
                    <div><label class="form-label" for="sp-canon">Canonical URL</label><input type="text" id="sp-canon" name="canonical_url" value="<?= e($page['canonical_url'] ?? '') ?>" class="form-input" placeholder="Auto"></div>
                    <div>
                        <label class="form-label" for="sp-robots">Meta Robots</label>
                        <select id="sp-robots" name="meta_robots" class="form-input">
                            <?php foreach (['index, follow', 'noindex, follow', 'index, nofollow', 'noindex, nofollow'] as $rob): ?>
                                <option value="<?= $rob ?>" <?= ($page['meta_robots'] ?? 'index, follow') === $rob ? 'selected' : '' ?>><?= $rob ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <input type="hidden" name="secondary_keywords" value="<?= e($page['secondary_keywords'] ?? '') ?>">
                <input type="hidden" name="og_title" value="<?= e($page['og_title'] ?? '') ?>">
                <input type="hidden" name="og_description" value="<?= e($page['og_description'] ?? '') ?>">
                <input type="hidden" name="og_image" value="<?= e($page['og_image'] ?? '') ?>">
                <input type="hidden" name="twitter_title" value="<?= e($page['twitter_title'] ?? '') ?>">
                <input type="hidden" name="twitter_description" value="<?= e($page['twitter_description'] ?? '') ?>">
                <input type="hidden" name="twitter_image" value="<?= e($page['twitter_image'] ?? '') ?>">
                <input type="hidden" name="custom_header_scripts" value="<?= e($page['custom_header_scripts'] ?? '') ?>">
            </div>
        </details>

        <!-- Dynamic Home-Like Sections -->
        <div id="sections-container"></div>

        <!-- Sticky Bottom Save Bar -->
        <div class="pb-sticky-save">
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <?php if (!$isNewMode && $pageId > 0 && !$isHome): ?>
                    <button type="button" onclick="confirmDelete('<?= base_url('admin/seo/pages/' . $pageId . '/delete') ?>', '<?= e($page['page_name'] ?? 'this page') ?>')" class="btn-danger btn-sm">Delete Page</button>
                <?php endif; ?>
                <button type="button" onclick="resetSectionsToDefault()" class="btn-outline btn-sm">Reset to Home Page Defaults</button>
            </div>
            <button type="submit" class="btn-primary"><?= $isNewMode ? 'Create Page' : 'Save Page Changes' ?></button>
        </div>
    </form>
</div>

<script>
const DEFAULT_SECTIONS = <?= json_encode($defaultSections, JSON_UNESCAPED_UNICODE) ?>;
const MEDIA_LIBRARY = <?= json_encode($jsMedia, JSON_UNESCAPED_UNICODE) ?>;
const UPLOAD_URL = <?= json_encode(base_url('admin/seo/upload-image')) ?>;
const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.content || '';
let sectionsState = <?= json_encode($pageSections, JSON_UNESCAPED_UNICODE) ?>;

function esc(str) {
    return String(str ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

function renderSections() {
    const container = document.getElementById('sections-container');
    if (!container) return;

    container.innerHTML = sectionsState.map((sec, sIdx) => {
        const d = sec.data || {};
        return `
        <details class="pb-card" data-sec-idx="${sIdx}" open>
            <summary class="pb-section-header">
                <div style="display:flex; align-items:center; gap:0.75rem;">
                    <span class="pb-badge">${sIdx + 1}</span>
                    <div>
                        <strong style="color:var(--color-navy); font-size:0.95rem;">Section ${sIdx + 1}: ${esc(sec.label)}</strong>
                        <div style="font-size:0.75rem; color:#6B7280;">${sec.enabled ? 'Visible on page' : 'Hidden'}</div>
                    </div>
                </div>
                <div style="display:flex; align-items:center; gap:0.5rem;" onclick="event.stopPropagation();">
                    <label style="display:inline-flex; align-items:center; gap:0.35rem; font-size:0.8rem; font-weight:600; color:#374151; margin-right:0.35rem;">
                        <input type="checkbox" ${sec.enabled ? 'checked' : ''} onchange="sectionsState[${sIdx}].enabled = this.checked; renderSections();">
                        Enabled
                    </label>
                    <button type="button" class="btn-outline btn-sm" style="padding:0.2rem 0.5rem;" onclick="moveSection(${sIdx}, -1)" title="Move Up">&uarr;</button>
                    <button type="button" class="btn-outline btn-sm" style="padding:0.2rem 0.5rem;" onclick="moveSection(${sIdx}, 1)" title="Move Down">&darr;</button>
                </div>
            </summary>
            <div class="pb-section-body">
                ${renderSectionFields(sec, sIdx, d)}
            </div>
        </details>`;
    }).join('');
}

function field(sIdx, key, label, value, type = 'text', placeholder = '') {
    if (type === 'textarea') {
        return `<div style="margin-bottom:0.85rem;"><label class="form-label">${label}</label><textarea rows="2" class="form-input" placeholder="${esc(placeholder)}" oninput="sectionsState[${sIdx}].data['${key}'] = this.value">${esc(value)}</textarea></div>`;
    }
    return `<div style="margin-bottom:0.85rem;"><label class="form-label">${label}</label><input type="text" class="form-input" value="${esc(value)}" placeholder="${esc(placeholder)}" oninput="sectionsState[${sIdx}].data['${key}'] = this.value"></div>`;
}

function renderMediaPicker(sIdx, libraryKey, heading, emptyHint) {
    const items = MEDIA_LIBRARY[libraryKey] || [];
    const secData = sectionsState[sIdx].data || {};
    const selectedIds = Array.isArray(secData.selected_ids) ? secData.selected_ids.map(Number) : [];

    if (!items.length) {
        return `<p style="font-size:0.85rem; color:#6B7280; margin:0;">${emptyHint}</p>`;
    }

    const modeNote = selectedIds.length === 0
        ? '<span style="color:#059669; font-weight:600;">Showing ALL uploaded items (check specific ones below to filter)</span>'
        : `<span style="color:#1d4ed8; font-weight:600;">${selectedIds.length} selected for this page</span>`;

    return `
        <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:0.5rem;">
            <div style="font-size:0.82rem; color:#475569;">${heading} — ${modeNote}</div>
            <div style="display:flex; gap:0.4rem;">
                <button type="button" class="btn-outline btn-sm" style="padding:0.2rem 0.55rem;" onclick="selectAllMedia(${sIdx}, '${libraryKey}')">Select All</button>
                <button type="button" class="btn-outline btn-sm" style="padding:0.2rem 0.55rem;" onclick="clearSelectedMedia(${sIdx})">Show All (Default)</button>
            </div>
        </div>
        <div class="pb-picker-grid">
            ${items.map(item => {
                const isSel = selectedIds.includes(Number(item.id));
                const thumb = item.image
                    ? `<img src="${esc(item.image)}" alt="${esc(item.title)}">`
                    : `<span style="font-size:0.75rem; color:#64748b;">${item.has_video ? '🎬 Video' : 'No Image'}</span>`;
                return `
                <label class="pb-pick-card ${isSel ? 'selected' : ''}" onclick="toggleMediaItem(${sIdx}, ${Number(item.id)}); return false;">
                    ${item.image || item.has_video ? `
                        <div class="pb-pick-thumb">
                            ${thumb}
                            ${item.has_video ? '<span class="pb-video-pill">🎬 Video</span>' : ''}
                        </div>` : ''}
                    <div style="display:flex; align-items:flex-start; gap:0.45rem;">
                        <input type="checkbox" ${isSel ? 'checked' : ''} style="margin-top:2px; pointer-events:none;">
                        <div style="min-width:0;">
                            <div style="font-size:0.82rem; font-weight:600; color:var(--color-navy); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${esc(item.title)}</div>
                            ${item.subtitle ? `<div style="font-size:0.72rem; color:#6B7280; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${esc(item.subtitle)}</div>` : ''}
                        </div>
                    </div>
                </label>`;
            }).join('')}
        </div>`;
}

function renderSectionFields(sec, sIdx, d) {
    switch (sec.key) {
        case 'hero':
            return `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    ${field(sIdx, 'badge', 'Badge / Eyebrow Label', d.badge)}
                    <div style="margin-bottom:0.85rem;">
                        <label class="form-label">Hero Background (Upload Image/Video or Cloudinary URL)</label>
                        <div style="display:flex; gap:0.5rem;">
                            <input type="text" id="hero-img-input-${sIdx}" class="form-input" value="${esc(d.image_url)}" placeholder="/uploads/... or https://res.cloudinary.com/.../video.mp4" oninput="sectionsState[${sIdx}].data['image_url'] = this.value">
                            <label class="btn-outline btn-sm" style="cursor:pointer; white-space:nowrap; display:inline-flex; align-items:center;">
                                Upload
                                <input type="file" accept="image/*,video/mp4,video/webm,video/quicktime" style="display:none;" onchange="uploadHeroImage(this, ${sIdx})">
                            </label>
                        </div>
                        ${renderMediaPreviewThumb(d.image_url)}
                    </div>
                </div>
                ${field(sIdx, 'headline', 'Main Headline', d.headline)}
                ${field(sIdx, 'subheadline', 'Subheadline / Description', d.subheadline, 'textarea')}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4" style="margin-bottom:1rem;">
                    ${field(sIdx, 'primary_cta_text', 'Primary Button Text', d.primary_cta_text)}
                    ${field(sIdx, 'primary_cta_url', 'Primary Button URL', d.primary_cta_url)}
                    ${field(sIdx, 'secondary_cta_text', 'Secondary Button Text', d.secondary_cta_text)}
                    ${field(sIdx, 'secondary_cta_url', 'Secondary Button URL', d.secondary_cta_url)}
                </div>
                ${renderMediaPicker(sIdx, 'banners', 'Or choose from existing Hero Banners', 'No hero banners uploaded yet.')}`;
        case 'placements':
            return renderMediaPicker(sIdx, 'placements', 'Choose Placed Students to display', 'No placed students uploaded yet.');
        case 'success_stories':
            return renderMediaPicker(sIdx, 'success_stories', 'Choose Uploaded Success Story Videos to display', 'No success story videos uploaded yet.');
        case 'testimonials':
            return renderMediaPicker(sIdx, 'testimonials', 'Choose Uploaded Student Testimonials & Videos to display', 'No testimonials uploaded yet.');
        case 'courses':
            return renderMediaPicker(sIdx, 'courses', 'Choose Courses to display', 'No courses created yet.');
        case 'cta_blocks': {
            const items = Array.isArray(d.items) ? d.items : [];
            return `
                <p style="font-size:0.82rem; color:#475569; margin:0 0 0.85rem;">
                    Add description &amp; CTA blocks with images. Layout alternates automatically: <strong>1st block = Content Left / Image Right</strong>, <strong>2nd block = Image Left / Content Right</strong>, and so on.
                </p>
                ${items.map((item, i) => {
                    const isEven = i % 2 === 0;
                    const layoutLabel = isEven ? 'Content Left • Image Right' : 'Image Left • Content Right';
                    const previewSrc = item.image_url ? (item.image_url.startsWith('http') ? item.image_url : <?= json_encode(rtrim(base_url(), '/')) ?> + '/' + item.image_url.replace(/^\/+/, '')) : '';
                    return `
                    <div style="background:#f8fafc; border:1px solid var(--color-gray-200); border-radius:8px; padding:1rem; margin-bottom:0.85rem;">
                        <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:0.5rem; margin-bottom:0.75rem; padding-bottom:0.5rem; border-bottom:1px solid var(--color-gray-200);">
                            <div style="display:flex; align-items:center; gap:0.5rem;">
                                <strong style="color:var(--color-navy); font-size:0.9rem;">CTA Block #${i + 1}</strong>
                                <span style="font-size:0.72rem; font-weight:600; padding:0.15rem 0.5rem; border-radius:9999px; background:${isEven ? '#dbeafe' : '#fef3c7'}; color:${isEven ? '#1d4ed8' : '#92400e'};">${layoutLabel}</span>
                            </div>
                            <button type="button" class="btn-danger btn-sm" style="padding:0.2rem 0.55rem;" onclick="removeCtaBlock(${sIdx}, ${i})">Remove</button>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4" style="margin-bottom:0.75rem;">
                            <div>
                                <label class="form-label">Badge / Eyebrow</label>
                                <input type="text" class="form-input" value="${esc(item.badge)}" placeholder="e.g. 100% Practical Training" oninput="sectionsState[${sIdx}].data.items[${i}].badge = this.value">
                            </div>
                            <div>
                                <label class="form-label">Heading / Title</label>
                                <input type="text" class="form-input" value="${esc(item.title)}" placeholder="e.g. Learn by Working on Live Projects" oninput="sectionsState[${sIdx}].data.items[${i}].title = this.value">
                            </div>
                        </div>
                        <div style="margin-bottom:0.75rem;">
                            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:0.35rem;">
                                <label class="form-label" style="margin:0;">Description Content</label>
                                <div style="display:flex; gap:0.3rem;">
                                    <button type="button" class="btn-outline btn-sm" style="padding:0.1rem 0.45rem; font-size:0.72rem;" onclick="wrapCtaTag(${sIdx}, ${i}, 'strong')"><strong>B</strong></button>
                                    <button type="button" class="btn-outline btn-sm" style="padding:0.1rem 0.45rem; font-size:0.72rem;" onclick="wrapCtaTag(${sIdx}, ${i}, 'em')"><em>I</em></button>
                                    <button type="button" class="btn-outline btn-sm" style="padding:0.1rem 0.45rem; font-size:0.72rem;" onclick="insertCtaBullet(${sIdx}, ${i})">• List</button>
                                </div>
                            </div>
                            <textarea id="cta-desc-${sIdx}-${i}" rows="4" class="form-input" placeholder="Write description content..." oninput="sectionsState[${sIdx}].data.items[${i}].description = this.value">${esc(item.description)}</textarea>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4" style="align-items:end;">
                            <div>
                                <label class="form-label">CTA Button Text</label>
                                <input type="text" class="form-input" value="${esc(item.cta_text)}" placeholder="e.g. Book Free Demo" oninput="sectionsState[${sIdx}].data.items[${i}].cta_text = this.value">
                            </div>
                            <div>
                                <label class="form-label">CTA Button URL</label>
                                <input type="text" class="form-input" value="${esc(item.cta_url)}" placeholder="e.g. /contact" oninput="sectionsState[${sIdx}].data.items[${i}].cta_url = this.value">
                            </div>
                            <div>
                                <label class="form-label">Image / Cloudinary Video URL</label>
                                <div style="display:flex; gap:0.45rem; align-items:center;">
                                    <input type="text" id="cta-img-input-${sIdx}-${i}" class="form-input" value="${esc(item.image_url)}" placeholder="/uploads/... or Cloudinary URL" oninput="sectionsState[${sIdx}].data.items[${i}].image_url = this.value">
                                    <label class="btn-outline btn-sm" style="cursor:pointer; white-space:nowrap;">
                                        Upload
                                        <input type="file" accept="image/*,video/mp4,video/webm,video/quicktime" style="display:none;" onchange="uploadCtaBlockImage(this, ${sIdx}, ${i})">
                                    </label>
                                </div>
                            </div>
                        </div>
                        ${renderMediaPreviewThumb(item.image_url)}
                    </div>`;
                }).join('')}
                <button type="button" class="btn-primary btn-sm" onclick="addCtaBlock(${sIdx})">+ Add New Content / CTA Block</button>
            `;
        }
        case 'culture_videos':
            return renderMediaPicker(sIdx, 'culture_videos', 'Choose Uploaded Culture Videos to display', 'No culture videos uploaded yet.');
        case 'gallery':
            return renderMediaPicker(sIdx, 'gallery', 'Choose Uploaded Gallery Images to display', 'No gallery images uploaded yet.');
        case 'batches':
            return renderMediaPicker(sIdx, 'batches', 'Choose Upcoming Batches to display', 'No upcoming batches created yet.');
        case 'highlights': {
            const items = Array.isArray(d.items) ? d.items : [];
            return `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    ${field(sIdx, 'title', 'Section Title', d.title)}
                    ${field(sIdx, 'subtitle', 'Section Subtitle', d.subtitle)}
                </div>
                ${items.map((item, i) => `
                    <div style="background:#f8fafc; border:1px solid var(--color-gray-200); border-radius:8px; padding:0.9rem; margin-bottom:0.75rem;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.65rem;">
                            <strong style="color:var(--color-navy); font-size:0.85rem;">Pillar #${i + 1}</strong>
                            <button type="button" class="btn-danger btn-sm" style="padding:0.2rem 0.5rem;" onclick="removeNestedItem(${sIdx}, 'items', ${i})">Remove</button>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3" style="margin-bottom:0.65rem;">
                            <div><label class="form-label">Tag</label><input type="text" class="form-input" value="${esc(item.tag)}" oninput="sectionsState[${sIdx}].data.items[${i}].tag = this.value"></div>
                            <div><label class="form-label">Title</label><input type="text" class="form-input" value="${esc(item.title)}" oninput="sectionsState[${sIdx}].data.items[${i}].title = this.value"></div>
                        </div>
                        <div style="margin-bottom:0.65rem;"><label class="form-label">Description</label><textarea rows="2" class="form-input" oninput="sectionsState[${sIdx}].data.items[${i}].description = this.value">${esc(item.description)}</textarea></div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div><label class="form-label">Footer Badge 1</label><input type="text" class="form-input" value="${esc(item.badge1)}" oninput="sectionsState[${sIdx}].data.items[${i}].badge1 = this.value"></div>
                            <div><label class="form-label">Footer Badge 2</label><input type="text" class="form-input" value="${esc(item.badge2)}" oninput="sectionsState[${sIdx}].data.items[${i}].badge2 = this.value"></div>
                        </div>
                    </div>
                `).join('')}
                <button type="button" class="btn-outline btn-sm" onclick="addNestedItem(${sIdx}, 'items', {tag:'', title:'', description:'', badge1:'', badge2:''})">+ Add Pillar</button>`;
        }
        case 'why_choose_us': {
            const stats = Array.isArray(d.stats) ? d.stats : [];
            const reasons = Array.isArray(d.reasons) ? d.reasons : [];
            return `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    ${field(sIdx, 'label', 'Eyebrow Label', d.label)}
                    ${field(sIdx, 'title', 'Section Title', d.title)}
                </div>
                ${field(sIdx, 'description', 'Left Column Description', d.description, 'textarea')}
                <div style="margin-bottom:1rem;">
                    <label class="form-label">Left Column Stats</label>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3" style="margin-bottom:0.5rem;">
                        ${stats.map((st, i) => `
                            <div style="background:#f8fafc; border:1px solid var(--color-gray-200); border-radius:8px; padding:0.75rem;">
                                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.45rem;">
                                    <strong style="font-size:0.8rem; color:var(--color-navy);">Stat #${i + 1}</strong>
                                    <button type="button" class="btn-danger btn-sm" style="padding:0.15rem 0.45rem;" onclick="removeNestedItem(${sIdx}, 'stats', ${i})">&times;</button>
                                </div>
                                <input type="text" class="form-input" style="margin-bottom:0.45rem;" value="${esc(st.value)}" placeholder="500+" oninput="sectionsState[${sIdx}].data.stats[${i}].value = this.value">
                                <input type="text" class="form-input" value="${esc(st.label)}" placeholder="Students Placed" oninput="sectionsState[${sIdx}].data.stats[${i}].label = this.value">
                            </div>
                        `).join('')}
                    </div>
                    <button type="button" class="btn-outline btn-sm" onclick="addNestedItem(${sIdx}, 'stats', {value:'', label:''})">+ Add Stat</button>
                </div>
                <div>
                    <label class="form-label">Right Column Checklist Reasons</label>
                    ${reasons.map((r, i) => `
                        <div style="background:#f8fafc; border:1px solid var(--color-gray-200); border-radius:8px; padding:0.85rem; margin-bottom:0.65rem;">
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.5rem;">
                                <strong style="font-size:0.85rem; color:var(--color-navy);">Reason #${i + 1}</strong>
                                <button type="button" class="btn-danger btn-sm" style="padding:0.2rem 0.5rem;" onclick="removeNestedItem(${sIdx}, 'reasons', ${i})">Remove</button>
                            </div>
                            <input type="text" class="form-input" style="margin-bottom:0.5rem;" value="${esc(r.title)}" placeholder="Reason Title" oninput="sectionsState[${sIdx}].data.reasons[${i}].title = this.value">
                            <textarea rows="2" class="form-input" placeholder="Reason Description" oninput="sectionsState[${sIdx}].data.reasons[${i}].description = this.value">${esc(r.description)}</textarea>
                        </div>
                    `).join('')}
                    <button type="button" class="btn-outline btn-sm" onclick="addNestedItem(${sIdx}, 'reasons', {title:'', description:''})">+ Add Reason</button>
                </div>`;
        }
        case 'enquiry_form':
            return `<p style="font-size:0.85rem; color:#475569; margin:0;">Uses the Academy's standard <strong>${esc(sec.label)}</strong> component (toggle Enabled or reorder with ↑ / ↓).</p>`;
        case 'promo_banner':
            return `
                ${field(sIdx, 'title', 'Banner Headline', d.title)}
                ${field(sIdx, 'description', 'Banner Description', d.description, 'textarea')}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    ${field(sIdx, 'button_text', 'Button Text', d.button_text)}
                    ${field(sIdx, 'button_url', 'Button URL', d.button_url)}
                </div>`;
        case 'about':
            return `
                ${field(sIdx, 'title', 'Section Title', d.title)}
                ${field(sIdx, 'description', 'Narrative / Description', d.description, 'textarea')}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    ${field(sIdx, 'quote_text', 'Highlight Quote', d.quote_text)}
                    ${field(sIdx, 'quote_author', 'Quote Author', d.quote_author)}
                </div>`;
        case 'admissions':
            return `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    ${field(sIdx, 'title', 'Section Title', d.title)}
                    ${field(sIdx, 'subtitle', 'Section Subtitle', d.subtitle)}
                </div>`;
        case 'footer_cta':
            return `
                ${field(sIdx, 'headline', 'CTA Headline', d.headline)}
                ${field(sIdx, 'description', 'CTA Description', d.description, 'textarea')}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    ${field(sIdx, 'button_text', 'Button Text', d.button_text)}
                    ${field(sIdx, 'button_url', 'Button URL', d.button_url)}
                </div>`;
        default:
            return `<p style="font-size:0.85rem; color:#475569; margin:0;">Section <strong>${esc(sec.label)}</strong> (${esc(sec.key)})</p>`;
    }
}

function isVideoUrl(url) {
    if (!url) return false;
    const u = String(url).toLowerCase();
    return /\.(mp4|webm|mov|m4v)(\?|$)/.test(u) || (u.includes('cloudinary.com') && u.includes('/video/'));
}

function resolvePreviewUrl(url) {
    if (!url) return '';
    if (url.startsWith('http://') || url.startsWith('https://')) return url;
    return <?= json_encode(rtrim(base_url(), '/')) ?> + '/' + url.replace(/^\/+/, '');
}

function renderMediaPreviewThumb(url) {
    const src = resolvePreviewUrl(url);
    if (!src) return '';
    if (isVideoUrl(src)) {
        return `<div style="margin-top:0.55rem;"><video src="${esc(src)}" muted controls style="max-height:110px; border-radius:6px; border:1px solid var(--color-gray-200);"></video></div>`;
    }
    return `<div style="margin-top:0.55rem;"><img src="${esc(src)}" alt="Preview" style="max-height:90px; border-radius:6px; border:1px solid var(--color-gray-200);"></div>`;
}

async function uploadMediaFile(file) {
    const fd = new FormData();
    fd.append('image', file);
    fd.append('csrf_token', CSRF_TOKEN);
    const res = await fetch(UPLOAD_URL, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN,
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: fd
    });
    const text = await res.text();
    let json = {};
    try { json = JSON.parse(text); } catch (e) {}
    if (!res.ok || !json.url) {
        throw new Error(json.error || `Upload failed (${res.status}).`);
    }
    return json.url;
}

async function uploadHeroImage(input, sIdx) {
    const file = input.files && input.files[0];
    if (!file) return;
    try {
        const url = await uploadMediaFile(file);
        sectionsState[sIdx].data.image_url = url;
        renderSections();
    } catch (e) {
        alert(e.message || 'Upload failed.');
    }
}

async function uploadCtaBlockImage(input, sIdx, iIdx) {
    const file = input.files && input.files[0];
    if (!file) return;
    try {
        const url = await uploadMediaFile(file);
        sectionsState[sIdx].data.items[iIdx].image_url = url;
        renderSections();
    } catch (e) {
        alert(e.message || 'Upload failed.');
    }
}

function addCtaBlock(sIdx) {
    if (!sectionsState[sIdx].data) sectionsState[sIdx].data = {};
    if (!Array.isArray(sectionsState[sIdx].data.items)) sectionsState[sIdx].data.items = [];
    sectionsState[sIdx].data.items.push({
        badge: '',
        title: '',
        description: '',
        cta_text: 'Enquire Now',
        cta_url: '/contact',
        image_url: ''
    });
    renderSections();
}

function removeCtaBlock(sIdx, iIdx) {
    sectionsState[sIdx].data.items.splice(iIdx, 1);
    renderSections();
}

function wrapCtaTag(sIdx, iIdx, tag) {
    const el = document.getElementById(`cta-desc-${sIdx}-${iIdx}`);
    if (!el) return;
    const start = el.selectionStart ?? el.value.length;
    const end = el.selectionEnd ?? el.value.length;
    const selected = el.value.slice(start, end) || 'text';
    el.value = el.value.slice(0, start) + `<${tag}>${selected}</${tag}>` + el.value.slice(end);
    sectionsState[sIdx].data.items[iIdx].description = el.value;
}

function insertCtaBullet(sIdx, iIdx) {
    const el = document.getElementById(`cta-desc-${sIdx}-${iIdx}`);
    if (!el) return;
    const prefix = el.value && !el.value.endsWith('\n') ? '\n' : '';
    el.value += `${prefix}• `;
    sectionsState[sIdx].data.items[iIdx].description = el.value;
    el.focus();
}

function addNestedItem(sIdx, listKey, template) {
    if (!sectionsState[sIdx].data) sectionsState[sIdx].data = {};
    if (!Array.isArray(sectionsState[sIdx].data[listKey])) sectionsState[sIdx].data[listKey] = [];
    sectionsState[sIdx].data[listKey].push(template);
    renderSections();
}

function removeNestedItem(sIdx, listKey, iIdx) {
    sectionsState[sIdx].data[listKey].splice(iIdx, 1);
    renderSections();
}

function toggleMediaItem(sIdx, id) {
    if (!sectionsState[sIdx].data) sectionsState[sIdx].data = {};
    if (!Array.isArray(sectionsState[sIdx].data.selected_ids)) sectionsState[sIdx].data.selected_ids = [];
    const list = sectionsState[sIdx].data.selected_ids.map(Number);
    const idx = list.indexOf(id);
    if (idx >= 0) list.splice(idx, 1);
    else list.push(id);
    sectionsState[sIdx].data.selected_ids = list;
    renderSections();
}

function selectAllMedia(sIdx, libraryKey) {
    if (!sectionsState[sIdx].data) sectionsState[sIdx].data = {};
    sectionsState[sIdx].data.selected_ids = (MEDIA_LIBRARY[libraryKey] || []).map(i => Number(i.id));
    renderSections();
}

function clearSelectedMedia(sIdx) {
    if (!sectionsState[sIdx].data) sectionsState[sIdx].data = {};
    sectionsState[sIdx].data.selected_ids = [];
    renderSections();
}

function moveSection(sIdx, dir) {
    const target = sIdx + dir;
    if (target < 0 || target >= sectionsState.length) return;
    const tmp = sectionsState[sIdx];
    sectionsState[sIdx] = sectionsState[target];
    sectionsState[target] = tmp;
    renderSections();
}

function resetSectionsToDefault() {
    sectionsState = JSON.parse(JSON.stringify(DEFAULT_SECTIONS));
    renderSections();
}

function serializePageSections() {
    document.getElementById('page-sections-json').value = JSON.stringify(sectionsState);
}

document.addEventListener('DOMContentLoaded', renderSections);
</script>
