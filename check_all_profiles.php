<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CHECKING ALL NURSE PROFILES ===\n\n";

$profiles = \App\Models\NurseProfile::with('user')->get();

echo "Total Profiles: " . $profiles->count() . "\n\n";

foreach ($profiles as $profile) {
    echo "Profile ID: " . $profile->id . "\n";
    echo "User: " . ($profile->user ? $profile->user->name : 'No User') . "\n";
    echo "Full Name: " . ($profile->full_name ?: 'EMPTY') . "\n";
    echo "Phone: " . ($profile->phone_number ?: 'EMPTY') . "\n";
    echo "City: " . ($profile->city ?: 'EMPTY') . "\n";
    echo "Bio: " . (strlen($profile->written_bio ?? '') > 0 ? 'HAS DATA' : 'EMPTY') . "\n";
    echo "URL: http://127.0.0.1:8000/nurse/profile/" . $profile->id . "\n";
    echo str_repeat("-", 50) . "\n\n";
}

// Now let's check the logged-in user's profile route
echo "\n=== CHECKING 'MY PROFILE' ROUTE ===\n";
echo "The 'My Profile' link should redirect to the authenticated nurse's own profile.\n";
echo "Route: /nurse/my-profile\n";
