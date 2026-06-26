<?php

namespace App\Models;

use Spatie\Searchable\Searchable;
use Spatie\Searchable\SearchResult;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class NewsAndArticle extends Model implements Searchable
{
    use HasFactory, HasUuids;

    protected $table = 'news_and_articles';
    protected $primaryKey = 'na_id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'title',
        'category',
        'description',
        'full_content',
        'cover_image'
    ];

    public function getSearchResult(): SearchResult
    {
        $url = route('guest.news-and-articles.show', $this->na_id);
        return new SearchResult($this, $this->title, $url);
    }
}
