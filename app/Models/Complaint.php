<?php

namespace App\Models;

use App\Models\User;
use App\Models\ComplaintProof;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Complaint extends Model
{
    use HasFactory, HasUuids;

    protected $primaryKey = 'c_id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'regarding',
        'person_reported',
        'reason',
        'status',
        'remarks',
    ];

    protected $casts = [
        'regarding' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }


    public function proofs()
    {
        return $this->hasMany(ComplaintProof::class, 'c_id', 'c_id');
    }
}
