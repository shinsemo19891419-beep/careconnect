<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\NurseProfile;
use App\Models\PatientProfile;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class KeralaMassSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('en_IN');

        $keralaLocations = [
            'Thrissur',
            'Kochi',
            'Kollam',
            'Trivandrum',
            'Kottayam',
            'Kannur'
        ];

        // Specific Kerala/Indian Surnames to enhance authenticity
        $surnames = ['Menon', 'Nair', 'Verghese', 'Thomas', 'Mathew', 'Joseph', 'Pillai', 'Panicker', 'George', 'Kurian', 'Mani', 'Iyer', 'Nambiar'];

        $this->command->info('Starting Mass Seeding for Kerala Context...');

        // ----------------------------------------------------
        // 1. Create 30 Nurse Profiles
        // ----------------------------------------------------
        for ($i = 0; $i < 30; $i++) {
            $location = $keralaLocations[array_rand($keralaLocations)];
            $gender = $faker->randomElement(['male', 'female']);
            $firstName = $faker->firstName($gender);
            $lastName = $surnames[array_rand($surnames)];
            $fullName = "$firstName $lastName";
            $email = strtolower("nurse.$firstName.$lastName" . rand(100, 9999) . '@careconnect.com');

            $user = User::create([
                'name' => $fullName,
                'email' => $email,
                'password' => Hash::make('password123'),
                'role' => 'nurse',
                'phone' => $faker->phoneNumber,
                'location' => $location,
            ]);

            NurseProfile::create([
                'user_id' => $user->id,
                'full_name' => $fullName, // Mapped from requested fields
                'phone_number' => $user->phone,
                'profile_headline' => $this->getNurseHeadline($faker),
                'written_bio' => $this->getNurseBio($faker),
                'video_introduction_url' => 'https://example.com/video',
                'education_history' => [['degree' => 'BSc Nursing', 'institution' => 'Government Medical College, ' . $location, 'year' => rand(2010, 2023)]],
                'credentials_licenses' => ['RN', 'BLS', 'ACLS'],
                'work_history' => [['role' => 'Staff Nurse', 'hospital' => 'General Hospital ' . $location, 'years' => rand(1, 10)]],
                'specializations' => [$faker->randomElement(['Elderly Care', 'Pediatric Care', 'Post-Surgery', 'Cardiac Care'])],
                'skills_checklist' => ['Wound Dressing', 'IV Therapy', 'Medication Administration'],
                'languages' => ['English', 'Malayalam', 'Hindi'],
                'availability_start_type' => $faker->randomElement(['immediately', '2_weeks_notice', 'custom']),
                'custom_start_date' => $faker->date(),
                'service_type_preferences' => ['full_time', 'part_time'],
                'availability_schedule' => ['Monday' => '9-5', 'Tuesday' => '9-5'],
                'address_line' => $faker->streetAddress,
                'city' => $location,
                'state' => 'Kerala',
                'postal_code' => '68' . rand(1000, 9999),
                'max_travel_distance' => rand(10, 50),
                'transportation_details' => ['own_vehicle' => true],
                'background_check_status' => $faker->randomElement(['clear', 'pending']),
                'references_list' => ['Dr. ' . $faker->lastName => 'Senior Doctor'],
                'base_rate_hourly_min' => rand(200, 400),
                'base_rate_hourly_max' => rand(450, 800),
                'base_rate_daily_min' => rand(1500, 2500),
                'base_rate_daily_max' => rand(2600, 4000),
                'base_rate_live_in_min' => rand(25000, 35000),
                'base_rate_live_in_max' => rand(36000, 50000),
                'premium_rates' => ['holiday' => '1.5x'],
                'contract_preferences' => ['long_term'],
                'is_verified' => $faker->boolean(80),
                'is_active' => true,
                'average_rating' => $faker->randomFloat(1, 3.5, 5.0),
            ]);
        }
        $this->command->info('30 Nurse Accounts Created.');

        // ----------------------------------------------------
        // 2. Create 30 Patient Profiles
        // ----------------------------------------------------
        for ($i = 0; $i < 30; $i++) {
            $location = $keralaLocations[array_rand($keralaLocations)];
            $gender = $faker->randomElement(['male', 'female']);
            $firstName = $faker->firstName($gender);
            $lastName = $surnames[array_rand($surnames)];
            $fullName = "$firstName $lastName";
            $email = strtolower("patient.$firstName.$lastName" . rand(100, 9999) . '@careconnect.com');

            $user = User::create([
                'name' => $fullName,
                'email' => $email,
                'password' => Hash::make('password123'),
                'role' => 'patient',
                'phone' => $faker->phoneNumber,
                'location' => $location,
            ]);

            PatientProfile::create([
                'user_id' => $user->id,
                'patient_full_name' => $fullName,
                'relationship_to_patient' => 'Self',
                'date_of_birth' => $faker->date('Y-m-d', '1950-01-01'),
                'gender' => $gender == 'male' ? 'male' : 'female',
                'primary_need_category' => $faker->randomElement(['Elderly Care', 'Post-Surgery', 'Physiotherapy', 'Dementia Care']),
                'current_medications' => 'Paracetamol, Multivitamins',
                'allergies' => 'None',
                'primary_physician_name' => 'Dr. ' . $surnames[array_rand($surnames)],
                'primary_physician_contact' => $faker->phoneNumber,
                'recent_hospitalizations' => 'None',
                'urgency_level' => $faker->randomElement(['planning', 'urgent', 'immediate']),
                'planned_start_date' => $faker->date(),
                'primary_language' => 'Malayalam',
                'needs_translator' => false,
                'needs_sign_language' => false,
                'other_comm_needs' => null,
                'medication_assistance_level' => $faker->randomElement(['self_managed', 'reminders_only', 'full_administration']),
                'medication_details' => 'Daily twice',
                'mobility_level' => $faker->randomElement(['independent', 'cane_walker', 'wheelchair', 'bed_bound']),
                'mobility_assistance_needs' => ['transfer' => true],
                'service_type' => $faker->randomElement(['live_in', 'full_time', 'part_time', 'shift_based']),
                'part_time_hours_per_day' => rand(4, 8),
                'shift_preferences' => ['morning', 'day'],
                'address_line' => $faker->streetAddress,
                'city' => $location,
                'state' => 'Kerala',
                'postal_code' => '68' . rand(1000, 9999),
                'residence_type' => 'House',
                'parking_available' => true,
                'elevator_access' => false,
                'budget_min_rate' => rand(200, 300),
                'budget_max_rate' => rand(350, 600),
                'budget_rate_period' => 'hour',
                'nurse_gender_preference' => 'no_preference',
                'nurse_driver_license_pref' => 'not_needed',
                'is_active' => true,
                'qualification_id' => null,
                'description' => $this->getPatientDescription($faker),
                'emergency_contacts' => [['name' => 'Son', 'phone' => $faker->phoneNumber]],
            ]);
        }
        $this->command->info('30 Patient Accounts Created.');
    }

    private function getNurseHeadline($faker)
    {
        $headlines = [
            'Compassionate Elderly Care Nurse',
            'Experienced Surgical Recovery Nurse',
            'Certified Dementia Care Specialist',
            'Dedicated Pediatric Nurse',
            'Professional Home Care Nurse',
            'Registered Nurse with ICU Experience'
        ];
        return $faker->randomElement($headlines);
    }

    private function getNurseBio($faker)
    {
        $bios = [
            'I am a dedicated nurse with over 5 years of experience in elderly care. I am compassionate, patient, and skilled in checking vital signs, medication administration, and providing emotional support.',
            'Experienced in post-surgery rehabilitation and wound care. I speak Malayalam and English fluently and love helping patients recover in the comfort of their homes.',
            'A certified nurse specialist with a focus on dementia care. I understand the unique needs of memory care patients and provide a safe, supportive environment.',
            'Professional and reliable nurse available for full-time home care. I have experience with bed-bound patients and can assist with all daily living activities.',
            'Passionate about pediatric care and supporting families. I have a gentle approach and am trained in basic life support and first aid.',
            'I have a strong background in chronic disease management, including diabetes and hypertension. I help patients manage their conditions through monitoring and lifestyle support.'
        ];
        return $faker->randomElement($bios);
    }

    private function getPatientDescription($faker)
    {
        $descriptions = [
            'Looking for a caring nurse for my elderly mother who has mobility issues. She needs help with daily activities, hygiene, and medication management.',
            'I need a nurse for post-operative care following a hip replacement surgery. I am currently using a walker and need assistance with rehabilitation exercises.',
            'Seeking a patient and understanding nurse for full-time dementia care. My father needs supervision and help with feeding and dressing.',
            'I require a nurse to visit daily for wound dressing and vital sign monitoring. I am recovering from a recent surgery and need professional medical support.',
            'We are looking for a live-in nurse for our grandfather. He is independent but needs companionship and help with medication reminders and light housekeeping.',
            'I need assistance with night shifts. My mother is bed-bound and requires turning and monitoring throughout the night to prevent bedsores.'
        ];
        return $faker->randomElement($descriptions);
    }
}

