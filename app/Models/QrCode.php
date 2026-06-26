<?php

namespace App\Models;

use App\Models\Activity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class QrCode extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'qrcodes';
    protected $primaryKey = 'qr_id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'qr_id',
        'qr_text',
        'qr_label',
        'qr_size',
        'qr_code_image',
        'qr_code_full_image',
        'qr_cover_image',
        'pos_x',
        'pos_y',
        'activity_id',
    ];

    protected function casts(): array
    {
        return [
            'built_in' => 'boolean',
        ];
    }

    public function activity()
    {
        return Activity::whereJsonContains('qr_code_ids', $this->qr_id)->first();
    }
}
