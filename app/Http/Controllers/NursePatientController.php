<?php

namespace App\Http\Controllers;

use App\Models\PatientProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class NursePatientController extends Controller
{
    protected $analyticsService;

    public function __construct(\App\Services\HealthAnalyticsService $analyticsService)
    {
        $this->analyticsService = $analyticsService;
    }

    /**
     * Connect to a patient session using their UID (e.g., CC-2026-0042)
     */
    public function index()
    {
        $data = [];
        if (session('active_patient_id')) {
            $patientProfile = PatientProfile::find(session('active_patient_id'));
            if ($patientProfile) {
                $data = $this->analyticsService->getPatientStats($patientProfile);
                $data['patientProfile'] = $patientProfile;
            }
        }
        return view('nurse.health-checker.index', $data);
    }

    public function connect(Request $request)
    {
        $request->validate([
            'patient_uid' => 'required|string|regex:/^CC-\d{4}-\d+$/',
        ]);

        $uid = $request->input('patient_uid');
        // Extract ID from UID (last part)
        $parts = explode('-', $uid);
        $patientId = (int) end($parts);

        // Find patient profile
        $patientProfile = PatientProfile::find($patientId);

        if (!$patientProfile) {
            return back()->with('error', 'Patient not found checking ID: ' . $patientId);
        }

        // Verify UID matches exact format (year check)
        if ($patientProfile->uid !== $uid) {
            return back()->with('error', 'Invalid Patient ID format or mismatch.');
        }

        // Store in session
        Session::put('active_patient_id', $patientProfile->id);
        Session::put('active_patient_uid', $patientProfile->uid);
        Session::put('active_patient_name', $patientProfile->patient_full_name);

        return back()->with('success', "Connected to {$patientProfile->patient_full_name} ({$patientProfile->uid})");
    }

    /**
     * Disconnect from current patient session
     */
    public function disconnect()
    {
        Session::forget(['active_patient_id', 'active_patient_uid', 'active_patient_name']);
        return back()->with('success', 'Patient session ended.');
    }

    /**
     * Show form to log vitals for the connected patient
     */
    public function createHealthRecord()
    {
        if (!Session::has('active_patient_id')) {
            return redirect()->route('nurse.dashboard')->with('error', 'No active patient session.');
        }

        $patientProfile = PatientProfile::findOrFail(Session::get('active_patient_id'));
        return view('nurse.health.create', compact('patientProfile'));
    }
}
