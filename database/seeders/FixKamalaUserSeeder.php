<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\PatientProfile;

class FixKamalaUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = 'kamala.devi@patient.com';

        $user = User::where('email', $email)->first();

        if ($user) {
            $user->password = Hash::make('password123');
            $user->save();
            $this->command->info("User password reset.");
        } else {
            $user = User::create([
                'name' => 'Kamala Devi',
                'email' => $email,
                'password' => Hash::make('password123'),
                'role' => 'patient',
                'phone' => '9888888888',
                'location' => 'Kochi',
                'last_login' => now(),
            ]);
            $this->command->info("User created.");
        }

        if (!$user->patientProfile) {
            PatientProfile::create([
                'user_id' => $user->id,
                'patient_full_name' => 'Kamala Devi',
                'relationship_to_patient' => 'Self',
                'date_of_birth' => '1955-05-15',
                'gender' => 'female',
                'primary_need_category' => 'Diabetes Care',
                'primary_language' => 'Malayalam',
                'urgency_level' => 'immediate',
                'medication_assistance_level' => 'reminders_only',
                'mobility_level' => 'cane_walker',
                'service_type' => 'part_time',
                'part_time_hours_per_day' => 4,
                'address_line' => '123 Temple Road',
                'city' => 'Kochi',
                'state' => 'Kerala',
                'postal_code' => '682001',
                'budget_max_rate' => 500.00,
                'budget_rate_period' => 'hour',
                'nurse_gender_preference' => 'female',
                'description' => 'Need help with insulin administration and daily care.',
                'emergency_contacts' => json_encode([
                    [
                        'name' => 'Ravi Devi',
                        'relation' => 'Son',
                        'phone' => '9999999999'
                    ]
                ]),
            ]);
            $this->command->info("Patient profile created.");
        } else {
            $this->command->info("Patient profile already exists.");
        }
    }
}
