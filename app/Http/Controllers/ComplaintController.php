<?php

namespace App\Http\Controllers;

use App\Models\QrCode;
use App\Helpers\Response;
use App\Models\Complaint;
use App\Helpers\FileHelper;
use Illuminate\Http\Request;
use App\Helpers\FileUploader;
use App\Helpers\Notifications;
use App\Models\ComplaintProof;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

class ComplaintController extends Controller
{
    public function guestEngageWithUsView(Request $request)
    {
        if (auth()->check() && auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if (auth()->check()) {
            $userId = auth()->id();
            $complaints = Complaint::where('user_id', $userId)->latest()->paginate(10);
        } else {
            $complaints = new LengthAwarePaginator([], 0, 10);
        }

        $qr = QrCode::where('qr_id', '7198c7e7-23d9-40a5-84bc-7af8df3c9aa4')->first();

        return view('pages.guest.engage-with-us', compact('complaints', 'qr'));
    }

    public function guestEngageWithUsCreateView()
    {
        return view('pages.guest.engage-with-us-create');
    }

    public function guestEngageWithUsShowView($id)
    {
        if (auth()->check() && auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if (!auth()->check()) {
            return redirect()->route('guest.engage-with-us');
        }

        $complaint = Complaint::with(['user', 'proofs'])->where('user_id', auth()->id())->find($id);

        if (!$complaint) {
            return redirect()->route('guest.engage-with-us');
        }

        return view('pages.guest.engage-with-us-preview', compact('complaint'));
    }

    public function guestStore(Request $request)
    {
        if (!auth()->check()) {
            return Response::make('error', 'Please logged in first in order to submit a complaint.', 3500);
        }

        $validated = $this->validateAndRespond($request->all(), [
            'regarding' => ['required', 'array'],
            'regarding.*' => ['string', 'max:255'],
            'person_reported' => ['required', 'string', 'max:255'],
            'reason' => ['required', 'string'],
            'proof.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,mp3,mp4,mkv,avi',  'max:15240'],
        ]);

        if ($validated instanceof JsonResponse) return $validated;

        if (!$request->has('terms') || $request->input('terms') !== 'accepted') {
            return Response::make('error', 'You must accept the Terms and Conditions in order to submit the complaint.', 4000);
        }

        $complaint = Complaint::create([
            'user_id' => auth()->id(),
            'regarding' => $validated['regarding'],
            'person_reported' => $validated['person_reported'],
            'reason' => $validated['reason'],
            'status' => 'Pending',
        ]);

        if ($request->hasFile('proof')) {
            $uploads = FileUploader::handle($request, [
                'proof' => [
                    'directory' => 'complaints',
                    'resize' => ['width' => 1000],
                    'multiple' => true,
                ],
            ]);

            foreach ($uploads['proof'] ?? [] as $file) {
                ComplaintProof::create([
                    'c_id' => $complaint->c_id,
                    'type' => $file['type'],
                    'file_path' => $file['filepath'],
                    'file_size' => $file['filesize'],
                ]);
            }
        }

        Notifications::create([
            'message' => auth()->user()->firstname . ' ' . auth()->user()->lastname . " submitted a new complaint.",
            'category' => 'Complaint',
            'roles' => ['Admin'],
            'sender_id' => auth()->id(),
            'route' => 'admin.engage-with-us.preview',
            'route_id' => $complaint->c_id,
        ]);

        return Response::make('success', 'Complaint submitted successfully.', 1100, true, route('guest.engage-with-us'));
    }

    public function guestUpdate(Request $request, $id)
    {
        $complaint = Complaint::with('proofs')->find($id);

        if (!$complaint) {
            return redirect()->route('guest.engage-with-us');
        }

        $validated = $this->validateAndRespond($request->all(), [
            'regarding' => ['sometimes', 'array'],
            'regarding.*' => ['string', 'max:255'],
            'person_reported' => ['sometimes', 'string', 'max:255'],
            'reason' => ['sometimes', 'string'],
            'proof.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,mp3,mp4,mkv,avi', 'max:15240'],
            'proof.deleted_file' => ['nullable', 'string'],
        ]);

        if ($validated instanceof JsonResponse) return $validated;

        $complaint->update($validated);

        if ($request->has('proof.deleted_file')) {
            $deletedFiles = json_decode($request->input('proof.deleted_file'), true) ?? [];

            foreach ($deletedFiles as $filename) {
                $proof = $complaint->proofs()->where('file_path', $filename)->first();
                if ($proof) {
                    FileUploader::deleteFiles([$proof->file_path]);
                    $proof->delete();
                }
            }
        }

        if ($request->hasFile('proof')) {
            $uploads = FileUploader::handle($request, [
                'proof' => [
                    'directory' => 'complaints',
                    'resize' => ['width' => 1000],
                    'multiple' => true,
                ],
            ]);

            foreach ($uploads['proof'] ?? [] as $file) {
                ComplaintProof::create([
                    'c_id' => $complaint->c_id,
                    'type' => $file['type'],
                    'file_path' => $file['filepath'],
                    'file_size' => $file['filesize'],
                ]);
            }
        }

        $studentName = auth()->user()->firstname . ' ' . auth()->user()->lastname;
        $complaintDate = $complaint->created_at->format('M j, Y');

        Notifications::create([
            'message' => "{$studentName} updated the details of their reported complaint on {$complaintDate}.",
            'category' => 'Complaint',
            'roles' => ['Admin'],
            'sender_id' => auth()->id(),
            'route' => 'admin.engage-with-us.preview',
            'route_id' => $complaint->c_id,
        ]);

        return Response::make('success', 'Complaint updated successfully.', 1100, true);
    }

    public function adminEngageWithUsView()
    {
        $complaints = Complaint::with('user')->latest()->paginate(10);
        $qr = QrCode::where('qr_id', '7198c7e7-23d9-40a5-84bc-7af8df3c9aa4')->first();
        return view('pages.admin.engage-with-us', compact('complaints', 'qr'));
    }

    public function adminEngageWithUsShowView($id)
    {
        $complaint = Complaint::with('user')->find($id);

        if (!$complaint) {
            return redirect()->route('admin.engage-with-us');
        }

        return view('pages.admin.engage-with-us-preview', compact('complaint'));
    }

    public function adminEngageWithUsChangeStatus(Request $request)
    {
        $validated = $this->validateAndRespond($request->all(), [
            'c_id' => ['required', 'string'],
            'status' => ['required', 'in:Pending,Resolved,On-Process'],
            'remarks' => ['nullable', 'string'],
        ]);

        if ($validated instanceof JsonResponse) return $validated;

        $complaint = Complaint::findOrFail($validated['c_id']);
        $complaint->update($validated);

        $complaintDate = $complaint->created_at->format('M j, Y');
        $remarksText = $validated['remarks'] ?? 'No remarks';
        $message = "Your reported complaint on {$complaintDate} has been updated to '{$validated['status']}' with remarks: {$remarksText}.";

        Notifications::create([
            'message' => $message,
            'category' => 'Complaint',
            'user_ids' => [$complaint->user_id],
            'sender_id' => auth()->id(),
            'route' => 'guest.engage-with-us.preview',
            'route_id' => $complaint->c_id,
        ]);

        return Response::make('success', 'Status change successfully.', 1100, true);
    }

    public function adminEngageWithUsQRCodeView(Request $request)
    {
        $qr = QrCode::where('qr_id', '7198c7e7-23d9-40a5-84bc-7af8df3c9aa4')->first();

        if ($qr) {
            $qr->cover_base64 = $qr->cover_image ? FileHelper::imageToBase64($qr->cover_image) : null;
        }

        return view('pages.admin.engage-with-us-qr-code', compact('qr'));
    }

    public function storeQrCode(Request $request)
    {
        $validated = $this->validateAndRespond($request->all(), [
            'qr_text' => ['required', 'string'],
            'qr_size' => ['required', 'integer', 'min:100'],
            'qr_code_base_64' => ['required', 'string'],
            'qr_full_base_64' => ['required', 'string'],
            'qr_orig_cover_image_base_64' => ['nullable', 'string'],
            'qr_pos_x' => ['nullable', 'integer'],
            'qr_pos_y' => ['nullable', 'integer'],
        ]);

        if ($validated instanceof JsonResponse) return $validated;

        $qr = QrCode::where('qr_id', '7198c7e7-23d9-40a5-84bc-7af8df3c9aa4')->first();

        $filename = uniqid('qr_');

        $qrCodePath = FileHelper::saveBase64Image($request->qr_code_base_64, $filename . '_code');
        $qrFullImagePath = FileHelper::saveBase64Image($request->qr_full_base_64, $filename . '_full');
        $qrCoverPath = $request->qr_orig_cover_image_base_64
            ? FileHelper::saveBase64Image($request->qr_orig_cover_image_base_64, $filename . '_cover')
            : ($qr->qr_cover_image ?? null);

        if ($qr) {
            FileUploader::deleteFiles([$qr->qr_code_image,  $qr->qr_code_full_image]);

            if ($request->qr_orig_cover_image_base_64 && $qr->qr_cover_image) {
                FileUploader::deleteFiles([$qr->qr_cover_image]);
            }

            $qr->update([
                'qr_text' => $request->qr_text,
                'qr_size' => $request->qr_size,
                'qr_code_image' => $qrCodePath,
                'qr_code_full_image' => $qrFullImagePath,
                'qr_cover_image' => $qrCoverPath,
                'pos_x' => $request->qr_pos_x ?? 0,
                'pos_y' => $request->qr_pos_y ?? 0,
            ]);
        } else {
            QrCode::create([
                'qr_id' => '7198c7e7-23d9-40a5-84bc-7af8df3c9aa4',
                'qr_text' => $request->qr_text,
                'qr_size' => $request->qr_size,
                'qr_code_image' => $qrCodePath,
                'qr_code_full_image' => $qrFullImagePath,
                'qr_cover_image' => $qrCoverPath,
                'pos_x' => $request->qr_pos_x ?? 0,
                'pos_y' => $request->qr_pos_y ?? 0,
            ]);
        }

        return Response::make('success', 'QR Code save successfully.', 1100, true, route('admin.engage-with-us'));
    }

    public function destroy($id)
    {
        $complaint = Complaint::with('proofs', 'user')->find($id);

        if (!$complaint) {
            return Response::make('error', 'Complaint not found!');
        }

        $currentUser = auth()->user();

        if (!$currentUser->canManage($complaint)) {
            return Response::make('error', 'You do not have permission to delete this complaint.', 2000);
        }

        $complaintDate = $complaint->created_at->format('M j, Y');

        if ($currentUser->isAdmin()) {
            $message = "Your reported complaint on {$complaintDate} has been removed by the admin.";
            Notifications::create([
                'message' => $message,
                'category' => 'Complaint',
                'user_ids' => [$complaint->user_id],
                'sender_id' => $currentUser->user_id,
                'route' => 'guest.engage-with-us',
                'route_id' => $complaint->c_id,
            ]);
        } else {
            $studentName = $currentUser->firstname . ' ' . $currentUser->lastname;
            $message = "{$studentName} removed their reported complaint on {$complaintDate}.";
            Notifications::create([
                'message' => $message,
                'category' => 'Complaint',
                'roles' => ['Admin'],
                'sender_id' => $currentUser->user_id,
                'route' => 'admin.engage-with-us',
                'route_id' => $complaint->c_id,
            ]);
        }

        $filesToDelete = [
            $complaint->proofs->map(function ($proof) {
                return ['filepath' => $proof->file_path];
            })->toArray()
        ];

        FileUploader::deleteFiles($filesToDelete);

        $complaint->proofs()->delete();
        $complaint->delete();

        return Response::make('success', 'Complaint deleted successfully.', 1100, true);
    }
}
