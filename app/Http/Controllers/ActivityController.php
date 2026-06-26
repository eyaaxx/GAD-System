<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\QrCode;
use App\Models\Activity;
use App\Helpers\Response;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Helpers\Notifications;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\ActivityResource;
use App\Http\Resources\ActivityDetailsResource;

class ActivityController extends Controller
{
    private function formatActivityDate(Activity $activity)
    {
        $start = Carbon::parse($activity->date_start)->format('M j');
        $end = Carbon::parse($activity->date_end)->format('M j');
        return $start === $end ? $start : "$start to $end";
    }

    public function adminCalendarView()
    {
        return view('pages.admin.activity-calendar');
    }

    public function adminCalendarCreateView()
    {
        return view('pages.admin.activity-calendar-create');
    }

    public function adminCalendarEditView(string $id)
    {
        $activity = Activity::find($id);

        if (!$activity) {
            return redirect()->route('admin.activity-calendar');
        }

        $qrcodes = $activity->qrcodes;

        return view('pages.admin.activity-calendar-update', compact('activity', 'qrcodes'));
    }

    public function getAllActivityByActiveMonthOfYear($year, $month)
    {
        $startOfMonth = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endOfMonth = Carbon::createFromDate($year, $month, 1)->endOfMonth();

        $activities = Activity::where(function ($query) use ($startOfMonth, $endOfMonth) {
            $query->whereBetween('date_start', [$startOfMonth, $endOfMonth])
                ->orWhereBetween('date_end', [$startOfMonth, $endOfMonth])
                ->orWhere(function ($q) use ($startOfMonth, $endOfMonth) {
                    $q->where('date_start', '<', $startOfMonth)
                        ->where('date_end', '>', $endOfMonth);
                });
        })->orderBy('date_start')->get();

        return response()->json(ActivityResource::collection($activities));
    }

    public function store(Request $request)
    {
        $validated = $this->validateAndRespond($request->all(), [
            'date_start' => ['required', 'date', 'after_or_equal:today'],
            'date_end' => ['required', 'date', 'after_or_equal:date_start'],
            'time_start' => ['required', 'date_format:H:i'],
            'time_end' => ['required', 'date_format:H:i'],
            'location' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'full_content' => ['required', 'string'],
            'qr_codes' => ['nullable', 'array'],
            'qr_codes.*' => ['file', 'mimes:png,jpg,jpeg', 'max:2048'],
            'qr_texts' => ['nullable', 'array'],
            'qr_texts.*' => ['nullable', 'string'],
            'qr_labels' => ['nullable', 'array'],
            'qr_labels.*' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validated instanceof JsonResponse) return $validated;

        $activity = Activity::create([
            'activity_id' => Str::uuid(),
            'date_start' => $validated['date_start'],
            'date_end' => $validated['date_end'],
            'time_start' => $validated['time_start'],
            'time_end' => $validated['time_end'],
            'location' => $validated['location'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'full_content' => $validated['full_content'],
        ]);

        $qrIds = [];

        if ($request->hasFile('qr_codes')) {
            foreach ($request->file('qr_codes') as $index => $file) {
                $uuid = Str::uuid();
                $extension = $file->getClientOriginalExtension() ?: 'png';
                $filename = "qr_{$uuid}.{$extension}";

                $path = $file->storeAs('qr_codes', $filename, 'public');

                $qr = QrCode::create([
                    'qr_id' => $uuid,
                    'qr_text' => $request->input("qr_texts.$index", ''),
                    'qr_label' => $request->input("qr_labels.$index", ''),
                    'qr_code_image' => Storage::url($path),
                    'qr_code_full_image' => null,
                    'qr_cover_image' => null,
                    'built_in' => false,
                ]);

                $qrIds[] = $qr->qr_id;
            }
        }

        if (!empty($qrIds)) {
            $activity->update(['qr_code_ids' => $qrIds]);
        }

        Notifications::create([
            'message' => "A new activity has been scheduled on {$this->formatActivityDate($activity)} with title: {$activity->title}.",
            'category' => 'Activity',
            'roles' => ['Student'],
            'sender_id' => auth()->id(),
        ]);

        return Response::make('success', 'Activity created successfully.', 1100, true);
    }

    public function update(Request $request, string $id)
    {
        $activity = Activity::find($id);

        if (!$activity) {
            return Response::make('error', 'Activity not found.');
        }

        $validated = $request->validate([
            'date_start' => ['required', 'date', 'after_or_equal:today'],
            'date_end' => ['required', 'date', 'after_or_equal:date_start'],
            'time_start' => ['required', 'date_format:H:i'],
            'time_end' => ['required', 'date_format:H:i'],
            'location' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'full_content' => ['required', 'string'],
            'qr_codes' => ['nullable', 'array'],
            'qr_codes.*' => ['file', 'mimes:png,jpg,jpeg', 'max:2048'],
            'qr_texts' => ['nullable', 'array'],
            'qr_texts.*' => ['nullable', 'string'],
            'qr_labels' => ['nullable', 'array'],
            'qr_labels.*' => ['nullable', 'string', 'max:255'],
            'qr_ids' => ['nullable', 'array'],
            'qr_ids.*' => ['string'],
        ]);

        $activity->update([
            'date_start' => $validated['date_start'],
            'date_end' => $validated['date_end'],
            'time_start' => $validated['time_start'],
            'time_end' => $validated['time_end'],
            'location' => $validated['location'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'full_content' => $validated['full_content'],
        ]);

        $retainedQrIds = array_filter($validated['qr_ids'] ?? []);

        $existingQrIds = $activity->qr_code_ids ?? [];
        $qrIdsToDelete = array_diff($existingQrIds, $retainedQrIds);

        if (!empty($qrIdsToDelete)) {
            $qrsToDelete = QrCode::whereIn('qr_id', $qrIdsToDelete)->get();

            foreach ($qrsToDelete as $qr) {
                if (!empty($qr->qr_code_image)) {
                    $path = str_replace('/storage/', '', $qr->qr_code_image);
                    if (Storage::disk('public')->exists($path)) {
                        Storage::disk('public')->delete($path);
                    }
                }
                $qr->forceDelete();
            }
        }

        $newQrIds = [];
        if ($request->hasFile('qr_codes')) {
            foreach ($request->file('qr_codes') as $index => $file) {
                $uuid = Str::uuid();
                $extension = $file->getClientOriginalExtension() ?: 'png';
                $filename = "qr_{$uuid}.{$extension}";
                $path = $file->storeAs('qr_codes', $filename, 'public');

                $qr = QrCode::create([
                    'qr_id' => $uuid,
                    'qr_text' => $request->input("qr_texts.$index", ''),
                    'qr_label' => $request->input("qr_labels.$index", ''),
                    'qr_code_image' => Storage::url($path),
                    'qr_code_full_image' => null,
                    'qr_cover_image' => null,
                    'built_in' => false,
                ]);

                $newQrIds[] = $qr->qr_id;
            }
        }

        $activity->update([
            'qr_code_ids' => array_merge($retainedQrIds, $newQrIds),
        ]);

        return Response::make('success', 'Activity updated successfully.', 800, true, route('admin.activity-calendar'));
    }

    public function show($id)
    {
        $activity = Activity::find($id);

        if (!$activity) {
            return Response::make('success', 'Activity not found.');
        }

        return response()->json(ActivityDetailsResource::make($activity));
    }

    public function destroy(string $id)
    {
        $activity = Activity::find($id);

        if (!$activity) {
            return Response::make('error', 'Activity not found.');
        }

        if (!empty($activity->qr_code_ids)) {
            $qrsToDelete = QrCode::whereIn('qr_id', $activity->qr_code_ids)->get();

            foreach ($qrsToDelete as $qr) {
                if (!empty($qr->qr_code_image)) {
                    $path = str_replace('/storage/', '', $qr->qr_code_image);
                    if (Storage::disk('public')->exists($path)) {
                        Storage::disk('public')->delete($path);
                    }
                }
                $qr->forceDelete();
            }
        }

        $activity->forceDelete();

        $today = Carbon::today();
        $activityEnd = Carbon::parse($activity->date_end);
        $action = $activityEnd->gte($today) ? 'cancelled' : 'deleted';

        Notifications::create([
            'message' => "The activity scheduled on {$this->formatActivityDate($activity)} with title: {$activity->title} has been {$action}.",
            'category'  => 'Activity',
            'roles' => ['Student'],
            'sender_id' => auth()->id(),
        ]);

        return Response::make('success', 'Activity deleted successfully.', 1300);
    }
}
