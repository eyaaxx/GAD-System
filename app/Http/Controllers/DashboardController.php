<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Models\User;
use App\Models\Slider;
use App\Models\Content;
use App\Models\Activity;
use App\Models\Complaint;
use App\Models\Announcement;
use Illuminate\Http\Request;
use App\Models\NewsAndArticle;
use Illuminate\Support\Facades\DB;
use App\Models\SexDisaggregatedSchoolYear;

class DashboardController extends Controller
{
    public function guestHomepageView()
    {
        $partialNewsArticles = NewsAndArticle::select('na_id', 'title', 'category', 'description', 'cover_image', 'created_at')->latest()->take(6)->get();
        $sliders = Slider::orderBy('order')->get();
        $hero = Content::where('page', 'Home')->where('section', 'Hero')->orderBy('order')->get();
        return view('pages.guest.homepage', compact('partialNewsArticles', 'sliders', 'hero'));
    }

    public function adminDashboardView()
    {
        $totalUsers = User::whereHas('role', function ($q) {
            $q->where('role_name', 'Student');
        })->count();

        $totalComplaints = Complaint::count();

        $data = [
            'totalComplaints' => $totalComplaints,
            'totalActivities' => Activity::count(),
            'totalAnnouncements' => Announcement::count(),
            'totalFiles' => File::count(),
            'totalNewsArticles' => NewsAndArticle::count(),
            'totalUsers' => $totalUsers,
            'complaintsByStatus' => [
                'Pending' => Complaint::where('status', 'Pending')->count(),
                'OnProcess' => Complaint::where('status', 'On-Process')->count(),
                'Resolved' => Complaint::where('status', 'Resolved')->count(),
            ],
            'totalUserCountForChart' => $totalUsers,
            'totalComplaintCountForChart' => $totalComplaints,
        ];

        $schoolYears = SexDisaggregatedSchoolYear::orderBy('name', 'desc')->pluck('name', 'ssy_id');

        return view('pages.admin.dashboard', array_merge($data, [
            'schoolYears' => $schoolYears
        ]));
    }

    public function getChartDataPrimary(Request $request)
    {
        $months = collect(range(1, 12))->map(function ($m) {
            return date('M', mktime(0, 0, 0, $m, 1));
        });

        $complaintData = Complaint::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('status'),
            DB::raw('COUNT(*) as total')
        )->whereYear('created_at', now()->year)
            ->groupBy('month', 'status')->get();

        $statuses = ['Pending', 'On-Process', 'Resolved'];
        $data = [];

        foreach ($statuses as $status) {
            $data[$status] = collect(range(1, 12))->map(function ($month) use ($complaintData, $status) {
                return $complaintData
                    ->where('month', $month)
                    ->where('status', $status)
                    ->first()->total ?? 0;
            });
        }

        return response()->json([
            'months' => $months,
            'series' => [
                ['name' => 'Pending', 'data' => $data['Pending']],
                ['name' => 'On-Process', 'data' => $data['On-Process']],
                ['name' => 'Resolved', 'data' => $data['Resolved']],
            ]
        ]);
    }

    public function getChartDataSecondary()
    {
        $data = Complaint::selectRaw('users.course, COUNT(complaints.c_id) as total')
            ->join('users', 'users.user_id', '=', 'complaints.user_id')
            ->whereNotNull('users.course')
            ->groupBy('users.course')
            ->orderBy('total', 'DESC')
            ->get();

        $labels = $data->pluck('course')->map(function ($course) {
            if (preg_match('/\((.*?)\)/', $course, $matches)) {
                return $matches[1];
            }
            return $course;
        });

        $series = $data->pluck('total');

        return response()->json([
            'labels' => $labels,
            'series' => $series,
        ]);
    }

    public function getChartDataTertiary()
    {
        $users = User::select('course')
            ->whereNotNull('course')
            ->where('course', '!=', '')
            ->selectRaw('count(*) as total')
            ->groupBy('course')
            ->orderBy('total', 'DESC')
            ->get();

        $labels = $users->pluck('course')->map(function ($course) {
            if (preg_match('/\((.*?)\)/', $course, $matches)) {
                return $matches[1];
            }
            return $course;
        });

        $series = $users->pluck('total');

        return response()->json([
            'labels' => $labels,
            'series' => $series,
        ]);
    }
}
