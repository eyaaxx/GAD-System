<?php

namespace App\Models;

use App\Models\QrCode;
use Spatie\Searchable\Searchable;
use Spatie\Searchable\SearchResult;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Activity extends Model implements Searchable
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $primaryKey = 'activity_id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'date_start',
        'date_end',
        'time_start',
        'time_end',
        'location',
        'title',
        'description',
        'full_content',
        'qr_code_ids',
    ];

    protected $casts = [
        'date_start' => 'date',
        'date_end' => 'date',
        'time_start' => 'datetime:H:i',
        'time_end' => 'datetime:H:i',
        'qr_code_ids' => 'array',
    ];

    public function getSearchResult(): SearchResult
    {
        $url = null;
        return new SearchResult($this, $this->title, $url);
    }

    public function getQrcodesAttribute()
    {
        if (is_array($this->qr_code_ids) && !empty($this->qr_code_ids)) {
            return QrCode::whereIn('qr_id', $this->qr_code_ids)->get();
        }

        return collect();
    }
}
