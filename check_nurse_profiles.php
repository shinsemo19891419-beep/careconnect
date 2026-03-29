<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\NurseProfile;

echo "Checking nurse-profile relationships:\n";
echo "=====================================\n\n";

$nurses = User::where('role', 'nurse')->get();

foreach ($nurses as $nurse) {
    echo "User ID: {$nurse->id}\n";
    echo "Email: {$nurse->email}\n";

    // Check relationship
    $profile = $nurse->nurseProfile;

    if ($profile) {
        echo "Has Profile: YES\n";
        echo "Profile ID: {$profile->id}\n";
        echo "Profile user_id: {$profile->user_id}\n";
        echo "Match: " . ($nurse->id == $profile->user_id ? 'YES' : 'NO') . "\n";
    } else {
        echo "Has Profile: NO\n";
    }
    echo "---\n";
}

// Check all profiles
echo "\nAll Nurse Profiles:\n";
echo "===================\n";
$profiles = NurseProfile::all();
foreach ($profiles as $p) {
    echo "Profile ID: {$p->id} -> User ID: {$p->user_id}\n";
}
