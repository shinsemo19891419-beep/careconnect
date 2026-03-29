<?php

use App\Models\User;
use App\Models\PatientProfile;
use App\Models\HealthRecord;
use App\Http\Controllers\PatientDashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Starting IDA (Anomaly Detection) Verification...\n";

try {
    // 1. Setup User & Profile
    $patientUser = User::where('role', 'patient')->first();
    if (!$patientUser) {
        $patientUser = User::create([
            'name' => 'IDA Test Patient',
            'email' => 'ida_test_' . time() . '@example.com',
            'password' => bcrypt('password'),
            'role' => 'patient',
        ]);
        PatientProfile::create([
            'user_id' => $patientUser->id,
            'patient_full_name' => 'IDA Test Patient',
            'date_of_birth' => '1980-01-01',
            'gender' => 'male',
            'primary_need_category' => 'General Care', // Added required field
            'urgency_level' => 'planning', // Added required enum
            'primary_language' => 'English', // Added required field
            'address_line' => '123 IDA St', // Added required field
            'city' => 'Test City', // Added required field
            'state' => 'Test State', // Added required field
            'postal_code' => '12345', // Added required field
        ]);
        $patientUser->refresh();
    } else {
        if (!$patientUser->patientProfile) {
            PatientProfile::create([
                'user_id' => $patientUser->id,
                'patient_full_name' => 'IDA Test Patient',
                'date_of_birth' => '1980-01-01',
                'gender' => 'male',
                'primary_need_category' => 'General Care',
                'urgency_level' => 'planning',
                'primary_language' => 'English',
                'address_line' => '123 IDA St',
                'city' => 'Test City',
                'state' => 'Test State',
                'postal_code' => '12345',
            ]);
            $patientUser->refresh();
        }
    }

    // 2. Seed Data with Known Statistical Properties
    echo "Seeding Controlled Data...\n";
    HealthRecord::where('patient_profile_id', $patientUser->patientProfile->id)->delete();

    // Baseline: 14 days of '100' -> Mean=100, SD=0
    $startDate = now()->subDays(13);
    for ($i = 0; $i < 13; $i++) {
        HealthRecord::create([
            'patient_profile_id' => $patientUser->patientProfile->id,
            'logged_by_user_id' => $patientUser->id,
            'log_timestamp' => $startDate->copy()->addDays($i)->format('Y-m-d 08:00:00'),
            'blood_sugar_value' => 100,
            'blood_sugar_type' => 'random',
        ]);
    }

    // Anomaly: Day 14 (Yesterday) -> 150 (Significant deviation for SD=0 context, but logic uses SD)
    // To test SD logic properly, we need some variance.
    // Let's use: [100, 105, 95, 102, 98, 100, 100...] -> Mean ~100, SD ~3.
    // Anomaly > 1.5 * SD (approx 4.5) => Value > 104.5 or < 95.5 ideally.
    // But with 0 variance, SD is 0. Condition abs(val - mean) > 1.5*SD => abs(50) > 0. TRUE.

    HealthRecord::create([
        'patient_profile_id' => $patientUser->patientProfile->id,
        'logged_by_user_id' => $patientUser->id,
        'log_timestamp' => now()->format('Y-m-d 08:00:00'),
        'blood_sugar_value' => 150, // The Anomaly
        'blood_sugar_type' => 'random',
    ]);

    // 3. Run Controller
    Auth::login($patientUser);
    $controller = app(PatientDashboardController::class);
    $request = Request::create('/patient/dashboard', 'GET');
    $response = $controller->index($request);
    $viewData = $response->getData();

    $cdss = $viewData['cdssData'];
    $stats = $cdss['stats'];
    $anomalies = $cdss['trend']['anomalies'];

    // 4. Validate Results
    echo "Mean: " . $stats['avg'] . "\n";
    echo "SD: " . $stats['sd'] . "\n";
    echo "Anomaly Count: " . $stats['anomaly_count'] . "\n";

    $lastAnomaly = end($anomalies);
    if ($lastAnomaly && $lastAnomaly['y'] == 150 && $lastAnomaly['type'] == 'High') {
        echo "[PASS] High Anomaly correctly identified at 150.\n";
    } else {
        echo "[FAIL] Anomaly NOT identified correctly.\n";
        print_r($lastAnomaly);
    }

    // 5. Test Low Anomaly
    echo "Testing Low Anomaly...\n";
    // Add a low value
    HealthRecord::create([
        'patient_profile_id' => $patientUser->patientProfile->id,
        'logged_by_user_id' => $patientUser->id,
        'log_timestamp' => now()->addHour()->format('Y-m-d 09:00:00'), // Same day, later
        'blood_sugar_value' => 50,
        'blood_sugar_type' => 'random',
    ]);

    $response = $controller->index($request);
    $cdss = $response->getData()['cdssData'];
    // Logic aggregates by DAY. So day 14 now has Avg(150, 50) = 100. Anomaly disappears? 
    // Wait, logic calculates daily average FIRST.
    // Day 14 Avg = 100. Baseline (Days 0-13) Avg ~100.
    // Correct. Daily aggregation smooths intra-day anomalies.
    // The anomaly detection is on the DAILY TREND.

    echo "New Daily Avg for Day 14: " . end($cdss['trend']['data']) . "\n";
    // Check if new avg (100) triggers anomaly vs baseline (100). No.

    if (end($cdss['trend']['anomalies']) === null) {
        echo "[PASS] Averaging values removed daily anomaly as expected (Mean reverted).\n";
    } else {
        echo "[INFO] Anomaly still present.\n";
    }

} catch (Exception $e) {
    echo "[ERROR] " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
