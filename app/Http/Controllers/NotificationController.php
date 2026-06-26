<?php

namespace App\Http\Controllers;

use App\Helpers\Response;
use Illuminate\Http\Request;
use App\Models\NotificationRecipient;
use App\Http\Resources\NotificationResource;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();

        $notifications = NotificationRecipient::with(['notification.sender'])
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        NotificationRecipient::where('user_id', $userId)->where('read', false)->update(['read' => true]);

        return Response::make('success', 'Notification successfully fetched.', 1000, additionalRecords: [
            'notifications' => NotificationResource::collection($notifications),
            'pagination' => [
                'current_page' => $notifications->currentPage(),
                'last_page' => $notifications->lastPage(),
                'per_page' => $notifications->perPage(),
                'total' => $notifications->total(),
            ]
        ]);
    }

    public function unreadCount(Request $request)
    {
        $userId = auth()->id();
        $unreadCount = NotificationRecipient::where('user_id', $userId)->where('read', false)->count();
        return response()->json(['unread' => $unreadCount]);
    }
}
