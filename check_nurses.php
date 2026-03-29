<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "All nurse users and their profiles:\n";
echo "===================================\n\n";

$nurses = User::where('role', 'nurse')->with('nurseProfile')->get();

foreach ($nurses as $nurse) {
    echo "User ID: {$nurse->id}\n";
    echo "Email: {$nurse->email}\n";
    echo "Name: {$nurse->name}\n";
    echo "Profile ID: " . ($nurse->nurseProfile ? $nurse->nurseProfile->id : 'NONE') . "\n";
    echo "---\n";
}
