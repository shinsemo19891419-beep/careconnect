<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Get nurse profile with ID 1
$profile = \App\Models\NurseProfile::find(1);

if ($profile) {
    echo "=== NURSE PROFILE DATA (ID: 1) ===\n\n";
    echo "Full Name: " . ($profile->full_name ?? 'NULL') . "\n";
    echo "Phone: " . ($profile->phone_number ?? 'NULL') . "\n";
    echo "City: " . ($profile->city ?? 'NULL') . "\n";
    echo "State: " . ($profile->state ?? 'NULL') . "\n";
    echo "Headline: " . ($profile->profile_headline ?? 'NULL') . "\n";
    echo "Bio: " . (substr($profile->written_bio ?? '', 0, 50)) . "...\n";
    echo "Rating: " . ($profile->average_rating ?? 'NULL') . "\n";
    echo "Active: " . ($profile->is_active ? 'Yes' : 'No') . "\n";
    echo "Verified: " . ($profile->is_verified ? 'Yes' : 'No') . "\n";

    echo "\nSpecializations: " . (is_array($profile->specializations) ? implode(', ', $profile->specializations) : 'NULL') . "\n";
    echo "Languages: " . (is_array($profile->languages) ? implode(', ', $profile->languages) : 'NULL') . "\n";

    echo "\nEducation Count: " . (is_array($profile->education_history) ? count($profile->education_history) : 0) . "\n";
    echo "Work History Count: " . (is_array($profile->work_history) ? count($profile->work_history) : 0) . "\n";
    echo "Credentials Count: " . (is_array($profile->credentials_licenses) ? count($profile->credentials_licenses) : 0) . "\n";
    echo "Skills Count: " . (is_array($profile->skills_checklist) ? count($profile->skills_checklist) : 0) . "\n";

    echo "\nHourly Rate: ₹" . ($profile->base_rate_hourly_min ?? 'NULL') . " - ₹" . ($profile->base_rate_hourly_max ?? 'NULL') . "\n";
    echo "Daily Rate: ₹" . ($profile->base_rate_daily_min ?? 'NULL') . " - ₹" . ($profile->base_rate_daily_max ?? 'NULL') . "\n";

    echo "\n=== DATA VERIFICATION COMPLETE ===\n";
} else {
    echo "ERROR: Nurse profile with ID 1 not found!\n";
}
