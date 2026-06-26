<?php

namespace App\Models;

use App\Models\SexDisaggregatedStudent;
use Illuminate\Database\Eloquent\Model;
use App\Models\SexDisaggregatedPersonnel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SexDisaggregatedSchoolYear extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'sex_disaggregated_school_years';
    protected $primaryKey = 'ssy_id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'name',
    ];

    public function personnel()
    {
        return $this->hasMany(SexDisaggregatedPersonnel::class, 'ssy_id', 'ssy_id');
    }

    public function students()
    {
        return $this->hasMany(SexDisaggregatedStudent::class, 'ssy_id', 'ssy_id');
    }
}
