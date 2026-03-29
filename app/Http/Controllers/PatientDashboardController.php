<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\NurseProfile;
use App\Services\MatchingService;
use Illuminate\Http\Request;

class PatientDashboardController extends Controller
{
    protected $matchingService;

    public function __construct(MatchingService $matchingService)
    {
        $this->matchingService = $matchingService;
    }

    public function index(Request $request)
    {
        // Fetch all nurses - in a real app, this would use AI matching
        $query = User::where('role', 'nurse')
            ->with(['nurseProfile'])
            ->whereHas('nurseProfile');

        // Apply search filter if search term is provided
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;

            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                    ->orWhereHas('nurseProfile', function ($profileQuery) use ($searchTerm) {
                        $profileQuery->where('full_name', 'LIKE', "%{$searchTerm}%")
                            ->orWhere('profile_headline', 'LIKE', "%{$searchTerm}%")
                            ->orWhere('written_bio', 'LIKE', "%{$searchTerm}%")
                            ->orWhere('city', 'LIKE', "%{$searchTerm}%")
                            ->orWhere('state', 'LIKE', "%{$searchTerm}%");
                    });
            });
        }

        $nurses = $query->orderBy('created_at', 'desc')->paginate(16);

        // Check if matching action is requested
        $isMatching = $request->get('action') === 'match';

        // Calculate match percentage for each nurse
        $patientProfile = auth()->user()->patientProfile;

        if ($patientProfile) {
            foreach ($nurses as $nurse) {
                if ($nurse->nurseProfile) {
                    $matchData = $this->matchingService->calculateMatchWithInsights(
                        $patientProfile,
                        $nurse->nurseProfile
                    );
                    $nurse->matchPercentage = $matchData['score'];
                    $nurse->matchInsights = $matchData['breakdown'];
                } else {
                    $nurse->matchPercentage = 35; // Low match for nurses without profile
                }
            }

            // If matching is requested, sort by match percentage descending and take top 5
            if ($isMatching) {
                // Since we're paginating, this sort only affects the current page of results
                // In a production app, we would calculate matches in the database query or a separate service
                $nurses = $nurses->sortByDesc('matchPercentage')->take(5);
            }
        } else {
            // If patient has no profile, still show nurses with neutral score
            foreach ($nurses as $nurse) {
                $nurse->matchPercentage = 50; // Neutral score when patient has no profile
            }
        }

        // Dashboard Stats
        $stats = [
            'careStatus' => $patientProfile ? ucfirst($patientProfile->urgency_level ?? 'Normal') : 'Setup Profile',
            'healthRecordsCount' => $patientProfile ? $patientProfile->healthRecords()->count() : 0,
            'unreadMessagesCount' => auth()->user()->unreadMessagesCount(),
        ];

        // Fetch active assignments
        $activeAssignments = collect();
        $nurseInterestRequests = collect();

        if ($patientProfile) {
            $activeAssignments = $patientProfile->assignments()
                ->where('status', 'active')
                ->with('nurseProfile.user')
                ->latest()
                ->get();

            $nurseInterestRequests = $patientProfile->assignments()
                ->where('status', 'pending')
                ->where('requested_by', 'nurse')
                ->with('nurseProfile.user')
                ->latest()
                ->get();
        }

        return view('patient.dashboard', compact('nurses', 'stats', 'activeAssignments', 'nurseInterestRequests'));
    }
}
