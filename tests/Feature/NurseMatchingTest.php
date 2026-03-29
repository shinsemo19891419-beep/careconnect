<?php

namespace Tests\Feature;

use App\Models\CareRequest;
use App\Models\NurseProfile;
use App\Models\PatientProfile;
use App\Models\User;
use App\Services\NurseMatchingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NurseMatchingTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_correctly_ranks_nurses(): void
    {
        // Create Patient
        $patientUser = User::factory()->create(['role' => 'patient']);
        $patient = PatientProfile::create([
            'user_id' => $patientUser->id,
            'patient_full_name' => 'John Doe',
            'date_of_birth' => '1950-01-01',
            'gender' => 'male',
            'primary_need_category' => 'Elderly Care',
            'urgency_level' => 'planning',
            'planned_start_date' => now()->addDays(2),
            'primary_language' => 'English',
            'medication_assistance_level' => 'self_managed',
            'mobility_level' => 'independent',
            'service_type' => 'full_time',
            'address_line' => '123 Main St',
            'city' => 'New York',
            'state' => 'NY',
            'postal_code' => '10001',
            'budget_rate_period' => 'hour',
            'nurse_gender_preference' => 'no_preference',
            'nurse_driver_license_pref' => 'not_needed',
        ]);

        // Create Care Request
        $careRequest = CareRequest::create([
            'patient_profile_id' => $patient->id,
            'care_type' => 'Elderly Care',
            'location' => 'New York, NY',
        ]);

        // Nurse 1: Perfect Match (Same city, skill match, high rating)
        $nurse1User = User::factory()->create(['role' => 'nurse']);
        $nurse1 = NurseProfile::create([
            'user_id' => $nurse1User->id,
            'specializations' => ['Elderly Care', 'Post-Surgery'],
            'service_type_preferences' => ['full_time'],
            'address_line' => '456 Elm St',
            'city' => 'New York',
            'state' => 'NY',
            'postal_code' => '10002',
            'availability_start_type' => 'immediately',
            'average_rating' => 5.0,
            'is_verified' => true,
            'is_active' => true,
        ]);

        // Nurse 2: Good Match (Same city, but low rating)
        $nurse2User = User::factory()->create(['role' => 'nurse']);
        $nurse2 = NurseProfile::create([
            'user_id' => $nurse2User->id,
            'specializations' => ['Elderly Care'],
            'service_type_preferences' => ['full_time'],
            'address_line' => '789 Oak St',
            'city' => 'New York',
            'state' => 'NY',
            'postal_code' => '10003',
            'availability_start_type' => 'immediately',
            'average_rating' => 3.0,
            'is_verified' => true,
            'is_active' => true,
        ]);

        // Nurse 3: Poor Match (Far away, different specialization)
        $nurse3User = User::factory()->create(['role' => 'nurse']);
        $nurse3 = NurseProfile::create([
            'user_id' => $nurse3User->id,
            'specializations' => ['Pediatric Care'],
            'service_type_preferences' => ['part_time'],
            'address_line' => '321 Pine St',
            'city' => 'Albany', // Far away
            'state' => 'NY',
            'postal_code' => '12207',
            'availability_start_type' => 'immediately',
            'average_rating' => 4.0,
            'is_verified' => true,
            'is_active' => true,
        ]);

        // Run Matching
        $service = new NurseMatchingService();
        $matches = $service->matchNurses($careRequest);

        // Verification
        $this->assertGreaterThan(0, $matches->count());

        // Nurse 1 should be first (Highest score)
        $this->assertEquals($nurse1->id, $matches->first()['nurse']->id);

        // Nurse 3 should be ranked lower or filtered out if distance is too far (default logic allows them but score is lower)
        // Check if Nurse 1 score > Nurse 2 score
        $nurse1Score = $matches->where('nurse.id', $nurse1->id)->first()['score'];
        $nurse2Score = $matches->where('nurse.id', $nurse2->id)->first()['score'];

        $this->assertGreaterThan($nurse2Score, $nurse1Score);
    }
}
