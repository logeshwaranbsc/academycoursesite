<?php

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Repositories\SettingsRepository;
use App\Services\ImageUploadService;
use App\Services\ValidationService;

class SettingsController
{
    private SettingsRepository $repo;
    private ImageUploadService $uploadService;

    public function __construct()
    {
        $this->repo = new SettingsRepository();
        $this->uploadService = new ImageUploadService();
    }

    public function index(Request $request): Response
    {
        $settings = $this->repo->get();

        if ($request->isAjax()) {
            return Response::json(['data' => $settings]);
        }

        return new Response(View::render('admin.settings.index', [
            'settings' => $settings,
            'title' => 'Website Settings — Digital Teenz Academy Admin',
            'currentNav' => 'settings',
        ], 'admin-layout'));
    }

    public function update(Request $request): Response
    {
        $current = $this->repo->get();

        $validator = new ValidationService();
        $data = [
            'academy_name' => trim((string)$request->input('academy_name')),
            'email' => trim((string)$request->input('email')),
            'phone' => trim((string)$request->input('phone')),
            'whatsapp' => trim((string)$request->input('whatsapp')),
            'address' => trim((string)$request->input('address')),
            'facebook_url' => trim((string)$request->input('facebook_url')),
            'instagram_url' => trim((string)$request->input('instagram_url')),
            'linkedin_url' => trim((string)$request->input('linkedin_url')),
            'youtube_url' => trim((string)$request->input('youtube_url')),
        ];

        $cards = [];
        for ($i = 1; $i <= 5; $i++) {
            $cardTitle = trim((string)$request->input("trust_card_{$i}_title"));
            $cardSubtitle = trim((string)$request->input("trust_card_{$i}_subtitle"));
            $showStars = $request->input("trust_card_{$i}_stars") === '1';
            if ($cardTitle !== '' || $cardSubtitle !== '') {
                $cards[] = [
                    'show_stars' => $showStars,
                    'title' => $cardTitle,
                    'subtitle' => $cardSubtitle,
                ];
            }
        }
        $data['trust_strip_json'] = json_encode([
            'enabled' => $request->input('trust_strip_enabled') === '1',
            'cards' => $cards,
        ], JSON_UNESCAPED_UNICODE);

        $data['reviews_summary_json'] = json_encode([
            'eyebrow' => trim((string)$request->input('reviews_eyebrow')),
            'heading' => trim((string)$request->input('reviews_heading')),
            'rating' => trim((string)$request->input('reviews_rating')),
            'review_count_text' => trim((string)$request->input('reviews_count_text')),
            'google_url' => trim((string)$request->input('reviews_google_url')),
        ], JSON_UNESCAPED_UNICODE);

        if (!$validator->validate($data, [
            'academy_name' => 'required|max:255',
            'email' => 'email|max:255',
            'phone' => 'max:30',
            'whatsapp' => 'max:30',
            'address' => 'max:500',
            'facebook_url' => 'url',
            'instagram_url' => 'url',
            'linkedin_url' => 'url',
            'youtube_url' => 'url',
        ])) {
            if ($request->isAjax()) {
                return Response::json(['error' => $validator->firstError()], 422);
            }
            flash('error', $validator->firstError(), 'error');
            return Response::redirect('/admin/settings');
        }

        if ($request->hasFile('logo')) {
            try {
                $data['logo_url'] = $this->uploadService->replace($request->file('logo'), 'settings', $current['logo_url'] ?? null);
            } catch (\Exception $e) {
                if ($request->isAjax()) {
                    return Response::json(['error' => $e->getMessage()], 422);
                }
                flash('error', $e->getMessage(), 'error');
                return Response::redirect('/admin/settings');
            }
        }

        $currentFounder = !empty($current['founder_json'])
            ? (json_decode((string)$current['founder_json'], true) ?: SettingsRepository::defaultFounder())
            : SettingsRepository::defaultFounder();
        $founderImageUrl = (string)($currentFounder['image_url'] ?? '');

        if ($request->hasFile('founder_image')) {
            try {
                $founderImageUrl = $this->uploadService->replace($request->file('founder_image'), 'settings', $founderImageUrl ?: null);
            } catch (\Exception $e) {
                if ($request->isAjax()) {
                    return Response::json(['error' => $e->getMessage()], 422);
                }
                flash('error', $e->getMessage(), 'error');
                return Response::redirect('/admin/settings');
            }
        } elseif ($request->input('clear_founder_image') === '1') {
            if ($founderImageUrl !== '') {
                $this->uploadService->delete($founderImageUrl);
            }
            $founderImageUrl = '';
        }

        $data['founder_json'] = json_encode([
            'enabled' => $request->input('founder_enabled') === '1',
            'eyebrow' => trim((string)$request->input('founder_eyebrow')),
            'name' => trim((string)$request->input('founder_name')),
            'role' => trim((string)$request->input('founder_role')),
            'image_url' => $founderImageUrl,
            'quote' => trim((string)$request->input('founder_quote')),
            'email' => trim((string)$request->input('founder_email')),
            'linkedin_url' => trim((string)$request->input('founder_linkedin_url')),
            'talk_url' => trim((string)$request->input('founder_talk_url')),
        ], JSON_UNESCAPED_UNICODE);

        $currentStory = !empty($current['about_story_json'])
            ? (json_decode((string)$current['about_story_json'], true) ?: SettingsRepository::defaultStory())
            : SettingsRepository::defaultStory();
        $storyImageUrl = (string)($currentStory['image_url'] ?? SettingsRepository::defaultStory()['image_url']);

        if ($request->hasFile('story_image')) {
            try {
                $prevToDelete = ($storyImageUrl !== '' && $storyImageUrl !== SettingsRepository::defaultStory()['image_url']) ? $storyImageUrl : null;
                $storyImageUrl = $this->uploadService->replace($request->file('story_image'), 'settings', $prevToDelete);
            } catch (\Exception $e) {
                if ($request->isAjax()) {
                    return Response::json(['error' => $e->getMessage()], 422);
                }
                flash('error', $e->getMessage(), 'error');
                return Response::redirect('/admin/settings');
            }
        } elseif ($request->input('clear_story_image') === '1') {
            if ($storyImageUrl !== '' && $storyImageUrl !== SettingsRepository::defaultStory()['image_url']) {
                $this->uploadService->delete($storyImageUrl);
            }
            $storyImageUrl = '';
        }

        $data['about_story_json'] = json_encode([
            'enabled' => $request->input('story_enabled') === '1',
            'eyebrow' => trim((string)$request->input('story_eyebrow')),
            'heading' => trim((string)$request->input('story_heading')),
            'image_url' => $storyImageUrl,
            'content' => trim((string)$request->input('story_content')),
        ], JSON_UNESCAPED_UNICODE);

        $updated = $this->repo->update($data);

        if ($request->isAjax()) {
            return Response::json(['success' => true, 'message' => 'Settings updated successfully.', 'data' => $updated]);
        }

        flash('success', 'Settings updated successfully.');
        return Response::redirect('/admin/settings');
    }
}
