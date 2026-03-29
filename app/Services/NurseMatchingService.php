<?php

namespace App\Services;

use App\Models\CareRequest;
use App\Models\NurseProfile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class NurseMatchingService
{
    /**
     * Match nurses to a care request using AI-based scoring
     */
    public function matchNurses(CareRequest $careRequest): Collection
    {
        $patientProfile = $careRequest->patientProfile;

        // Get eligible nurses
        $nurses = NurseProfile::query()
            ->where('is_active', true)
            ->where('is_verified', true)
            ->get()
            ->filter(function ($nurse) use ($patientProfile, $careRequest) {
                // Filter by distance
                $distance = $this->calculateDistance(
                    $patientProfile->city,
                    $patientProfile->state,
                    $nurse->city,
                    $nurse->state
                );

                if ($nurse->max_travel_distance && $distance > $nurse->max_travel_distance) {
                    return false;
                }

                // Filter by availability
                if (
                    $nurse->availability_start_type === 'custom' &&
                    $nurse->custom_start_date > $patientProfile->planned_start_date
                ) {
                    return false;
                }

                return true;
            })
            ->map(function ($nurse) use ($careRequest, $patientProfile) {
                return [
                    'nurse' => $nurse,
                    'score' => $this->calculateMatchScore($nurse, $careRequest, $patientProfile),
                    'distance' => $this->calculateDistance(
                        $patientProfile->city,
                        $patientProfile->state,
                        $nurse->city,
                        $nurse->state
                    ),
                ];
            })
            ->sortByDesc('score')
            ->take(10);

        return $nurses;
    }

    /**
     * Calculate match score (0-100)
     */
    private function calculateMatchScore(NurseProfile $nurse, CareRequest $careRequest, $patientProfile): float
    {
        $skillMatch = $this->calculateSkillMatch($nurse, $careRequest, $patientProfile);
        $distanceScore = $this->calculateDistanceScore($nurse, $patientProfile);
        $ratingScore = $nurse->average_rating / 5; // Normalize to 0-1
        $availabilityScore = $this->calculateAvailabilityScore($nurse, $patientProfile);

        // Weighted scoring
        $totalScore = (
            ($skillMatch * 0.35) +
            ($distanceScore * 0.25) +
            ($ratingScore * 0.25) +
            ($availabilityScore * 0.15)
        ) * 100;

        return round($totalScore, 2);
    }

    /**
     * Calculate skill match score (0-1)
     */
    private function calculateSkillMatch(NurseProfile $nurse, CareRequest $careRequest, $patientProfile): float
    {
        $score = 0;

        // 1. Specialization Match (High Weight)
        $need = $patientProfile->primary_need_category;
        $matches = false;

        // Direct match
        if ($nurse->specializations && in_array($need, $nurse->specializations)) {
            $score += 0.4;
            $matches = true;
        }
        // Related match
        else {
            $relatedSpecs = $this->getRelatedSpecializations($need);
            foreach ($relatedSpecs as $related) {
                if ($nurse->specializations && in_array($related, $nurse->specializations)) {
                    $score += 0.3; // Slightly lower score for related match
                    $matches = true;
                    break;
                }
            }
        }

        // 2. Service Type Match
        if ($nurse->service_type_preferences && in_array($patientProfile->service_type, $nurse->service_type_preferences)) {
            $score += 0.3;
        }

        // 3. Language Match
        if ($nurse->languages && in_array($patientProfile->primary_language, $nurse->languages)) {
            $score += 0.2;
        }

        // 4. Gender Preference
        if (
            $patientProfile->nurse_gender_preference === 'no_preference' ||
            ($nurse->user->gender ?? $nurse->gender) === $patientProfile->nurse_gender_preference
        ) {
            $score += 0.1;
        }

        return $score;
    }

    private function getRelatedSpecializations($need)
    {
        $map = [
            'Alzheimer\'s Disease' => ['Elderly Care', 'Psychiatric Care', 'Neurology'],
            'Hypertension' => ['General Care', 'Elderly Care', 'Cardiology'],
            'Liver Disease' => ['Gastroenterology', 'General Care'],
            'Fracture Recovery' => ['Orthopedic Care', 'Physiotherapy'],
            'Asthma' => ['Respiratory Care', 'General Care', 'Pediatrics'],
            'Blindness' => ['General Care', 'Elderly Care'],
            'Thyroid Disorder' => ['Endocrinology', 'General Care'],
            'Pneumonia Recovery' => ['Respiratory Care', 'Pulmonology', 'General Care'],
            'Prostate Issues' => ['Urology Care', 'Elderly Care'],
            'Anemia' => ['General Care', 'Internal Medicine'],
            'Hearing Loss' => ['Elderly Care', 'ENT'],
            'Spinal Injury' => ['Orthopedic Care', 'Physiotherapy', 'Neurology'],
            'Epilepsy' => ['Neurology', 'General Care'],
            'Depression' => ['Psychiatric Care', 'Mental Health'],
            'Amputation Care' => ['Orthopedic Care', 'Physiotherapy', 'Wound Care'],
            'Malnutrition' => ['Dietetics', 'General Care'],
            'Ulcer Care' => ['Wound Care', 'General Care', 'Dermatology'],
            'Incontinence' => ['Urology Care', 'Elderly Care'],
            'Multiple Sclerosis' => ['Neurology', 'Physiotherapy'],
            'Bedsore Treatment' => ['Wound Care', 'Dermatology', 'Elderly Care'],
            'Diabetes Care' => ['Endocrinology', 'General Care', 'Diabetology'],
            'Post-Surgery Care' => ['Surgical Care', 'Wound Care', 'General Care'],
            'Cancer Care' => ['Oncology', 'Palliative Care'],
        ];

        return $map[$need] ?? ['General Care'];
    }

    /**
     * Calculate distance score (0-1, closer is better)
     */
    private function calculateDistanceScore(NurseProfile $nurse, $patientProfile): float
    {
        $distance = $this->calculateDistance(
            $patientProfile->city,
            $patientProfile->state,
            $nurse->city,
            $nurse->state
        );

        // Normalize distance (assume max 100 km)
        $maxDistance = 100;
        $normalizedDistance = min($distance / $maxDistance, 1);

        return 1 - $normalizedDistance; // Invert so closer = higher score
    }

    /**
     * Calculate availability score (0-1)
     */
    private function calculateAvailabilityScore(NurseProfile $nurse, $patientProfile): float
    {
        if ($nurse->availability_start_type === 'immediately') {
            return 1.0;
        } elseif ($nurse->availability_start_type === '2_weeks_notice') {
            return 0.7;
        } elseif ($nurse->availability_start_type === 'custom') {
            if ($nurse->custom_start_date <= $patientProfile->planned_start_date) {
                return 0.8;
            }
            return 0.3;
        }

        return 0.5;
    }

    /**
     * Calculate distance between two locations (simplified)
     * In production, use a geocoding API like Google Maps
     */
    private function calculateDistance($city1, $state1, $city2, $state2): float
    {
        // Same city = 0 km
        if (strtolower($city1) === strtolower($city2) && strtolower($state1) === strtolower($state2)) {
            return 0;
        }

        // Same state = 30 km average
        if (strtolower($state1) === strtolower($state2)) {
            return 30;
        }

        // Different state = 150 km average
        return 150;
    }
}
