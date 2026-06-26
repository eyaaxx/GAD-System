<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Helpers\Response;
use Illuminate\Http\Request;
use App\Helpers\FileUploader;
use App\Helpers\Notifications;
use Illuminate\Validation\Rule;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function signIn(Request $request)
    {
        $validated = $this->validateAndRespond($request->all(), [
            'email' => ['required', 'string', 'email'],
            'password' => ['required'],
        ]);

        if ($validated instanceof JsonResponse) return $validated;

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return Response::make('error', 'Your email or password is incorrect.', 2000);
        }

        if ($user->status === 'Deactivated') {
            return Response::make('error', 'Your account has been deactivated.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        $redirectUrl = null;

        if ($user->role->role_name === 'Admin') {
            $redirectUrl = url('/admin/dashboard');
        }

        return Response::make('success', 'Successfully Logged In.', 1200, true,  $redirectUrl);
    }

    public function signUp(Request $request)
    {
        $validated = $this->validateAndRespond($request->all(), [
            'firstname' => ['required', 'string', 'max:255'],
            'middlename' => ['nullable', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'contact' => ['required', 'digits:11', 'unique:users,contact'],
            'email' => ['required', 'email', 'unique:users,email', 'max:200'],
            'gender' => ['required', 'in:Male,Female'],
            'course' => ['required', 'string', 'max:255'],
            'password' => ['required', 'confirmed', 'min:7'],
        ]);

        if ($validated instanceof JsonResponse) return $validated;

        if (!$request->has('terms') || $request->input('terms') !== 'accepted') {
            return Response::make('error', 'You must accept the Terms and Conditions to proceed.', 2500);
        }

        if (!str_ends_with($validated['email'], '@bicol-u.edu.ph')) {
            return Response::make('error', 'Only @bicol-u.edu.ph emails are allowed.', 3000);
        }

        $user = User::create($validated)->refresh();

        Notifications::create([
            'message' => "{$user->firstname} {$user->lastname} created an account.",
            'category' => 'Account',
            'roles' => ['Admin'],
            'sender_id' => $user->user_id,
            'route' => 'admin.accounts',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return Response::make('success', 'Account created successfully.', 1100, true);
    }

    public function changePassword(Request $request)
    {
        $validated = $this->validateAndRespond($request->all(), [
            'current_password' => ['required', 'min:7'],
            'new_password' => ['required', 'min:7', 'confirmed', 'different:current_password'],
        ]);

        if ($validated instanceof JsonResponse) return $validated;

        $user = Auth::user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return Response::make('error', 'Current Password is wrong.');
        }

        $user->password = Hash::make($validated['new_password']);
        $user->save();

        Auth::logoutOtherDevices($validated['new_password']);

        return Response::make('success', 'Password successfully changed. Other device have been logged out.', 2500, true);
    }

    public function updateProfileInfo(Request $request)
    {
        $user = $request->user();

        $validated = $this->validateAndRespond($request->all(), [
            'profile_picture' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:8024'],
            'firstname' => ['required', 'string', 'max:255'],
            'middlename' => ['nullable', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'contact' => ['required', 'digits:11'],
            'email' => ['required', 'string', 'email', Rule::unique('users', 'email')->ignore($user->user_id, 'user_id')],
            'gender' => ['required', 'in:Male,Female'],
            'course' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validated instanceof JsonResponse) return $validated;

        $fileUploadResult = FileUploader::handle($request, [
            'profile_picture' => [
                'replaceOldFile' => true,
                'directory' => 'account',
                'default' => 'default.jpg',
                'oldFilename' => $user->profile_picture,
                'resize' => ['width' => 500],
            ]
        ]);

        if (!empty($fileUploadResult['profile_picture'])) {
            $validated['profile_picture'] = $fileUploadResult['profile_picture']['filepath'];
        }

        if (!$user->isAdmin() && !str_ends_with($validated['email'], '@bicol-u.edu.ph')) {
            return Response::make('error', 'Only @bicol-u.edu.ph emails are allowed.', 3000);
        }

        $user->update($validated);

        return Response::make('success', 'Profile successfully updated.', 1100, true);
    }

    public function signOut(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return Response::make('success', 'Successfully Logged Out.', 1100, true, route('guest.homepage'));
    }
}
