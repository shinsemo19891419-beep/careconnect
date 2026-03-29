<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\MatchingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NurseDashboardController extends Controller
{
    protected $matchingService;

    public function __construct(MatchingService $matchingService)
    {
        $this->matchingService = $matchingService;
    }

    public function index(Request $request)
    {
        // Fetch all registered patients with their profiles
        $query = User::where('role', 'patient')
            ->with(['patientProfile']);

        // Apply search filter if search term is provided
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;

            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                    ->orWhereHas('patientProfile', function ($profileQuery) use ($searchTerm) {
                        $profileQuery->where('patient_full_name', 'LIKE', "%{$searchTerm}%")
                            ->orWhere('primary_need_category', 'LIKE', "%{$searchTerm}%")
                            ->orWhere('city', 'LIKE', "%{$searchTerm}%")
                            ->orWhere('state', 'LIKE', "%{$searchTerm}%")
                            ->orWhere('service_type', 'LIKE', "%{$searchTerm}%")
                            ->orWhere('description', 'LIKE', "%{$searchTerm}%");
                    });
            });
        }

        $patients = $query->orderBy('created_at', 'desc')->paginate(16); // Show 16 latest profiles per page

        // Check if matching action is requested
        $isMatching = $request->get('action') === 'match';

        // Calculate match percentage for each patient
        $nurseProfile = auth()->user()->nurseProfile;

        if ($nurseProfile) {
            foreach ($patients as $patient) {
                if ($patient->patientProfile) {
                    $matchData = $this->matchingService->calculateNursePatientMatchWithInsights(
                        $nurseProfile,
                        $patient->patientProfile
                    );
                    $patient->matchPercentage = $matchData['score'];
                    $patient->matchInsights = $matchData['breakdown'];
                } else {
                    $patient->matchPercentage = 35; // Low match for patients without profile
                }
            }

            // If matching is requested, sort by match percentage descending
            if ($isMatching) {
                // Determine the number of items to show. 
                // If it's a match action, we might want to show a specific number or keep pagination.
                // For simplicity and consistency with patient dashboard, we'll sort the current paginated results 
                // OR we should ideally sort before pagination if possible, but matching logic is complex and done in code.
                // Given the existing pattern in PatientDashboardController, we sort the collection.
                $patients = $patients->sortByDesc('matchPercentage')->take(5);
            }
        } else {
            // If nurse has no profile, still calculate based on patient data (neutral)
            foreach ($patients as $patient) {
                $patient->matchPercentage = 50; // Neutral score when nurse has no profile
            }
        }

        // Dashboard Stats
        $stats = [
            'averageRating' => $nurseProfile ? number_format($nurseProfile->average_rating ?? 0, 1) : '0.0',
            'unreadMessagesCount' => auth()->user()->unreadMessagesCount(),
            'isVerified' => $nurseProfile ? $nurseProfile->is_verified : false,
        ];

        // Fetch pending assignment requests
        $pendingAssignments = collect();
        if ($nurseProfile) {
            $pendingAssignments = $nurseProfile->assignments()
                ->where('status', 'pending')
                ->with('patientProfile.user')
                ->latest()
                ->get();
        }

        // Fetch active assignments
        $activeAssignments = collect();
        if ($nurseProfile) {
            $activeAssignments = $nurseProfile->assignments()
                ->where('status', 'active')
                ->with('patientProfile.user')
                ->latest()
                ->get();

            // Fetch existing assignment statuses for each displayed patient
            $nurseAssignments = \App\Models\Assignment::where('nurse_profile_id', $nurseProfile->id)
                ->whereIn('status', ['pending', 'active'])
                ->pluck('status', 'patient_profile_id');

            foreach ($patients as $patient) {
                if ($patient->patientProfile) {
                    $patient->assignmentStatus = $nurseAssignments[$patient->patientProfile->id] ?? null;
                }
            }
        }

        return view('nurse.dashboard', compact('patients', 'stats', 'pendingAssignments', 'activeAssignments'));
    }

    public function showPatient(\App\Models\PatientProfile $patientProfile)
    {
        $currentAssignment = null;
        $nurseProfile = auth()->user()->nurseProfile;

        if ($nurseProfile) {
            $currentAssignment = \App\Models\Assignment::where('nurse_profile_id', $nurseProfile->id)
                ->where('patient_profile_id', $patientProfile->id)
                ->whereIn('status', ['pending', 'active'])
                ->first();
        }

        return view('nurse.patient-view', compact('patientProfile', 'currentAssignment'));
    }
}
