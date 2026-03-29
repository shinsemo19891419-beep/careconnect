<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\PatientProfile;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class DiversePatientSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('en_IN');

        $keralaLocations = [
            ['city' => 'Kollam', 'state' => 'Kerala', 'postal_code' => '691001'],
            ['city' => 'Kottayam', 'state' => 'Kerala', 'postal_code' => '686001'],
            ['city' => 'Kochi', 'state' => 'Kerala', 'postal_code' => '682001'],
            ['city' => 'Calicut', 'state' => 'Kerala', 'postal_code' => '673001'],
            ['city' => 'Thrissur', 'state' => 'Kerala', 'postal_code' => '680001'],
        ];

        $needs = [
            'Elderly Care',
            'Post-Surgery',
            'Dementia Care',
            'Physiotherapy',
            'Diabetes Management',
            'Paralysis Care',
            'Bed Ridden Care',
            'Palliative Care'
        ];

        // Generate 16 patients
        for ($i = 0; $i < 16; $i++) {
            $location = $keralaLocations[array_rand($keralaLocations)];
            $need = $needs[array_rand($needs)];
            $gender = $faker->randomElement(['male', 'female']);
            $firstName = $faker->firstName($gender);
            $lastName = $faker->lastName;
            $email = strtolower($firstName . '.' . $lastName . rand(100, 999) . '@careconnect.com');

            $user = User::create([
                'name' => $firstName . ' ' . $lastName,
                'email' => $email,
                'password' => Hash::make('password123'),
                'role' => 'patient',
            ]);

            PatientProfile::create([
                'user_id' => $user->id,
                'patient_full_name' => $firstName . ' ' . $lastName,
                'date_of_birth' => $faker->date('Y-m-d', '1960-01-01'),
                'gender' => $gender,
                'primary_need_category' => $need,
                'description' => $faker->paragraph(2),
                'mobility_level' => $faker->randomElement(['independent', 'cane_walker', 'wheelchair', 'bed_bound']),
                'service_type' => $faker->randomElement(['part_time', 'full_time', 'live_in', 'shift_based']),
                'urgency_level' => $faker->randomElement(['planning', 'urgent', 'immediate']),
                'primary_language' => 'English',
                'medication_assistance_level' => 'self_managed',
                'address_line' => $faker->streetAddress,
                'city' => $location['city'],
                'state' => $location['state'],
                'postal_code' => $location['postal_code'],
                'budget_rate_period' => 'hour',
                'budget_min_rate' => rand(150, 300),
                'budget_max_rate' => rand(350, 600),
                'is_active' => true,
            ]);
        }

        $this->command->info('Created 16 diverse patient profiles with Kerala locations and INR pricing.');
    }
}
