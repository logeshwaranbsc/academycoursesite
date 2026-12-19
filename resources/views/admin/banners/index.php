<?php
/** @var array $pagination */
$items = $pagination['data'] ?? [];
$currentPage = $pagination['current_page'] ?? 1;
$lastPage = $pagination['last_page'] ?? 1;

$renderFormFields = static function (string $prefix = 'create'): void {
    $idAttr = static fn(string $name): string => $prefix === 'edit' ? "id=\"edit-banner-{$name}\"" : '';
?>
    <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 6px; padding: 1rem; margin-bottom: 1rem;">
        <div style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-navy); margin-bottom: 0.75rem;">
            Hero Copy
        </div>

        <div style="margin-bottom: 0.85rem;">
            <label class="form-label">Eyebrow / Top Tag (Gold Uppercase)</label>
            <input type="text" <?= $idAttr('eyebrow') ?> name="eyebrow" class="form-input" placeholder="e.g. DIGITAL MARKETING INSTITUTE IN COIMBATORE · AI-INTEGRATED">
        </div>

        <div style="margin-bottom: 0.85rem;">
            <label class="form-label">Main Headline</label>
            <input type="text" <?= $idAttr('title') ?> name="title" class="form-input" placeholder="e.g. Digital Marketing Institute in Coimbatore that trains you the way agencies work.">
        </div>

        <div>
            <label class="form-label">Description</label>
            <textarea <?= $idAttr('subtitle') ?> name="subtitle" rows="3" class="form-input" placeholder="Practical, project-based digital marketing training..."></textarea>
        </div>
    </div>

    <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 6px; padding: 1rem; margin-bottom: 1rem;">
        <div style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-navy); margin-bottom: 0.75rem;">
            Action Buttons &amp; Link
        </div>

        <div class="grid grid-cols-2 gap-4" style="margin-bottom: 0.75rem;">
            <div>
                <label class="form-label">Primary Button Text (Yellow)</label>
                <input type="text" <?= $idAttr('button-text') ?> name="button_text" class="form-input" placeholder="e.g. Book a free counselling call">
            </div>
            <div>
                <label class="form-label">Primary Button Link</label>
                <input type="text" <?= $idAttr('button-link') ?> name="button_link" class="form-input" placeholder="e.g. /contact or #enquiry">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4" style="margin-bottom: 0.75rem;">
            <div>
                <label class="form-label">Secondary Button Text (Outlined)</label>
                <input type="text" <?= $idAttr('secondary-button-text') ?> name="secondary_button_text" class="form-input" placeholder="e.g. View the syllabus">
            </div>
            <div>
                <label class="form-label">Secondary Button Link</label>
                <input type="text" <?= $idAttr('secondary-button-link') ?> name="secondary_button_link" class="form-input" placeholder="e.g. /courses">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="form-label">Text Link Label (with &rarr;)</label>
                <input type="text" <?= $idAttr('tertiary-link-text') ?> name="tertiary_link_text" class="form-input" placeholder="e.g. Full course details">
            </div>
            <div>
                <label class="form-label">Text Link URL</label>
                <input type="text" <?= $idAttr('tertiary-link-url') ?> name="tertiary_link_url" class="form-input" placeholder="e.g. /courses">
            </div>
        </div>
    </div>

    <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 6px; padding: 1rem; margin-bottom: 1rem;">
        <div style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-navy); margin-bottom: 0.75rem;">
            Highlight Stat Cards (Right 2&times;2 Grid)
        </div>

        <div class="grid grid-cols-2 gap-4">
            <?php
            $statPlaceholders = [
                1 => ['3 + 1', 'months of training plus a supervised internship'],
                2 => ['12', 'practical modules, website to reporting'],
                3 => ['10+', 'portfolio projects built from real briefs'],
                4 => ['3', 'modes: classroom, online and hybrid'],
            ];
            for ($i = 1; $i <= 4; $i++):
                $valId = $prefix === 'edit' ? "id=\"edit-banner-stat-{$i}-value\"" : '';
                $lblId = $prefix === 'edit' ? "id=\"edit-banner-stat-{$i}-label\"" : '';
            ?>
                <div style="background: #fff; border: 1px solid #E5E7EB; border-radius: 6px; padding: 0.75rem;">
                    <div style="font-size: 0.7rem; font-weight: 600; color: #6B7280; margin-bottom: 0.4rem;">Card <?= $i ?></div>
                    <input type="text" <?= $valId ?> name="stat_<?= $i ?>_value" class="form-input" placeholder="<?= $statPlaceholders[$i][0] ?>" style="margin-bottom: 0.4rem; padding: 0.4rem 0.6rem;">
                    <input type="text" <?= $lblId ?> name="stat_<?= $i ?>_label" class="form-input" placeholder="<?= $statPlaceholders[$i][1] ?>" style="padding: 0.4rem 0.6rem; font-size: 0.8125rem;">
                </div>
            <?php endfor; ?>
        </div>
    </div>

    <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 6px; padding: 1rem; margin-bottom: 1rem;">
        <div style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-navy); margin-bottom: 0.5rem;">
            Background Media (Optional — leave blank for solid Dark Navy hero)
        </div>

        <div style="margin-bottom: 0.75rem;">
            <label class="form-label"><?= $prefix === 'edit' ? 'Replace Image or Video File (Optional)' : 'Upload Image or Video (MP4 / WebM)' ?></label>
            <input type="file" name="image" accept="image/*,video/mp4,video/webm,video/quicktime" class="form-input" data-preview="<?= $prefix ?>-banner-preview">
            <img id="<?= $prefix ?>-banner-preview" src="" alt="Preview" style="display:none; width: 100%; height: 110px; object-fit: cover; margin-top: 0.5rem; border-radius: 4px;">
        </div>

        <div>
            <label class="form-label">OR Cloudinary Image / Video URL</label>
            <input type="url" <?= $idAttr('media-url') ?> name="media_url" class="form-input" placeholder="https://res.cloudinary.com/.../banner.jpg or .mp4">
        </div>

        <?php if ($prefix === 'edit'): ?>
            <label id="edit-banner-clear-wrap" style="display:none; align-items: center; gap: 0.5rem; margin-top: 0.6rem; font-size: 0.8125rem; color: #B91C1C; cursor: pointer;">
                <input type="checkbox" id="edit-banner-clear-image" name="clear_image" value="1">
                Remove current background image/video (use Dark Navy background)
            </label>
        <?php endif; ?>
    </div>

    <div class="grid grid-cols-2 gap-4" style="margin-bottom: 1.5rem;">
        <div>
            <label class="form-label">Display Order</label>
            <input type="number" <?= $idAttr('order') ?> name="display_order" class="form-input" value="0">
        </div>
        <div>
            <label class="form-label">Status</label>
            <select <?= $idAttr('status') ?> name="status" class="form-input">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>
    </div>
<?php }; ?>

<div>
    <!-- Top Action Bar -->
    <div class="flex items-center justify-between gap-4 flex-wrap" style="margin-bottom: 1.5rem;">
        <form method="GET" action="<?= base_url('admin/banners') ?>" class="flex items-center gap-2">
            <input type="text" name="search" placeholder="Search banners..." value="<?= e($search ?? '') ?>" class="form-input" style="width: 250px; padding: 0.4rem 0.75rem;">
            <button type="submit" class="btn-primary btn-sm">Search</button>
            <?php if (!empty($search)): ?>
                <a href="<?= base_url('admin/banners') ?>" class="btn-outline btn-sm">Clear</a>
            <?php endif; ?>
        </form>

        <button type="button" onclick="openModal('create-banner-modal')" class="btn-secondary btn-sm">
            + Add Hero Banner
        </button>
    </div>

    <!-- Data Table -->
    <div class="data-table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 80px;">Preview</th>
                    <th>Headline &amp; Content</th>
                    <th>CTAs &amp; Stats</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($items)): ?>
                    <?php foreach ($items as $item):
                        $content = !empty($item['content_json']) ? (json_decode((string)$item['content_json'], true) ?: []) : [];
                        $statCount = is_array($content['stats'] ?? null) ? count($content['stats']) : 0;
                    ?>
                        <tr>
                            <td>
                                <?php if (!empty($item['image_url'])):
                                    $ext = strtolower(pathinfo(parse_url($item['image_url'], PHP_URL_PATH) ?? $item['image_url'], PATHINFO_EXTENSION));
                                    if (in_array($ext, ['mp4', 'webm', 'mov', 'm4v'], true) || str_contains($item['image_url'], '/video/upload/')):
                                ?>
                                    <video src="<?= upload_url($item['image_url']) ?>" muted playsinline style="width: 70px; height: 42px; object-fit: cover; border-radius: 4px;"></video>
                                <?php else: ?>
                                    <img src="<?= upload_url($item['image_url']) ?>" alt="Banner" style="width: 70px; height: 42px; object-fit: cover; border-radius: 4px;">
                                <?php endif; ?>
                                <?php else: ?>
                                    <div style="width: 70px; height: 42px; border-radius: 4px; background: linear-gradient(135deg, #0b1437 0%, #15214d 100%); border: 1px solid #1e2d5f; display: flex; align-items: center; justify-content: center; color: #f5a623; font-size: 0.65rem; font-weight: 700;">
                                        NAVY
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($content['eyebrow'])): ?>
                                    <div style="font-size: 0.6875rem; font-weight: 700; color: #B45309; text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 0.15rem;">
                                        <?= e(mb_strimwidth($content['eyebrow'], 0, 55, '...')) ?>
                                    </div>
                                <?php endif; ?>
                                <strong><?= e($item['title'] ?: 'Untitled Hero') ?></strong>
                                <?php if (!empty($item['subtitle'])): ?>
                                    <div style="font-size: 0.75rem; color: #6B7280;"><?= e(mb_strimwidth($item['subtitle'], 0, 70, '...')) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="display: flex; flex-wrap: wrap; gap: 0.25rem; align-items: center;">
                                    <?php if (!empty($item['button_text'])): ?>
                                        <span class="badge-gold"><?= e($item['button_text']) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($content['secondary_button_text'])): ?>
                                        <span class="status-badge" style="background: #E0E7FF; color: #1E3A8A;"><?= e($content['secondary_button_text']) ?></span>
                                    <?php endif; ?>
                                    <?php if ($statCount > 0): ?>
                                        <span class="status-badge" style="background: #F3F4F6; color: #374151;"><?= $statCount ?> Stats</span>
                                    <?php endif; ?>
                                    <?php if (empty($item['button_text']) && empty($content['secondary_button_text']) && $statCount === 0): ?>
                                        <span style="color: #9CA3AF; font-size: 0.75rem;">None</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td><?= (int)$item['display_order'] ?></td>
                            <td>
                                <button type="button" class="btn-toggle-status" data-url="<?= base_url('admin/banners/' . $item['id'] . '/toggle') ?>" style="background: none; border: none; cursor: pointer; padding: 0;">
                                    <?php if ($item['status'] === 'active'): ?>
                                        <span class="status-badge badge-green">Active</span>
                                    <?php else: ?>
                                        <span class="status-badge badge-red">Inactive</span>
                                    <?php endif; ?>
                                </button>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <button type="button" onclick="editBanner(<?= htmlspecialchars(json_encode($item), ENT_QUOTES, 'UTF-8') ?>)" class="btn-outline btn-sm">
                                    Edit
                                </button>
                                <button type="button" onclick="confirmDelete('<?= base_url('admin/banners/' . $item['id'] . '/delete') ?>', '<?= e($item['title'] ?: 'this banner') ?>')" class="btn-danger btn-sm">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 2.5rem; color: #6B7280;">
                            No hero banners found. Click "+ Add Hero Banner" to create one.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($lastPage > 1): ?>
        <div class="flex items-center justify-between" style="margin-top: 1.5rem; font-size: 0.875rem;">
            <span style="color: #6B7280;">Page <?= $currentPage ?> of <?= $lastPage ?></span>
            <div class="flex items-center gap-2">
                <?php if ($currentPage > 1): ?>
                    <a href="<?= base_url('admin/banners?page=' . ($currentPage - 1) . (!empty($search) ? '&search=' . urlencode($search) : '')) ?>" class="btn-outline btn-sm">&larr; Previous</a>
                <?php endif; ?>
                <?php if ($currentPage < $lastPage): ?>
                    <a href="<?= base_url('admin/banners?page=' . ($currentPage + 1) . (!empty($search) ? '&search=' . urlencode($search) : '')) ?>" class="btn-outline btn-sm">Next &rarr;</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Create Modal -->
<div id="create-banner-modal" class="modal-backdrop">
    <div class="modal-box" style="padding: 2rem; max-width: 760px; width: 95%; max-height: 90vh; overflow-y: auto;">
        <div class="flex items-center justify-between" style="margin-bottom: 1.5rem;">
            <h3 style="margin: 0; font-size: 1.25rem; color: var(--color-navy);">Add Hero Section Content</h3>
            <button type="button" onclick="closeModal('create-banner-modal')" style="background:none; border:none; font-size: 1.5rem; cursor:pointer;">&times;</button>
        </div>

        <form action="<?= base_url('admin/banners') ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <?php $renderFormFields('create'); ?>

            <div class="flex items-center justify-end gap-3">
                <button type="button" onclick="closeModal('create-banner-modal')" class="btn-outline btn-sm">Cancel</button>
                <button type="submit" class="btn-primary btn-sm">Save Hero Banner</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="edit-banner-modal" class="modal-backdrop">
    <div class="modal-box" style="padding: 2rem; max-width: 760px; width: 95%; max-height: 90vh; overflow-y: auto;">
        <div class="flex items-center justify-between" style="margin-bottom: 1.5rem;">
            <h3 style="margin: 0; font-size: 1.25rem; color: var(--color-navy);">Edit Hero Section Content</h3>
            <button type="button" onclick="closeModal('edit-banner-modal')" style="background:none; border:none; font-size: 1.5rem; cursor:pointer;">&times;</button>
        </div>

        <form id="edit-banner-form" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <?php $renderFormFields('edit'); ?>

            <div class="flex items-center justify-end gap-3">
                <button type="button" onclick="closeModal('edit-banner-modal')" class="btn-outline btn-sm">Cancel</button>
                <button type="submit" class="btn-primary btn-sm">Update Hero Banner</button>
            </div>
        </form>
    </div>
</div>

<script>
function editBanner(item) {
    const form = document.getElementById('edit-banner-form');
    form.action = '<?= base_url("admin/banners") ?>/' + item.id;

    let content = {};
    if (item.content_json) {
        try {
            content = typeof item.content_json === 'string' ? JSON.parse(item.content_json) : item.content_json;
        } catch (e) {
            content = {};
        }
    }

    document.getElementById('edit-banner-eyebrow').value = content.eyebrow || '';
    document.getElementById('edit-banner-title').value = item.title || '';
    document.getElementById('edit-banner-subtitle').value = item.subtitle || '';
    document.getElementById('edit-banner-button-text').value = item.button_text || '';
    document.getElementById('edit-banner-button-link').value = item.button_link || '';
    document.getElementById('edit-banner-secondary-button-text').value = content.secondary_button_text || '';
    document.getElementById('edit-banner-secondary-button-link').value = content.secondary_button_link || '';
    document.getElementById('edit-banner-tertiary-link-text').value = content.tertiary_link_text || '';
    document.getElementById('edit-banner-tertiary-link-url').value = content.tertiary_link_url || '';

    const stats = Array.isArray(content.stats) ? content.stats : [];
    for (let i = 1; i <= 4; i++) {
        const stat = stats[i - 1] || {};
        document.getElementById('edit-banner-stat-' + i + '-value').value = stat.value || '';
        document.getElementById('edit-banner-stat-' + i + '-label').value = stat.label || '';
    }

    document.getElementById('edit-banner-order').value = item.display_order || 0;
    document.getElementById('edit-banner-status').value = item.status || 'active';

    const mediaUrlInput = document.getElementById('edit-banner-media-url');
    if (mediaUrlInput) {
        mediaUrlInput.value = (item.image_url && /^https?:\/\//i.test(item.image_url)) ? item.image_url : '';
    }

    const prev = document.getElementById('edit-banner-preview');
    const clearWrap = document.getElementById('edit-banner-clear-wrap');
    const clearCheckbox = document.getElementById('edit-banner-clear-image');
    if (clearCheckbox) clearCheckbox.checked = false;

    if (item.image_url) {
        prev.src = /^https?:\/\//i.test(item.image_url) ? item.image_url : '<?= base_url() ?>/' + item.image_url.replace(/^\//, '');
        prev.style.display = 'block';
        if (clearWrap) clearWrap.style.display = 'flex';
    } else {
        prev.style.display = 'none';
        if (clearWrap) clearWrap.style.display = 'none';
    }

    openModal('edit-banner-modal');
}
</script>
