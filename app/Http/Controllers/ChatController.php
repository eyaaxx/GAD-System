<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\User;
use App\Helpers\Response;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\ChatResource;

class ChatController extends Controller
{
    public function unreadCount()
    {
        $user = auth()->user();
        $count = Chat::where('receiver_id', $user->user_id)->where('is_read', false)->count();
        return response()->json(['unread_count' => $count]);
    }

    public function inbox()
    {
        $authUser = auth()->user();

        if (!$authUser->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $latestChats = Chat::where(function ($q) use ($authUser) {
            $q->where('sender_id', $authUser->user_id)
                ->orWhere('receiver_id', $authUser->user_id);
        })->with(['sender', 'receiver'])->latest()->get()
            ->groupBy(function ($chat) use ($authUser) {
                return $chat->sender_id === $authUser->user_id ?
                    $chat->receiver_id : $chat->sender_id;
            });

        $students = $latestChats->map(function ($group, $studentId) use ($authUser) {
            $chat = $group->first();
            $student = $chat->sender_id === $authUser->user_id ? $chat->receiver : $chat->sender;

            return [
                'id' => $student->user_id,
                'role' => $student->role?->role_name,
                'fullname' => trim($student->firstname . ' ' . $student->lastname),
                'profile_picture' => asset('storage/' . $student->profile_picture),
                'last_message' => Str::limit($chat->message, 35),
                'last_message_time' => $chat->created_at->timestamp,
                'last_message_human' => $chat->created_at->diffForHumans(),
                'unread_count' => Chat::where('sender_id', $student->user_id)
                    ->where('receiver_id', $authUser->user_id)
                    ->where('is_read', false)->count(),
            ];
        })->sortByDesc(fn($s) => $s['last_message_time'])->values();

        return response()->json(['students' => $students]);
    }

    public function conversation(Request $request, $userId = null)
    {
        $authUser = auth()->user();

        $otherUser = $authUser->isAdmin()
            ? User::findOrFail($userId)
            : User::whereHas('role', fn($q) => $q->where('role_name', 'Admin'))->firstOrFail();

        $query = Chat::where(function ($q) use ($authUser, $otherUser) {
            $q->where('sender_id', $authUser->user_id)
                ->where('receiver_id', $otherUser->user_id);
        })->orWhere(function ($q) use ($authUser, $otherUser) {
            $q->where('sender_id', $otherUser->user_id)
                ->where('receiver_id', $authUser->user_id);
        });

        $messages = $query->orderBy('id', 'desc')->paginate(10);
        $messagesCollection = $messages->getCollection()->sortBy('id')->values();

        Chat::where('receiver_id', $authUser->user_id)
            ->where('sender_id', $otherUser->user_id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'messages' => ChatResource::collection($messagesCollection),
            'pagination' => [
                'current_page' => $messages->currentPage(),
                'last_page' => $messages->lastPage(),
                'per_page' => $messages->perPage(),
                'total' => $messages->total(),
            ]
        ]);
    }

    public function fetchNewMessages(Request $request)
    {
        $authUser = auth()->user();
        $lastMessageId = intval($request->last_message_id);

        if (!$lastMessageId) {
            return response()->json(['messages' => []]);
        }

        $otherUserId = $authUser->isAdmin()
            ? $request->user_id
            : User::whereHas('role', fn($q) => $q->where('role_name', 'Admin'))->firstOrFail()->user_id;

        $query = Chat::where(function ($q) use ($authUser, $otherUserId) {
            $q->where(function ($q2) use ($authUser, $otherUserId) {
                $q2->where('sender_id', $authUser->user_id)
                    ->where('receiver_id', $otherUserId);
            })->orWhere(function ($q2) use ($authUser, $otherUserId) {
                $q2->where('sender_id', $otherUserId)
                    ->where('receiver_id', $authUser->user_id);
            });
        })->where('id', '>', $lastMessageId);

        $messages = $query->orderBy('id', 'asc')->get();

        return response()->json([
            'messages' => ChatResource::collection($messages)
        ]);
    }

    public function sendMessage(Request $request)
    {
        $authUser = auth()->user();

        if ($authUser->isAdmin()) {
            $validated = $this->validateAndRespond($request->all(), [
                'receiver_id' => ['required', 'exists:users,user_id'],
                'message' => ['required', 'string', 'max:1000'],
            ]);

            if ($validated instanceof JsonResponse) return $validated;
            $receiverId = $request->receiver_id;
        } else {
            $admin = User::whereHas('role', fn($q) => $q->where('role_name', 'Admin'))->firstOrFail();
            $receiverId = $admin->user_id;

            $validated = $this->validateAndRespond($request->all(), [
                'message' => ['required', 'string', 'max:1000'],
            ]);

            if ($validated instanceof JsonResponse) return $validated;
        }

        $chat = Chat::create([
            'ch_id' => Str::uuid(),
            'sender_id' => $authUser->user_id,
            'receiver_id' => $receiverId,
            'message' => $validated['message'],
            'is_read' => false,
        ]);

        $chat->load('sender');

        if (!$authUser->isAdmin()) {
            $totalMessages = Chat::where(function ($q) use ($authUser, $receiverId) {
                $q->where('sender_id', $authUser->user_id)
                    ->where('receiver_id', $receiverId);
            })->orWhere(function ($q) use ($authUser, $receiverId) {
                $q->where('sender_id', $receiverId)
                    ->where('receiver_id', $authUser->user_id);
            })->count();

            if ($totalMessages === 1) {
                $this->sendAutomatedWelcomeMessage($authUser);
            }
        }

        return Response::make('success', 'Successfully Sent.', 1100, additionalRecords: [
            'message' => ChatResource::make($chat)
        ], showMessage: false);
    }

    protected function sendAutomatedWelcomeMessage($student)
    {
        $admin = User::whereHas('role', fn($q) => $q->where('role_name', 'Admin'))->first();

        if ($admin) {
            Chat::create([
                'ch_id' => Str::uuid(),
                'sender_id' => $admin->user_id,
                'receiver_id' => $student->user_id,
                'message' => "Hi there! 👋 Welcome to the BU-GAD.\n\nWe’re glad you reached out! You’re in a safe and inclusive space where your voice matters. Feel free to share your questions or concerns — an admin will get back to you shortly to personally help you out.",
                'is_read' => true,
            ]);
        }
    }
}
