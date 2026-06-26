<?php

namespace App\Models;

use App\Models\Content;
use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContentAttachment extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'contents_attachments';
    protected $primaryKey = 'ca_id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['c_id', 'attachment'];

    protected static function booted(): void
    {
        static::saved(function ($attachment) {
            if ($attachment->content) {
                Cache::forget("content_{$attachment->content->page}");
            }
        });

        static::deleted(function ($attachment) {
            if ($attachment->content) {
                Cache::forget("content_{$attachment->content->page}");
            }
        });
    }

    public function content()
    {
        return $this->belongsTo(Content::class, 'c_id', 'c_id');
    }
}
