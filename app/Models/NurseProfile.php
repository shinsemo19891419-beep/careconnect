<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NurseProfile extends Model
{
    protected $fillable = [
        'user_id',
        'full_name',
        'phone_number',
        'profile_picture',
        'profile_headline',
        'written_bio',
        'video_introduction_url',
        'education_history',
        'credentials_licenses',
        'work_history',
        'specializations',
        'skills_checklist',
        'languages',
        'availability_start_type',
        'custom_start_date',
        'service_type_preferences',
        'availability_schedule',
        'address_line',
        'city',
        'state',
        'postal_code',
        'max_travel_distance',
        'transportation_details',
        'background_check_status',
        'references_list',
        'base_rate_hourly_min',
        'base_rate_hourly_max',
        'base_rate_daily_min',
        'base_rate_daily_max',
        'base_rate_live_in_min',
        'base_rate_live_in_max',
        'premium_rates',
        'contract_preferences',
        'average_rating',
        'is_verified',
        'is_active',
    ];

    protected $casts = [
        'custom_start_date' => 'date',
        'education_history' => 'array',
        'credentials_licenses' => 'array',
        'work_history' => 'array',
        'specializations' => 'array',
        'skills_checklist' => 'array',
        'languages' => 'array',
        'service_type_preferences' => 'array',
        'availability_schedule' => 'array',
        'transportation_details' => 'array',
        'references_list' => 'array',
        'premium_rates' => 'array',
        'contract_preferences' => 'array',
        'base_rate_hourly_min' => 'decimal:2',
        'base_rate_hourly_max' => 'decimal:2',
        'base_rate_daily_min' => 'decimal:2',
        'base_rate_daily_max' => 'decimal:2',
        'base_rate_live_in_min' => 'decimal:2',
        'base_rate_live_in_max' => 'decimal:2',
        'average_rating' => 'decimal:2',
        'is_verified' => 'boolean',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function wallet()
    {
        return $this->hasOne(NurseWallet::class);
    }

    // Helper methods
    public function updateAverageRating()
    {
        $this->average_rating = $this->reviews()->avg('rating') ?? 0;
        $this->save();
    }

    public function getFullAddressAttribute()
    {
        return "{$this->address_line}, {$this->city}, {$this->state} {$this->postal_code}";
    }

    public function hasSpecialization($specialization)
    {
        return in_array($specialization, $this->specializations ?? []);
    }
}
