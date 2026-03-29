<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\MatchingService;
use App\Models\PatientProfile;
use App\Models\NurseProfile;

class MatchingServiceTest extends TestCase
{
    public function test_calculate_match_with_insights_returns_correct_structure()
    {
        $service = new MatchingService();
        $patient = new PatientProfile();
        $patient->primary_need_category = 'Alzheimer';
        $patient->city = 'New York';
        $patient->state = 'NY';
        $patient->setAttribute('budget_max_rate', 100);
        $patient->urgency_level = 'immediate';

        $nurse = new NurseProfile();
        $nurse->specializations = ['Alzheimer', 'Dementia'];
        $nurse->city = 'New York';
        $nurse->state = 'NY';
        $nurse->setAttribute('base_rate_hourly_min', 80);
        $nurse->is_active = true;
        $nurse->is_verified = true;
        $nurse->setAttribute('average_rating', 4.8);

        $result = $service->calculateMatchWithInsights($patient, $nurse);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('score', $result);
        $this->assertArrayHasKey('breakdown', $result);

        $breakdown = $result['breakdown'];
        $this->assertArrayHasKey('specialization', $breakdown);
        $this->assertArrayHasKey('location', $breakdown);
        $this->assertArrayHasKey('budget', $breakdown);
        $this->assertArrayHasKey('availability', $breakdown);
        $this->assertArrayHasKey('verification', $breakdown);

        // Check values for perfect match scenario
        $this->assertEquals(100, $breakdown['specialization']['score']);
        $this->assertEquals(100, $breakdown['location']['score']);
        $this->assertEquals(100, $breakdown['budget']['score']); // 100/80 = 1.25 > 1.2
    }

    public function test_insights_description_generation()
    {
        $service = new MatchingService();
        $patient = new PatientProfile();
        $patient->primary_need_category = 'Cancer';

        $nurse = new NurseProfile();
        $nurse->specializations = ['Oncology']; // Related to Cancer

        // Mock normalizeSpecializationScore logic being called internally
        // We are testing the output of calculateMatchWithInsights

        $result = $service->calculateMatchWithInsights($patient, $nurse);

        $this->assertStringContainsString('Perfect match', $result['breakdown']['specialization']['description']);
    }
}
