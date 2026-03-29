<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== FORCE UPDATE USER'S PROFILE ===\n\n";

// Get user ID 2 (Pushpa Kurian from the screenshot)
$user = \App\Models\User::find(2);

if (!$user) {
    echo "User not found!\n";
    exit;
}

echo "User: {$user->name}\n";
echo "Email: {$user->email}\n";
echo "Role: {$user->role}\n\n";

$profile = $user->nurseProfile;

if (!$profile) {
    echo "Creating new profile...\n";
    $profile = \App\Models\NurseProfile::create(['user_id' => $user->id]);
}

echo "Profile ID: {$profile->id}\n\n";

// Force update with complete data
$profile->update([
    'full_name' => 'Pushpa Kurian',
    'phone_number' => '+91 9876543210',
    'profile_headline' => 'Compassionate Elderly Care Specialist',
    'written_bio' => 'I am a dedicated and compassionate nurse with 8 years of experience in professional healthcare. I specialize in providing high-quality patient care with a focus on comfort, dignity, and recovery. My approach combines clinical expertise with genuine empathy for patients and their families.',
    'education_history' => [
        ['degree' => 'BSc Nursing', 'institution' => 'Government Medical College, Kochi', 'year' => 2015],
        ['degree' => 'Diploma in Critical Care', 'institution' => 'Kerala Nursing Council', 'year' => 2018]
    ],
    'credentials_licenses' => ['RN', 'BLS', 'ACLS', 'PALS'],
    'work_history' => [
        ['role' => 'Staff Nurse', 'hospital' => 'General Hospital Kochi', 'years' => 5],
        ['role' => 'Senior Nurse', 'hospital' => 'Medical College Hospital', 'years' => 3]
    ],
    'specializations' => ['Elderly Care', 'Post-Surgery Care', 'Dementia Care'],
    'skills_checklist' => ['Wound Dressing', 'IV Therapy', 'Medication Administration', 'Vital Signs Monitoring', 'Patient Mobility Assistance'],
    'languages' => ['English', 'Malayalam', 'Hindi'],
    'availability_start_type' => 'immediately',
    'service_type_preferences' => ['full_time', 'part_time', 'live_in'],
    'availability_schedule' => [
        'Monday' => '9:00 AM - 5:00 PM',
        'Tuesday' => '9:00 AM - 5:00 PM',
        'Wednesday' => '9:00 AM - 5:00 PM',
        'Thursday' => '9:00 AM - 5:00 PM',
        'Friday' => '9:00 AM - 5:00 PM',
        'Saturday' => 'Available'
    ],
    'address_line' => '123 MG Road',
    'city' => 'Kochi',
    'state' => 'Kerala',
    'postal_code' => '682001',
    'max_travel_distance' => 25,
    'transportation_details' => ['own_vehicle' => true, 'vehicle_type' => 'Two-wheeler'],
    'background_check_status' => 'clear',
    'references_list' => [
        ['name' => 'Dr. Sharma', 'position' => 'Senior Doctor', 'contact' => '+91 9988776655'],
        ['name' => 'Sr. Mary', 'position' => 'Nursing Supervisor', 'contact' => '+91 9876543211']
    ],
    'base_rate_hourly_min' => 350,
    'base_rate_hourly_max' => 600,
    'base_rate_daily_min' => 2500,
    'base_rate_daily_max' => 3500,
    'base_rate_live_in_min' => 35000,
    'base_rate_live_in_max' => 45000,
    'premium_rates' => ['holiday' => '1.5x', 'night_shift' => '1.3x', 'emergency' => '2x'],
    'contract_preferences' => ['long_term', 'flexible'],
    'is_verified' => true,
    'is_active' => true,
    'average_rating' => 4.7
]);

echo "✅ Profile updated successfully!\n\n";

$profile->refresh();

echo "=== VERIFICATION ===\n";
echo "Full Name: {$profile->full_name}\n";
echo "Phone: {$profile->phone_number}\n";
echo "City: {$profile->city}, {$profile->state}\n";
echo "Specializations: " . implode(', ', $profile->specializations) . "\n";
echo "Skills: " . implode(', ', $profile->skills_checklist) . "\n";
echo "Hourly Rate: ₹{$profile->base_rate_hourly_min} - ₹{$profile->base_rate_hourly_max}\n";
echo "Active: " . ($profile->is_active ? 'Yes' : 'No') . "\n";
echo "Verified: " . ($profile->is_verified ? 'Yes' : 'No') . "\n\n";

echo "Profile URL: http://127.0.0.1:8000/nurse/profile/{$profile->id}\n";
