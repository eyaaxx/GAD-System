<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Helpers\Response;
use App\Helpers\FileUploader;
use Illuminate\Support\Facades\DB;

class AccountController extends Controller
{
    public function index()
    {
        $students = User::with('role')
            ->whereHas('role', function ($query) {
                $query->where('role_name', 'Student');
            })->latest()->get();

        return view('pages.admin.account', compact('students'));
    }

    public function show(string $id)
    {
        $student = User::find($id);

        if (!$student) {
            return redirect()->route('admin.accounts');
        }

        return view('pages.admin.account-info', compact('student'));
    }

    public function status(string $id)
    {
        $student = User::find($id);

        if (!$student) {
            return Response::make('error', 'Account not found.');
        }

        $student->status = $student->status === 'Active' ? 'Deactivated' : 'Active';
        $student->save();

        if ($student->status === 'Deactivated') {
            DB::table('sessions')->where('user_id', $student->user_id)->delete();
        }

        return Response::make('success', "Student status updated to {$student->status}.", 1000, true);
    }

    public function destroy(string $id)
    {
        $student = User::find($id);

        if (!$student) {
            return Response::make('error', 'Account not found.');
        }

        if ($student->profile_picture && $student->profile_picture !== 'account/default.jpg') {
            FileUploader::deleteFiles([$student->profile_picture]);
        }

        foreach ($student->complaints as $complaint) {
            $proofFiles = $complaint->proofs->pluck('file_path')->toArray();
            if (!empty($proofFiles)) {
                FileUploader::deleteFiles($proofFiles);
            }

            $complaint->delete();
        }

        $student->delete();

        DB::table('sessions')->where('user_id', $student->user_id)->delete();

        return Response::make('success', "Account deleted successsfully.", 1000, true);
    }
}
