<?php

namespace App\Services;

use App\Models\NurseProfile;
use App\Models\PatientProfile;

/**
 * MatchingService - Simple Additive Weighting (SAW) Algorithm
 * 
 * Calculates compatibility scores between patients and nurses using
 * a weighted multi-criteria approach with normalized scores.
 */
class MatchingService
{
    // SAW Algorithm Weights (must sum to 1.0)
    private const WEIGHT_SPECIALIZATION = 0.35;  // 35% - Most critical for quality care
    private const WEIGHT_LOCATION = 0.30;        // 30% - Essential for logistics
    private const WEIGHT_BUDGET = 0.20;          // 20% - Important but negotiable
    private const WEIGHT_AVAILABILITY = 0.10;    // 10% - Can be adjusted
    private const WEIGHT_VERIFICATION = 0.05;    // 5% - Quality indicator

    /**
     * Calculate match percentage between a patient and a nurse using SAW algorithm
     * 
     * @param PatientProfile $patient
     * @param NurseProfile $nurse
     * @return int Match percentage (30-100)
     */
    /**
     * Calculate match percentage between a patient and a nurse using SAW algorithm
     * 
     * @param PatientProfile $patient
     * @param NurseProfile $nurse
     * @return int Match percentage (30-100)
     */
    public function calculatePatientNurseMatch(PatientProfile $patient, NurseProfile $nurse): int
    {
        $result = $this->calculateMatchWithInsights($patient, $nurse);
        return $result['score'];
    }

    /**
     * Calculate match percentage with detailed insights
     * 
     * @param PatientProfile $patient
     * @param NurseProfile $nurse
     * @return array ['score' => int, 'breakdown' => array]
     */
    public function calculateMatchWithInsights(PatientProfile $patient, NurseProfile $nurse): array
    {
        // Calculate normalized scores (0-1) for each criterion
        $scores = [
            'specialization' => $this->normalizeSpecializationScore($patient, $nurse),
            'location' => $this->normalizeLocationScore($patient, $nurse),
            'budget' => $this->normalizeBudgetScore($patient, $nurse),
            'availability' => $this->normalizeAvailabilityScore($patient, $nurse),
            'verification' => $this->normalizeVerificationScore($nurse),
        ];

        // SAW Formula: Σ(criterion_score × weight)
        $finalScore =
            ($scores['specialization'] * self::WEIGHT_SPECIALIZATION) +
            ($scores['location'] * self::WEIGHT_LOCATION) +
            ($scores['budget'] * self::WEIGHT_BUDGET) +
            ($scores['availability'] * self::WEIGHT_AVAILABILITY) +
            ($scores['verification'] * self::WEIGHT_VERIFICATION);

        // Convert to percentage (0-100) and ensure reasonable range (30-100)
        $percentage = max(30, min(100, round($finalScore * 100)));

        // Generate insights
        $insights = [
            'specialization' => [
                'score' => round($scores['specialization'] * 100),
                'weight' => self::WEIGHT_SPECIALIZATION * 100,
                'label' => 'Medical Compatibility',
                'description' => $this->getSpecializationInsight($scores['specialization'], $patient, $nurse)
            ],
            'location' => [
                'score' => round($scores['location'] * 100),
                'weight' => self::WEIGHT_LOCATION * 100,
                'label' => 'Geospatial Proximity',
                'description' => $this->getLocationInsight($scores['location'], $patient, $nurse)
            ],
            'budget' => [
                'score' => round($scores['budget'] * 100),
                'weight' => self::WEIGHT_BUDGET * 100,
                'label' => 'Financial Alignment',
                'description' => $this->getBudgetInsight($scores['budget'])
            ],
            'availability' => [
                'score' => round($scores['availability'] * 100),
                'weight' => self::WEIGHT_AVAILABILITY * 100,
                'label' => 'Availability',
                'description' => $this->getAvailabilityInsight($scores['availability'])
            ],
            'verification' => [
                'score' => round($scores['verification'] * 100),
                'weight' => self::WEIGHT_VERIFICATION * 100,
                'label' => 'Trust & Quality',
                'description' => $this->getVerificationInsight($scores['verification'])
            ],
        ];

        return [
            'score' => (int) $percentage,
            'breakdown' => $insights
        ];
    }

    /**
     * Calculate match percentage between a nurse and a patient
     * 
     * @param NurseProfile $nurse
     * @param PatientProfile $patient
     * @return int Match percentage (30-100)
     */
    public function calculateNursePatientMatch(NurseProfile $nurse, PatientProfile $patient): int
    {
        $result = $this->calculateNursePatientMatchWithInsights($nurse, $patient);
        return $result['score'];
    }

    /**
     * Calculate match percentage with detailed insights for Nurse perspective
     * 
     * @param NurseProfile $nurse
     * @param PatientProfile $patient
     * @return array ['score' => int, 'breakdown' => array]
     */
    public function calculateNursePatientMatchWithInsights(NurseProfile $nurse, PatientProfile $patient): array
    {
        // Calculate normalized scores (0-1) for each criterion
        // Note: We use the same normalization logic as patient-nurse match
        $scores = [
            'specialization' => $this->normalizeSpecializationScore($patient, $nurse),
            'location' => $this->normalizeLocationScore($patient, $nurse),
            'budget' => $this->normalizeBudgetScore($patient, $nurse),
            'availability' => $this->normalizeAvailabilityScore($patient, $nurse),
            'verification' => $this->normalizeVerificationScore($nurse), // Self-verification helps match
        ];

        // SAW Formula: Σ(criterion_score × weight)
        $finalScore =
            ($scores['specialization'] * self::WEIGHT_SPECIALIZATION) +
            ($scores['location'] * self::WEIGHT_LOCATION) +
            ($scores['budget'] * self::WEIGHT_BUDGET) +
            ($scores['availability'] * self::WEIGHT_AVAILABILITY) +
            ($scores['verification'] * self::WEIGHT_VERIFICATION);

        // Convert to percentage (0-100) and ensure reasonable range (30-100)
        $percentage = max(30, min(100, round($finalScore * 100)));

        // Generate insights from Nurse Perspective
        $insights = [
            'specialization' => [
                'score' => round($scores['specialization'] * 100),
                'weight' => self::WEIGHT_SPECIALIZATION * 100,
                'label' => 'Medical Match',
                'description' => $this->getNurseSpecializationInsight($scores['specialization'], $patient)
            ],
            'location' => [
                'score' => round($scores['location'] * 100),
                'weight' => self::WEIGHT_LOCATION * 100,
                'label' => 'Location',
                'description' => $this->getNurseLocationInsight($scores['location'], $patient)
            ],
            'budget' => [
                'score' => round($scores['budget'] * 100),
                'weight' => self::WEIGHT_BUDGET * 100,
                'label' => 'Budget Fit',
                'description' => $this->getNurseBudgetInsight($scores['budget'])
            ],
            'availability' => [
                'score' => round($scores['availability'] * 100),
                'weight' => self::WEIGHT_AVAILABILITY * 100,
                'label' => 'Urgency',
                'description' => $this->getNurseAvailabilityInsight($scores['availability'], $patient)
            ],
            'verification' => [
                'score' => round($scores['verification'] * 100),
                'weight' => self::WEIGHT_VERIFICATION * 100,
                'label' => 'Profile Strength',
                'description' => "Your verified status boosts this match."
            ],
        ];

        return [
            'score' => (int) $percentage,
            'breakdown' => $insights
        ];
    }

    /**
     * Normalize specialization match score (0-1)
     * 
     * @param PatientProfile $patient
     * @param NurseProfile $nurse
     * @return float Normalized score (0.0 = no match, 1.0 = perfect match)
     */
    private function normalizeSpecializationScore(PatientProfile $patient, NurseProfile $nurse): float
    {
        // If patient has no need category or nurse has no specializations, return neutral
        if (empty($patient->primary_need_category)) {
            return 0.5; // Neutral when patient need is unknown
        }

        if (!$nurse->specializations || !is_array($nurse->specializations) || count($nurse->specializations) === 0) {
            return 0.3; // Lower score for nurses without specializations
        }

        $patientNeed = strtolower($patient->primary_need_category);

        // Check for exact or related specialization match
        foreach ($nurse->specializations as $specialization) {
            $spec = strtolower($specialization);

            // Perfect match - exact substring match
            if (str_contains($patientNeed, $spec) || str_contains($spec, $patientNeed)) {
                return 1.0;
            }

            // Good match - related specialization
            if ($this->isRelatedSpecialization($patientNeed, $spec)) {
                return 0.85;
            }
        }

        // No match found
        return 0.0;
    }

    /**
     * Normalize location match score (0-1)
     * 
     * @param PatientProfile $patient
     * @param NurseProfile $nurse
     * @return float Normalized score (0.0 = different state, 1.0 = same city)
     */
    private function normalizeLocationScore(PatientProfile $patient, NurseProfile $nurse): float
    {
        // If both have city data
        if (!empty($patient->city) && !empty($nurse->city)) {
            if ($patient->city === $nurse->city) {
                return 1.0; // Perfect match - same city
            }

            // Check state if cities don't match
            if (!empty($patient->state) && !empty($nurse->state)) {
                if ($patient->state === $nurse->state) {
                    return 0.6; // Good match - same state, different city
                } else {
                    return 0.0; // Different state
                }
            }

            return 0.3; // Different cities, state unknown
        }

        // If only state data is available
        if (!empty($patient->state) && !empty($nurse->state)) {
            if ($patient->state === $nurse->state) {
                return 0.6; // Same state
            } else {
                return 0.0; // Different state
            }
        }

        // Insufficient location data
        return 0.5; // Neutral when location is unknown
    }

    /**
     * Normalize budget match score (0-1)
     * 
     * @param PatientProfile $patient
     * @param NurseProfile $nurse
     * @return float Normalized score (0.0 = out of budget, 1.0 = easily affordable)
     */
    private function normalizeBudgetScore(PatientProfile $patient, NurseProfile $nurse): float
    {
        $patientMaxBudget = (float) ($patient->budget_max_rate ?? 0);
        $nurseMinRate = (float) ($nurse->base_rate_hourly_min ?? 0);

        // If either budget is missing, return neutral
        if ($patientMaxBudget <= 0 || $nurseMinRate <= 0) {
            return 0.5; // Neutral when budget is unknown
        }

        // Calculate budget ratio
        $ratio = $patientMaxBudget / $nurseMinRate;

        if ($ratio >= 1.2) {
            return 1.0; // Patient can easily afford nurse (20% buffer)
        } elseif ($ratio >= 1.0) {
            return 0.9; // Patient can afford nurse
        } elseif ($ratio >= 0.9) {
            return 0.7; // Very close to budget (within 10%)
        } elseif ($ratio >= 0.8) {
            return 0.5; // Close to budget (within 20%)
        } elseif ($ratio >= 0.6) {
            return 0.3; // Somewhat close (within 40%)
        } else {
            return 0.0; // Significantly out of budget
        }
    }

    /**
     * Normalize availability match score (0-1)
     * 
     * @param PatientProfile $patient
     * @param NurseProfile $nurse
     * @return float Normalized score (0.0 = nurse not active, 1.0 = perfect availability match)
     */
    private function normalizeAvailabilityScore(PatientProfile $patient, NurseProfile $nurse): float
    {
        // Nurse must be active to have any availability score
        if (!$nurse->is_active) {
            return 0.0;
        }

        // Check patient urgency level
        $urgency = $patient->urgency_level ?? 'normal';

        if ($urgency === 'immediate') {
            return 1.0; // Active nurse + immediate need = perfect match
        } elseif ($urgency === 'within_week') {
            return 0.8; // Active nurse + soon = good match
        } elseif ($urgency === 'planning') {
            return 0.6; // Active nurse + planning = moderate match
        } else {
            return 0.7; // Active nurse + normal urgency
        }
    }

    /**
     * Normalize verification and rating score (0-1)
     * 
     * @param NurseProfile $nurse
     * @return float Normalized score (0.0 = not verified/no rating, 1.0 = verified + excellent rating)
     */
    private function normalizeVerificationScore(NurseProfile $nurse): float
    {
        $score = 0.0;

        // Verification contributes 60% of this score
        if ($nurse->is_verified) {
            $score += 0.6;
        }

        // Rating contributes 40% of this score
        $rating = (float) ($nurse->average_rating ?? 0);

        if ($rating >= 4.5) {
            $score += 0.4; // Excellent rating
        } elseif ($rating >= 4.0) {
            $score += 0.3; // Very good rating
        } elseif ($rating >= 3.5) {
            $score += 0.2; // Good rating
        } elseif ($rating >= 3.0) {
            $score += 0.1; // Acceptable rating
        }
        // Below 3.0 or no rating = 0 contribution

        return $score;
    }

    /**
     * Check if specialization is related to patient need
     * 
     * @param string $need
     * @param string $specialization
     * @return bool
     */
    private function isRelatedSpecialization(string $need, string $specialization): bool
    {
        $relatedPairs = [
            'elderly' => ['geriatric', 'elderly', 'senior', 'alzheimer', 'dementia'],
            'alzheimer' => ['alzheimer', 'dementia', 'memory', 'mental health', 'psychiatric', 'neurology', 'elderly'],
            'dementia' => ['alzheimer', 'dementia', 'memory', 'mental health', 'psychiatric', 'elderly'],
            'surgery' => ['post-surgery', 'surgical', 'recovery', 'orthopedic', 'rehabilitation', 'wound'],
            'diabetes' => ['diabetes', 'endocrinology', 'chronic disease', 'general', 'internal'],
            'hypertension' => ['cardiac', 'heart', 'cardiovascular', 'hypertension', 'general', 'internal', 'elderly'],
            'heart' => ['cardiac', 'heart', 'cardiovascular', 'hypertension'],
            'cancer' => ['oncology', 'cancer', 'palliative', 'hospice'],
            'stroke' => ['stroke', 'neuro', 'rehabilitation', 'physiotherapy'],
            'kidney' => ['dialysis', 'kidney', 'nephrology', 'renal'],
            'respiratory' => ['copd', 'asthma', 'respiratory', 'pneumonia', 'pulmonology'],
            'asthma' => ['asthma', 'respiratory', 'pulmonology', 'pediatrics', 'allergy'],
            'pneumonia' => ['pneumonia', 'respiratory', 'pulmonology', 'general'],
            'liver' => ['liver', 'gastroenterology', 'hepatic', 'internal', 'general'],
            'thyroid' => ['thyroid', 'endocrinology', 'hormonal', 'general'],
            'palliative' => ['palliative', 'hospice', 'end-of-life', 'pain management', 'oncology'],
            'wound' => ['wound', 'ulcer', 'bedsore', 'dermatology', 'surgery'],
            'ulcer' => ['ulcer', 'wound', 'dermatology', 'gastroenterology'],
            'bedsore' => ['bedsore', 'wound', 'dermatology', 'elderly'],
            'mental' => ['mental', 'psychiatric', 'depression', 'anxiety', 'counseling'],
            'depression' => ['depression', 'psychiatric', 'mental', 'counseling'],
            'mobility' => ['physiotherapy', 'rehabilitation', 'orthopedic', 'mobility', 'disability'],
            'fracture' => ['orthopedic', 'fracture', 'bone', 'rehabilitation', 'physiotherapy'],
            'spinal' => ['spinal', 'orthopedic', 'rehabilitation', 'neuro', 'physiotherapy'],
            'prostate' => ['urology', 'prostate', 'urological', 'mens health', 'elderly'],
            'epilepsy' => ['epilepsy', 'neuro', 'seizure'],
            'amputation' => ['amputation', 'orthopedic', 'rehabilitation', 'prosthetic', 'physiotherapy', 'wound'],
            'malnutrition' => ['nutrition', 'dietary', 'feeding', 'gastroenterology'],
            'incontinence' => ['urology', 'incontinence', 'personal care', 'elderly'],
            'sclerosis' => ['multiple sclerosis', 'neuro', 'rehabilitation', 'physiotherapy'],
            'blindness' => ['ophthalmology', 'vision', 'blindness', 'general', 'elderly'],
            'hearing' => ['audiology', 'ent', 'hearing', 'deaf', 'elderly'],
            'anemia' => ['anemia', 'hematology', 'nutrition', 'internal', 'general'],
            'pain' => ['pain management', 'palliative', 'anesthesiology'],
            'rehabilitation' => ['rehabilitation', 'physiotherapy', 'occupational'],
            'pediatric' => ['pediatric', 'neonatal', 'child', 'infant'],
            'neonatal' => ['neonatal', 'pediatric', 'maternity', 'infant'],
            'maternity' => ['maternity', 'obstetrics', 'midwifery', 'neonatal', 'women'],
            'infection' => ['infection', 'infectious', 'public health'],
            'sleep' => ['sleep', 'respiratory', 'pulmonology'],
            'allergy' => ['allergy', 'immunology', 'respiratory', 'dermatology'],
            'vascular' => ['vascular', 'cardiovascular', 'circulatory'],
            'rheumatology' => ['rheumatology', 'arthritis', 'orthopedic'],
            'urology' => ['urology', 'kidney', 'bladder', 'prostate'],
            'gastro' => ['gastroenterology', 'digestive', 'stomach', 'liver'],
            'endo' => ['endocrinology', 'hormone', 'diabetes', 'thyroid'],
            'derm' => ['dermatology', 'skin', 'wound'],
            'ortho' => ['orthopedic', 'bone', 'joint', 'fracture', 'spine'],
            'neuro' => ['neurology', 'brain', 'spine', 'nerve', 'stroke'],
        ];

        foreach ($relatedPairs as $condition => $specs) {
            if (str_contains($need, $condition)) {
                foreach ($specs as $relatedSpec) {
                    if (str_contains($specialization, $relatedSpec)) {
                        return true;
                    }
                }
            }
        }

        return false;
    }

    private function getSpecializationInsight(float $score, PatientProfile $patient, NurseProfile $nurse): string
    {
        if ($score >= 1.0)
            return "Perfect match for {$patient->primary_need_category}.";
        if ($score >= 0.85)
            return "Has related specialization expertise.";
        if ($score <= 0.3)
            return "General care coverage only.";
        return "Standard compatibility.";
    }

    private function getLocationInsight(float $score, PatientProfile $patient, NurseProfile $nurse): string
    {
        if ($score >= 1.0)
            return "Located in same city ({$nurse->city}).";
        if ($score >= 0.6)
            return "Located in same state ({$nurse->state}).";
        return "Outside preferred location.";
    }

    private function getBudgetInsight(float $score): string
    {
        if ($score >= 1.0)
            return "Well within your budget range.";
        if ($score >= 0.7)
            return "Matches your budget requirements.";
        if ($score <= 0.3)
            return "May exceed your budget preferences.";
        return "Comparable to your budget.";
    }

    private function getAvailabilityInsight(float $score): string
    {
        if ($score >= 0.9)
            return "Immediately available for care.";
        if ($score >= 0.7)
            return "Good availability for your timeline.";
        return "Standard availability.";
    }

    private function getVerificationInsight(float $score): string
    {
        if ($score >= 0.8)
            return "Highly rated and verified professional.";
        if ($score >= 0.6)
            return "Verified identity and credentials.";
        return "Standard profile status.";
    }



    // Nurse Perspective Helpers

    private function getNurseSpecializationInsight(float $score, PatientProfile $patient): string
    {
        if ($score >= 1.0)
            return "You are a perfect match for {$patient->primary_need_category}.";
        if ($score >= 0.85)
            return "You have relevant expertise for this patient.";
        if ($score <= 0.3)
            return "Patient needs general care coverage.";
        return "Standard compatibility.";
    }

    private function getNurseLocationInsight(float $score, PatientProfile $patient): string
    {
        if ($score >= 1.0)
            return "Patient is in your city ({$patient->city}).";
        if ($score >= 0.6)
            return "Patient is in your state ({$patient->state}).";
        return "Outside your primary location.";
    }

    private function getNurseBudgetInsight(float $score): string
    {
        if ($score >= 1.0)
            return "Patient budget covers your rate well.";
        if ($score >= 0.7)
            return "Patient budget matches your rate.";
        if ($score <= 0.3)
            return "Patient budget may be below your rate.";
        return "Comparable to your rate.";
    }

    private function getNurseAvailabilityInsight(float $score, PatientProfile $patient): string
    {
        $urgency = $patient->urgency_level ?? 'normal';
        if ($urgency === 'immediate')
            return "Immediate care needed - High priority.";
        if ($urgency === 'within_week')
            return "Care needed soon.";
        return "Standard care timeline.";
    }
}
