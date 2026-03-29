<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'patient_profile_id',
        'nurse_profile_id',
        'assignment_id',
        'rating',
        'feedback',
    ];

    public function patientProfile()
    {
        return $this->belongsTo(PatientProfile::class);
    }

    public function nurseProfile()
    {
        return $this->belongsTo(NurseProfile::class);
    }

    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }

    protected static function booted()
    {
        static::created(function ($review) {
            $review->nurseProfile->updateAverageRating();
        });

        static::updated(function ($review) {
            $review->nurseProfile->updateAverageRating();
        });

        static::deleted(function ($review) {
            $review->nurseProfile->updateAverageRating();
        });
    }
}
