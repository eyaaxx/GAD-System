<?php

namespace App\Models;

use App\Models\Folder;
use Spatie\Searchable\Searchable;
use Spatie\Searchable\SearchResult;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class File extends Model implements Searchable
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $primaryKey = 'file_id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'file_id',
        'folder_id',
        'filename',
        'file_path',
        'file_type',
        'file_size',
    ];

    public function getSearchResult(): SearchResult
    {
        $url = null;
        return new SearchResult($this, $this->filename, $url);
    }

    public function folder()
    {
        return $this->belongsTo(Folder::class, 'folder_id', 'folder_id');
    }
}
