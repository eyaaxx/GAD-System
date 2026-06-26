<?php

namespace App\Http\Controllers;

use App\Helpers\Response;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Models\SexDisaggregatedStudent;
use App\Models\SexDisaggregatedPersonnel;
use App\Models\SexDisaggregatedSchoolYear;

class SexDisaggregatedController extends Controller
{
    public function adminResourcesAndDataView()
    {
        $schoolYears = SexDisaggregatedSchoolYear::withCount(['personnel', 'students'])->orderBy('name', 'desc')->paginate(15);
        return view('pages.admin.resources-and-data-school-year', compact('schoolYears'));
    }

    public function adminSexDisaggregatedSchoolYearCreate(Request $request)
    {
        $validated = $this->validateAndRespond($request->all(), [
            'name' => ['required', 'string', 'unique:sex_disaggregated_school_years,name'],
        ]);

        if ($validated instanceof JsonResponse) return $validated;

        SexDisaggregatedSchoolYear::create($validated);

        return Response::make('success', 'School Year created successfully.', 1000, true);
    }

    public function adminSexDisaggregatedSchoolYearUpdate(Request $request, string $id)
    {
        $schoolYear = SexDisaggregatedSchoolYear::find($id);

        if (!$schoolYear) {
            return redirect()->route('admin.resources-and-data');
        }

        $validated = $this->validateAndRespond($request->all(), [
            'name' => [
                'required',
                'string',
                Rule::unique('sex_disaggregated_school_years', 'name')->ignore($schoolYear->ssy_id, 'ssy_id')
            ],
        ]);

        if ($validated instanceof JsonResponse) return $validated;

        $schoolYear->update($validated);

        return Response::make('success', 'School Year updated successfully.', 1000, true);
    }

    public function adminSexDisaggregatedSchoolYearDestroy(string $id)
    {
        $schoolYear = SexDisaggregatedSchoolYear::find($id);

        if (!$schoolYear) {
            return redirect()->route('admin.resources-and-data');
        }

        $schoolYear->delete();

        return Response::make('success', 'School Year and all related records deleted successfully.', 1000, true);
    }

    public function adminResourcesAndDataSchoolYearView(string $schoolYear)
    {
        $schoolYear = SexDisaggregatedSchoolYear::with(['students', 'personnel'])->find($schoolYear);

        if (!$schoolYear) {
            return redirect()->route('admin.resources-and-data');
        }

        $firstSemesterStudents = $schoolYear->students()->where('semester', '1st Semester')->count();
        $secondSemesterStudents = $schoolYear->students()->where('semester', '2nd Semester')->count();
        $firstSemesterPersonnel = $schoolYear->personnel()->where('semester', '1st Semester')->count();
        $secondSemesterPersonnel = $schoolYear->personnel()->where('semester', '2nd Semester')->count();
        $firstSemesterCount = $firstSemesterStudents + $firstSemesterPersonnel;
        $secondSemesterCount = $secondSemesterStudents + $secondSemesterPersonnel;
        $totalRecords = $firstSemesterCount + $secondSemesterCount;

        $firstSemesterPercent = $totalRecords > 0 ? round(($firstSemesterCount / $totalRecords) * 100) : 0;
        $secondSemesterPercent = $totalRecords > 0 ? round(($secondSemesterCount / $totalRecords) * 100) : 0;

        return view('pages.admin.resources-and-data-semester', compact('schoolYear', 'firstSemesterCount', 'secondSemesterCount', 'firstSemesterPercent', 'secondSemesterPercent', 'totalRecords'));
    }

    public function adminResourcesAndDataSchoolYearSemesterView(string $schoolYear, string $semester, Request $request)
    {
        $category = $request->category ?? 'personnel';
        $sy = SexDisaggregatedSchoolYear::find($schoolYear);

        if (!$sy || !in_array($category, ['student', 'personnel'])) {
            return redirect()->route('admin.resources-and-data');
        }

        if ($category === 'personnel') {
            $records = SexDisaggregatedPersonnel::where([
                'ssy_id' => $schoolYear,
                'semester' => $semester
            ])->orderBy('type', 'asc')->paginate(10);
        }

        if ($category === 'student') {
            $records = SexDisaggregatedStudent::where([
                'ssy_id' => $schoolYear,
                'semester' => $semester
            ])->orderBy('program', 'asc')->paginate(10);
        }

        $studentTotals = SexDisaggregatedStudent::where(['ssy_id' => $schoolYear, 'semester' => $semester])->select([
            DB::raw('SUM(grand_total_male) as total_male'),
            DB::raw('SUM(grand_total_female) as total_female'),
            DB::raw('SUM(grand_total_male + grand_total_female) as total_students')
        ])->first();

        $personnelTotals = SexDisaggregatedPersonnel::where(['ssy_id' => $schoolYear,   'semester' => $semester])->select([
            DB::raw('SUM(male_count) as total_male'),
            DB::raw('SUM(female_count) as total_female'),
            DB::raw('SUM(male_count + female_count) as total_personnel')
        ])->first();

        $totalStudents = $studentTotals->total_students ?? 0;
        $totalMale = ($studentTotals->total_male ?? 0) + ($personnelTotals->total_male ?? 0);
        $totalFemale = ($studentTotals->total_female ?? 0) + ($personnelTotals->total_female ?? 0);
        $totalPersonnel = $personnelTotals->total_personnel ?? 0;

        return view('pages.admin.resources-and-data-semester-preview', [
            'schoolYear' => $sy,
            'semester' => $semester,
            'category' => $category,
            'records' => $records,
            'totalStudents' => $totalStudents,
            'totalMale' => $totalMale,
            'totalFemale' => $totalFemale,
            'totalPersonnel' => $totalPersonnel,
        ]);
    }

    public function adminSexDisaggregatedPersonnelCreate(Request $request)
    {
        $validated = $this->validateAndRespond($request->all(), [
            'ssy_id' => ['required', 'string', 'exists:sex_disaggregated_school_years,ssy_id'],
            'semester' => ['required', 'string', 'in:1st Semester,2nd Semester'],
            'type' => ['required', 'string', 'in:Teaching,Non-Teaching', Rule::unique('sex_disaggregated_personnel', 'type')->where('ssy_id', $request->ssy_id)->where('semester', $request->semester),],
            'male_count' => ['required', 'integer', 'min:0'],
            'female_count' => ['required', 'integer', 'min:0'],
        ]);

        if ($validated instanceof JsonResponse) return $validated;

        SexDisaggregatedPersonnel::create($validated);

        return Response::make('success', 'Personnel record created successfully.', 1000, true);
    }

    public function adminSexDisaggregatedStudentCreate(Request $request)
    {
        $validated = $this->validateAndRespond($request->all(), [
            'ssy_id' => ['required', 'string', 'exists:sex_disaggregated_school_years,ssy_id'],
            'semester' => ['required', 'string', 'in:1st Semester,2nd Semester'],
            'program' => ['required', 'string', Rule::unique('sex_disaggregated_students', 'program')->where('ssy_id', $request->ssy_id)->where('semester', $request->semester)],
            'first_yr_male' => ['required', 'integer', 'min:0'],
            'first_yr_female' => ['required', 'integer', 'min:0'],
            'second_yr_male' => ['required', 'integer', 'min:0'],
            'second_yr_female' => ['required', 'integer', 'min:0'],
            'third_yr_male' => ['required', 'integer', 'min:0'],
            'third_yr_female' => ['required', 'integer', 'min:0'],
            'fourth_yr_male' => ['required', 'integer', 'min:0'],
            'fourth_yr_female' => ['required', 'integer', 'min:0'],
        ]);

        if ($validated instanceof JsonResponse) return $validated;

        $validated['grand_total_male'] =
            $validated['first_yr_male'] + $validated['second_yr_male'] +
            $validated['third_yr_male'] + $validated['fourth_yr_male'];

        $validated['grand_total_female'] =
            $validated['first_yr_female'] + $validated['second_yr_female'] +
            $validated['third_yr_female'] + $validated['fourth_yr_female'];

        SexDisaggregatedStudent::create($validated);

        return Response::make('success', 'Student record created successfully.', 1000, true);
    }

    public function adminSexDisaggregatedPersonnelUpdate(Request $request, string $id)
    {
        $personnel = SexDisaggregatedPersonnel::find($id);

        if (!$personnel) {
            return redirect()->route('admin.resources-and-data');
        }

        $validated = $this->validateAndRespond($request->all(), [
            'type' => ['required', 'string', 'in:Teaching,Non-Teaching', Rule::unique('sex_disaggregated_personnel', 'type')->where('ssy_id', $request->ssy_id)->where('semester', $request->semester)->ignore($personnel->sdp_id, 'sdp_id')],
            'male_count' => ['required', 'integer', 'min:0'],
            'female_count' => ['required', 'integer', 'min:0'],
        ]);

        if ($validated instanceof JsonResponse) return $validated;

        $personnel->update($validated);

        return Response::make('success', 'Personnel record updated successfully.', 1000, true);
    }

    public function adminSexDisaggregatedStudentUpdate(Request $request, string $id)
    {
        $student = SexDisaggregatedStudent::find($id);

        if (!$student) {
            return redirect()->route('admin.resources-and-data');
        }

        $validated = $this->validateAndRespond($request->all(), [
            'program' => ['required', 'string', Rule::unique('sex_disaggregated_students', 'program')->where('ssy_id', $request->ssy_id)->where('semester', $request->semester)->ignore($student->sds_id, 'sds_id')],
            'first_yr_male' => ['required', 'integer', 'min:0'],
            'first_yr_female' => ['required', 'integer', 'min:0'],
            'second_yr_male' => ['required', 'integer', 'min:0'],
            'second_yr_female' => ['required', 'integer', 'min:0'],
            'third_yr_male' => ['required', 'integer', 'min:0'],
            'third_yr_female' => ['required', 'integer', 'min:0'],
            'fourth_yr_male' => ['required', 'integer', 'min:0'],
            'fourth_yr_female' => ['required', 'integer', 'min:0'],
        ]);

        if ($validated instanceof JsonResponse) return $validated;

        $validated['grand_total_male'] =
            $validated['first_yr_male'] + $validated['second_yr_male'] +
            $validated['third_yr_male'] + $validated['fourth_yr_male'];

        $validated['grand_total_female'] =
            $validated['first_yr_female'] + $validated['second_yr_female'] +
            $validated['third_yr_female'] + $validated['fourth_yr_female'];

        $student->update($validated);

        return Response::make('success', 'Student record updated successfully.', 1000, true);
    }

    public function adminSexDisaggregatedPersonnelDestroy(string $id)
    {
        $personnel = SexDisaggregatedPersonnel::find($id);

        if (!$personnel) {
            return redirect()->route('admin.resources-and-data');
        }

        $personnel->delete();

        return Response::make('success', 'Personnel record deleted successfully.', 800, true);
    }

    public function adminSexDisaggregatedStudentDestroy(string $id)
    {
        $student = SexDisaggregatedStudent::find($id);

        if (!$student) {
            return redirect()->route('admin.resources-and-data');
        }

        $student->delete();

        return Response::make('success', 'Student record deleted successfully.', 800, true);
    }

    private function resolveDefaultSchoolYearAndSemester($schoolYearId, $semester)
    {
        if (!$schoolYearId || $schoolYearId === 'null') {
            $latestSY = SexDisaggregatedSchoolYear::orderBy('name', 'desc')->first();
            $schoolYearId = $latestSY?->ssy_id;
            $semester = '1st Semester';
        }

        if (!$schoolYearId) {
            abort(404, 'No school year found.');
        }

        return [$schoolYearId, $semester];
    }

    public function getSexDisagregatedChartData($schoolYearId = null, $semester = null)
    {
        [$schoolYearId, $semester] = $this->resolveDefaultSchoolYearAndSemester($schoolYearId, $semester);

        $personnel = SexDisaggregatedPersonnel::where('ssy_id', $schoolYearId)
            ->where('semester', $semester)
            ->selectRaw('SUM(male_count) as males, SUM(female_count) as females')
            ->first();

        $students = SexDisaggregatedStudent::where('ssy_id', $schoolYearId)
            ->where('semester', $semester)
            ->selectRaw('SUM(grand_total_male) as males, SUM(grand_total_female) as females')
            ->first();

        $pMale = $personnel->males ?? 0;
        $pFemale = $personnel->females ?? 0;

        $sMale = $students->males ?? 0;
        $sFemale = $students->females ?? 0;

        $total = $pMale + $pFemale + $sMale + $sFemale;

        $pct = function ($value) use ($total) {
            return $total > 0 ? round(($value / $total) * 100, 2) : 0;
        };

        $series = [
            [
                'name' => 'Male',
                'data' => [
                    $pct($pMale),
                    $pct($sMale),
                ],
            ],
            [
                'name' => 'Female',
                'data' => [
                    $pct($pFemale),
                    $pct($sFemale),
                ],
            ],
        ];

        return response()->json([
            'series' => $series,
            'categories' => ['Personnel', 'Student'],
        ]);
    }

    public function getSexDisaggregatedPersonnelPerTypeChartData($schoolYearId = null, $semester = null)
    {
        [$schoolYearId, $semester] = $this->resolveDefaultSchoolYearAndSemester($schoolYearId, $semester);

        $records = SexDisaggregatedPersonnel::where('ssy_id', $schoolYearId)
            ->where('semester', $semester)
            ->select('type', 'male_count', 'female_count')
            ->get();

        if ($records->isEmpty()) {
            return response()->json([
                'series' => [],
                'categories' => [],
            ]);
        }

        $grouped = $records->groupBy('type')->map(function ($items) {
            return [
                'male' => $items->sum('male_count'),
                'female' => $items->sum('female_count'),
            ];
        });

        $totalOverall = $grouped->sum(fn($p) => $p['male'] + $p['female']);

        $percent = function ($value) use ($totalOverall) {
            return $totalOverall > 0 ? round(($value / $totalOverall) * 100, 2) : 0;
        };

        $maleSeries = [];
        $femaleSeries = [];
        $categories  = [];

        foreach ($grouped as $type => $counts) {
            $categories[] = $type;
            $maleSeries[] = $percent($counts['male']);
            $femaleSeries[] = $percent($counts['female']);
        }

        return response()->json([
            'series' => [
                ['name' => 'Male',   'data' => $maleSeries],
                ['name' => 'Female', 'data' => $femaleSeries],
            ],
            'categories' => $categories,
        ]);
    }

    public function getSexDisaggregatedPerProgramChartData($schoolYearId = null, $semester = null)
    {
        [$schoolYearId, $semester] = $this->resolveDefaultSchoolYearAndSemester($schoolYearId, $semester);

        $records = SexDisaggregatedStudent::where('ssy_id', $schoolYearId)
            ->where('semester', $semester)
            ->select('program', 'grand_total_male', 'grand_total_female')
            ->get();

        if ($records->isEmpty()) {
            return response()->json([
                'series' => [],
                'categories' => [],
            ]);
        }

        $grouped = $records->groupBy('program')->map(function ($items) {
            return [
                'male'   => $items->sum('grand_total_male'),
                'female' => $items->sum('grand_total_female'),
            ];
        });

        $totalOverall = $grouped->sum(fn($p) => $p['male'] + $p['female']);

        $percent = function ($value) use ($totalOverall) {
            return $totalOverall > 0 ? round(($value / $totalOverall) * 100, 2) : 0;
        };

        $maleSeries = [];
        $femaleSeries = [];
        $categories = [];

        foreach ($grouped as $program => $counts) {
            $categories[] = $program;
            $maleSeries[] = $percent($counts['male']);
            $femaleSeries[] = $percent($counts['female']);
        }

        return response()->json([
            'series' => [
                ['name' => 'Male', 'data' => $maleSeries],
                ['name' => 'Female', 'data' => $femaleSeries],
            ],
            'categories' => $categories,
        ]);
    }
}
