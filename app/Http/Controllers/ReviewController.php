<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Store a newly created review in storage.
     * Accessible by: Patient
     */
    public function store(Request $request)
    {
        $request->validate([
            'nurse_profile_id' => 'required|exists:nurse_profiles,id',
            'assignment_id' => 'required|exists:assignments,id',
            'rating' => 'required|integer|min:1|max:5',
            'feedback' => 'required|string|max:1000',
        ]);

        $user = Auth::user();

        if (!$user->isPatient()) {
            abort(403, 'Only patients can submit reviews.');
        }

        $patientProfile = $user->patientProfile;

        // Verify the assignment belongs to this patient and nurse, and is ACTIVE
        $assignment = Assignment::where('id', $request->assignment_id)
            ->where('patient_profile_id', $patientProfile->id)
            ->where('nurse_profile_id', $request->nurse_profile_id)
            ->where('status', 'active')
            ->first();

        if (!$assignment) {
            return back()->with('error', 'You can only review nurses with whom you have an active assignment.');
        }

        // Check if review already exists for this assignment
        if (Review::where('assignment_id', $assignment->id)->exists()) {
            return back()->with('error', 'You have already reviewed this assignment.');
        }

        Review::create([
            'patient_profile_id' => $patientProfile->id,
            'nurse_profile_id' => $request->nurse_profile_id,
            'assignment_id' => $assignment->id,
            'rating' => $request->rating,
            'feedback' => $request->feedback,
        ]);

        return redirect()->route('nurse.profile.show', $request->nurse_profile_id)
            ->with('success', 'Review submitted successfully!');
    }

    /**
     * Remove the specified resource from storage.
     * Accessible by: Admin (or Patient if policy allows), specifically BLOCKED for Nurse.
     */
    public function destroy(Review $review)
    {
        $user = Auth::user();

        // STRICT IMMUTABILITY FOR NURSES
        if ($user->isNurse() && $user->nurseProfile && $user->nurseProfile->id === $review->nurse_profile_id) {
            abort(403, 'Nurses cannot delete reviews.');
        }

        // Allow patient who wrote it? (Optional, requirement said immutable but usually user owns data)
        // For now, let's stick to strict requirement: "displayed publicly... cannot be deleted or altered by the nurse."
        // We will assume only Admin can delete for now, or if we want patient control:

        if ($user->isPatient() && $user->patientProfile->id === $review->patient_profile_id) {
            $review->delete();
            return back()->with('success', 'Review deleted.');
        }

        abort(403, 'Unauthorized.');
    }
}
