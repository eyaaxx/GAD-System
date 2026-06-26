<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Folder;
use App\Models\Content;
use App\Models\Activity;
use App\Models\Research;
use Illuminate\Support\Facades\DB;
use App\Models\SexDisaggregatedStudent;
use App\Models\SexDisaggregatedPersonnel;
use App\Models\SexDisaggregatedSchoolYear;

class GeneralController extends Controller
{
    public function guestAboutUsView()
    {
        $contact = Content::where('page', 'Contact')->orderBy('order')->get();
        $about = Content::where('page', 'about')->with('attachments')->orderBy('order')->get();
        return view('pages.guest.about-us', compact('about', 'contact'));
    }

    public function guestProgramsAndReportsView()
    {
        $today = Carbon::today();

        $pastActivities = Activity::whereDate('date_end', '<', $today)
            ->orderBy('date_start', 'desc')
            ->take(5)->get()->reverse();

        $todayActivities = Activity::whereDate('date_start', '<=', $today)
            ->whereDate('date_end', '>=', $today)
            ->orderBy('date_start', 'asc')->get();

        $futureActivities = Activity::whereDate('date_start', '>', $today)
            ->orderBy('date_start', 'asc')
            ->take(10)->get();

        $activities = $pastActivities
            ->merge($todayActivities)
            ->merge($futureActivities)
            ->values();

        $groupedActivities = $activities->groupBy(function ($item) {
            return Carbon::parse($item->date_start)->toDateString();
        });

        $activeIndex = null;

        if ($todayActivities->isNotEmpty()) {
            $activeIndex = $groupedActivities->keys()->search($today->toDateString());
        } elseif ($pastActivities->isNotEmpty()) {
            $activeIndex = $groupedActivities->count() - $futureActivities->count() - 1;
        }

        $folders = Folder::with('files')
            ->where('category', 'Program and Reports')
            ->orderBy('created_at', 'desc')->get();

        return view('pages.guest.programs-and-reports', [
            'folders' => $folders,
            'groupedActivities' => $groupedActivities,
            'activeIndex' => $activeIndex,
        ]);
    }

    public function guestResearchAndExtensionView()
    {
        $researches = Research::latest()->paginate(6);
        return view('pages.guest.research-and-extension', compact('researches'));
    }

    public function guestResourcesAndDataView($schoolYear = null, $semester = null)
    {
        $schoolYears = SexDisaggregatedSchoolYear::orderBy('name', 'desc')->get();

        if (!$schoolYear) {
            $latestSY = $schoolYears->first();
            $schoolYear = $latestSY?->ssy_id;
        }

        $semester = $semester ?? '1st Semester';

        $studentTotals = SexDisaggregatedStudent::where(['ssy_id' => $schoolYear, 'semester' => $semester])
            ->select([
                DB::raw('SUM(grand_total_male) as total_male'),
                DB::raw('SUM(grand_total_female) as total_female'),
                DB::raw('SUM(grand_total_male + grand_total_female) as total_students')
            ])->first();

        $personnelTotals = SexDisaggregatedPersonnel::where(['ssy_id' => $schoolYear, 'semester' => $semester])
            ->select([
                DB::raw('SUM(male_count) as total_male'),
                DB::raw('SUM(female_count) as total_female'),
                DB::raw('SUM(male_count + female_count) as total_personnel')
            ])->first();

        $totalStudents = $studentTotals->total_students ?? 0;
        $totalMale = ($studentTotals->total_male ?? 0) + ($personnelTotals->total_male ?? 0);
        $totalFemale = ($studentTotals->total_female ?? 0) + ($personnelTotals->total_female ?? 0);
        $totalPersonnel = $personnelTotals->total_personnel ?? 0;

        $folders = Folder::with('files')
            ->where('category', 'Resources and Data')
            ->orderBy('created_at', 'desc')->get();

        return view('pages.guest.resources-and-data', compact(
            'totalStudents',
            'totalPersonnel',
            'totalMale',
            'totalFemale',
            'folders',
            'schoolYear',
            'semester',
            'schoolYears'
        ));
    }

    public function guestDownloadablesView()
    {
        $folders = Folder::with('files')
            ->where('category', 'Downloadables')
            ->orderBy('created_at', 'desc')->get();

        return view('pages.guest.downloadables', compact('folders'));
    }
}
