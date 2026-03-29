<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\NurseProfile;
use App\Models\PatientProfile;
use Illuminate\Support\Facades\Hash;

class SampleProfilesSeeder extends Seeder
{
    public function run(): void
    {
        // Create Nurse Users and Profiles
        $nurses = [
            [
                'name' => 'Sarah Johnson',
                'email' => 'sarah.johnson@careconnect.com',
                'full_name' => 'Sarah Marie Johnson',
                'specialization' => 'Geriatric Care',
                'bio' => 'Compassionate nurse with over 8 years of experience in elderly care. Specialized in dementia and Alzheimer\'s care with a gentle, patient-centered approach.',
                'years_experience' => 8,
                'certifications' => 'RN, CNA, Dementia Care Specialist',
                'phone_number' => '555-0101',
                'city' => 'Kochi',
                'state' => 'Kerala',
                'postal_code' => '682001',
            ],
            [
                'name' => 'Michael Chen',
                'email' => 'michael.chen@careconnect.com',
                'full_name' => 'Michael Chen',
                'specialization' => 'Post-Surgery Recovery',
                'bio' => 'Experienced in post-operative care and rehabilitation. Dedicated to helping patients recover safely and comfortably in their homes.',
                'years_experience' => 6,
                'certifications' => 'RN, Surgical Care Certified',
                'phone_number' => '555-0102',
                'city' => 'Kollam',
                'state' => 'Kerala',
                'postal_code' => '691001',
            ],
            [
                'name' => 'Emily Rodriguez',
                'email' => 'emily.rodriguez@careconnect.com',
                'full_name' => 'Emily Rodriguez',
                'specialization' => 'Chronic Disease Management',
                'bio' => 'Skilled in managing chronic conditions including diabetes, heart disease, and respiratory issues. Patient advocate with excellent communication skills.',
                'years_experience' => 10,
                'certifications' => 'RN, BSN, Diabetes Educator',
                'phone_number' => '555-0103',
                'city' => 'Kottayam',
                'state' => 'Kerala',
                'postal_code' => '686001',
            ],
            [
                'name' => 'David Thompson',
                'email' => 'david.thompson@careconnect.com',
                'full_name' => 'David Thompson',
                'specialization' => 'Palliative Care',
                'bio' => 'Compassionate palliative care specialist focused on comfort and quality of life. Expert in pain management and end-of-life care.',
                'years_experience' => 12,
                'certifications' => 'RN, MSN, Palliative Care Certified',
                'phone_number' => '555-0104',
                'city' => 'Calicut',
                'state' => 'Kerala',
                'postal_code' => '673001',
            ],
            [
                'name' => 'Jennifer Lee',
                'email' => 'jennifer.lee@careconnect.com',
                'full_name' => 'Jennifer Lee',
                'specialization' => 'Home Health Care',
                'bio' => 'Versatile home health nurse with experience in wound care, medication management, and vital sign monitoring. Warm and professional caregiver.',
                'years_experience' => 7,
                'certifications' => 'RN, Home Health Certified',
                'phone_number' => '555-0105',
                'city' => 'Thrissur',
                'state' => 'Kerala',
                'postal_code' => '680001',
            ],
        ];

        foreach ($nurses as $nurseData) {
            $user = User::create([
                'name' => $nurseData['name'],
                'email' => $nurseData['email'],
                'password' => Hash::make('password123'),
                'role' => 'nurse',
            ]);

            $defaultImages = [
                'images/nurses/nurse1.png',
                'images/nurses/nurse2.png',
                'images/nurses/nurse3.png',
            ];
            $imageIndex = $user->id % count($defaultImages);

            NurseProfile::create([
                'user_id' => $user->id,
                'full_name' => $nurseData['full_name'],
                'phone_number' => $nurseData['phone_number'],
                'profile_picture' => $defaultImages[$imageIndex],
                'profile_headline' => $nurseData['specialization'],
                'written_bio' => $nurseData['bio'],
                'specializations' => [$nurseData['specialization']],
                'credentials_licenses' => [$nurseData['certifications']],
                'address_line' => '123 Main St',
                'city' => $nurseData['city'],
                'state' => $nurseData['state'],
                'postal_code' => $nurseData['postal_code'],
                'base_rate_hourly_min' => 25.00,
                'base_rate_hourly_max' => 45.00,
                'is_verified' => true,
                'is_active' => true,
                'average_rating' => rand(40, 50) / 10,
            ]);
        }

        // Create Patient Users and Profiles
        $patients = [
            [
                'name' => 'Robert Williams',
                'email' => 'robert.williams@patient.com',
                'patient_full_name' => 'Robert James Williams',
                'date_of_birth' => '1945-03-15',
                'gender' => 'male',
                'primary_need_category' => 'Elderly Care',
                'description' => 'Active senior needing assistance with daily activities and medication management. Enjoys gardening and reading.',
                'mobility_level' => 'cane_walker',
                'service_type' => 'part_time',
                'urgency_level' => 'planning',
                'city' => 'Kochi',
                'state' => 'Kerala',
                'postal_code' => '682001',
            ],
            [
                'name' => 'Margaret Davis',
                'email' => 'margaret.davis@patient.com',
                'patient_full_name' => 'Margaret Ann Davis',
                'date_of_birth' => '1938-07-22',
                'gender' => 'female',
                'primary_need_category' => 'Dementia Care',
                'description' => 'Early stage dementia requiring supervision and companionship. Loves music and gentle walks.',
                'mobility_level' => 'independent',
                'service_type' => 'full_time',
                'urgency_level' => 'urgent',
                'city' => 'Kollam',
                'state' => 'Kerala',
                'postal_code' => '691001',
            ],
            [
                'name' => 'James Miller',
                'email' => 'james.miller@patient.com',
                'patient_full_name' => 'James Robert Miller',
                'date_of_birth' => '1950-11-08',
                'gender' => 'male',
                'primary_need_category' => 'Post-Surgery Care',
                'description' => 'Recent hip replacement surgery. Needs help with mobility, bathing, and physical therapy exercises.',
                'mobility_level' => 'wheelchair',
                'service_type' => 'shift_based',
                'urgency_level' => 'immediate',
                'city' => 'Kottayam',
                'state' => 'Kerala',
                'postal_code' => '686001',
            ],
            [
                'name' => 'Patricia Garcia',
                'email' => 'patricia.garcia@patient.com',
                'patient_full_name' => 'Patricia Elena Garcia',
                'date_of_birth' => '1942-05-30',
                'gender' => 'female',
                'primary_need_category' => 'Chronic Disease Management',
                'description' => 'Diabetes and heart condition management. Needs help with medication, meal preparation, and monitoring vital signs.',
                'mobility_level' => 'independent',
                'service_type' => 'part_time',
                'urgency_level' => 'planning',
                'city' => 'Calicut',
                'state' => 'Kerala',
                'postal_code' => '673001',
            ],
            [
                'name' => 'Charles Anderson',
                'email' => 'charles.anderson@patient.com',
                'patient_full_name' => 'Charles Edward Anderson',
                'date_of_birth' => '1948-09-12',
                'gender' => 'male',
                'primary_need_category' => 'Palliative Care',
                'description' => 'Advanced cancer patient requiring pain management and comfort care. Family seeks compassionate support.',
                'mobility_level' => 'bed_bound',
                'service_type' => 'live_in',
                'urgency_level' => 'immediate',
                'city' => 'Thrissur',
                'state' => 'Kerala',
                'postal_code' => '680001',
            ],
        ];

        foreach ($patients as $patientData) {
            $user = User::create([
                'name' => $patientData['name'],
                'email' => $patientData['email'],
                'password' => Hash::make('password123'),
                'role' => 'patient',
            ]);

            PatientProfile::create([
                'user_id' => $user->id,
                'patient_full_name' => $patientData['patient_full_name'],
                'date_of_birth' => $patientData['date_of_birth'],
                'gender' => $patientData['gender'],
                'primary_need_category' => $patientData['primary_need_category'],
                'description' => $patientData['description'],
                'mobility_level' => $patientData['mobility_level'],
                'service_type' => $patientData['service_type'],
                'urgency_level' => $patientData['urgency_level'],
                'primary_language' => 'English',
                'medication_assistance_level' => 'assistance_organization',
                'address_line' => '456 Oak Ave',
                'city' => $patientData['city'],
                'state' => $patientData['state'],
                'postal_code' => $patientData['postal_code'],
                'budget_rate_period' => 'hour',
                'budget_min_rate' => 20.00,
                'budget_max_rate' => 40.00,
                'is_active' => true,
            ]);
        }

        $this->command->info('Sample profiles created successfully!');
        $this->command->info('5 Nurses and 5 Patients have been added to the database.');
        $this->command->info('All users have password: password123');
    }
}
