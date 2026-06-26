<?php

namespace App\Models;

use App\Models\File;
use Spatie\Searchable\Searchable;
use Spatie\Searchable\SearchResult;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Folder extends Model implements Searchable
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $primaryKey = 'folder_id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'folder_id',
        'name',
        'description',
        'category',
    ];

    public function getSearchResult(): SearchResult
    {
        $url = null;
        return new SearchResult($this, $this->name, $url);
    }

    public function files()
    {
        return $this->hasMany(File::class, 'folder_id', 'folder_id');
    }
}
