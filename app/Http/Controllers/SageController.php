<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use App\Models\Content;
use App\Helpers\Response;
use App\Models\SageActivity;
use Illuminate\Http\Request;
use App\Helpers\FileUploader;
use App\Helpers\TextEditorHelper;
use Illuminate\Http\JsonResponse;

class SageController extends Controller
{
    public function guestSageOrganizationView()
    {
        $sage = Content::where('page', 'Sage')->orderBy('order')->get();

        $folders = Folder::with('files')
            ->where('category', 'SAGE Organization')
            ->orderBy('created_at', 'desc')->get();

        $activities = SageActivity::withoutContent()->latest()->take(5)->get();

        return view('pages.guest.sage-organization', compact('sage', 'folders', 'activities'));
    }

    public function guestSageOrganizationActivityIndexView()
    {
        $activities = SageActivity::withoutContent()->latest()->paginate(10);
        return view('pages.guest.sage-organization-activity-all', compact('activities'));
    }

    public function guestSageOrganizationActivityShowView(string $id)
    {
        $activity = SageActivity::find($id);

        if (!$activity) {
            return redirect()->route('guest.sage-organization');
        }

        return view('pages.guest.sage-organization-activity-preview', compact('activity'));
    }

    public function adminSageOrganizationView()
    {
        $sage = Content::where('page', 'Sage')->orderBy('order')->get();

        $activities = SageActivity::withoutContent()->latest()->paginate(5);

        return view('pages.admin.sage-organization', compact('sage', 'activities'));
    }

    public function adminSageOrganizationActivityCreateView()
    {
        return view('pages.admin.sage-organization-activity-create');
    }

    public function adminSageOrganizationActivityStore(Request $request)
    {
        $validated = $this->validateAndRespond($request->all(), [
            'title' => ['required', 'string'],
            'description' => ['required', 'string'],
            'full_content' => ['required', 'string'],
            'cover_image' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:10048'],
        ]);

        if ($validated instanceof JsonResponse) return $validated;

        if ($request->hasFile('cover_image')) {
            $coverResult = FileUploader::handle($request, [
                'cover_image' => [
                    'directory' => 'sage-activity',
                    'resize' => ['width' => 1000],
                ]
            ]);
            $validated['cover_image'] = $coverResult['cover_image']['filepath'] ?? null;
        }

        $validated['full_content'] = TextEditorHelper::extractImages($validated['full_content'], 'sage-activity');

        SageActivity::create($validated);

        return Response::make('success', 'Sage activity created successfully.', 1000, true, route('admin.sage-organization'));
    }

    public function adminSageOrganizationActivityEditView(string $id)
    {
        $activity = SageActivity::find($id);

        if (!$activity) {
            return redirect()->route('admin.sage-organization');
        }

        return view('pages.admin.sage-organization-activity-update', compact('activity'));
    }

    public function adminSageOrganizationActivityUpdate(Request $request, string $id)
    {
        $activity = SageActivity::find($id);

        if (!$activity) {
            return redirect()->route('admin.sage-organization');
        }

        $validated = $this->validateAndRespond($request->all(), [
            'title' => ['required', 'string'],
            'description' => ['required', 'string'],
            'full_content' => ['required', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:10048'],
        ]);

        if ($validated instanceof JsonResponse) return $validated;

        if ($request->hasFile('cover_image')) {
            $coverResult = FileUploader::handle($request, [
                'cover_image' => [
                    'directory' => 'sage-activity',
                    'resize' => ['width' => 1000],
                    'replaceOldFile' => true,
                    'oldFilename' => $activity->cover_image,
                ]
            ]);
            $validated['cover_image'] = $coverResult['cover_image']['filepath'] ?? null;
        } else {
            $validated['cover_image'] = $activity->cover_image;
        }

        $validated['full_content'] = TextEditorHelper::extractImages($validated['full_content'], 'sage-activity', $activity->full_content);

        $activity->update($validated);

        return Response::make('success', 'Sage activity updated successfully.', 1000, true, 'Back');
    }

    public function adminSageOrganizationActivityShowView($id)
    {
        $activity = SageActivity::find($id);

        if (!$activity) {
            return redirect()->route('admin.sage-organization');
        }

        return view('pages.admin.sage-organization-activity-preview', compact('activity'));
    }

    private function updateSection(Request $request, array $fields, string $successMessage, bool $hasPhoto = false)
    {
        foreach ($fields as $field) {
            $data = $request->input($field);
            if (!empty($data['id'])) {
                Content::where('c_id', $data['id'])->update(['value' => $data['value']]);
            }
        }

        if ($hasPhoto && $request->hasFile('organizational_photo.attachment')) {
            $this->updateOrganizationalPhoto($request);
        }

        return Response::make('success', $successMessage, 900, true);
    }

    private function updateOrganizationalPhoto(Request $request): void
    {
        $photoData = $request->input('organizational_photo');

        if (!empty($photoData['id'])) {
            $content = Content::with('attachments')->find($photoData['id']);

            if ($content) {
                $uploaded = FileUploader::handle($request, [
                    'organizational_photo.attachment' => [
                        'directory'      => 'others',
                        'replaceOldFile' => true,
                        'oldFilename'    => optional($content->attachments->first())->attachment,
                        'resize'         => ['width' => 1200],
                    ],
                ]);

                $file = $uploaded['organizational_photo.attachment'] ?? null;

                if ($file) {
                    $content->attachments()->delete();
                    $content->attachments()->create([
                        'attachment' => $file['filepath'],
                    ]);
                }
            }
        }
    }

    public function updateMission(Request $request)
    {
        return $this->updateSection(
            $request,
            ['mission_title', 'mission_description'],
            'Mission successfully saved.'
        );
    }

    public function updateVision(Request $request)
    {
        return $this->updateSection(
            $request,
            ['vision_title', 'vision_description'],
            'Vision successfully saved.'
        );
    }

    public function updateOrganizational(Request $request)
    {
        try {
            return $this->updateSection(
                $request,
                ['organizational_title', 'organizational_description'],
                'Organizational successfully saved.',
                hasPhoto: true
            );
        } catch (\Exception $e) {
            return Response::make('error', 'An unexpected error occurred while saving.', 2000);
        }
    }

    public function destroy(string $id)
    {
        $activity = SageActivity::find($id);

        if (!$activity) {
            return Response::make('error', 'Activity not found.');
        }

        $filesToDelete = [];

        if ($activity->cover_image) {
            $filesToDelete[] = $activity->cover_image;
        }

        if ($activity->full_content) {
            preg_match_all('/<img[^>]+src="([^">]+)"/i', $activity->full_content, $matches);

            if (!empty($matches[1])) {
                foreach ($matches[1] as $imageUrl) {
                    $imageUrl = str_replace(url('/'), '', $imageUrl);

                    if (str_starts_with($imageUrl, '/storage/')) {
                        $relativePath = ltrim(str_replace('/storage/', '', $imageUrl), '/');
                    } else {
                        $relativePath = ltrim($imageUrl, '/');
                    }

                    $filesToDelete[] = $relativePath;
                }
            }
        }

        if (!empty($filesToDelete)) {
            FileUploader::deleteFiles($filesToDelete);
        }

        $activity->delete();

        return Response::make('success', 'Sage Activity removed successfully.', 1100, true);
    }
}
