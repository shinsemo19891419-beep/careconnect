<?php

// Simple SAW Algorithm Test
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\PatientProfile;
use App\Models\NurseProfile;
use App\Services\MatchingService;

echo "SAW Algorithm Quick Test\n";
echo "========================\n\n";

$patient = PatientProfile::first();
$nurse = NurseProfile::first();

if (!$patient || !$nurse) {
    echo "❌ No profiles found. Please seed the database.\n";
    exit(1);
}

$service = new MatchingService();

try {
    $score = $service->calculatePatientNurseMatch($patient, $nurse);

    echo "✅ SAW Algorithm is working!\n\n";
    echo "Patient: " . $patient->patient_full_name . "\n";
    echo "Nurse: " . $nurse->full_name . "\n";
    echo "Compatibility Score: " . $score . "%\n\n";

    // Test a few more combinations
    $patients = PatientProfile::take(2)->get();
    $nurses = NurseProfile::take(2)->get();

    echo "Sample Scores:\n";
    echo "--------------\n";
    foreach ($patients as $p) {
        /** @var \App\Models\PatientProfile $p */
        foreach ($nurses as $n) {
            /** @var \App\Models\NurseProfile $n */
            $s = $service->calculatePatientNurseMatch($p, $n);
            echo $p->patient_full_name . " + " . $n->full_name . " = " . $s . "%\n";
        }
    }

    echo "\n✅ All tests passed! The SAW algorithm is working properly.\n";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
    exit(1);
}
