<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\NurseProfile;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class DiverseNurseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('en_IN');

        // Updated locations per user feedback
        $keralaLocations = [
            ['city' => 'Kollam', 'state' => 'Kerala', 'postal_code' => '691001'],
            ['city' => 'Kottayam', 'state' => 'Kerala', 'postal_code' => '686001'],
            ['city' => 'Kochi', 'state' => 'Kerala', 'postal_code' => '682001'],
            ['city' => 'Calicut', 'state' => 'Kerala', 'postal_code' => '673001'],
            ['city' => 'Thrissur', 'state' => 'Kerala', 'postal_code' => '680001'],
        ];

        $specializations = [
            'Elderly Care',
            'Post-Surgery',
            'Dementia Care',
            'Physiotherapy',
            'Diabetes Care',
            'Palliative Care',
            'Pediatric Care',
            'Cardiac Care'
        ];

        $profileHeadlines = [
            'Elderly Care' => ['Compassionate Geriatric Nurse', 'Experienced Elderly Care Specialist', 'Senior Care Professional'],
            'Post-Surgery' => ['Post-Op Recovery Specialist', 'Surgical Aftercare Nurse', 'Rehabilitation Support'],
            'Dementia Care' => ['Certified Dementia Practitioner', 'Memory Care Specialist', 'Alzheimers Care Nurse'],
            'Physiotherapy' => ['Rehab & Physio Nurse', 'Mobility Support Specialist', 'Physical Therapy Assistant'],
            'Diabetes Care' => ['Diabetes Management Nurse', 'Certified Diabetes Educator', 'Insulin & Diet Care'],
            'Palliative Care' => ['Hospice & Palliative Nurse', 'End-of-Life Care Specialist', 'Comfort Care Professional'],
            'Pediatric Care' => ['Pediatric Nurse Practitioner', 'Child Care Specialist', 'Infant Care Nurse'],
            'Cardiac Care' => ['Cardiac Care Nurse', 'Heart Health Specialist', 'Cardiology Nurse'],
        ];

        // Generate exactly 16 profiles as requested
        for ($i = 0; $i < 16; $i++) {
            $location = $keralaLocations[array_rand($keralaLocations)];
            $specialization = $specializations[array_rand($specializations)];
            $headline = $profileHeadlines[$specialization][array_rand($profileHeadlines[$specialization])];
            $gender = $faker->randomElement(['male', 'female']);
            $firstName = $faker->firstName($gender);
            $lastName = $faker->lastName;
            $email = strtolower($firstName . '.' . $lastName . rand(100, 999) . '@careconnect.com');

            $user = User::create([
                'name' => $firstName . ' ' . $lastName,
                'email' => $email,
                'password' => Hash::make('password123'),
                'role' => 'nurse',
            ]);

            NurseProfile::create([
                'user_id' => $user->id,
                'full_name' => $firstName . ' ' . $lastName,
                'phone_number' => $faker->phoneNumber,
                'profile_headline' => $headline,
                'written_bio' => $faker->paragraph(3),
                'specializations' => json_encode([$specialization, $specializations[array_rand($specializations)]]),
                'credentials_licenses' => json_encode(['RN', 'BLS', 'ACLS']),
                'address_line' => $faker->streetAddress,
                'city' => $location['city'],
                'state' => $location['state'],
                'postal_code' => $location['postal_code'],
                'base_rate_hourly_min' => rand(200, 500),
                'base_rate_hourly_max' => rand(550, 1000),
                'is_verified' => $faker->boolean(80),
                'is_active' => true,
                'average_rating' => $faker->randomFloat(1, 3.5, 5.0),
            ]);
        }

        $this->command->info('Created 16 diverse nurse profiles with Kerala locations and INR pricing.');
    }
}
