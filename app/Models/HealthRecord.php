<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthRecord extends Model
{
    protected $fillable = [
        'patient_profile_id',
        'logged_by_user_id',
        'log_timestamp',
        'bp_systolic',
        'bp_diastolic',
        'blood_sugar_value',
        'blood_sugar_type',
        'oxygen_saturation',
        'pulse_rate',
        'body_temperature',
        'weight',
        // Clinical Assessments
        'respiratory_rate',
        'pain_level',
        'pain_location',
        'mobility_status',
        'mobility_distance',
        // Daily Wellness
        'sleep_hours',
        'sleep_quality',
        'nutrition_calories',
        'nutrition_hydration',
        'notes',
    ];

    protected $casts = [
        'log_timestamp' => 'datetime',
        'oxygen_saturation' => 'decimal:2',
        'body_temperature' => 'decimal:1',
        'weight' => 'decimal:2',
        'sleep_hours' => 'decimal:1',
        'nutrition_hydration' => 'decimal:1',
        'pain_level' => 'integer',
        'respiratory_rate' => 'integer',
        'mobility_distance' => 'integer',
        'nutrition_calories' => 'integer',
    ];

    public function patientProfile()
    {
        return $this->belongsTo(PatientProfile::class);
    }

    public function loggedBy()
    {
        return $this->belongsTo(User::class, 'logged_by_user_id');
    }
}
