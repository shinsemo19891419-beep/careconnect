<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\NurseProfile;
use App\Models\PatientProfile;

class EnsureAllAccountsSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');

        $nurses = [
            // Batch 1
            ['sarah.johnson@careconnect.com', 'Sarah Johnson', ['Pediatric Care', 'Emergency Care'], 'Kochi'],
            ['michael.chen@careconnect.com', 'Michael Chen', ['Elderly Care', 'Orthopedic Care'], 'Kollam'],
            ['emily.rodriguez@careconnect.com', 'Emily Rodriguez', ['Diabetes Care', 'General Care'], 'Kottayam'],
            ['david.thompson@careconnect.com', 'David Thompson', ['Physiotherapy', 'Post-Surgery Care'], 'Calicut'],
            ['jennifer.lee@careconnect.com', 'Jennifer Lee', ['Maternity Care', 'Neonatal Care'], 'Thrissur'],

            // Batch 2
            ['priya.nair@careconnect.com', 'Priya Nair', ['General Care', 'Elderly Care'], 'Kochi'],
            ['rajesh.kumar@careconnect.com', 'Rajesh Kumar', ['Emergency Care', 'Trauma Care'], 'Kollam'],
            ['anjali.menon@careconnect.com', 'Anjali Menon', ['Psychiatric Care', 'Counseling'], 'Kottayam'],
            ['thomas.george@careconnect.com', 'Thomas George', ['Cardiology', 'ICU Care'], 'Calicut'],
            ['lakshmi.pillai@careconnect.com', 'Lakshmi Pillai', ['Ayurvedic Nursing', 'General Care'], 'Thrissur'],
            ['arun.krishnan@careconnect.com', 'Arun Krishnan', ['Neurology', 'Rehabilitation'], 'Kochi'],
            ['meera.varma@careconnect.com', 'Meera Varma', ['Oncology', 'Palliative Care'], 'Kollam'],
            ['suresh.babu@careconnect.com', 'Suresh Babu', ['Dialysis Care', 'Nephrology'], 'Kottayam'],
            ['divya.sharma@careconnect.com', 'Divya Sharma', ['Dermatology', 'Wound Care'], 'Calicut'],
            ['vinod.thomas@careconnect.com', 'Vinod Thomas', ['Respiratory Care', 'Pulmonology'], 'Thrissur'],

            // Batch 3
            ['sreelatha.nair@careconnect.com', 'Sreelatha Nair', ['Elderly Care', 'Dementia Care'], 'Kochi'],
            ['biju.mathew@careconnect.com', 'Biju Mathew', ['Physiotherapy', 'Sports Medicine'], 'Kollam'],
            ['reshma.joseph@careconnect.com', 'Reshma Joseph', ['Neonatal Care', 'Pediatrics'], 'Kottayam'],
            ['anoop.kumar@careconnect.com', 'Anoop Kumar', ['Emergency Care', 'Critical Care'], 'Calicut'],
            ['geetha.ramesh@careconnect.com', 'Geetha Ramesh', ['Dialysis Care', 'Renal Care'], 'Thrissur'],
            ['shaji.sebastian@careconnect.com', 'Shaji Sebastian', ['ICU Care', 'General Care'], 'Kochi'],
            ['bindu.krishnan@careconnect.com', 'Bindu Krishnan', ['Maternity Care', 'Midwifery'], 'Kollam'],
            ['ravi.chandran@careconnect.com', 'Ravi Chandran', ['Orthopedic Care', 'Bone Health'], 'Kottayam'],
            ['smitha.menon@careconnect.com', 'Smitha Menon', ['Psychiatric Care', 'Mental Health'], 'Calicut'],
            ['jayakumar.pillai@careconnect.com', 'Jayakumar Pillai', ['Infection Control', 'Public Health'], 'Thrissur'],
            ['usha.devi@careconnect.com', 'Usha Devi', ['Pediatric Surgery', 'Surgical Care'], 'Kochi'],
            ['manoj.kumar@careconnect.com', 'Manoj Kumar', ['Pain Management', 'Anesthesiology'], 'Kollam'],
            ['sheela.thomas@careconnect.com', 'Sheela Thomas', ['Dermatology Care', 'Skin Care'], 'Kottayam'],
            ['prakash.nair@careconnect.com', 'Prakash Nair', ['Endocrinology', 'Diabetes Care'], 'Calicut'],
            ['latha.menon@careconnect.com', 'Latha Menon', ['Sleep Disorders', 'Respiratory Care'], 'Thrissur'],
            ['santhosh.kumar@careconnect.com', 'Santhosh Kumar', ['Gastroenterology', 'Digestive Health'], 'Kochi'],
            ['maya.varghese@careconnect.com', 'Maya Varghese', ['Allergy Care', 'Immunology'], 'Kollam'],
            ['unnikrishnan.nair@careconnect.com', 'Unnikrishnan Nair', ['Vascular Care', 'Circulatory Health'], 'Kottayam'],
            ['jyothi.krishnan@careconnect.com', 'Jyothi Krishnan', ['Rheumatology', 'Arthritis Care'], 'Calicut'],
            ['babu.raj@careconnect.com', 'Babu Raj', ['Urology Care', 'Mens Health'], 'Thrissur'],
        ];

        $patients = [
            // Batch 1
            ['robert.williams@patient.com', 'Robert Williams', 'General Care', 'Kochi'],
            ['margaret.davis@patient.com', 'Margaret Davis', 'Elderly Care', 'Kollam'],
            ['james.miller@patient.com', 'James Miller', 'Post-Surgery Care', 'Kottayam'],
            ['patricia.garcia@patient.com', 'Patricia Garcia', 'Diabetes Care', 'Calicut'],
            ['charles.anderson@patient.com', 'Charles Anderson', 'Physiotherapy', 'Thrissur'],

            // Batch 2
            ['ramesh.iyer@patient.com', 'Ramesh Iyer', 'Hypertension', 'Kochi'],
            ['sita.menon@patient.com', 'Sita Menon', 'Alzheimer\'s Disease', 'Kollam'],
            ['krishna.pillai@patient.com', 'Krishna Pillai', 'Liver Disease', 'Kottayam'],
            ['radha.nair@patient.com', 'Radha Nair', 'Fracture Recovery', 'Calicut'],
            ['gopal.kumar@patient.com', 'Gopal Kumar', 'Asthma', 'Thrissur'],
            ['kamala.devi@patient.com', 'Kamala Devi', 'Diabetes Care', 'Kochi'],
            ['subramaniam.rajan@patient.com', 'Subramaniam Rajan', 'Blindness', 'Kollam'],
            ['leela.varma@patient.com', 'Leela Varma', 'Thyroid Disorder', 'Kottayam'],
            ['madhavan.nair@patient.com', 'Madhavan Nair', 'Pneumonia Recovery', 'Calicut'],
            ['savitri.amma@patient.com', 'Savitri Amma', 'Prostate Issues', 'Thrissur'],

            // Batch 3
            ['venu.gopal@patient.com', 'Venu Gopal', 'Hypertension', 'Kochi'],
            ['saraswathi.amma@patient.com', 'Saraswathi Amma', 'Alzheimer\'s Disease', 'Kollam'],
            ['rajan.pillai@patient.com', 'Rajan Pillai', 'Liver Disease', 'Kottayam'],
            ['thankamma.thomas@patient.com', 'Thankamma Thomas', 'Fracture Recovery', 'Calicut'],
            ['narayanan.nair@patient.com', 'Narayanan Nair', 'Asthma', 'Thrissur'],
            ['kunjamma.varghese@patient.com', 'Kunjamma Varghese', 'Blindness', 'Kochi'],
            ['krishnan.menon@patient.com', 'Krishnan Menon', 'Thyroid Disorder', 'Kollam'],
            ['ammini.amma@patient.com', 'Ammini Amma', 'Pneumonia Recovery', 'Kottayam'],
            ['balakrishnan.nair@patient.com', 'Balakrishnan Nair', 'Prostate Issues', 'Calicut'],
            ['devaki.amma@patient.com', 'Devaki Amma', 'Anemia', 'Thrissur'],
            ['achuthan.nair@patient.com', 'Achuthan Nair', 'Hearing Loss', 'Kochi'],
            ['parvathi.amma@patient.com', 'Parvathi Amma', 'Spinal Injury', 'Kollam'],
            ['velayudhan.pillai@patient.com', 'Velayudhan Pillai', 'Epilepsy', 'Kottayam'],
            ['lakshmi.amma@patient.com', 'Lakshmi Amma', 'Depression', 'Calicut'],
            ['sankaran.nair@patient.com', 'Sankaran Nair', 'Amputation Care', 'Thrissur'],
            ['janaki.amma@patient.com', 'Janaki Amma', 'Malnutrition', 'Kochi'],
            ['ramakrishnan.pillai@patient.com', 'Ramakrishnan Pillai', 'Ulcer Care', 'Kollam'],
            ['subhadra.devi@patient.com', 'Subhadra Devi', 'Incontinence', 'Kottayam'],
            ['gopalan.nair@patient.com', 'Gopalan Nair', 'Multiple Sclerosis', 'Calicut'],
            ['kalyani.amma@patient.com', 'Kalyani Amma', 'Bedsore Treatment', 'Thrissur'],
        ];

        foreach ($nurses as $nurse) {
            $this->ensureUser($nurse[0], 'nurse', $password, $nurse[1], $nurse[2], $nurse[3]);
        }

        foreach ($patients as $patient) {
            $this->ensureUser($patient[0], 'patient', $password, $patient[1], $patient[2], $patient[3]);
        }
    }

    private function ensureUser($email, $role, $password, $name, $details, $city)
    {
        static $nurseCount = 0;
        $defaultImages = [
            'images/nurses/nurse1.png',
            'images/nurses/nurse2.png',
            'images/nurses/nurse3.png',
        ];

        $postalCodes = [
            'Kochi' => '682001',
            'Kollam' => '691001',
            'Kottayam' => '686001',
            'Calicut' => '673001',
            'Thrissur' => '680001',
        ];

        $postalCode = $postalCodes[$city] ?? '682001';
        $state = 'Kerala';

        $user = User::where('email', $email)->first();

        if ($user) {
            // Update existing user location
            $user->location = $city;
            $user->password = $password;
            $user->save();
        } else {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'role' => $role,
                'phone' => '9888888888',
                'location' => $city,
                'last_login' => now(),
            ]);
            $this->command->info("Created user: $email");
        }

        if ($role === 'nurse') {
            $imageIndex = $nurseCount % count($defaultImages);
            $nurseCount++;

            NurseProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'profile_picture' => $defaultImages[$imageIndex],
                    'profile_headline' => 'Experienced ' . $details[0],
                    'written_bio' => "Professional nurse specializing in " . implode(', ', $details) . " with years of experience in $city.",
                    'specializations' => $details,
                    'address_line' => 'Hospital Road',
                    'city' => $city,
                    'state' => $state,
                    'postal_code' => $postalCode,
                    'availability_start_type' => 'immediately',
                    'base_rate_hourly_min' => 450.00,
                    'base_rate_hourly_max' => 600.00,
                    'is_verified' => true,
                    'is_active' => true,
                    'languages' => ['English', 'Malayalam'],
                    'service_type_preferences' => ['full_time', 'part_time'],
                ]
            );
        } else {
            PatientProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'patient_full_name' => $name,
                    'relationship_to_patient' => 'Self',
                    'date_of_birth' => '1960-01-01',
                    'gender' => 'female', // Default, randomized if preferred
                    'primary_need_category' => $details, // $details is string for patient
                    'primary_language' => 'Malayalam',
                    'urgency_level' => 'planning',
                    'medication_assistance_level' => 'reminders_only',
                    'mobility_level' => 'independent',
                    'service_type' => 'part_time',
                    'part_time_hours_per_day' => 4,
                    'address_line' => 'Residence Lane',
                    'city' => $city,
                    'state' => $state,
                    'postal_code' => $postalCode,
                    'budget_max_rate' => 500.00,
                    'budget_rate_period' => 'hour',
                    'nurse_gender_preference' => 'no_preference',
                ]
            );
        }
    }
}
