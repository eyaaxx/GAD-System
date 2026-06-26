<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\SexDisaggregatedSchoolYear;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SexDisaggregatedPersonnel extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'sex_disaggregated_personnel';
    protected $primaryKey = 'sdp_id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'ssy_id',
        'semester',
        'type',
        'male_count',
        'female_count',
    ];

    public function schoolYear()
    {
        return $this->belongsTo(SexDisaggregatedSchoolYear::class, 'ssy_id', 'ssy_id');
    }
}
