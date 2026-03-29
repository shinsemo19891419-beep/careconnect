<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $fillable = [
        'patient_profile_id',
        'nurse_profile_id',
        'care_request_id',
        'start_date',
        'end_date',
        'status',
        'notes',
        'requested_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'agreed_rate_per_day' => 'decimal:2',
    ];

    public function patientProfile()
    {
        return $this->belongsTo(PatientProfile::class);
    }

    public function nurseProfile()
    {
        return $this->belongsTo(NurseProfile::class);
    }

    public function careRequest()
    {
        return $this->belongsTo(CareRequest::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function contract()
    {
        return $this->hasOne(Contract::class);
    }



    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
