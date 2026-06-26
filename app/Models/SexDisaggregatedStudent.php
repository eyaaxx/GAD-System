<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\SexDisaggregatedSchoolYear;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SexDisaggregatedStudent extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'sex_disaggregated_students';
    protected $primaryKey = 'sds_id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'ssy_id',
        'semester',
        'program',
        'first_yr_male',
        'first_yr_female',
        'second_yr_male',
        'second_yr_female',
        'third_yr_male',
        'third_yr_female',
        'fourth_yr_male',
        'fourth_yr_female',
        'grand_total_male',
        'grand_total_female',
    ];

    public function schoolYear()
    {
        return $this->belongsTo(SexDisaggregatedSchoolYear::class, 'ssy_id', 'ssy_id');
    }
}
