<?php

use App\Models\User;

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$users = User::all();

$output = "Total Users: " . $users->count() . "\n";
$output .= "Password for all accounts: password123\n\n";

$output .= "--- Nurses ---\n";
foreach ($users->where('role', 'nurse') as $user) {
    $output .= "Email: {$user->email} | Name: {$user->name}\n";
}

$output .= "\n--- Patients ---\n";
foreach ($users->where('role', 'patient') as $user) {
    $output .= "Email: {$user->email} | Name: {$user->name}\n";
}

file_put_contents('credentials.txt', $output);
echo "Credentials saved to credentials.txt\n";
