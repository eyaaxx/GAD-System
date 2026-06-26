<?php

namespace App\Http\Controllers;

use App\Helpers\Response;
use App\Models\Announcement;
use Illuminate\Http\Request;
use App\Helpers\FileUploader;
use App\Helpers\Notifications;
use App\Helpers\TextEditorHelper;
use Illuminate\Http\JsonResponse;

class AnnouncementController extends Controller
{
    public function guestAnnouncementView()
    {
        $announcements = Announcement::select('a_id', 'title', 'description', 'attachments', 'cover_image', 'created_at')->latest()->paginate(6);
        return view('pages.guest.announcement', compact('announcements'));
    }

    public function guestAnnouncementShowView($id)
    {
        $announcement = Announcement::find($id);

        if (!$announcement) {
            return redirect()->route('guest.announcement');
        }

        return view('pages.guest.announcement-preview', compact('announcement'));
    }

    public function adminAnnouncementView()
    {
        $announcements = Announcement::select('a_id', 'title', 'description', 'attachments', 'cover_image', 'created_at')->latest()->paginate(6);
        return view('pages.admin.announcement', compact('announcements'));
    }

    public function adminAnnouncementCreateView()
    {
        return view('pages.admin.announcement-create');
    }

    public function adminAnnouncementStore(Request $request)
    {
        $validated = $this->validateAndRespond($request->all(), [
            'title' => ['required', 'string'],
            'description' => ['required', 'string'],
            'full_content' => ['required', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:10048'],
            'attachments.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:20480'],
        ]);

        if ($validated instanceof JsonResponse) return $validated;

        if ($request->hasFile('cover_image')) {
            $coverResult = FileUploader::handle($request, [
                'cover_image' => [
                    'directory' => 'announcements',
                    'resize' => ['width' => 1000],
                ]
            ]);
            $validated['cover_image'] = $coverResult['cover_image']['filepath'] ?? 'announcements/default.jpg';
        } else {
            $validated['cover_image'] = 'announcements/default.jpg';
        }

        if ($request->hasFile('attachments')) {
            $attachmentResult = FileUploader::handle($request, [
                'attachments' => [
                    'multiple' => true,
                    'directory' => 'announcements/attachments',
                ]
            ]);

            $validated['attachments'] = $attachmentResult['attachments'] ?? [];
        } else {
            $validated['attachments'] = [];
        }

        $validated['full_content'] = TextEditorHelper::extractImages($validated['full_content'], 'announcements');

        $announcement = Announcement::create($validated);

        Notifications::create([
            'message' => 'A new announcement has been posted: ' . $validated['title'],
            'category'  => 'Announcement',
            'roles' => ['Student'],
            'sender_id' => auth()->id(),
            'route' => 'guest.announcement.preview',
            'route_id' => $announcement->a_id,
        ]);

        return Response::make('success', 'Announcement created successfully.', 1000, true, route('admin.announcement'));
    }

    public function adminAnnouncementEditView(string $id)
    {
        $announcement = Announcement::find($id);

        if (!$announcement) {
            return redirect()->route('admin.announcement');
        }

        return view('pages.admin.announcement-update', compact('announcement'));
    }

    public function adminAnnouncementShowView($id)
    {
        $announcement = Announcement::find($id);

        if (!$announcement) {
            return redirect()->route('admin.announcement');
        }

        return view('pages.admin.announcement-preview', compact('announcement'));
    }

    public function adminAnnouncementUpdate(Request $request, string $id)
    {
        $announcement = Announcement::find($id);

        if (!$announcement) {
            return Response::make('error', 'Announcement not found.');
        }

        $validated = $this->validateAndRespond($request->all(), [
            'title' => ['required', 'string'],
            'description' => ['required', 'string'],
            'full_content' => ['required', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:10048'],
            'attachments.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:20480'],
        ]);

        if ($validated instanceof JsonResponse) return $validated;

        if ($request->hasFile('cover_image')) {
            $coverResult = FileUploader::handle($request, [
                'cover_image' => [
                    'directory' => 'announcements',
                    'resize' => ['width' => 1000],
                    'replaceOldFile' => true,
                    'oldFilename' => $announcement->cover_image,
                ]
            ]);
            $validated['cover_image'] = $coverResult['cover_image']['filepath'] ?? 'announcements/default.jpg';
        } else {
            $validated['cover_image'] = $announcement->cover_image ?? 'announcements/default.jpg';
        }

        if ($request->hasFile('attachments')) {
            if ($announcement->attachments && is_array($announcement->attachments)) {
                $oldFilepaths = array_map(fn($item) => $item['filepath'] ?? null, $announcement->attachments);
                $oldFilepaths = array_filter($oldFilepaths);
                if (!empty($oldFilepaths)) {
                    FileUploader::deleteFiles($oldFilepaths);
                }
            }

            $attachmentResult = FileUploader::handle($request, [
                'attachments' => [
                    'multiple' => true,
                    'directory' => 'announcements/attachments',
                ]
            ]);

            $validated['attachments'] = $attachmentResult['attachments'] ?? [];
        } else {
            $validated['attachments'] = $announcement->attachments ?? [];
        }

        $validated['full_content'] = TextEditorHelper::extractImages($validated['full_content'], 'announcements', $announcement->full_content);

        $announcement->update($validated);

        return Response::make('success', 'Announcement updated successfully.', 1000, true, 'Back');
    }


    public function destroy($id)
    {
        $announcement = Announcement::find($id);

        if (!$announcement) {
            return Response::make('error', 'Announcement not found.', 404);
        }

        if ($announcement->cover_image && $announcement->cover_image !== 'announcements/default.jpg') {
            FileUploader::deleteFiles([$announcement->cover_image]);
        }

        if ($announcement->attachments && is_array($announcement->attachments)) {
            $filepaths = array_map(function ($item) {
                return $item['filepath'] ?? null;
            }, $announcement->attachments);

            $filepaths = array_filter($filepaths);

            if (!empty($filepaths)) {
                FileUploader::deleteFiles($filepaths);
            }
        }


        $announcement->forceDelete();

        return Response::make('success', 'Announcement deleted successfully.', 1000, true, route('admin.announcement'));
    }
}
