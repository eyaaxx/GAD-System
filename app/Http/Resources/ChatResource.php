<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChatResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'ch_id' => $this->ch_id,
            'message' => $this->message,
            'datetime' => $this->created_at->format('M d, h:i A'),
            'is_read' => (bool) $this->is_read,
            'is_owner' => $this->sender_id === auth()->id(),
        ];
    }
}
