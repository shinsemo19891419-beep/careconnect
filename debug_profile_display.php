<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Check the specific profile being viewed
echo "=== DEBUGGING PROFILE DISPLAY ===\n\n";

// Get the logged-in user (assuming user ID 2 based on previous logs)
$userId = 2;
$user = \App\Models\User::find($userId);

if (!$user) {
    echo "ERROR: User not found!\n";
    exit;
}

echo "Logged-in User: {$user->name} (ID: {$user->id})\n";
echo "User Role: {$user->role}\n\n";

// Check if user has a nurse profile
$profile = $user->nurseProfile;

if (!$profile) {
    echo "ERROR: User has NO nurse profile!\n";
    echo "This is the problem - the user doesn't have a profile record.\n";
    exit;
}

echo "Profile Found! ID: {$profile->id}\n\n";

echo "=== PROFILE DATA ===\n";
echo "Full Name: " . ($profile->full_name ?: 'NULL/EMPTY') . "\n";
echo "Phone: " . ($profile->phone_number ?: 'NULL/EMPTY') . "\n";
echo "City: " . ($profile->city ?: 'NULL/EMPTY') . "\n";
echo "State: " . ($profile->state ?: 'NULL/EMPTY') . "\n";
echo "Headline: " . ($profile->profile_headline ?: 'NULL/EMPTY') . "\n";
echo "Bio Length: " . strlen($profile->written_bio ?? '') . " characters\n";
echo "Specializations: " . (count($profile->specializations ?? []) > 0 ? implode(', ', $profile->specializations) : 'EMPTY ARRAY') . "\n";
echo "Education Records: " . count($profile->education_history ?? []) . "\n";
echo "Work History Records: " . count($profile->work_history ?? []) . "\n";
echo "Skills: " . count($profile->skills_checklist ?? []) . "\n";
echo "Languages: " . (count($profile->languages ?? []) > 0 ? implode(', ', $profile->languages) : 'EMPTY ARRAY') . "\n";
echo "Hourly Min: " . ($profile->base_rate_hourly_min ?: 'NULL') . "\n";
echo "Hourly Max: " . ($profile->base_rate_hourly_max ?: 'NULL') . "\n";
echo "Is Active: " . ($profile->is_active ? 'TRUE' : 'FALSE') . "\n";
echo "Is Verified: " . ($profile->is_verified ? 'TRUE' : 'FALSE') . "\n";
echo "Rating: " . ($profile->average_rating ?? 'NULL') . "\n\n";

echo "Profile URL that should be accessed: http://127.0.0.1:8000/nurse/profile/{$profile->id}\n\n";

// Check the raw database record
echo "=== RAW DATABASE CHECK ===\n";
$rawData = \DB::table('nurse_profiles')->where('id', $profile->id)->first();
echo "Full Name (raw): " . ($rawData->full_name ?? 'NULL') . "\n";
echo "Phone (raw): " . ($rawData->phone_number ?? 'NULL') . "\n";
echo "City (raw): " . ($rawData->city ?? 'NULL') . "\n";
echo "Specializations (raw JSON): " . substr($rawData->specializations ?? 'NULL', 0, 100) . "\n";
