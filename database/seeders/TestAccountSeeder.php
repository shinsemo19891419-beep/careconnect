<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\PatientProfile;

class TestAccountSeeder extends Seeder
{
    public function run(): void
    {
        // Create the test patient account
        $user = User::updateOrCreate(
            ['email' => 'patient.arun.thomas520@careconnect.com'],
            [
                'name' => 'Arun Thomas',
                'password' => Hash::make('password123'),
                'role' => 'patient',
                'phone' => '9876543210',
                'location' => 'Kochi',
                'last_login' => now(),
            ]
        );

        // Create patient profile
        PatientProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'patient_full_name' => 'Arun Thomas',
                'relationship_to_patient' => 'Self',
                'date_of_birth' => '1990-05-20',
                'gender' => 'male',
                'primary_need_category' => 'General Care',
                'primary_language' => 'English',
                'urgency_level' => 'planning',
                'medication_assistance_level' => 'reminders_only',
                'mobility_level' => 'independent',
                'service_type' => 'part_time',
                'part_time_hours_per_day' => 4,
                'address_line' => 'Test Address',
                'city' => 'Kochi',
                'state' => 'Kerala',
                'postal_code' => '682001',
                'budget_max_rate' => 500.00,
                'budget_rate_period' => 'hour',
                'nurse_gender_preference' => 'no_preference',
                'is_active' => true,
            ]
        );

        $this->command->info('Test account created successfully!');
        $this->command->info('Email: patient.arun.thomas520@careconnect.com');
        $this->command->info('Password: password123');
    }
}
