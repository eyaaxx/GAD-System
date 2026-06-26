<?php

namespace App\Helpers;

use App\Models\Role;
use App\Models\User;
use App\Models\Notification;
use App\Models\NotificationRecipient;


class Notifications
{
      public static function create(array $data): Notification
      {
            $notification = Notification::create([
                  'message' => $data['message'],
                  'category' => $data['category'],
                  'route' => $data['route'] ?? null,
                  'route_id' => $data['route_id'] ?? null,
                  'roles' => $data['roles'] ?? null,
                  'user_ids' => $data['user_ids'] ?? null,
                  'sender_id' => $data['sender_id'] ?? null,
            ]);

            $users = [];

            if (!empty($data['user_ids'])) {
                  $users = $data['user_ids'];
            } elseif (!empty($data['roles'])) {
                  $roleIds = Role::whereIn('role_name', $data['roles'])->pluck('role_id');
                  $users = User::whereIn('role_id', $roleIds)->pluck('user_id')->toArray();
            } elseif (!empty($data['for_all']) && $data['for_all'] === true) {
                  $users = User::pluck('user_id')->toArray();
            }

            foreach ($users as $userId) {
                  NotificationRecipient::create([
                        'n_id' => $notification->n_id,
                        'user_id' => $userId,
                        'read' => false,
                  ]);
            }

            return $notification;
      }
}
