<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "Checking current authentication and nurse profiles:\n";
echo "==================================================\n\n";

// Get all nurses with their profiles
$nurses = User::where('role', 'nurse')->with('nurseProfile')->get();

echo "Total nurses: " . $nurses->count() . "\n\n";

foreach ($nurses as $nurse) {
    echo "User ID: {$nurse->id}\n";
    echo "Email: {$nurse->email}\n";
    echo "Name: {$nurse->name}\n";

    if ($nurse->nurseProfile) {
        echo "Profile ID: {$nurse->nurseProfile->id}\n";
        echo "Profile user_id: {$nurse->nurseProfile->user_id}\n";
        echo "Match: " . ($nurse->id === $nurse->nurseProfile->user_id ? 'YES' : 'NO') . "\n";
    } else {
        echo "Profile: NONE - This nurse needs to create a profile!\n";
    }
    echo "---\n";
}
