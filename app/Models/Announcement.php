<?php

namespace App\Models;

use Spatie\Searchable\Searchable;
use Spatie\Searchable\SearchResult;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Announcement extends Model implements Searchable
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $primaryKey = 'a_id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'title',
        'description',
        'full_content',
        'attachments',
        'cover_image',
    ];

    protected $casts = [
        'attachments' => 'array',
    ];

    public function getSearchResult(): SearchResult
    {
        $url = route('guest.announcement.preview', $this->a_id);
        return new SearchResult($this, $this->title, $url);
    }
}
