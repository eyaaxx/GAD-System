<?php

namespace App\Models;

use App\Models\Complaint;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ComplaintProof extends Model
{
    use HasFactory, HasUuids;

    protected $primaryKey = 'cp_id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'c_id',
        'type',
        'file_path',
        'file_size',
    ];

    public function complaint()
    {
        return $this->belongsTo(Complaint::class, 'c_id', 'c_id');
    }
}
