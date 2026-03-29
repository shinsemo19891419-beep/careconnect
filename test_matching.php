<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\NurseProfile;
use App\Models\PatientProfile;
use App\Services\MatchingService;

echo "=== Testing Match Algorithm ===\n\n";

// Get our fixed test accounts
$nurse = User::where('email', 'nurse.pushpa.kurian@careconnect.com')->first();
$patient = User::where('email', 'patient.suresh.menon@careconnect.com')->first();

if (!$nurse || !$patient) {
    echo "❌ Test accounts not found!\n";
    exit(1);
}

echo "Nurse: {$nurse->name}\n";
echo "Patient: {$patient->name}\n\n";

// Check if profiles exist
$nurseProfile = $nurse->nurseProfile;
$patientProfile = $patient->patientProfile;

if (!$nurseProfile) {
    echo "❌ Nurse profile missing!\n";
} else {
    echo "✅ Nurse Profile Found:\n";
    echo "   - Specializations: " . json_encode($nurseProfile->specializations) . "\n";
    echo "   - City: {$nurseProfile->city}\n";
    echo "   - Rate: ₹{$nurseProfile->base_rate_hourly_min}-{$nurseProfile->base_rate_hourly_max}/hr\n";
    echo "   - Verified: " . ($nurseProfile->is_verified ? 'Yes' : 'No') . "\n";
    echo "   - Rating: {$nurseProfile->average_rating}\n\n";
}

if (!$patientProfile) {
    echo "❌ Patient profile missing!\n";
} else {
    echo "✅ Patient Profile Found:\n";
    echo "   - Need: {$patientProfile->primary_need_category}\n";
    echo "   - City: {$patientProfile->city}\n";
    echo "   - Budget: ₹{$patientProfile->budget_min_rate}-{$patientProfile->budget_max_rate}/hr\n";
    echo "   - Service Type: {$patientProfile->service_type}\n";
    echo "   - Urgency: {$patientProfile->urgency_level}\n\n";
}

if ($nurseProfile && $patientProfile) {
    $matchingService = new MatchingService();
    $matchPercentage = $matchingService->calculateNursePatientMatch($nurseProfile, $patientProfile);

    echo "🎯 CALCULATED MATCH PERCENTAGE: {$matchPercentage}%\n\n";

    echo "Match Breakdown:\n";
    echo "  Location: " . ($patientProfile->city === $nurseProfile->city ? "✅ Same city (+25)" :
        ($patientProfile->state === $nurseProfile->state ? "⚠️ Same state (+15)" : "❌ Different (+0)")) . "\n";

    $specs = $nurseProfile->specializations;
    if (is_string($specs)) {
        $specs = json_decode($specs, true);
    }
    $hasMatch = false;
    if (is_array($specs)) {
        foreach ($specs as $spec) {
            if (
                stripos($patientProfile->primary_need_category, $spec) !== false ||
                stripos($spec, $patientProfile->primary_need_category) !== false
            ) {
                $hasMatch = true;
                break;
            }
        }
    }
    echo "  Specialization: " . ($hasMatch ? "✅ Match (+30)" : "❌ No match (+0)") . "\n";

    echo "  Budget: " . ($patientProfile->budget_max_rate >= $nurseProfile->base_rate_hourly_min ?
        "✅ Affordable (+15)" : "❌ Over budget (+0)") . "\n";

    echo "  Verification: " . ($nurseProfile->is_verified ? "✅ Verified (+3)" : "❌ Not verified (+0)") . "\n";
    echo "  Rating: " . ($nurseProfile->average_rating >= 4.0 ? "✅ High rating (+2)" : "⚠️ Lower rating (+0)") . "\n";
} else {
    echo "⚠️ Cannot calculate match - profiles incomplete\n";
}

echo "\n=== Testing All Patients ===\n";
$allPatients = User::where('role', 'patient')->with('patientProfile')->take(5)->get();
echo "Testing match with first 5 patients:\n\n";

foreach ($allPatients as $p) {
    if ($p->patientProfile && $nurseProfile) {
        $match = $matchingService->calculateNursePatientMatch($nurseProfile, $p->patientProfile);
        echo "{$p->name} ({$p->patientProfile->city}): {$match}%\n";
    }
}
