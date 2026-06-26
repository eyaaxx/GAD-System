<?php

namespace App\Models;

use App\Models\ContentAttachment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Content extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'contents';
    protected $primaryKey = 'c_id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'page',
        'section',
        'value',
        'order',
    ];

    public function attachments()
    {
        return $this->hasMany(ContentAttachment::class, 'c_id', 'c_id');
    }
}
