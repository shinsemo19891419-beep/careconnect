<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PatientProfile extends Model
{
    protected $fillable = [
        'user_id',
        'patient_full_name',
        'relationship_to_patient',
        'date_of_birth',
        'gender',
        'primary_need_category',
        'current_medications',
        'allergies',
        'primary_physician_name',
        'primary_physician_contact',
        'recent_hospitalizations',
        'urgency_level',
        'planned_start_date',
        'primary_language',
        'needs_translator',
        'needs_sign_language',
        'other_comm_needs',
        'medication_assistance_level',
        'medication_details',
        'mobility_level',
        'mobility_assistance_needs',
        'service_type',
        'part_time_hours_per_day',
        'shift_preferences',
        'address_line',
        'city',
        'state',
        'postal_code',
        'residence_type',
        'parking_available',
        'elevator_access',
        'budget_min_rate',
        'budget_max_rate',
        'budget_rate_period',
        'nurse_gender_preference',
        'nurse_driver_license_pref',
        'qualification_id',
        'is_active',
        'description',
        'emergency_contacts',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'planned_start_date' => 'date',
        'needs_translator' => 'boolean',
        'needs_sign_language' => 'boolean',
        'parking_available' => 'boolean',
        'elevator_access' => 'boolean',
        'is_active' => 'boolean',
        'mobility_assistance_needs' => 'array',
        'shift_preferences' => 'array',
        'emergency_contacts' => 'array',
        'budget_min_rate' => 'decimal:2',
        'budget_max_rate' => 'decimal:2',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function careRequests(): HasMany
    {
        return $this->hasMany(CareRequest::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function healthRecords(): HasMany
    {
        return $this->hasMany(HealthRecord::class);
    }

    public function healthInsights(): HasMany
    {
        return $this->hasMany(HealthInsight::class);
    }


    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // Helper methods
    public function getFullAddressAttribute()
    {
        return "{$this->address_line}, {$this->city}, {$this->state} {$this->postal_code}";
    }

    public function getAgeAttribute()
    {
        return $this->date_of_birth ? \Carbon\Carbon::parse($this->date_of_birth)->age : null;
    }

    // Unique Patient ID (UPID)
    public function getUidAttribute()
    {
        // Format: CC-{Year}-{ID with padding}
        // Example: CC-2026-0042
        return 'CC-' . $this->created_at->format('Y') . '-' . str_pad($this->id, 4, '0', STR_PAD_LEFT);
    }
}
