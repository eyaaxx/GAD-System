<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Models\Folder;
use App\Helpers\Response;
use Illuminate\Http\Request;
use App\Helpers\FileUploader;
use App\Helpers\Notifications;
use Illuminate\Http\JsonResponse;

class FileController extends Controller
{
    public function store(Request $request)
    {
        $validated = $this->validateAndRespond($request->all(), [
            'folder_id' => ['required', 'string'],
            'filename' => ['required', 'string', 'max:255'],
            'attachment' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:20048'],
            'file_path' => ['nullable', 'string'],
            'file_type' => ['nullable', 'string'],
            'file_size' => ['nullable', 'integer'],
        ]);

        if ($validated instanceof JsonResponse) return $validated;

        $fileUploadResult = FileUploader::handle($request, [
            'attachment' => [
                'directory' => 'files',
                'resize' => ['width' => 1000],
            ]
        ]);

        if (!empty($fileUploadResult['attachment'])) {
            $validated['file_path'] = $fileUploadResult['attachment']['filepath'];
            $validated['file_type'] = $fileUploadResult['attachment']['type'];
            $validated['file_size'] = $fileUploadResult['attachment']['filesize'];
        }

        $folder = Folder::find($validated['folder_id']);

        if (!$folder) {
            return Response::make('error', 'Folder not found.');
        }

        $file = File::create($validated);

        $categoryRoutes = [
            'Program and Reports' => 'guest.programs-and-reports',
            'SAGE Organization' => 'guest.sage-organization',
            'Resources and Data' => 'guest.resources-and-data',
            'Downloadables' => 'guest.downloadables',
        ];

        $route = $categoryRoutes[$folder->category];

        $message = "A new file \"{$file->filename}\" has been added to the folder \"{$folder->name}\" in the {$folder->category} section. Please check it out.";

        Notifications::create([
            'message' => $message,
            'category' => 'Folder',
            'roles' => ['Student'],
            'sender_id' => auth()->id(),
            'route' => $route,
        ]);

        return Response::make('success', 'Files uploaded successfully.', 1100, true);
    }

    public function update(Request $request, string $id)
    {
        $file = File::find($id);

        if (!$file) {
            return Response::make('error', 'File not found.');
        }

        $validated = $this->validateAndRespond($request->all(), [
            'filename' => ['required', 'string', 'max:255'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:20048'],
        ]);

        if ($validated instanceof JsonResponse) return $validated;

        $uploadResult = FileUploader::handle($request, [
            'attachment' => [
                'directory' => 'files',
                'resize' => ['width' => 1000],
                'replaceOldFile' => true,
                'oldFilename' => $file->file_path,
            ],
        ]);

        if (!empty($uploadResult['attachment'])) {
            $validated['file_path'] = $uploadResult['attachment']['filepath'];
            $validated['file_type'] = $uploadResult['attachment']['type'];
            $validated['file_size'] = $uploadResult['attachment']['filesize'];
        }

        $file->update($validated);

        return Response::make('success', 'File updated successfully.', 1100, true);
    }

    public function destroy($id)
    {
        $file = File::find($id);

        if (!$file) {
            return Response::make('success', 'File not found.');
        }

        FileUploader::deleteFiles([$file->file_path]);

        $file->forceDelete();

        return Response::make('success', 'Files deleted successfully.', 900, true);
    }
}
