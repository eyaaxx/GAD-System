<?php

namespace App\Http\Resources;

use App\Models\QrCode;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ActivityDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $qrCodes = collect();
        if (is_array($this->qr_code_ids) && !empty($this->qr_code_ids)) {
            $qrCodes = QrCode::whereIn('qr_id', $this->qr_code_ids)->get();
        }

        return [
            'id' => $this->activity_id,
            'title' => $this->title,
            'description' => $this->description,
            'full_content' => $this->full_content,
            'date' => $this->formatDateRange(),
            'time' => $this->formatTimeRange(),
            'location' => $this->location ?? 'N/A',
            'qrcodes' => $qrCodes->map(function ($qr) {
                return [
                    'id' => $qr->qr_id,
                    'text' => $qr->qr_text,
                    'label' => $qr->qr_label,
                    'size' => $qr->qr_size,
                    'image' => $qr->qr_code_image,
                    'full_image' => $qr->qr_code_full_image,
                    'cover_image' => $qr->qr_cover_image,
                ];
            }),
        ];
    }

    private function formatDateRange(): string
    {
        $start = $this->date_start;
        $end = $this->date_end;

        if ($start->isSameDay($end)) {
            return $start->format('M j, Y');
        }

        return $start->format('M j, Y') . ' - ' . $end->format('M j, Y');
    }

    private function formatTimeRange()
    {
        if ($this->time_start && $this->time_end) {
            return $this->time_start->format('g:i A') . ' - ' . $this->time_end->format('g:i A');
        }

        return 'All Day';
    }
}
