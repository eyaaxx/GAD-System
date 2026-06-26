<?php

namespace App\Models;

use Spatie\Searchable\Searchable;
use Spatie\Searchable\SearchResult;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SageActivity extends Model implements Searchable
{
    use HasFactory, HasUuids;

    protected $table = 'sage_activities';
    protected $primaryKey = 'sa_id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'title',
        'description',
        'full_content',
        'cover_image'
    ];

    public function getSearchResult(): SearchResult
    {
        $url = route('guest.sage-organization.activity.preview', $this->sa_id);
        return new SearchResult($this, $this->title, $url);
    }

    public function scopeWithoutContent($query)
    {
        return $query->select('sa_id', 'title', 'description', 'cover_image', 'created_at');
    }
}
