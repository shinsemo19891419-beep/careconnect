<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareRequest extends Model
{
    protected $fillable = [
        'patient_profile_id',
        'care_type',
        'schedule',
        'location',
        'special_notes',
        'status',
    ];

    protected $casts = [
        'schedule' => 'array',
    ];

    public function patientProfile()
    {
        return $this->belongsTo(PatientProfile::class);
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }
}
