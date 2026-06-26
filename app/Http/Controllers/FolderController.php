<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use App\Helpers\Response;
use Illuminate\Http\Request;
use App\Helpers\FileUploader;
use App\Helpers\Notifications;
use Illuminate\Http\JsonResponse;

class FolderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $this->validateAndRespond($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:Program and Reports,SAGE Organization,Resources and Data,Downloadables'],
        ]);

        if ($validated instanceof JsonResponse) return $validated;

        $folder = Folder::create($validated);

        $categoryRoutes = [
            'Program and Reports' => 'guest.programs-and-reports',
            'SAGE Organization' => 'guest.sage-organization',
            'Resources and Data' => 'guest.resources-and-data',
            'Downloadables' => 'guest.downloadables',
        ];

        $route = $categoryRoutes[$folder->category];

        $message = "A new folder has been created in the {$folder->category} section: \"{$folder->name}\".";

        Notifications::create([
            'message' => $message,
            'category' => 'Folder',
            'roles' => ['Student'],
            'sender_id' => auth()->id() ?? null,
            'route' => $route,
            'route_id' => $folder->folder_id,
        ]);

        return Response::make('success', 'Material created successfully.', 800, true);
    }

    public function update(Request $request, string $id)
    {
        $folder = Folder::find($id);

        if (!$folder) {
            return Response::make('error', 'Material not found.');
        }

        $validated = $this->validateAndRespond($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:Program and Reports,SAGE Organization,Resources and Data,Downloadables'],
        ]);

        if ($validated instanceof JsonResponse) return $validated;

        $oldName = $folder->name;
        $oldDescription = $folder->description;
        $oldCategory = $folder->category;

        $folder->update($validated);

        $categoryRoutes = [
            'Program and Reports' => 'guest.programs-and-reports',
            'SAGE Organization' => 'guest.sage-organization',
            'Resources and Data' => 'guest.resources-and-data',
            'Downloadables' => 'guest.downloadables',
        ];

        $route = $categoryRoutes[$folder->category];

        $message = null;

        if ($oldName !== $folder->name) {
            $message = "The folder name has been updated from \"{$oldName}\" to \"{$folder->name}\".";
        } elseif ($oldCategory !== $folder->category) {
            $message = "The folder \"{$folder->name}\" has been moved from {$oldCategory} into {$folder->category}.";
        } elseif ($oldDescription !== $folder->description) {
            $message = "The description of the folder \"{$folder->name}\" has been changed.";
        }

        if ($message) {
            Notifications::create([
                'message' => $message,
                'category' => 'Folder',
                'roles' => ['Student'],
                'sender_id' => auth()->id(),
                'route' => $route,
            ]);
        }

        return Response::make('success', 'Material updated successfully.', 900, additionalRecords: [
            'folder' => $folder
        ]);
    }

    public function destroy(string $id)
    {
        $folder = Folder::with('files')->find($id);

        if (!$folder) {
            return Response::make('success', 'Material not found.');
        }

        $categoryRoutes = [
            'Program and Reports' => 'guest.programs-and-reports',
            'SAGE Organization' => 'guest.sage-organization',
            'Resources and Data' => 'guest.resources-and-data',
            'Downloadables' => 'guest.downloadables',
        ];

        $route = $categoryRoutes[$folder->category];

        $message = "The folder \"{$folder->name}\" from the {$folder->category} section and its files is no longer available.";

        Notifications::create([
            'message' => $message,
            'category' => 'Folder',
            'roles' => ['Student'],
            'sender_id' => auth()->id(),
            'route' => $route,
        ]);

        $filesToDelete = [];
        foreach ($folder->files as $file) {
            if ($file->attachment) {
                $filesToDelete[] = $file->attachment;
            }
            if ($file->thumbnail) {
                $filesToDelete[] = $file->thumbnail;
            }
        }

        if (!empty($filesToDelete)) {
            FileUploader::deleteFiles($filesToDelete);
        }

        $folder->files()->forceDelete();

        $folder->forceDelete();

        return Response::make('success', 'Material deleted successfully.');
    }
}
