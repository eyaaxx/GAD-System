<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Models\Folder;
use App\Models\Activity;
use App\Models\Announcement;
use App\Models\SageActivity;
use Illuminate\Http\Request;
use Spatie\Searchable\Search;
use App\Models\NewsAndArticle;
use Spatie\Searchable\Searchable;
use App\Models\SexDisaggregatedData;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = trim($request->get('q', ''));

        if (empty($query)) {
            return view('pages.guest.search', [
                'query' => '',
                'groupedResults' => [],
                'totalResults' => 0,
            ]);
        }

        $searchResults = (new Search())
            ->registerModel(Announcement::class, ['title', 'description'])
            ->registerModel(NewsAndArticle::class, ['title', 'description', 'category'])
            ->registerModel(SageActivity::class, ['title', 'description', 'full_content'])
            ->registerModel(Activity::class, ['title', 'description', 'location'])
            ->registerModel(Folder::class, ['name', 'description', 'category'])
            ->registerModel(File::class, ['filename', 'file_type'])
            ->search($query);

        $groupedResults = $searchResults->groupBy(function ($result) {
            return get_class($result->searchable);
        });

        $folderIds = collect();

        if (isset($groupedResults[Folder::class])) {
            $folderIds = $groupedResults[Folder::class]
                ->pluck('searchable.folder_id')
                ->filter()->unique();
        }

        if (isset($groupedResults[File::class])) {
            $fileFolderIds = $groupedResults[File::class]
                ->pluck('searchable.folder_id')
                ->filter()->unique();

            $folderIds = $folderIds->merge($fileFolderIds)->unique();
        }

        $folders = Folder::with('files')->whereIn('folder_id', $folderIds)->get();

        $groupedResults[Folder::class] = $folders;

        $totalResults = $searchResults->count();

        return view('pages.guest.search', [
            'query' => $query,
            'groupedResults' => $groupedResults,
            'totalResults' => $totalResults,
        ]);
    }
}
