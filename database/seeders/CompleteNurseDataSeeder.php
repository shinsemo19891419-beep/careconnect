<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\NurseProfile;
use App\Models\User;
use Faker\Factory as Faker;

class CompleteNurseDataSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('en_IN');

        // Kerala cities for realistic Indian locations
        $keralaCities = ['Thiruvananthapuram', 'Kochi', 'Kozhikode', 'Thrissur', 'Kollam', 'Palakkad', 'Alappuzha', 'Kannur', 'Kottayam', 'Malappuram'];

        // Indian surnames
        $surnames = ['Kurian', 'Menon', 'Nair', 'Verghese', 'Thomas', 'Mathew', 'Joseph', 'Pillai', 'Panicker', 'George', 'Mani', 'Iyer', 'Nambiar', 'Kumar', 'Sharma'];

        // Professional headlines
        $headlines = [
            'Compassionate Elderly Care Specialist',
            'Experienced ICU Nurse',
            'Certified Pediatric Care Nurse',
            'Post-Surgery Rehabilitation Expert',
            'Dementia Care Specialist',
            'Professional Home Care Nurse',
            'Critical Care Nursing Professional',
            'Palliative Care Specialist',
            'Cardiac Care Nurse',
            'Registered Nurse with 10+ Years Experience'
        ];

        // Specializations
        $allSpecializations = ['Elderly Care', 'Pediatric Care', 'Post-Surgery', 'Cardiac Care', 'Dementia Care', 'ICU', 'Palliative Care', 'Wound Care', 'Diabetes Management', 'Physiotherapy Support'];

        // Credentials
        $allCredentials = ['RN', 'BLS', 'ACLS', 'PALS', 'CEN', 'CCRN', 'NRP'];

        // Skills
        $allSkills = ['Wound Dressing', 'IV Therapy', 'Medication Administration', 'Vital Signs Monitoring', 'Catheterization', 'Tracheostomy Care', 'Ventilator Management', 'Blood Sugar Monitoring', 'Injection Administration', 'Patient Mobility Assistance'];

        // Languages
        $languages = ['English', 'Malayalam', 'Hindi', 'Tamil', 'Kannada'];

        $this->command->info('Populating all nurse profiles with complete data...');

        $profiles = NurseProfile::with('user')->get();
        $count = 0;

        foreach ($profiles as $profile) {
            /** @var \App\Models\NurseProfile $profile */
            $user = $profile->user;
            if (!$user)
                continue;

            $gender = $faker->randomElement(['male', 'female']);
            $city = $faker->randomElement($keralaCities);

            // Generate realistic bio
            $yearsExp = rand(2, 15);
            $bio = "I am a dedicated and compassionate nurse with {$yearsExp} years of experience in professional healthcare. I specialize in providing high-quality patient care with a focus on comfort, dignity, and recovery. My approach combines clinical expertise with genuine empathy for patients and their families.";

            $profile->update([
                'full_name' => $profile->full_name ?: $user->name,
                'phone_number' => $profile->phone_number ?: '+91 ' . $faker->numerify('##########'),
                'profile_headline' => $faker->randomElement($headlines),
                'written_bio' => $bio,
                'video_introduction_url' => 'https://example.com/video/' . $profile->id,

                // Education
                'education_history' => [
                    [
                        'degree' => 'BSc Nursing',
                        'institution' => 'Government Medical College, ' . $city,
                        'year' => rand(2005, 2020)
                    ],
                    [
                        'degree' => 'Diploma in Critical Care Nursing',
                        'institution' => 'Kerala Nursing Council',
                        'year' => rand(2015, 2022)
                    ]
                ],

                // Credentials
                'credentials_licenses' => $faker->randomElements($allCredentials, rand(3, 5)),

                // Work History
                'work_history' => [
                    [
                        'role' => 'Staff Nurse',
                        'hospital' => 'General Hospital ' . $city,
                        'years' => rand(3, 8)
                    ],
                    [
                        'role' => 'Senior Nurse',
                        'hospital' => 'Medical College Hospital',
                        'years' => rand(2, 5)
                    ]
                ],

                // Specializations
                'specializations' => $faker->randomElements($allSpecializations, rand(2, 4)),

                // Skills
                'skills_checklist' => $faker->randomElements($allSkills, rand(5, 8)),

                // Languages
                'languages' => $faker->randomElements($languages, rand(2, 4)),

                // Availability
                'availability_start_type' => $faker->randomElement(['immediately', '2_weeks_notice', 'custom']),
                'custom_start_date' => $faker->dateTimeBetween('now', '+30 days')->format('Y-m-d'),
                'service_type_preferences' => $faker->randomElements(['full_time', 'part_time', 'live_in', 'shift_based'], rand(2, 3)),
                'availability_schedule' => [
                    'Monday' => '9:00 AM - 5:00 PM',
                    'Tuesday' => '9:00 AM - 5:00 PM',
                    'Wednesday' => '9:00 AM - 5:00 PM',
                    'Thursday' => '9:00 AM - 5:00 PM',
                    'Friday' => '9:00 AM - 5:00 PM',
                    'Saturday' => 'Available',
                ],

                // Location
                'address_line' => $faker->streetAddress,
                'city' => $city,
                'state' => 'Kerala',
                'postal_code' => '68' . $faker->numerify('####'),
                'max_travel_distance' => rand(10, 50),
                'transportation_details' => [
                    'own_vehicle' => $faker->boolean(70),
                    'vehicle_type' => $faker->randomElement(['Two-wheeler', 'Car', 'Public Transport'])
                ],

                // Verification
                'background_check_status' => $faker->randomElement(['clear', 'pending', 'not_submitted']),
                'references_list' => [
                    [
                        'name' => 'Dr. ' . $faker->lastName,
                        'position' => 'Senior Doctor',
                        'contact' => '+91 ' . $faker->numerify('##########')
                    ],
                    [
                        'name' => $faker->name,
                        'position' => 'Nursing Supervisor',
                        'contact' => '+91 ' . $faker->numerify('##########')
                    ]
                ],

                // Rates
                'base_rate_hourly_min' => rand(200, 400),
                'base_rate_hourly_max' => rand(450, 800),
                'base_rate_daily_min' => rand(1500, 2500),
                'base_rate_daily_max' => rand(2600, 4000),
                'base_rate_live_in_min' => rand(25000, 35000),
                'base_rate_live_in_max' => rand(36000, 50000),
                'premium_rates' => [
                    'holiday' => '1.5x',
                    'night_shift' => '1.3x',
                    'emergency' => '2x'
                ],
                'contract_preferences' => $faker->randomElements(['short_term', 'long_term', 'flexible'], rand(1, 2)),

                // Status
                'is_verified' => $faker->boolean(80),
                'is_active' => true,
                'average_rating' => $faker->randomFloat(1, 3.5, 5.0),
            ]);

            $count++;
            $this->command->info("Updated profile {$count}: {$profile->full_name} ({$city})");
        }

        $this->command->info("\n✅ Successfully populated {$count} nurse profiles with complete data!");
        $this->command->info("All fields including education, work history, credentials, skills, rates, and availability have been filled.");
    }
}
