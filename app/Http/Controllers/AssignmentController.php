<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Contract;
use App\Models\NurseProfile;
use App\Models\PatientProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssignmentController extends Controller
{
    /**
     * Store a newly created assignment request in storage.
     * Accessible by: Patient
     */
    public function store(Request $request)
    {
        $request->validate([
            'nurse_profile_id' => 'required|exists:nurse_profiles,id',
        ]);

        $user = Auth::user();

        // Ensure user is a patient
        if (!$user->isPatient()) {
            return back()->with('error', 'Only patients can request assignments.');
        }

        $patientProfile = $user->patientProfile;

        if (!$patientProfile) {
            return back()->with('error', 'Patient profile not found.');
        }

        // Check if an assignment already exists (pending or active)
        $existingAssignment = Assignment::where('patient_profile_id', $patientProfile->id)
            ->where('nurse_profile_id', $request->nurse_profile_id)
            ->whereIn('status', ['pending', 'active'])
            ->first();

        if ($existingAssignment) {
            return back()->with('error', 'You already have a pending or active assignment with this nurse.');
        }

        Assignment::create([
            'patient_profile_id' => $patientProfile->id,
            'nurse_profile_id' => $request->nurse_profile_id,
            'status' => 'pending',
            'requested_by' => 'patient',
            'start_date' => now(), // Default start date
        ]);

        return back()->with('success', 'Assignment request sent successfully!');
    }

    /**
     * Store a nurse-initiated interest request.
     * Accessible by: Nurse
     */
    public function nurseStore(Request $request)
    {
        $request->validate([
            'patient_profile_id' => 'required|exists:patient_profiles,id',
        ]);

        $user = Auth::user();

        // Ensure user is a nurse
        if (!$user->isNurse()) {
            return back()->with('error', 'Only nurses can send interest.');
        }

        $nurseProfile = $user->nurseProfile;

        if (!$nurseProfile) {
            return back()->with('error', 'Nurse profile not found.');
        }

        // Check if an assignment already exists (pending or active)
        $existingAssignment = Assignment::where('patient_profile_id', $request->patient_profile_id)
            ->where('nurse_profile_id', $nurseProfile->id)
            ->whereIn('status', ['pending', 'active'])
            ->first();

        if ($existingAssignment) {
            return back()->with('error', 'You already have a pending or active request with this patient.');
        }

        Assignment::create([
            'patient_profile_id' => $request->patient_profile_id,
            'nurse_profile_id' => $nurseProfile->id,
            'status' => 'pending',
            'requested_by' => 'nurse',
            'start_date' => now(),
        ]);

        return back()->with('success', 'Interest sent successfully! The patient will be notified.');
    }

    /**
     * Update the specified assignment in storage.
     * Accessible by: Nurse or Patient (depending on who initiated)
     */
    public function update(Request $request, Assignment $assignment)
    {
        // Determine who is acting
        $user = Auth::user();
        $nurseProfile = $user->nurseProfile;
        $patientProfile = $user->patientProfile;

        // Check if user is associated with the assignment
        $isNurse = $nurseProfile && $assignment->nurse_profile_id === $nurseProfile->id;
        $isPatient = $patientProfile && $assignment->patient_profile_id === $patientProfile->id;

        if (!$isNurse && !$isPatient) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'status' => 'required|in:active,rejected,cancelled',
        ]);

        // Bidirectional approval logic:
        // - If PATIENT requested → NURSE can accept (active) / reject / cancel
        // - If NURSE requested → PATIENT can accept (active) / reject / cancel
        // - Either party can always cancel their own request

        if ($isPatient) {
            if ($assignment->requested_by === 'nurse') {
                // Patient can approve or reject nurse-initiated requests
                if (!in_array($request->status, ['active', 'rejected', 'cancelled'])) {
                    abort(403, 'Invalid action.');
                }
            } else {
                // Patient can only cancel their own requests
                if ($request->status !== 'cancelled') {
                    abort(403, 'Patients can only cancel their own requests.');
                }
            }
        }

        if ($isNurse) {
            if ($assignment->requested_by === 'patient') {
                // Nurse can accept, reject, or cancel patient-initiated requests
                if (!in_array($request->status, ['active', 'rejected', 'cancelled'])) {
                    abort(403, 'Invalid action.');
                }
            } else {
                // Nurse can only cancel their own interest
                if ($request->status !== 'cancelled') {
                    abort(403, 'You can only cancel your own interest requests.');
                }
            }
        }

        // If cancelling, ensure it was pending or active
        if ($request->status === 'cancelled' && !in_array($assignment->status, ['pending', 'active'])) {
            return back()->with('error', 'Cannot cancel an already finished assignment.');
        }

        if ($request->status === 'active' && $assignment->status !== 'active') {

        }

        $assignment->update([
            'status' => $request->status,
        ]);

        $message = match ($request->status) {
            'active' => 'Assignment approved successfully!',
            'rejected' => 'Request declined.',
            'cancelled' => 'Assignment cancelled.',
            default => 'Assignment updated.'
        };

        return back()->with('success', $message);
    }

    /**
     * Hande access to the Care Agreement.
     * Redirects to show if exists, otherwise redirects to create.
     */
    public function generateContract(Assignment $assignment)
    {
        $user = Auth::user();

        // Authorization
        $nurseProfile = $user->nurseProfile;
        $patientProfile = $user->patientProfile;

        $isNurse = $nurseProfile && $assignment->nurse_profile_id === $nurseProfile->id;
        $isPatient = $patientProfile && $assignment->patient_profile_id === $patientProfile->id;

        if (!$isNurse && !$isPatient) {
            abort(403, 'Unauthorized access to this agreement.');
        }

        // If contract exists, go to it
        if ($assignment->contract) {
            return redirect()->route('agreements.show', $assignment->contract->id);
        }

        // If not, and assignment is active, create it
        // We can reuse the ServiceAgreementController logic by just instantiating it, 
        // OR better yet, redirect to a route that handles creation.
        // However, agreements.create is POST. 
        // Let's implement the creation call programmatically to be safe and clean.

        return app(ServiceAgreementController::class)->create($assignment);
    }


}
