<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CHECKING NURSE PROFILES DATABASE ===\n\n";

// Count total profiles
$totalProfiles = \App\Models\NurseProfile::count();
echo "Total nurse profiles in database: {$totalProfiles}\n\n";

if ($totalProfiles === 0) {
    echo "❌ DATABASE IS EMPTY - NO PROFILES FOUND!\n";
    echo "This is why the profile page shows empty data.\n";
    exit;
}

echo "✅ Database contains {$totalProfiles} profiles\n\n";

// Check first 5 profiles to see if they have data
echo "=== SAMPLE PROFILES (First 5) ===\n\n";

$profiles = \App\Models\NurseProfile::take(5)->get();

foreach ($profiles as $profile) {
    echo "Profile ID: {$profile->id}\n";
    echo "  User ID: {$profile->user_id}\n";
    echo "  Full Name: " . ($profile->full_name ?: '❌ EMPTY') . "\n";
    echo "  Phone: " . ($profile->phone_number ?: '❌ EMPTY') . "\n";
    echo "  City: " . ($profile->city ?: '❌ EMPTY') . "\n";
    echo "  Bio: " . (strlen($profile->written_bio ?? '') > 0 ? '✅ HAS DATA (' . strlen($profile->written_bio) . ' chars)' : '❌ EMPTY') . "\n";
    echo "  Specializations: " . (count($profile->specializations ?? []) > 0 ? '✅ ' . count($profile->specializations) . ' items' : '❌ EMPTY') . "\n";
    echo "  Skills: " . (count($profile->skills_checklist ?? []) > 0 ? '✅ ' . count($profile->skills_checklist) . ' items' : '❌ EMPTY') . "\n";
    echo "  Hourly Rate: " . ($profile->base_rate_hourly_min ? "✅ ₹{$profile->base_rate_hourly_min}" : '❌ EMPTY') . "\n";
    echo str_repeat("-", 60) . "\n\n";
}

// Check if the logged-in user (ID 2) has a profile
echo "=== CHECKING YOUR USER (Pushpa Kurian) ===\n\n";
$user = \App\Models\User::find(2);
if ($user) {
    echo "User: {$user->name}\n";
    $userProfile = $user->nurseProfile;
    if ($userProfile) {
        echo "✅ Has profile (ID: {$userProfile->id})\n";
        echo "  Full Name: " . ($userProfile->full_name ?: '❌ EMPTY') . "\n";
        echo "  Phone: " . ($userProfile->phone_number ?: '❌ EMPTY') . "\n";
        echo "  City: " . ($userProfile->city ?: '❌ EMPTY') . "\n";
    } else {
        echo "❌ NO PROFILE EXISTS FOR THIS USER!\n";
    }
}
