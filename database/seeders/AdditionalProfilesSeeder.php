<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\NurseProfile;
use App\Models\PatientProfile;
use Illuminate\Support\Facades\Hash;

class AdditionalProfilesSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            ['city' => 'Kochi', 'state' => 'Kerala', 'postal_code' => '682001'],
            ['city' => 'Kollam', 'state' => 'Kerala', 'postal_code' => '691001'],
            ['city' => 'Kottayam', 'state' => 'Kerala', 'postal_code' => '686001'],
            ['city' => 'Calicut', 'state' => 'Kerala', 'postal_code' => '673001'],
            ['city' => 'Thrissur', 'state' => 'Kerala', 'postal_code' => '680001'],
        ];

        // Create 10 additional Nurse Users and Profiles
        $nurses = [
            [
                'name' => 'Priya Nair',
                'email' => 'priya.nair@careconnect.com',
                'full_name' => 'Priya Kumari Nair',
                'specialization' => 'Pediatric Care',
                'bio' => 'Dedicated pediatric nurse with 5 years of experience caring for children with special needs. Gentle and patient approach.',
                'certifications' => 'RN, Pediatric Specialist',
                'phone_number' => '555-0201',
            ],
            [
                'name' => 'Rajesh Kumar',
                'email' => 'rajesh.kumar@careconnect.com',
                'full_name' => 'Rajesh Kumar',
                'specialization' => 'Critical Care',
                'bio' => 'ICU nurse with expertise in critical care management. Skilled in ventilator care and emergency response.',
                'certifications' => 'RN, Critical Care Certified',
                'phone_number' => '555-0202',
            ],
            [
                'name' => 'Anjali Menon',
                'email' => 'anjali.menon@careconnect.com',
                'full_name' => 'Anjali Menon',
                'specialization' => 'Wound Care',
                'bio' => 'Specialized in wound care and diabetic foot care. Expert in pressure ulcer prevention and treatment.',
                'certifications' => 'RN, Wound Care Specialist',
                'phone_number' => '555-0203',
            ],
            [
                'name' => 'Thomas George',
                'email' => 'thomas.george@careconnect.com',
                'full_name' => 'Thomas George',
                'specialization' => 'Cardiac Care',
                'bio' => 'Cardiac care specialist with experience in post-heart surgery recovery and cardiac rehabilitation.',
                'certifications' => 'RN, Cardiac Care Certified',
                'phone_number' => '555-0204',
            ],
            [
                'name' => 'Lakshmi Pillai',
                'email' => 'lakshmi.pillai@careconnect.com',
                'full_name' => 'Lakshmi Pillai',
                'specialization' => 'Mental Health',
                'bio' => 'Mental health nurse specializing in depression, anxiety, and dementia-related behavioral issues.',
                'certifications' => 'RN, Mental Health Specialist',
                'phone_number' => '555-0205',
            ],
            [
                'name' => 'Arun Krishnan',
                'email' => 'arun.krishnan@careconnect.com',
                'full_name' => 'Arun Krishnan',
                'specialization' => 'Rehabilitation',
                'bio' => 'Physical rehabilitation specialist helping patients recover mobility after injuries and surgeries.',
                'certifications' => 'RN, Rehabilitation Specialist',
                'phone_number' => '555-0206',
            ],
            [
                'name' => 'Meera Varma',
                'email' => 'meera.varma@careconnect.com',
                'full_name' => 'Meera Varma',
                'specialization' => 'Oncology Care',
                'bio' => 'Oncology nurse with compassionate care for cancer patients. Experienced in chemotherapy administration.',
                'certifications' => 'RN, Oncology Certified',
                'phone_number' => '555-0207',
            ],
            [
                'name' => 'Suresh Babu',
                'email' => 'suresh.babu@careconnect.com',
                'full_name' => 'Suresh Babu',
                'specialization' => 'Respiratory Care',
                'bio' => 'Respiratory therapist specializing in COPD, asthma, and oxygen therapy management.',
                'certifications' => 'RN, Respiratory Therapist',
                'phone_number' => '555-0208',
            ],
            [
                'name' => 'Divya Sharma',
                'email' => 'divya.sharma@careconnect.com',
                'full_name' => 'Divya Sharma',
                'specialization' => 'Nutrition Care',
                'bio' => 'Nurse with expertise in nutritional support and feeding tube management for elderly patients.',
                'certifications' => 'RN, Nutrition Specialist',
                'phone_number' => '555-0209',
            ],
            [
                'name' => 'Vinod Thomas',
                'email' => 'vinod.thomas@careconnect.com',
                'full_name' => 'Vinod Thomas',
                'specialization' => 'Stroke Recovery',
                'bio' => 'Specialized in stroke recovery and neurological rehabilitation. Patient and encouraging caregiver.',
                'certifications' => 'RN, Neuro Rehabilitation',
                'phone_number' => '555-0210',
            ],
        ];

        foreach ($nurses as $nurseData) {
            $location = $locations[array_rand($locations)];

            $user = User::create([
                'name' => $nurseData['name'],
                'email' => $nurseData['email'],
                'password' => Hash::make('password123'),
                'role' => 'nurse',
            ]);

            NurseProfile::create([
                'user_id' => $user->id,
                'full_name' => $nurseData['full_name'],
                'phone_number' => $nurseData['phone_number'],
                'profile_headline' => $nurseData['specialization'],
                'written_bio' => $nurseData['bio'],
                'specializations' => [$nurseData['specialization']],
                'credentials_licenses' => [$nurseData['certifications']],
                'address_line' => rand(100, 999) . ' ' . ['Main St', 'Park Ave', 'Lake Rd', 'Hill View', 'Beach Rd'][array_rand(['Main St', 'Park Ave', 'Lake Rd', 'Hill View', 'Beach Rd'])],
                'city' => $location['city'],
                'state' => $location['state'],
                'postal_code' => $location['postal_code'],
                'base_rate_hourly_min' => rand(20, 30),
                'base_rate_hourly_max' => rand(40, 55),
                'is_verified' => true,
                'is_active' => true,
                'average_rating' => rand(35, 50) / 10,
            ]);
        }

        // Create 10 additional Patient Users and Profiles
        $patients = [
            [
                'name' => 'Ramesh Iyer',
                'email' => 'ramesh.iyer@patient.com',
                'patient_full_name' => 'Ramesh Iyer',
                'date_of_birth' => '1952-04-18',
                'gender' => 'male',
                'primary_need_category' => 'Diabetes Management',
                'description' => 'Type 2 diabetes requiring insulin management and dietary monitoring. Active lifestyle.',
                'mobility_level' => 'independent',
                'service_type' => 'part_time',
                'urgency_level' => 'planning',
            ],
            [
                'name' => 'Sita Menon',
                'email' => 'sita.menon@patient.com',
                'patient_full_name' => 'Sita Menon',
                'date_of_birth' => '1940-08-25',
                'gender' => 'female',
                'primary_need_category' => 'Arthritis Care',
                'description' => 'Severe arthritis requiring assistance with daily activities and pain management.',
                'mobility_level' => 'cane_walker',
                'service_type' => 'full_time',
                'urgency_level' => 'urgent',
            ],
            [
                'name' => 'Krishna Pillai',
                'email' => 'krishna.pillai@patient.com',
                'patient_full_name' => 'Krishna Pillai',
                'date_of_birth' => '1948-12-10',
                'gender' => 'male',
                'primary_need_category' => 'Stroke Recovery',
                'description' => 'Recent stroke patient undergoing rehabilitation. Needs help with speech therapy exercises.',
                'mobility_level' => 'wheelchair',
                'service_type' => 'shift_based',
                'urgency_level' => 'immediate',
            ],
            [
                'name' => 'Radha Nair',
                'email' => 'radha.nair@patient.com',
                'patient_full_name' => 'Radha Nair',
                'date_of_birth' => '1935-06-14',
                'gender' => 'female',
                'primary_need_category' => 'Vision Impairment',
                'description' => 'Legally blind requiring assistance with daily tasks and medication management.',
                'mobility_level' => 'independent',
                'service_type' => 'part_time',
                'urgency_level' => 'planning',
            ],
            [
                'name' => 'Gopal Kumar',
                'email' => 'gopal.kumar@patient.com',
                'patient_full_name' => 'Gopal Kumar',
                'date_of_birth' => '1943-09-22',
                'gender' => 'male',
                'primary_need_category' => 'Cancer Care',
                'description' => 'Undergoing chemotherapy treatment. Needs assistance with side effect management.',
                'mobility_level' => 'cane_walker',
                'service_type' => 'full_time',
                'urgency_level' => 'immediate',
            ],
            [
                'name' => 'Kamala Devi',
                'email' => 'kamala.devi@patient.com',
                'patient_full_name' => 'Kamala Devi',
                'date_of_birth' => '1946-03-30',
                'gender' => 'female',
                'primary_need_category' => 'Heart Disease',
                'description' => 'Congestive heart failure requiring monitoring and medication assistance.',
                'mobility_level' => 'independent',
                'service_type' => 'part_time',
                'urgency_level' => 'urgent',
            ],
            [
                'name' => 'Subramaniam Rajan',
                'email' => 'subramaniam.rajan@patient.com',
                'patient_full_name' => 'Subramaniam Rajan',
                'date_of_birth' => '1950-11-05',
                'gender' => 'male',
                'primary_need_category' => 'Kidney Disease',
                'description' => 'Chronic kidney disease on dialysis. Needs help with diet and treatment schedule.',
                'mobility_level' => 'cane_walker',
                'service_type' => 'shift_based',
                'urgency_level' => 'immediate',
            ],
            [
                'name' => 'Leela Varma',
                'email' => 'leela.varma@patient.com',
                'patient_full_name' => 'Leela Varma',
                'date_of_birth' => '1944-07-19',
                'gender' => 'female',
                'primary_need_category' => 'Osteoporosis',
                'description' => 'Severe osteoporosis with fall risk. Requires assistance with mobility and safety.',
                'mobility_level' => 'cane_walker',
                'service_type' => 'full_time',
                'urgency_level' => 'planning',
            ],
            [
                'name' => 'Madhavan Nair',
                'email' => 'madhavan.nair@patient.com',
                'patient_full_name' => 'Madhavan Nair',
                'date_of_birth' => '1941-02-28',
                'gender' => 'male',
                'primary_need_category' => 'Parkinson\'s Disease',
                'description' => 'Parkinson\'s disease requiring help with tremor management and daily activities.',
                'mobility_level' => 'wheelchair',
                'service_type' => 'live_in',
                'urgency_level' => 'urgent',
            ],
            [
                'name' => 'Savitri Amma',
                'email' => 'savitri.amma@patient.com',
                'patient_full_name' => 'Savitri Amma',
                'date_of_birth' => '1937-10-12',
                'gender' => 'female',
                'primary_need_category' => 'COPD',
                'description' => 'Chronic obstructive pulmonary disease requiring oxygen therapy and breathing assistance.',
                'mobility_level' => 'bed_bound',
                'service_type' => 'live_in',
                'urgency_level' => 'immediate',
            ],
        ];

        foreach ($patients as $patientData) {
            $location = $locations[array_rand($locations)];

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
                'primary_language' => 'Malayalam',
                'medication_assistance_level' => 'assistance_organization',
                'address_line' => rand(100, 999) . ' ' . ['Temple Rd', 'Church St', 'Market Rd', 'Station Rd', 'Fort Rd'][array_rand(['Temple Rd', 'Church St', 'Market Rd', 'Station Rd', 'Fort Rd'])],
                'city' => $location['city'],
                'state' => $location['state'],
                'postal_code' => $location['postal_code'],
                'budget_rate_period' => 'hour',
                'budget_min_rate' => rand(15, 25),
                'budget_max_rate' => rand(35, 50),
                'is_active' => true,
            ]);
        }

        $this->command->info('Additional profiles created successfully!');
        $this->command->info('10 Nurses and 10 Patients have been added to the database.');
        $this->command->info('All users have password: password123');
        $this->command->info('Locations randomly assigned from: Kochi, Kollam, Kottayam, Calicut, Thrissur');
    }
}
