<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Contract;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class ServiceAgreementController extends Controller
{
    /**
     * Create a new DSA from an active assignment.
     */
    public function create(Assignment $assignment)
    {
        $user = Auth::user();

        // Verify the user belongs to this assignment
        $this->authorizeAssignment($assignment, $user);

        // Check if a contract already exists
        if ($assignment->contract) {
            return redirect()->route('agreements.show', $assignment->contract->id);
        }

        // Only allow for active assignments
        if ($assignment->status !== 'active') {
            return back()->with('error', 'Agreements can only be created for active assignments.');
        }

        // Auto-fill from profiles
        $nurse = $assignment->nurseProfile;
        $patient = $assignment->patientProfile;

        // Determine initial scope from patient's medical needs
        $scopeOfWork = [];
        $defaultItems = Contract::getDefaultScopeItems();
        foreach (array_keys($defaultItems) as $key) {
            $scopeOfWork[$key] = false;
        }

        // Auto-check relevant items based on patient profile
        if ($patient->medication_assistance_level && $patient->medication_assistance_level !== 'none') {
            $scopeOfWork['medication_management'] = true;
        }
        if ($patient->mobility_level && $patient->mobility_level !== 'independent') {
            $scopeOfWork['mobility_assistance'] = true;
        }
        $scopeOfWork['vital_monitoring'] = true; // Always on by default

        // Determine rate from nurse profile
        $negotiatedRate = $nurse->base_rate_hourly_min ?? 0;
        $ratePeriod = 'hourly';

        if ($patient->service_type === 'live_in') {
            $negotiatedRate = $nurse->base_rate_live_in_min ?? $nurse->base_rate_daily_min ?? 0;
            $ratePeriod = 'live_in';
        } elseif ($patient->service_type === 'full_time') {
            $negotiatedRate = $nurse->base_rate_daily_min ?? 0;
            $ratePeriod = 'daily';
        }

        // Build shift schedule from patient preferences
        $shiftSchedule = [
            'start_time' => '08:00',
            'end_time' => '18:00',
            'days' => $patient->shift_preferences ?? ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'],
        ];

        $contract = Contract::create([
            'assignment_id' => $assignment->id,
            'agreement_uid' => Contract::generateAgreementUid(),
            'status' => 'draft',
            'scope_of_work' => $scopeOfWork,
            'negotiated_rate' => $negotiatedRate,
            'rate_period' => $ratePeriod,
            'shift_schedule' => $shiftSchedule,
            'standard_clauses' => Contract::getDefaultStandardClauses(),
            'custom_clauses' => '',
        ]);

        return redirect()->route('agreements.show', $contract->id)
            ->with('success', 'Dynamic Service Accord created! Review the auto-filled terms and customize as needed.');
    }

    /**
     * Display the DSA collaborative workspace.
     */
    public function show(Contract $contract)
    {
        $contract->load(['assignment.nurseProfile.user', 'assignment.patientProfile.user']);

        $user = Auth::user();
        $this->authorizeAssignment($contract->assignment, $user);

        $isNurse = $user->isNurse();
        $isPatient = $user->isPatient();

        $scopeItems = Contract::getDefaultScopeItems();

        return view('agreements.show', compact('contract', 'isNurse', 'isPatient', 'scopeItems'));
    }

    /**
     * Update (save draft) the DSA.
     * Resets signatures if content changed.
     */
    public function update(Request $request, Contract $contract)
    {
        $user = Auth::user();
        $this->authorizeAssignment($contract->assignment, $user);

        // Block updates on fully signed contracts
        if ($contract->isLocked()) {
            return back()->with('error', 'This agreement is finalized and cannot be modified.');
        }

        $validated = $request->validate([
            'scope_of_work' => 'nullable|array',
            'negotiated_rate' => 'nullable|numeric|min:0',
            'rate_period' => 'nullable|in:hourly,daily,live_in',
            'shift_start' => 'nullable|string',
            'shift_end' => 'nullable|string',
            'shift_days' => 'nullable|array',
            'custom_clauses' => 'nullable|string|max:5000',
        ]);

        // Build scope of work (checkboxes → true/false map)
        $allScopeKeys = array_keys(Contract::getDefaultScopeItems());
        $scopeOfWork = [];
        foreach ($allScopeKeys as $key) {
            $scopeOfWork[$key] = in_array($key, $validated['scope_of_work'] ?? []);
        }

        // Build shift schedule
        $shiftSchedule = [
            'start_time' => $validated['shift_start'] ?? '08:00',
            'end_time' => $validated['shift_end'] ?? '18:00',
            'days' => $validated['shift_days'] ?? [],
        ];

        // Check if content actually changed (to decide whether to reset signatures)
        $contentChanged = false;
        if ($contract->scope_of_work != $scopeOfWork)
            $contentChanged = true;
        if ($contract->negotiated_rate != ($validated['negotiated_rate'] ?? $contract->negotiated_rate))
            $contentChanged = true;
        if ($contract->rate_period != ($validated['rate_period'] ?? $contract->rate_period))
            $contentChanged = true;
        if ($contract->shift_schedule != $shiftSchedule)
            $contentChanged = true;
        if ($contract->custom_clauses != ($validated['custom_clauses'] ?? ''))
            $contentChanged = true;

        $updateData = [
            'scope_of_work' => $scopeOfWork,
            'negotiated_rate' => $validated['negotiated_rate'] ?? $contract->negotiated_rate,
            'rate_period' => $validated['rate_period'] ?? $contract->rate_period,
            'shift_schedule' => $shiftSchedule,
            'custom_clauses' => $validated['custom_clauses'] ?? '',
        ];

        // If content changed after someone signed, reset signatures
        if ($contentChanged && $contract->status !== 'draft') {
            $updateData['status'] = 'draft';
            $updateData['nurse_signature_date'] = null;
            $updateData['patient_signature_date'] = null;
            $updateData['nurse_ip'] = null;
            $updateData['patient_ip'] = null;

            $contract->update($updateData);
            return back()->with('warning', 'Terms updated. Signatures have been reset — both parties must re-sign.');
        }

        $contract->update($updateData);
        return back()->with('success', 'Draft saved successfully.');
    }

    /**
     * Sign the DSA as the current user.
     */
    public function sign(Request $request, Contract $contract)
    {
        $user = Auth::user();
        $this->authorizeAssignment($contract->assignment, $user);

        if ($contract->isLocked()) {
            return back()->with('error', 'This agreement is already fully signed.');
        }

        $ip = $request->ip();
        $isNurse = $user->isNurse();
        $isPatient = $user->isPatient();

        if ($isNurse) {
            // Nurse signs
            if ($contract->nurse_signature_date) {
                return back()->with('error', 'You have already signed this agreement.');
            }

            $updateData = [
                'nurse_signature_date' => now(),
                'nurse_ip' => $ip,
            ];

            // If patient already signed, mark as fully signed
            if ($contract->patient_signature_date) {
                $updateData['status'] = 'fully_signed';
            } else {
                $updateData['status'] = 'nurse_signed';
            }

            $contract->update($updateData);
            return back()->with('success', 'You have signed the agreement. Waiting for patient confirmation.');
        }

        if ($isPatient) {
            // Patient signs
            if ($contract->patient_signature_date) {
                return back()->with('error', 'You have already signed this agreement.');
            }

            $updateData = [
                'patient_signature_date' => now(),
                'patient_ip' => $ip,
            ];

            // If nurse already signed, mark as fully signed
            if ($contract->nurse_signature_date) {
                $updateData['status'] = 'fully_signed';
            } else {
                // Patient signed first — custom state (still treat as nurse_signed inverse)
                $updateData['status'] = 'draft';
            }

            $contract->update($updateData);

            if ($updateData['status'] === 'fully_signed') {
                return back()->with('success', 'Agreement fully signed! You can now download the official PDF.');
            }

            return back()->with('success', 'You have signed the agreement. Waiting for nurse confirmation.');
        }

        abort(403, 'Unauthorized.');
    }

    /**
     * Download the signed DSA as a legal-style PDF.
     */
    public function downloadPdf(Contract $contract)
    {
        $user = Auth::user();
        $this->authorizeAssignment($contract->assignment, $user);

        if (!$contract->isFullySigned()) {
            return back()->with('error', 'PDF can only be downloaded after both parties have signed.');
        }

        $contract->load(['assignment.nurseProfile.user', 'assignment.patientProfile.user']);

        $scopeItems = Contract::getDefaultScopeItems();

        $pdf = Pdf::loadView('agreements.pdf', [
            'contract' => $contract,
            'assignment' => $contract->assignment,
            'nurse' => $contract->assignment->nurseProfile,
            'patient' => $contract->assignment->patientProfile,
            'scopeItems' => $scopeItems,
            'generatedAt' => now()->format('F d, Y \a\t h:i A'),
        ]);

        $filename = $contract->agreement_uid . '_Service_Agreement.pdf';

        return $pdf->download($filename);
    }

    /**
     * Request to edit a signed/locked agreement.
     */
    public function requestEdit(Contract $contract)
    {
        $user = Auth::user();
        $this->authorizeAssignment($contract->assignment, $user);

        if (!$contract->canRequestEdit($user)) {
            return back()->with('error', 'You cannot request to edit this agreement at this time.');
        }

        $contract->update([
            'edit_request_by' => $user->id,
            'edit_request_at' => now(),
            'edit_request_status' => 'pending',
        ]);

        return back()->with('success', 'Edit request sent. Waiting for the other party to approve.');
    }

    /**
     * Approve an edit request (VOIDS SIGNATURES).
     */
    public function approveEdit(Contract $contract)
    {
        $user = Auth::user();
        $this->authorizeAssignment($contract->assignment, $user);

        if (!$contract->canApproveEdit($user)) {
            return back()->with('error', 'You are not authorized to approve this edit request.');
        }

        // VOID signatures and reset to draft
        $contract->update([
            'status' => 'draft',
            'nurse_signature_date' => null,
            'patient_signature_date' => null,
            'nurse_ip' => null,
            'patient_ip' => null,
            'edit_request_by' => null,
            'edit_request_at' => null,
            'edit_request_status' => null,
        ]);

        return back()->with('warning', 'Agreement unlocked! Signatures have been voided. You can now make changes.');
    }

    /**
     * Reject an edit request.
     */
    public function rejectEdit(Contract $contract)
    {
        $user = Auth::user();
        $this->authorizeAssignment($contract->assignment, $user);

        if (!$contract->canApproveEdit($user)) {
            return back()->with('error', 'You are not authorized to act on this request.');
        }

        $contract->update([
            'edit_request_status' => 'rejected',
        ]);

        return back()->with('success', 'Edit request rejected. The agreement remains locked.');
    }

    /**
     * Verify the user belongs to the given assignment.
     */
    private function authorizeAssignment(Assignment $assignment, $user): void
    {
        $nurseProfile = $user->nurseProfile;
        $patientProfile = $user->patientProfile;

        $isNurse = $nurseProfile && $assignment->nurse_profile_id === $nurseProfile->id;
        $isPatient = $patientProfile && $assignment->patient_profile_id === $patientProfile->id;

        if (!$isNurse && !$isPatient) {
            abort(403, 'You are not authorized to access this agreement.');
        }
    }
}
