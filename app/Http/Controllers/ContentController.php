<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use App\Models\Content;
use App\Models\Research;
use App\Helpers\Response;
use Illuminate\Http\Request;
use App\Helpers\FileUploader;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class ContentController extends Controller
{
    public function adminPageContentHomeView()
    {
        $sliders = Slider::orderBy('order')->get();
        $home = Content::where('page', 'Home')->where('section', 'Hero')->orderBy('order')->get();
        return view('pages.admin.page-content-home', compact('sliders', 'home'));
    }

    public function adminPageContentAboutUsView()
    {
        $about = Content::where('page', 'About')->with('attachments')->orderBy('order')->get();
        return view('pages.admin.page-content-about', compact('about'));
    }

    public function adminPageContentResearchAndExtensionView()
    {
        $researches = Research::latest()->paginate(5);
        return view('pages.admin.page-content-research', compact('researches'));
    }

    public function adminPageContentContactView()
    {
        $contact = Content::where('page', 'Contact')->orderBy('order')->get();
        return view('pages.admin.page-content-contact', compact('contact'));
    }

    public function adminPageContentTermsView()
    {
        $term = Content::where('page', 'Terms')->where('section', 'Terms')->orderBy('order')->get()->first();
        return view('pages.admin.page-content-terms', compact('term'));
    }

    public function updateHome(Request $request)
    {
        $fields = ['hero-1', 'hero-2', 'hero-3'];
        $sliders = $request->input('sliders', []);

        $count = count($sliders);
        if ($count < 2) {
            return Response::make('error', 'You must have at least 2 slides.', 2000);
        }
        if ($count > 5) {
            return Response::make('error', 'You can only have a maximum of 5 slides.', 2500);
        }

        DB::beginTransaction();

        try {
            foreach ($fields as $field) {
                $data = $request->input($field);
                if (!empty($data['id'])) {
                    Content::where('c_id', $data['id'])->update(['value' => $data['value']]);
                }
            }

            $existingIds = Slider::pluck('slider_id')->toArray();
            $submittedIds = collect($sliders)->pluck('slider_id')->filter()->toArray();
            $deletedIds = array_diff($existingIds, $submittedIds);

            if (!empty($deletedIds)) {
                $deletedSliders = Slider::whereIn('slider_id', $deletedIds)->get();
                $filesToDelete = $deletedSliders->pluck('image_path')->filter()->toArray();

                if (!empty($filesToDelete)) {
                    FileUploader::deleteFiles($filesToDelete);
                }

                Slider::whereIn('slider_id', $deletedIds)->delete();
            }

            foreach ($sliders as $index => $slide) {
                $sliderId = $slide['slider_id'] ?? null;
                $fileField = "sliders.$index.image_path";
                $uploadedFile = $request->file($fileField);

                if (empty($sliderId)) {
                    $uploadedPath = null;

                    if ($uploadedFile instanceof UploadedFile) {
                        $uploadResult = FileUploader::handle($request, [
                            $fileField => ['directory' => 'slides'],
                        ]);
                        $uploadedPath = $uploadResult[$fileField]['filepath'] ?? null;
                    }

                    Slider::create([
                        'title' => $slide['title'],
                        'description' => $slide['description'],
                        'order' => $slide['order'],
                        'image_path' => $uploadedPath,
                    ]);
                } else {
                    $slider = Slider::where('slider_id', $sliderId)->first();
                    if (!$slider) continue;

                    $newImagePath = $slider->image_path;

                    if ($uploadedFile instanceof UploadedFile) {
                        $uploadResult = FileUploader::handle($request, [
                            $fileField => [
                                'directory' => 'slides',
                                'replaceOldFile' => true,
                                'oldFilename' => $slider->image_path,
                            ],
                        ]);
                        $newImagePath = $uploadResult[$fileField]['filepath'] ?? $slider->image_path;
                    }

                    $slider->update([
                        'title' => $slide['title'],
                        'description' => $slide['description'],
                        'order' => $slide['order'],
                        'image_path' => $newImagePath,
                    ]);
                }
            }

            DB::commit();
            return Response::make('success', 'Changes successfully saved.', 800);
        } catch (\Throwable $e) {
            DB::rollBack();
            return Response::make('error', 'An unexpected error occurred. Please try again.', 500);
        }
    }

    public function updateAbout(Request $request)
    {
        DB::beginTransaction();

        try {
            $fields = ['mission', 'vision', 'goals', 'objectives', 'mandates', 'agenda', 'organization', 'awards', 'dean_fullname', 'dean_message', 'dean_photo', 'coordinator_fullname', 'coordinator_message', 'coordinator_photo'];

            $directories = [
                'agenda' => 'others',
                'organization' => 'others',
                'awards' => 'awards',
                'dean_photo' => 'others',
                'coordinator_photo' => 'others',
            ];

            $payloadForValidation = $request->all();

            $attachmentFields = ['awards', 'organization', 'agenda', 'dean_photo', 'coordinator_photo'];
            foreach ($attachmentFields as $f) {
                if (isset($payloadForValidation[$f]) && is_array($payloadForValidation[$f])) {
                    if (isset($payloadForValidation[$f]['attachment']) && is_array($payloadForValidation[$f]['attachment'])) {
                        unset(
                            $payloadForValidation[$f]['attachment']['deleted_file'],
                            $payloadForValidation[$f]['attachment']['deleted_files'],
                            $payloadForValidation[$f]['attachment']['removed_file'],
                            $payloadForValidation[$f]['attachment']['removed_files']
                        );
                    }
                }
            }

            $validated = $this->validateAndRespond($payloadForValidation, [
                'mission.value' => ['required', 'string', 'max:10000'],
                'vision.value' => ['required', 'string', 'max:10000'],
                'goals.value' => ['required', 'string', 'max:20000'],
                'objectives.value' => ['required', 'string', 'max:20000'],
                'mandates.value' => ['required', 'string', 'max:20000'],
                'dean_fullname.value' => ['required', 'string', 'max:255'],
                'dean_message.value' => ['required', 'string', 'max:5000'],
                'coordinator_fullname.value' => ['required', 'string', 'max:255'],
                'coordinator_message.value' => ['required', 'string', 'max:5000'],
                'awards.value' => ['required', 'string', 'max:10000'],
                'awards.attachment' => ['nullable', 'array'],
                'awards.attachment.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
                'organization.attachment' => ['nullable', 'array'],
                'organization.attachment.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
                'agenda.attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:20240'],
                'dean_photo.attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
                'coordinator_photo.attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
            ]);

            if ($validated instanceof JsonResponse) return $validated;

            foreach ($fields as $field) {
                $input = $request->input($field);
                if (empty($input['id'])) continue;

                $content = Content::with('attachments')->where('c_id', $input['id'])->first();
                if (!$content) continue;

                if (array_key_exists('value', $input)) {
                    $content->update(['value' => $input['value']]);
                }

                $deletedJson = data_get($request->all(), "{$field}.attachment.deleted_file");
                if (!empty($deletedJson)) {
                    $decoded = json_decode($deletedJson, true);
                    if (is_array($decoded)) {
                        $removedFiles = array_filter($decoded, fn($v) => !empty($v) && is_string($v));
                        if (!empty($removedFiles)) {
                            FileUploader::deleteFiles($removedFiles);
                            $content->attachments()->whereIn('attachment', $removedFiles)->delete();
                        }
                    }
                }

                $fileField = "{$field}.attachment";
                if ($request->hasFile($fileField)) {
                    $uploaded = $request->file($fileField);
                    $directory = $directories[$field] ?? 'others';
                    $isMultiple = is_array($uploaded);

                    $fileMap = [
                        $fileField => [
                            'directory' => $directory,
                            'multiple' => $isMultiple,
                        ],
                    ];

                    if (in_array($field, ['awards', 'organization'])) {
                        $fileMap[$fileField]['resize'] = ['width' => 1200];
                    } elseif ($field === 'agenda') {
                        $fileMap[$fileField]['resize'] = ['width' => 1000];
                    } elseif (in_array($field, ['dean_photo', 'coordinator_photo'])) {
                        $fileMap[$fileField]['resize'] = ['width' => 600];
                    }

                    if (in_array($field, ['dean_photo', 'coordinator_photo', 'agenda'])) {
                        $existing = $content->attachments->pluck('attachment')->filter()->toArray();
                        $fileMap[$fileField]['replaceOldFile'] = true;
                        $fileMap[$fileField]['oldFilename'] = $existing;
                    }

                    $uploadResults = FileUploader::handle($request, $fileMap);

                    if (!empty($uploadResults[$fileField])) {
                        $result = $uploadResults[$fileField];

                        if ($isMultiple && is_array($result)) {
                            foreach ($result as $fileData) {
                                if (!empty($fileData['filepath'])) {
                                    $content->attachments()->create(['attachment' => $fileData['filepath']]);
                                }
                            }
                        } elseif (is_array($result) && isset($result['filepath'])) {
                            if (in_array($field, ['dean_photo', 'coordinator_photo', 'agenda'])) {
                                $content->attachments()->delete();
                            }
                            $content->attachments()->create(['attachment' => $result['filepath']]);
                        }
                    }
                }
            }

            DB::commit();
            return Response::make('success', 'About Us page successfully updated.', 1000, true);
        } catch (\Throwable $e) {
            DB::rollBack();
            return Response::make('error', 'An unexpected error occurred while saving About Us content.', 500);
        }
    }

    public function updateContact(Request $request)
    {
        $fields = ['phone', 'email', 'address', 'fb'];

        foreach ($fields as $field) {
            $data = $request->input($field);

            if (!empty($data['id'])) {
                Content::where('c_id', $data['id'])->update(['value' => $data['value']]);
            }
        }

        return Response::make('success', 'Changes successfully save.', 800, true);
    }

    public function updateTerms(Request $request)
    {
        Content::where('c_id', $request->terms['id'])->update(['value' => $request->terms['value']]);
        return Response::make('success', 'Changes successfully save.', 1000);
    }

    public function createResearch(Request $request)
    {
        $validated = $this->validateAndRespond($request->all(), [
            'description' => ['required', 'string'],
            'layout' => ['required', 'string', 'in:Left,Right'],
            'cover_image' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:10048'],
        ]);

        if ($validated instanceof JsonResponse) return $validated;

        if ($request->hasFile('cover_image')) {
            $coverResult = FileUploader::handle($request, [
                'cover_image' => [
                    'directory' => 'research',
                    'resize' => ['width' => 1000],
                ]
            ]);
            $validated['cover_image'] = $coverResult['cover_image']['filepath'] ?? null;
        }

        Research::create($validated);

        return Response::make('success', 'Publish successfully.', 1000, true);
    }

    public function updateResearch(Request $request, string $id)
    {
        $research = Research::find($id);

        if (!$research) {
            return Response::make('success', 'Research and Extension not found.');
        }

        $validated = $this->validateAndRespond($request->all(), [
            'description' => ['required', 'string'],
            'layout' => ['required', 'string', 'in:Left,Right'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:10048'],
        ]);

        if ($validated instanceof JsonResponse) return $validated;

        if ($request->hasFile('cover_image')) {
            $coverResult = FileUploader::handle($request, [
                'cover_image' => [
                    'directory' => 'research',
                    'resize' => ['width' => 1000],
                    'replaceOldFile' => true,
                    'oldFilename' => $research->cover_image,
                ]
            ]);
            $validated['cover_image'] = $coverResult['cover_image']['filepath'] ?? null;
        } else {
            $validated['cover_image'] = $research->cover_image;
        }

        $research->update($validated);

        return Response::make('success', 'Updated successfully.', 1000, true);
    }

    public function destroyResearch($id)
    {
        $research = Research::find($id);

        if (!$research) {
            return Response::make('success', 'Research and Extension not found.');
        }

        FileUploader::deleteFiles([$research->cover_image]);

        $research->delete();

        return Response::make('success', 'Deleted successfully.', 900);
    }
}
