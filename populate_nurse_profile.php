<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Check which nurse profile the logged-in user has
$userId = 2; // Assuming user ID 2 based on the query log from error

$user = \App\Models\User::find($userId);
if (!$user) {
    echo "User not found!\n";
    exit;
}

echo "=== USER INFO ===\n";
echo "User ID: " . $user->id . "\n";
echo "Name: " . $user->name . "\n";
echo "Email: " . $user->email . "\n";
echo "Role: " . $user->role . "\n\n";

$profile = $user->nurseProfile;

if (!$profile) {
    echo "ERROR: User has no nurse profile!\n";
    echo "Creating nurse profile...\n";

    $profile = \App\Models\NurseProfile::create([
        'user_id' => $user->id,
        'full_name' => $user->name,
        'phone_number' => $user->phone ?? '+91 9876543210',
        'profile_headline' => 'Experienced Professional Nurse',
        'written_bio' => 'I am a dedicated and compassionate nurse with extensive experience in patient care. I specialize in elderly care and post-surgery rehabilitation.',
        'education_history' => [
            ['degree' => 'BSc Nursing', 'institution' => 'Government Medical College', 'year' => '2018']
        ],
        'credentials_licenses' => ['RN', 'BLS', 'ACLS'],
        'work_history' => [
            ['role' => 'Staff Nurse', 'hospital' => 'General Hospital', 'years' => 5]
        ],
        'specializations' => ['Elderly Care', 'Post-Surgery Care'],
        'skills_checklist' => ['Wound Dressing', 'IV Therapy', 'Medication Administration'],
        'languages' => ['English', 'Malayalam', 'Hindi'],
        'availability_start_type' => 'immediately',
        'service_type_preferences' => ['full_time', 'part_time'],
        'address_line' => '123 Main Street',
        'city' => $user->location ?? 'Kochi',
        'state' => 'Kerala',
        'postal_code' => '682001',
        'max_travel_distance' => 25,
        'background_check_status' => 'clear',
        'base_rate_hourly_min' => 300,
        'base_rate_hourly_max' => 500,
        'base_rate_daily_min' => 2000,
        'base_rate_daily_max' => 3500,
        'base_rate_live_in_min' => 30000,
        'base_rate_live_in_max' => 45000,
        'is_verified' => true,
        'is_active' => true,
        'average_rating' => 4.5,
    ]);

    echo "Profile created successfully!\n";
} else {
    echo "=== EXISTING PROFILE ===\n";
    echo "Profile ID: " . $profile->id . "\n";
    echo "Full Name: " . ($profile->full_name ?? 'NULL') . "\n";
    echo "Phone: " . ($profile->phone_number ?? 'NULL') . "\n";
    echo "City: " . ($profile->city ?? 'NULL') . "\n";
    echo "Bio: " . (substr($profile->written_bio ?? 'NULL', 0, 50)) . "\n\n";

    // Update profile with complete data
    echo "Updating profile with complete data...\n";
    $profile->update([
        'full_name' => $profile->full_name ?: $user->name,
        'phone_number' => $profile->phone_number ?: ($user->phone ?? '+91 9876543210'),
        'profile_headline' => $profile->profile_headline ?: 'Experienced Professional Nurse',
        'written_bio' => $profile->written_bio ?: 'I am a dedicated and compassionate nurse with extensive experience in patient care. I specialize in elderly care and post-surgery rehabilitation.',
        'education_history' => $profile->education_history ?: [
            ['degree' => 'BSc Nursing', 'institution' => 'Government Medical College', 'year' => '2018']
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
        'city' => $profile->city ?: ($user->location ?? 'Kochi'),
        'state' => $profile->state ?: 'Kerala',
        'postal_code' => $profile->postal_code ?: '682001',
        'max_travel_distance' => $profile->max_travel_distance ?: 25,
        'background_check_status' => $profile->background_check_status ?: 'clear',
        'base_rate_hourly_min' => $profile->base_rate_hourly_min ?: 300,
        'base_rate_hourly_max' => $profile->base_rate_hourly_max ?: 500,
        'base_rate_daily_min' => $profile->base_rate_daily_min ?: 2000,
        'base_rate_daily_max' => $profile->base_rate_daily_max ?: 3500,
        'base_rate_live_in_min' => $profile->base_rate_live_in_min ?: 30000,
        'base_rate_live_in_max' => $profile->base_rate_live_in_max ?: 45000,
        'is_verified' => $profile->is_verified ?? true,
        'is_active' => $profile->is_active ?? true,
        'average_rating' => $profile->average_rating ?? 4.5,
    ]);

    echo "Profile updated successfully!\n";
}

echo "\n=== FINAL PROFILE DATA ===\n";
$profile->refresh();
echo "Full Name: " . $profile->full_name . "\n";
echo "Phone: " . $profile->phone_number . "\n";
echo "Location: " . $profile->city . ", " . $profile->state . "\n";
echo "Headline: " . $profile->profile_headline . "\n";
echo "Specializations: " . implode(', ', $profile->specializations) . "\n";
echo "Hourly Rate: ₹" . $profile->base_rate_hourly_min . " - ₹" . $profile->base_rate_hourly_max . "\n";
echo "\nProfile URL: http://127.0.0.1:8000/nurse/profile/" . $profile->id . "\n";
