<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Get first 5 nurses with their profiles
$nurses = \App\Models\User::where('role', 'nurse')
    ->with('nurseProfile')
    ->limit(5)
    ->get();

echo "Testing Nurse Profile IDs:\n";
echo str_repeat("=", 50) . "\n";

foreach ($nurses as $nurse) {
    if ($nurse->nurseProfile) {
        echo "User ID: {$nurse->id} | User Name: {$nurse->name}\n";
        echo "Profile ID: {$nurse->nurseProfile->id} | Profile Name: {$nurse->nurseProfile->full_name}\n";
        echo "Route: /nurse/profile/{$nurse->nurseProfile->id}\n";
        echo str_repeat("-", 50) . "\n";
    }
}
