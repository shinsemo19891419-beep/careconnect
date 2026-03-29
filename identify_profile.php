<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CHECKING WHICH PROFILE IS BEING VIEWED ===\n\n";

// The screenshot shows "Profile" link in sidebar for user Pushpa Kurian
// Let's check what the "Profile" link points to

$user = \App\Models\User::where('name', 'Pushpa Kurian')->first();

if (!$user) {
    echo "User 'Pushpa Kurian' not found!\n";
    exit;
}

echo "User: {$user->name} (ID: {$user->id})\n";
echo "Email: {$user->email}\n";
echo "Role: {$user->role}\n\n";

$profile = $user->nurseProfile;

if (!$profile) {
    echo "ERROR: This user has NO nurse profile!\n";
    echo "Creating one now...\n";

    $profile = \App\Models\NurseProfile::create([
        'user_id' => $user->id,
        'full_name' => 'Pushpa Kurian',
        'phone_number' => '+91 9876543210',
        'profile_headline' => 'Compassionate Elderly Care Specialist',
        'written_bio' => 'I am a dedicated and compassionate nurse with 8 years of experience in professional healthcare.',
        'address_line' => '123 MG Road',
        'city' => 'Kochi',
        'state' => 'Kerala',
        'postal_code' => '682001',
        'specializations' => ['Elderly Care', 'Post-Surgery Care'],
        'credentials_licenses' => ['RN', 'BLS', 'ACLS'],
        'skills_checklist' => ['Wound Dressing', 'IV Therapy', 'Medication Administration'],
        'languages' => ['English', 'Malayalam', 'Hindi'],
        'education_history' => [
            ['degree' => 'BSc Nursing', 'institution' => 'Government Medical College', 'year' => 2015]
        ],
        'work_history' => [
            ['role' => 'Staff Nurse', 'hospital' => 'General Hospital', 'years' => 8]
        ],
        'availability_start_type' => 'immediately',
        'service_type_preferences' => ['full_time', 'part_time'],
        'max_travel_distance' => 25,
        'background_check_status' => 'not_submitted',
        'base_rate_hourly_min' => 350,
        'base_rate_hourly_max' => 600,
        'base_rate_daily_min' => 2500,
        'base_rate_daily_max' => 3500,
        'base_rate_live_in_min' => 35000,
        'base_rate_live_in_max' => 45000,
        'is_verified' => false,
        'is_active' => false,
        'average_rating' => 0.0
    ]);

    echo "Profile created!\n\n";
}

echo "Profile ID: {$profile->id}\n";
echo "Full Name: {$profile->full_name}\n";
echo "Phone: {$profile->phone_number}\n";
echo "City: {$profile->city}, {$profile->state}\n";
echo "Active: " . ($profile->is_active ? 'Yes' : 'No') . "\n";
echo "Verified: " . ($profile->is_verified ? 'Yes' : 'No') . "\n\n";

echo "The profile link should be: http://127.0.0.1:8000/nurse/profile/{$profile->id}\n";
echo "\nNOTE: The 'Profile' sidebar link might be going to a different URL.\n";
echo "Check the route in web.php for 'nurse.profile.show'\n";
