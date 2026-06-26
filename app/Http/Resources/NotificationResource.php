<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'message' => $this->notification->message,
            'category' => $this->notification->category,
            'timeAgo' => $this->notification->created_at->diffForHumans(),
            'url' => $this->getNotificationUrl(),
            'unread' => !$this->read,
        ];
    }

    private function getNotificationUrl(): string
    {
        try {
            if ($this->notification->route_id) {
                return route($this->notification->route, $this->notification->route_id);
            }
            return route($this->notification->route);
        } catch (\Exception $e) {
            return '#';
        }
    }
}
