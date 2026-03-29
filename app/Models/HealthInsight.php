<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthInsight extends Model
{
    protected $fillable = [
        'patient_profile_id',
        'message',
        'severity',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function patientProfile()
    {
        return $this->belongsTo(PatientProfile::class);
    }
}
