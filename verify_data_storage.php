<?php

use App\Models\User;
use App\Models\NurseProfile;
use App\Models\PatientProfile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Starting Verification Process...\n";

// 1. Verify Nurse Creation
echo "\n[TEST 1] Creating a Nurse Account...\n";
$nurseEmail = 'verification_nurse_' . rand(1000, 9999) . '@test.com';
$nurseUser = User::create([
    'name' => 'Test Nurse',
    'email' => $nurseEmail,
    'password' => Hash::make('password'),
    'role' => 'nurse',
]);

if ($nurseUser->exists) {
    echo "✅ Nurse User stored in Users table. ID: {$nurseUser->id}\n";
} else {
    echo "❌ Failed to store Nurse User.\n";
    exit(1);
}

echo "\n[TEST 2] Creating Nurse Profile...\n";
$nurseProfile = NurseProfile::create([
    'user_id' => $nurseUser->id,
    'full_name' => 'Test Nurse Profile',
    'phone_number' => '1234567890',
    'profile_headline' => 'Verification Nurse',
    'city' => 'Kochi',
    'state' => 'Kerala',
    'postal_code' => '682001',
    'address_line' => 'Test Address',
    'availability_start_type' => 'immediately', // Required field
]);

if ($nurseProfile->exists && $nurseProfile->user_id == $nurseUser->id) {
    echo "✅ Nurse Profile stored in NurseProfiles table and linked to User.\n";
} else {
    echo "❌ Failed to store Nurse Profile.\n";
}


// 2. Verify Patient Creation
echo "\n[TEST 3] Creating a Patient Account...\n";
$patientEmail = 'verification_patient_' . rand(1000, 9999) . '@test.com';
$patientUser = User::create([
    'name' => 'Test Patient',
    'email' => $patientEmail,
    'password' => Hash::make('password'),
    'role' => 'patient',
]);

if ($patientUser->exists) {
    echo "✅ Patient User stored in Users table. ID: {$patientUser->id}\n";
} else {
    echo "❌ Failed to store Patient User.\n";
    exit(1);
}

echo "\n[TEST 4] Creating Patient Profile...\n";
$patientProfile = PatientProfile::create([
    'user_id' => $patientUser->id,
    'patient_full_name' => 'Test Patient Profile',
    'date_of_birth' => '1990-01-01',
    'gender' => 'male',
    'primary_need_category' => 'General',
    'urgency_level' => 'planning',
    'primary_language' => 'English',
    'medication_assistance_level' => 'self_managed',
    'mobility_level' => 'independent',
    'service_type' => 'full_time',
    'budget_rate_period' => 'hour',
    'address_line' => 'Test Address',
    'city' => 'Kochi',
    'state' => 'Kerala',
    'postal_code' => '682001',
]);

if ($patientProfile->exists && $patientProfile->user_id == $patientUser->id) {
    echo "✅ Patient Profile stored in PatientProfiles table and linked to User.\n";
} else {
    echo "❌ Failed to store Patient Profile.\n";
}

echo "\nVerification Completed Successfully.\n";
