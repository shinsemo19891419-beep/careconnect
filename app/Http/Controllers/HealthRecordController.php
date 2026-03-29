<?php

namespace App\Http\Controllers;

use App\Models\HealthRecord;
use App\Models\PatientProfile;
use App\Services\EmergencyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class HealthRecordController extends Controller
{
    use AuthorizesRequests;

    protected $emergencyService;
    protected $analyticsService;

    public function __construct(EmergencyService $emergencyService, \App\Services\HealthAnalyticsService $analyticsService)
    {
        $this->emergencyService = $emergencyService;
        $this->analyticsService = $analyticsService;
    }

    public function index(PatientProfile $patientProfile)
    {
        $data = $this->analyticsService->getPatientStats($patientProfile);

        return view('health.index', array_merge(['patientProfile' => $patientProfile], $data));
    }

    public function create(PatientProfile $patientProfile)
    {
        // Gate::authorize('view', $patientProfile);
        return view('health.create', compact('patientProfile'));
    }

    public function store(Request $request, PatientProfile $patientProfile)
    {
        // Gate::authorize('view', $patientProfile);

        $validated = $request->validate([
            'bp_systolic' => 'nullable|integer|min:50|max:250',
            'bp_diastolic' => 'nullable|integer|min:30|max:150',
            'pulse_rate' => 'nullable|integer|min:30|max:200',
            'body_temperature' => 'nullable|numeric|min:30|max:110',
            'oxygen_saturation' => 'nullable|numeric|min:50|max:100',
            'blood_sugar_value' => 'nullable|integer|min:20|max:600',
            'blood_sugar_type' => 'nullable|in:fasting,post_meal,random',
            'weight' => 'nullable|numeric|min:0|max:500',
            // Clinical Assessments
            'respiratory_rate' => 'nullable|integer|min:4|max:60',
            'pain_level' => 'nullable|integer|min:0|max:10',
            'pain_location' => 'nullable|string|max:255',
            'mobility_status' => 'nullable|in:independent,assisted,limited,immobile',
            'mobility_distance' => 'nullable|integer|min:0|max:10000',
            // Daily Wellness
            'sleep_hours' => 'nullable|numeric|min:0|max:24',
            'sleep_quality' => 'nullable|in:excellent,good,fair,poor',
            'nutrition_calories' => 'nullable|integer|min:0|max:10000',
            'nutrition_hydration' => 'nullable|numeric|min:0|max:20',
            'notes' => 'nullable|string',
        ]);

        $validated['patient_profile_id'] = $patientProfile->id;
        $validated['logged_by_user_id'] = Auth::id();
        $validated['log_timestamp'] = now();

        $record = HealthRecord::create($validated);

        // Check for critical values and trigger SOS if needed
        $this->checkCriticalValues($record, $patientProfile);

        if (Auth::user()->isNurse()) {
            return redirect()->route('nurse.health-checker')
                ->with('success', 'Health record saved successfully!');
        }

        return redirect()->route('patient.health.index', $patientProfile)
            ->with('success', 'Health record saved successfully!');
    }

    /**
     * Check for critical health values and trigger SOS
     */
    private function checkCriticalValues(HealthRecord $record, PatientProfile $patientProfile)
    {
        $criticalConditions = [];

        // Critical BP
        if ($record->bp_systolic && ($record->bp_systolic > 180 || $record->bp_systolic < 90)) {
            $criticalConditions[] = "Critical blood pressure: {$record->bp_systolic}/{$record->bp_diastolic}";
        }

        // Critical Blood Sugar
        if ($record->blood_sugar_value) {
            if ($record->blood_sugar_type === 'fasting' && $record->blood_sugar_value > 200) {
                $criticalConditions[] = "Critical fasting blood sugar: {$record->blood_sugar_value} mg/dL";
            } elseif ($record->blood_sugar_value < 70) {
                $criticalConditions[] = "Low blood sugar (hypoglycemia): {$record->blood_sugar_value} mg/dL";
            }
        }

        // Critical SpO2
        if ($record->oxygen_saturation && $record->oxygen_saturation < 90) {
            $criticalConditions[] = "Low oxygen saturation: {$record->oxygen_saturation}%";
        }

        // Critical Respiratory Rate
        if ($record->respiratory_rate && ($record->respiratory_rate < 12 || $record->respiratory_rate > 30)) {
            $criticalConditions[] = "Abnormal respiratory rate: {$record->respiratory_rate} breaths/min";
        }

        // Severe Pain
        if ($record->pain_level && $record->pain_level >= 8) {
            $criticalConditions[] = "Severe pain level: {$record->pain_level}/10";
        }

        // Trigger SOS if any critical condition found
        if (!empty($criticalConditions)) {
            $reason = implode('; ', $criticalConditions);
            $triggerType = 'auto_bp';

            if (str_contains($reason, 'blood sugar')) {
                $triggerType = 'auto_sugar';
            } elseif (str_contains($reason, 'oxygen')) {
                $triggerType = 'auto_spo2';
            } elseif (str_contains($reason, 'respiratory')) {
                $triggerType = 'auto_resp';
            }

            $this->emergencyService->triggerSOS($patientProfile, $reason, $triggerType);
        }
    }
    public function destroy(PatientProfile $patientProfile, HealthRecord $healthRecord)
    {
        // Ensure record belongs to patient
        if ($healthRecord->patient_profile_id !== $patientProfile->id) {
            abort(404);
        }

        $user = Auth::user();

        // Authorization:
        // 1. Patient can delete their own records (checked via user_id on profile)
        // 2. Nurse can delete records they logged (checked via logged_by_user_id)
        $isPatientOwner = $user->id === $patientProfile->user_id;
        $isNurseAuthor = $user->isNurse() && $healthRecord->logged_by_user_id === $user->id;

        if (!$isPatientOwner && !$isNurseAuthor) {
            abort(403, 'Unauthorized action.');
        }

        $healthRecord->delete();

        return back()->with('success', 'Health record deleted successfully.');
    }
}
