<?php

namespace App\Http\Controllers;

use App\Models\NurseProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class NurseProfileController extends Controller
{
    public function create()
    {
        if (Auth::user()->nurseProfile) {
            return redirect()->route('nurse.profile.my');
        }

        return view('nurse.profile.create');
    }

    public function store(Request $request)
    {
        // Initialize optional array fields if missing
        $request->merge([
            'specializations' => $request->input('specializations', []),
            'skills_checklist' => $request->input('skills_checklist', []),
            'languages' => $request->input('languages', []),
            'service_type_preferences' => $request->input('service_type_preferences', []),
            'availability_schedule' => $request->input('availability_schedule', []),
            'transportation_details' => $request->input('transportation_details', []),
            'contract_preferences' => $request->input('contract_preferences', []),
        ]);

        $validated = $request->validate([
            'full_name' => 'required|string|max:100',
            'phone_number' => 'required|string|max:20',
            'profile_picture' => 'nullable|image|max:2048',
            'profile_headline' => 'nullable|string|max:100',
            'written_bio' => 'nullable|string',
            'video_introduction_url' => 'nullable|url',
            'education_history' => 'nullable|array',
            'credentials_licenses' => 'nullable|array',
            'work_history' => 'nullable|array',
            'specializations' => 'nullable|array',
            'skills_checklist' => 'nullable|array',
            'languages' => 'nullable|array',
            'availability_start_type' => 'required|in:immediately,2_weeks_notice,custom',
            'custom_start_date' => 'nullable|date',
            'service_type_preferences' => 'nullable|array',
            'availability_schedule' => 'nullable|array',
            'address_line' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'max_travel_distance' => 'nullable|integer',
            'transportation_details' => 'nullable|array',
            'references_list' => 'nullable|array',
            'base_rate_hourly_min' => 'nullable|numeric',
            'base_rate_hourly_max' => 'nullable|numeric',
            'base_rate_daily_min' => 'nullable|numeric',
            'base_rate_daily_max' => 'nullable|numeric',
            'base_rate_live_in_min' => 'nullable|numeric',
            'base_rate_live_in_max' => 'nullable|numeric',
            'premium_rates' => 'nullable|array',
            'contract_preferences' => 'nullable|array',
        ]);

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('nurse_profiles', 'public');
            $validated['profile_picture'] = $path;
        }

        // Handle certificate uploads
        if ($request->hasFile('certificates')) {
            $certificates = [];
            foreach ($request->file('certificates') as $file) {
                $path = $file->store('nurse/certificates/' . Auth::id(), 'public');
                $certificates[] = $path;
            }
            $validated['credentials_licenses'] = array_merge(
                $validated['credentials_licenses'] ?? [],
                ['uploaded_files' => $certificates]
            );
        }

        $validated['user_id'] = Auth::id();

        $profile = NurseProfile::create($validated);

        return redirect()->route('nurse.profile.my')
            ->with('success', 'Nurse profile created successfully!');
    }

    // Removed - using my-profile page instead

    public function edit(NurseProfile $profile)
    {
        return view('nurse.profile.edit', ['nurseProfile' => $profile]);
    }

    /**
     * Display the specified resource (Public View).
     */
    public function show(NurseProfile $profile)
    {
        // Fetch current assignment status for the logged-in patient
        $currentAssignment = null;
        if (Auth::check() && Auth::user()->isPatient() && Auth::user()->patientProfile) {
            $currentAssignment = \App\Models\Assignment::where('patient_profile_id', Auth::user()->patientProfile->id)
                ->where('nurse_profile_id', $profile->id)
                ->whereIn('status', ['pending', 'active'])
                ->first();
        }

        // Fetch reviews
        $reviews = $profile->reviews()->with('patientProfile.user')->latest()->get();
        $averageRating = $reviews->avg('rating');

        // Using 'nurse.profile.public' view for patients/public 
        return view('nurse.profile.public', [
            'nurseProfile' => $profile,
            'currentAssignment' => $currentAssignment,
            'reviews' => $reviews,
            'averageRating' => $averageRating
        ]);
    }

    public function update(Request $request, NurseProfile $profile)
    {
        // Initialize optional array fields if missing
        $request->merge([
            'specializations' => $request->input('specializations', []),
            'skills_checklist' => $request->input('skills_checklist', []),
        ]);

        $validated = $request->validate([
            'profile_headline' => 'nullable|string|max:100',
            'written_bio' => 'nullable|string',
            'specializations' => 'nullable|array',
            'skills_checklist' => 'nullable|array',
            'base_rate_hourly_min' => 'nullable|numeric|min:0',
            'base_rate_hourly_max' => 'nullable|numeric|min:0',
        ]);

        $profile->update($validated);

        return redirect()->route('nurse.profile.my')
            ->with('success', 'Profile updated successfully!');
    }

    public function destroy(NurseProfile $profile)
    {
        // Delete profile picture if exists
        if ($profile->profile_picture && Storage::disk('public')->exists($profile->profile_picture)) {
            Storage::disk('public')->delete($profile->profile_picture);
        }

        $profile->delete();

        return redirect()->route('nurse.profile.create')
            ->with('success', 'Profile deleted successfully. You can create a new profile anytime.');
    }
}
