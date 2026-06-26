<?php

namespace App\Http\Controllers;

use App\Helpers\Response;
use Illuminate\Http\Request;
use App\Helpers\FileUploader;
use App\Models\NewsAndArticle;
use App\Helpers\TextEditorHelper;
use Illuminate\Http\JsonResponse;

class NewsAndArticleController extends Controller
{
      public function guestNewsAndArticlesView()
      {
            $allNewsArticles = NewsAndArticle::select('na_id', 'title', 'category', 'description', 'cover_image', 'created_at')->latest()->paginate(10);
            return view('pages.guest.news-and-articles', compact('allNewsArticles'));
      }

      public function guestNewsAndArticlesShowView($id)
      {
            $newsArticle = NewsAndArticle::find($id);

            if (!$newsArticle) {
                  return redirect()->route('guest.news-and-articles');
            }

            return view('pages.guest.news-and-articles-preview', compact('newsArticle'));
      }

      public function adminNewsAndArticlesView()
      {
            $allNewsArticles = NewsAndArticle::select('na_id', 'title', 'category', 'description', 'cover_image', 'created_at')->latest()->paginate(9);
            return view('pages.admin.news-and-articles', compact('allNewsArticles'));
      }

      public function adminNewsAndArticlesShowView($id)
      {
            $newsArticle = NewsAndArticle::find($id);

            if (!$newsArticle) {
                  return redirect()->route('admin.news-and-articles');
            }

            return view('pages.admin.news-and-articles-preview', compact('newsArticle'));
      }

      public function adminNewsAndArticlesCreateView()
      {
            return view('pages.admin.news-and-articles-create');
      }

      public function adminNewsAndArticlesStore(Request $request)
      {
            $validated = $this->validateAndRespond($request->all(), [
                  'title' => ['required', 'string'],
                  'description' => ['required', 'string'],
                  'category' => ['required', 'string', 'in:News,Articles'],
                  'full_content' => ['required', 'string'],
                  'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:10048'],
            ]);

            if ($validated instanceof JsonResponse) return $validated;

            if ($request->hasFile('cover_image')) {
                  $coverResult = FileUploader::handle($request, [
                        'cover_image' => [
                              'directory' => 'news-articles',
                              'resize' => ['width' => 1000],
                        ]
                  ]);
                  $validated['cover_image'] = $coverResult['cover_image']['filepath'] ?? null;
            }

            $validated['full_content'] = TextEditorHelper::extractImages($validated['full_content'], 'news-articles');

            NewsAndArticle::create($validated);

            return Response::make('success', 'Publish successfully.', 1000, true, route('admin.news-and-articles'));
      }

      public function adminNewsAndArticlesEditView(string $id)
      {
            $newsArticle = NewsAndArticle::find($id);

            if (!$newsArticle) {
                  return redirect()->route('admin.news-and-articles');
            }

            return view('pages.admin.news-and-articles-update', compact('newsArticle'));
      }

      public function adminNewsAndArticlesUpdate(Request $request, string $id)
      {
            $newsArticles = NewsAndArticle::find($id);

            if (!$newsArticles) {
                  return redirect()->route('admin.news-and-articles');
            }

            $validated = $this->validateAndRespond($request->all(), [
                  'title' => ['required', 'string'],
                  'description' => ['required', 'string'],
                  'category' => ['required', 'string', 'in:News,Articles'],
                  'full_content' => ['required', 'string'],
                  'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:10048'],
            ]);

            if ($validated instanceof JsonResponse) return $validated;

            if ($request->hasFile('cover_image')) {
                  $coverResult = FileUploader::handle($request, [
                        'cover_image' => [
                              'directory' => 'news-articles',
                              'resize' => ['width' => 1000],
                              'replaceOldFile' => true,
                              'oldFilename' => $newsArticles->cover_image,
                        ]
                  ]);
                  $validated['cover_image'] = $coverResult['cover_image']['filepath'] ?? null;
            } else {
                  $validated['cover_image'] = $newsArticles->cover_image;
            }

            $validated['full_content'] = TextEditorHelper::extractImages($validated['full_content'], 'news-articles', $newsArticles->full_content);

            $newsArticles->update($validated);

            return Response::make('success', 'Updated successfully.', 1000, true, 'Back');
      }

      public function destroy(string $id)
      {
            $newsArticle = NewsAndArticle::find($id);

            if (!$newsArticle) {
                  return Response::make('error', 'News and Article not found.');
            }

            $filesToDelete = [];

            if ($newsArticle->cover_image && $newsArticle->cover_image !== 'news-articles/default.jpg') {
                  $filesToDelete[] = $newsArticle->cover_image;
            }

            if ($newsArticle->full_content) {
                  preg_match_all('/<img[^>]+src="([^">]+)"/i', $newsArticle->full_content, $matches);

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

            $newsArticle->delete();

            return Response::make('success', 'News and Article removed successfully.', 1100, true);
      }
}
