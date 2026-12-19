<?php

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Repositories\HeroBannerRepository;
use App\Services\ImageUploadService;
use App\Services\ValidationService;

class HeroBannerController
{
    private HeroBannerRepository $repo;
    private ImageUploadService $uploadService;

    public function __construct()
    {
        $this->repo = new HeroBannerRepository();
        $this->uploadService = new ImageUploadService();
    }

    public function index(Request $request): Response
    {
        $page = max(1, (int)$request->input('page', 1));
        $search = $request->input('search');

        $pagination = $this->repo->paginate($page, 15, $search);

        if ($request->isAjax()) {
            return Response::json($pagination);
        }

        return new Response(View::render('admin.banners.index', [
            'pagination' => $pagination,
            'search' => $search,
            'title' => 'Hero Banner Management — Digital Teenz Academy Admin',
            'currentNav' => 'hero-banners',
        ], 'admin-layout'));
    }

    public function store(Request $request): Response
    {
        $validator = new ValidationService();
        $data = $this->extractHeroPayload($request);

        if (!$validator->validate($data, [
            'title' => 'max:255',
            'button_text' => 'max:100',
            'button_link' => 'max:255',
        ])) {
            if ($request->isAjax()) {
                return Response::json(['error' => $validator->firstError()], 422);
            }
            flash('error', $validator->firstError(), 'error');
            return Response::redirect('/admin/banners');
        }

        $file = $request->file('image');
        $mediaUrl = trim((string)$request->input('media_url'));
        $hasFile = $file && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;

        if ($hasFile) {
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $msg = match ($file['error']) {
                    UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'The uploaded banner file exceeds the server upload limit.',
                    UPLOAD_ERR_PARTIAL => 'The uploaded banner file was only partially uploaded.',
                    default => 'An error occurred during file upload (Error Code: ' . $file['error'] . ').',
                };
                if ($request->isAjax()) {
                    return Response::json(['error' => $msg], 422);
                }
                flash('error', $msg, 'error');
                return Response::redirect('/admin/banners');
            }

            try {
                $data['image_url'] = $this->uploadBannerMedia($file);
            } catch (\Exception $e) {
                if ($request->isAjax()) {
                    return Response::json(['error' => $e->getMessage()], 422);
                }
                flash('error', $e->getMessage(), 'error');
                return Response::redirect('/admin/banners');
            }
        } elseif ($mediaUrl !== '') {
            if (!filter_var($mediaUrl, FILTER_VALIDATE_URL)) {
                $msg = 'Please enter a valid Cloudinary / media URL.';
                if ($request->isAjax()) {
                    return Response::json(['error' => $msg], 422);
                }
                flash('error', $msg, 'error');
                return Response::redirect('/admin/banners');
            }
            $data['image_url'] = $mediaUrl;
        } else {
            $data['image_url'] = '';
        }

        $banner = $this->repo->create($data);

        if ($request->isAjax()) {
            return Response::json(['success' => true, 'message' => 'Hero banner added successfully.', 'data' => $banner]);
        }

        flash('success', 'Hero banner added successfully.');
        return Response::redirect('/admin/banners');
    }

    public function update(Request $request, string|int $id): Response
    {
        $id = (int)$id;
        $banner = $this->repo->find($id);
        if (!$banner) {
            if ($request->isAjax()) {
                return Response::json(['error' => 'Banner not found.'], 404);
            }
            flash('error', 'Banner not found.', 'error');
            return Response::redirect('/admin/banners');
        }

        $validator = new ValidationService();
        $data = $this->extractHeroPayload($request);

        if (!$validator->validate($data, [
            'title' => 'max:255',
            'button_text' => 'max:100',
            'button_link' => 'max:255',
        ])) {
            if ($request->isAjax()) {
                return Response::json(['error' => $validator->firstError()], 422);
            }
            flash('error', $validator->firstError(), 'error');
            return Response::redirect('/admin/banners');
        }

        $file = $request->file('image');
        $mediaUrl = trim((string)$request->input('media_url'));
        if ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $msg = match ($file['error']) {
                    UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'The uploaded banner file exceeds the server upload limit.',
                    UPLOAD_ERR_PARTIAL => 'The uploaded banner file was only partially uploaded.',
                    default => 'An error occurred during file upload (Error Code: ' . $file['error'] . ').',
                };
                if ($request->isAjax()) {
                    return Response::json(['error' => $msg], 422);
                }
                flash('error', $msg, 'error');
                return Response::redirect('/admin/banners');
            }

            try {
                $newPath = $this->uploadBannerMedia($file);
                if (!empty($banner['image_url'])) {
                    $this->uploadService->delete($banner['image_url']);
                }
                $data['image_url'] = $newPath;
            } catch (\Exception $e) {
                if ($request->isAjax()) {
                    return Response::json(['error' => $e->getMessage()], 422);
                }
                flash('error', $e->getMessage(), 'error');
                return Response::redirect('/admin/banners');
            }
        } elseif ($mediaUrl !== '') {
            if (!filter_var($mediaUrl, FILTER_VALIDATE_URL)) {
                $msg = 'Please enter a valid Cloudinary / media URL.';
                if ($request->isAjax()) {
                    return Response::json(['error' => $msg], 422);
                }
                flash('error', $msg, 'error');
                return Response::redirect('/admin/banners');
            }
            $data['image_url'] = $mediaUrl;
        } elseif ($request->input('clear_image') === '1') {
            if (!empty($banner['image_url'])) {
                $this->uploadService->delete($banner['image_url']);
            }
            $data['image_url'] = '';
        }

        $updated = $this->repo->update($id, $data);

        if ($request->isAjax()) {
            return Response::json(['success' => true, 'message' => 'Hero banner updated successfully.', 'data' => $updated]);
        }

        flash('success', 'Hero banner updated successfully.');
        return Response::redirect('/admin/banners');
    }

    public function destroy(Request $request, string|int $id): Response
    {
        $id = (int)$id;
        $banner = $this->repo->find($id);
        if ($banner) {
            $this->uploadService->delete($banner['image_url']);
            $this->repo->delete($id);
        }

        if ($request->isAjax()) {
            return Response::json(['success' => true, 'message' => 'Banner deleted.']);
        }

        flash('success', 'Banner deleted.');
        return Response::redirect('/admin/banners');
    }

    public function toggleStatus(Request $request, string|int $id): Response
    {
        $newStatus = $this->repo->toggleStatus((int)$id);

        if ($request->isAjax()) {
            return Response::json(['success' => true, 'status' => $newStatus]);
        }

        flash('success', "Banner status changed to {$newStatus}.");
        return Response::redirect('/admin/banners');
    }

    /**
     * Extract core banner fields and structured hero content JSON from the request.
     */
    private function extractHeroPayload(Request $request): array
    {
        $stats = [];
        for ($i = 1; $i <= 4; $i++) {
            $val = trim((string)$request->input("stat_{$i}_value"));
            $lbl = trim((string)$request->input("stat_{$i}_label"));
            if ($val !== '' || $lbl !== '') {
                $stats[] = [
                    'value' => $val,
                    'label' => $lbl,
                ];
            }
        }

        $content = [
            'eyebrow' => trim((string)$request->input('eyebrow')),
            'secondary_button_text' => trim((string)$request->input('secondary_button_text')),
            'secondary_button_link' => trim((string)$request->input('secondary_button_link')),
            'tertiary_link_text' => trim((string)$request->input('tertiary_link_text')),
            'tertiary_link_url' => trim((string)$request->input('tertiary_link_url')),
            'stats' => $stats,
        ];

        $hasRichContent = $content['eyebrow'] !== ''
            || $content['secondary_button_text'] !== ''
            || $content['secondary_button_link'] !== ''
            || $content['tertiary_link_text'] !== ''
            || $content['tertiary_link_url'] !== ''
            || !empty($content['stats']);

        return [
            'title' => trim((string)$request->input('title')),
            'subtitle' => trim((string)$request->input('subtitle')),
            'button_text' => trim((string)$request->input('button_text')),
            'button_link' => trim((string)$request->input('button_link')),
            'content_json' => $hasRichContent ? json_encode($content, JSON_UNESCAPED_UNICODE) : '',
            'display_order' => (int)$request->input('display_order', 0),
            'status' => in_array($request->input('status'), ['active', 'inactive'], true) ? $request->input('status') : 'active',
        ];
    }

    /**
     * Upload a hero banner image or video (MP4/WebM/MOV).
     */
    private function uploadBannerMedia(array $file): string
    {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $videoMimes = [
            'video/mp4' => 'mp4',
            'video/webm' => 'webm',
            'video/quicktime' => 'mov',
        ];

        if (isset($videoMimes[$mime])) {
            $maxVideoBytes = 50 * 1024 * 1024;
            if ($file['size'] > $maxVideoBytes) {
                throw new \RuntimeException('Video file size exceeds 50 MB limit.');
            }
            $ext = $videoMimes[$mime];
            $targetDir = dirname(__DIR__, 3) . '/public/uploads/banners';
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            $filename = 'banner_' . bin2hex(random_bytes(8)) . '.' . $ext;
            if (!move_uploaded_file($file['tmp_name'], $targetDir . '/' . $filename)) {
                throw new \RuntimeException('Failed to save uploaded banner video.');
            }
            return 'uploads/banners/' . $filename;
        }

        return $this->uploadService->upload($file, 'banners');
    }
}
