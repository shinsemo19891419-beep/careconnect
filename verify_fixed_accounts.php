<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "=== Fixed Test Accounts Verification ===\n\n";

$fixedEmails = [
    'nurse.pushpa.kurian@careconnect.com',
    'nurse.rajesh.kumar@careconnect.com',
    'nurse.meera.nair@careconnect.com',
    'patient.suresh.menon@careconnect.com',
    'patient.lakshmi.pillai@careconnect.com',
];

echo "Checking fixed test accounts:\n\n";

foreach ($fixedEmails as $email) {
    $user = User::where('email', $email)->first();
    if ($user) {
        $passwordWorks = Hash::check('password123', $user->password);
        $status = $passwordWorks ? '✅ READY' : '❌ PASSWORD ISSUE';
        echo "{$status} | {$email} | Role: {$user->role}\n";
    } else {
        echo "❌ MISSING | {$email}\n";
    }
}

echo "\n=== Total Accounts ===\n";
echo "Total nurses: " . User::where('role', 'nurse')->count() . "\n";
echo "Total patients: " . User::where('role', 'patient')->count() . "\n";

echo "\n✅ You can now ALWAYS login with these emails (they never change):\n";
echo "   • nurse.pushpa.kurian@careconnect.com / password123\n";
echo "   • nurse.rajesh.kumar@careconnect.com / password123\n";
echo "   • nurse.meera.nair@careconnect.com / password123\n";
echo "   • patient.suresh.menon@careconnect.com / password123\n";
echo "   • patient.lakshmi.pillai@careconnect.com / password123\n";
