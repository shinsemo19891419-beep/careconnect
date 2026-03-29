<?php

// Quick test script for SAW algorithm
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\PatientProfile;
use App\Models\NurseProfile;
use App\Services\MatchingService;

echo "SAW Algorithm Test\n";
echo "==================\n\n";

$patient = PatientProfile::first();
$nurse = NurseProfile::first();

if (!$patient || !$nurse) {
    echo "No patient or nurse profiles found in database.\n";
    echo "Please seed the database first.\n";
    exit(1);
}

$service = new MatchingService();
$score = $service->calculatePatientNurseMatch($patient, $nurse);

echo "Patient: " . $patient->patient_full_name . "\n";
echo "  - Need: " . ($patient->primary_need_category ?? 'N/A') . "\n";
echo "  - Location: " . ($patient->city ?? 'N/A') . ", " . ($patient->state ?? 'N/A') . "\n";
echo "  - Budget: ₹" . ($patient->budget_max_rate ?? 'N/A') . "\n";
echo "  - Urgency: " . ($patient->urgency_level ?? 'N/A') . "\n\n";

echo "Nurse: " . $nurse->full_name . "\n";
echo "  - Specializations: " . (is_array($nurse->specializations) ? implode(', ', $nurse->specializations) : 'N/A') . "\n";
echo "  - Location: " . ($nurse->city ?? 'N/A') . ", " . ($nurse->state ?? 'N/A') . "\n";
echo "  - Min Rate: ₹" . ($nurse->base_rate_hourly_min ?? 'N/A') . "\n";
echo "  - Active: " . ($nurse->is_active ? 'Yes' : 'No') . "\n";
echo "  - Verified: " . ($nurse->is_verified ? 'Yes' : 'No') . "\n";
echo "  - Rating: " . ($nurse->average_rating ?? 'N/A') . "\n\n";

echo "Compatibility Score: " . $score . "%\n";
echo "\nTest completed successfully!\n";
