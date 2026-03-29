<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== COMPREHENSIVE PROFILE FIX ===\n\n";

// Get all nurse users
$nurseUsers = \App\Models\User::where('role', 'nurse')->get();

echo "Found {$nurseUsers->count()} nurse users\n\n";

foreach ($nurseUsers as $user) {
    echo "Processing: {$user->name} (ID: {$user->id})\n";

    $profile = $user->nurseProfile;

    if (!$profile) {
        echo "  → NO PROFILE - Creating new profile...\n";
        $profile = \App\Models\NurseProfile::create(['user_id' => $user->id]);
    } else {
        echo "  → Profile exists (ID: {$profile->id})\n";
    }

    // Update with complete data
    $profile->update([
        'full_name' => $profile->full_name ?: $user->name,
        'phone_number' => $profile->phone_number ?: '+91 ' . rand(9000000000, 9999999999),
        'profile_headline' => $profile->profile_headline ?: 'Experienced Professional Nurse',
        'written_bio' => $profile->written_bio ?: 'I am a dedicated and compassionate nurse with extensive experience in patient care. I specialize in providing high-quality healthcare with empathy and professionalism.',
        'education_history' => $profile->education_history ?: [
            ['degree' => 'BSc Nursing', 'institution' => 'Government Medical College', 'year' => 2015]
        ],
        'credentials_licenses' => $profile->credentials_licenses ?: ['RN', 'BLS', 'ACLS'],
        'work_history' => $profile->work_history ?: [
            ['role' => 'Staff Nurse', 'hospital' => 'General Hospital', 'years' => 5]
        ],
        'specializations' => $profile->specializations ?: ['Elderly Care', 'Post-Surgery Care'],
        'skills_checklist' => $profile->skills_checklist ?: ['Wound Dressing', 'IV Therapy', 'Medication Administration'],
        'languages' => $profile->languages ?: ['English', 'Malayalam', 'Hindi'],
        'availability_start_type' => $profile->availability_start_type ?: 'immediately',
        'service_type_preferences' => $profile->service_type_preferences ?: ['full_time', 'part_time'],
        'address_line' => $profile->address_line ?: '123 Main Street',
        'city' => $profile->city ?: 'Kochi',
        'state' => $profile->state ?: 'Kerala',
        'postal_code' => $profile->postal_code ?: '682001',
        'max_travel_distance' => $profile->max_travel_distance ?: 25,
        'background_check_status' => $profile->background_check_status ?: 'not_submitted',
        'base_rate_hourly_min' => $profile->base_rate_hourly_min ?: 350,
        'base_rate_hourly_max' => $profile->base_rate_hourly_max ?: 600,
        'base_rate_daily_min' => $profile->base_rate_daily_min ?: 2500,
        'base_rate_daily_max' => $profile->base_rate_daily_max ?: 3500,
        'base_rate_live_in_min' => $profile->base_rate_live_in_min ?: 35000,
        'base_rate_live_in_max' => $profile->base_rate_live_in_max ?: 45000,
        'is_verified' => $profile->is_verified ?? true,
        'is_active' => $profile->is_active ?? true,
        'average_rating' => $profile->average_rating ?? 4.5,
    ]);

    echo "  ✅ Updated with complete data\n";
    echo "     Name: {$profile->full_name}\n";
    echo "     Phone: {$profile->phone_number}\n";
    echo "     Location: {$profile->city}, {$profile->state}\n";
    echo "     URL: http://127.0.0.1:8000/nurse/profile/{$profile->id}\n\n";
}

echo "\n✅ ALL NURSE PROFILES UPDATED!\n";
echo "Total profiles processed: {$nurseUsers->count()}\n";
