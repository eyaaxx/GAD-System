<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Research extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'researches';
    protected $primaryKey = 'r_id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'description',
        'cover_image',
        'layout',
    ];
}
