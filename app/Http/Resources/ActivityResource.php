<?php

namespace App\Http\Resources;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ActivityResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $user = $request->user();

        return [
            'id' => $this->activity_id,
            'title' => $this->title,
            'description' => Str::limit($this->description ?? '', 100, '...'),
            'start_date' => $this->date_start->format('Y-m-d'),
            'end_date' => $this->date_end->format('Y-m-d'),
            'time' => $this->formatTimeRange(),
            'can_edit' => $user?->isAdmin() ?? false,
            'can_delete' => $user?->isAdmin() ?? false,
        ];
    }

    private function formatTimeRange()
    {
        if ($this->time_start && $this->time_end) {
            return $this->time_start->format('g:i A') . ' - ' . $this->time_end->format('g:i A');
        }

        return 'All Day';
    }
}
