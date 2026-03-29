<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PatientProfile;
use App\Models\User;
use Faker\Factory as Faker;

class UpdateAllPatientProfilesSeeder extends Seeder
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

        $patients = PatientProfile::all();

        foreach ($patients as $profile) {
            $location = $keralaLocations[array_rand($keralaLocations)];
            $need = $needs[array_rand($needs)];
            $gender = $faker->randomElement(['male', 'female']);
            $firstName = $faker->firstName($gender);
            $lastName = $faker->lastName;

            // Update User name as well
            if ($profile->user) {
                $profile->user->update([
                    'name' => $firstName . ' ' . $lastName,
                ]);
            }

            $profile->update([
                'patient_full_name' => $firstName . ' ' . $lastName,
                'primary_need_category' => $need,
                'description' => $faker->paragraph(2),
                'address_line' => $faker->streetAddress,
                'city' => $location['city'],
                'state' => $location['state'],
                'postal_code' => $location['postal_code'],
                'budget_min_rate' => rand(150, 300),
                'budget_max_rate' => rand(350, 600),
                'is_active' => true,
            ]);
        }

        $this->command->info("Updated {$patients->count()} patient profiles with Indian context.");
    }
}
