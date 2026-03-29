<?php

namespace App\Http\Controllers;

use App\Models\PatientProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Gate;

class PatientProfileController extends Controller
{
    public function create()
    {
        // Check if user already has a profile
        if (Auth::user()->patientProfile) {
            return redirect()->route('patient.profile.show', ['patientProfile' => Auth::user()->patientProfile->id]);
        }

        return view('patient.profile.create');
    }

    public function store(Request $request)
    {
        // Handle boolean checkboxes not sending value when unchecked
        $request->merge([
            'needs_translator' => $request->has('needs_translator'),
            'needs_sign_language' => $request->has('needs_sign_language'),
            'parking_available' => $request->has('parking_available'),
            'elevator_access' => $request->has('elevator_access'),
        ]);

        // Fix: Ensure array fields are present (as empty array) if unchecked/missing
        if (!$request->has('shift_preferences')) {
            $request->merge(['shift_preferences' => []]);
        }
        if (!$request->has('mobility_assistance_needs')) {
            $request->merge(['mobility_assistance_needs' => []]);
        }
        if (!$request->has('emergency_contacts')) {
            $request->merge(['emergency_contacts' => []]);
        }

        $validated = $request->validate([
            'patient_full_name' => 'nullable|string|max:50',
            'relationship_to_patient' => 'nullable|string|max:50',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'primary_need_category' => 'required|string|max:100',
            'current_medications' => 'nullable|string',
            'allergies' => 'nullable|string',
            'primary_physician_name' => 'nullable|string|max:255',
            'primary_physician_contact' => 'nullable|string|max:50',
            'recent_hospitalizations' => 'nullable|string',
            'urgency_level' => 'required|in:immediate,urgent,planning',
            'planned_start_date' => 'nullable|date',
            'primary_language' => 'required|string|max:50',
            'needs_translator' => 'boolean',
            'needs_sign_language' => 'boolean',
            'other_comm_needs' => 'nullable|string',
            'medication_assistance_level' => 'required|in:self_managed,reminders_only,assistance_organization,full_administration',
            'medication_details' => 'nullable|string',
            'mobility_level' => 'required|in:independent,cane_walker,wheelchair,bed_bound',
            'mobility_assistance_needs' => 'nullable|array',
            'service_type' => 'required|in:live_in,full_time,part_time,shift_based',
            'part_time_hours_per_day' => 'nullable|integer',
            'shift_preferences' => 'nullable|array',
            'address_line' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'residence_type' => 'nullable|string|max:100',
            'parking_available' => 'boolean',
            'elevator_access' => 'boolean',
            'budget_min_rate' => 'nullable|numeric',
            'budget_max_rate' => 'nullable|numeric',
            'budget_rate_period' => 'required|in:hour,day,week,month',
            'nurse_gender_preference' => 'nullable|in:no_preference,female,male',
            'nurse_driver_license_pref' => 'nullable|in:required,preferred,not_needed',
            'qualification_id' => 'nullable|integer',
            'description' => 'nullable|string',
            'emergency_contacts' => 'nullable|array',
        ]);

        $validated['user_id'] = Auth::id();

        $profile = PatientProfile::create($validated);

        return redirect()->route('patient.profile.show', ['patientProfile' => $profile->id])
            ->with('success', 'Patient profile created successfully!');
    }

    public function show(PatientProfile $patientProfile)
    {
        // Gate::authorize('view', $patientProfile);
        return view('patient.profile.show', compact('patientProfile'));
    }

    public function edit(PatientProfile $patientProfile)
    {
        // Gate::authorize('update', $patientProfile);
        return view('patient.profile.edit', compact('patientProfile'));
    }

    public function update(Request $request, PatientProfile $patientProfile)
    {
        // Gate::authorize('update', $patientProfile);

        \Illuminate\Support\Facades\Log::info('Update Profile Request Data:', $request->all());

        // Handle boolean checkboxes not sending value when unchecked
        $request->merge([
            'needs_translator' => $request->has('needs_translator'),
            'needs_sign_language' => $request->has('needs_sign_language'),
            'parking_available' => $request->has('parking_available'),
            'elevator_access' => $request->has('elevator_access'),
        ]);

        // Fix: Ensure array fields are present (as empty array) if unchecked/missing
        if (!$request->has('shift_preferences')) {
            $request->merge(['shift_preferences' => []]);
        }
        if (!$request->has('mobility_assistance_needs')) {
            $request->merge(['mobility_assistance_needs' => []]);
        }
        if (!$request->has('emergency_contacts')) {
            $request->merge(['emergency_contacts' => []]);
        }

        $validated = $request->validate([
            'patient_full_name' => 'nullable|string|max:50',
            'relationship_to_patient' => 'nullable|string|max:50',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'primary_need_category' => 'required|string|max:100',
            'current_medications' => 'nullable|string',
            'allergies' => 'nullable|string',
            'primary_physician_name' => 'nullable|string|max:255',
            'primary_physician_contact' => 'nullable|string|max:50',
            'recent_hospitalizations' => 'nullable|string',
            'urgency_level' => 'required|in:immediate,urgent,planning',
            'planned_start_date' => 'nullable|date',
            'primary_language' => 'required|string|max:50',
            'needs_translator' => 'boolean',
            'needs_sign_language' => 'boolean',
            'other_comm_needs' => 'nullable|string',
            'medication_assistance_level' => 'required|in:self_managed,reminders_only,assistance_organization,full_administration',
            'medication_details' => 'nullable|string',
            'mobility_level' => 'required|in:independent,cane_walker,wheelchair,bed_bound',
            'mobility_assistance_needs' => 'nullable|array',
            'service_type' => 'required|in:live_in,full_time,part_time,shift_based',
            'part_time_hours_per_day' => 'nullable|integer',
            'shift_preferences' => 'nullable|array',
            'address_line' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'residence_type' => 'nullable|string|max:100',
            'parking_available' => 'boolean',
            'elevator_access' => 'boolean',
            'budget_min_rate' => 'nullable|numeric',
            'budget_max_rate' => 'nullable|numeric',
            'budget_rate_period' => 'required|in:hour,day,week,month',
            'nurse_gender_preference' => 'nullable|in:no_preference,female,male',
            'nurse_driver_license_pref' => 'nullable|in:required,preferred,not_needed',
            'qualification_id' => 'nullable|integer',
            'description' => 'nullable|string',
            'emergency_contacts' => 'nullable|array',
        ]);

        \Illuminate\Support\Facades\Log::info('Validated Data:', $validated);

        $updated = $patientProfile->update($validated);

        \Illuminate\Support\Facades\Log::info('Update Result:', ['success' => $updated, 'new_attributes' => $patientProfile->getChanges()]);

        return redirect()->route('patient.profile.show', ['patientProfile' => $patientProfile->id])
            ->with('success', 'Profile updated successfully!');
    }

    public function destroy(PatientProfile $patientProfile)
    {
        // Gate::authorize('delete', $patientProfile);

        $patientProfile->delete();

        return redirect()->route('patient.profile.create')
            ->with('success', 'Profile deleted successfully. You can now create a new profile.');
    }
}
