<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\NurseProfile;
use App\Models\PatientProfile;
use Illuminate\Support\Facades\Hash;

class FixedTestAccountsSeeder extends Seeder
{
    /**
     * Seed fixed test accounts that never change.
     * These accounts will always have the same email addresses for easy testing.
     */
    public function run(): void
    {
        // Fixed Nurse Test Accounts
        $nurseAccounts = [
            [
                'name' => 'Pushpa Kurian',
                'email' => 'nurse.pushpa.kurian@careconnect.com',
                'profile' => [
                    'full_name' => 'Pushpa Kurian',
                    'phone_number' => '+91 9876543210',
                    'profile_headline' => 'Experienced Elderly Care Specialist',
                    'written_bio' => 'Compassionate nurse with over 10 years of experience in elderly care and dementia support. Dedicated to providing the highest quality of care with patience and understanding.',
                    'specializations' => json_encode(['Elderly Care', 'Dementia Care']),
                    'credentials_licenses' => json_encode(['RN', 'BLS', 'ACLS']),
                    'address_line' => 'MG Road',
                    'city' => 'Kochi',
                    'state' => 'Kerala',
                    'postal_code' => '682001',
                    'base_rate_hourly_min' => 300,
                    'base_rate_hourly_max' => 600,
                    'is_verified' => true,
                    'is_active' => true,
                    'average_rating' => 4.8,
                    'profile_picture' => 'images/nurses/nurse1.png',
                ]
            ],
            [
                'name' => 'Rajesh Kumar',
                'email' => 'nurse.rajesh.kumar@careconnect.com',
                'profile' => [
                    'full_name' => 'Rajesh Kumar',
                    'phone_number' => '+91 9876543211',
                    'profile_headline' => 'Post-Surgery Recovery Specialist',
                    'written_bio' => 'Skilled in post-operative care and rehabilitation. Committed to helping patients recover quickly and safely with personalized care plans.',
                    'specializations' => json_encode(['Post-Surgery', 'Physiotherapy']),
                    'credentials_licenses' => json_encode(['RN', 'BLS']),
                    'address_line' => 'Beach Road',
                    'city' => 'Calicut',
                    'state' => 'Kerala',
                    'postal_code' => '673001',
                    'base_rate_hourly_min' => 250,
                    'base_rate_hourly_max' => 550,
                    'is_verified' => true,
                    'is_active' => true,
                    'average_rating' => 4.6,
                    'profile_picture' => 'images/nurses/nurse2.png',
                ]
            ],
            [
                'name' => 'Meera Nair',
                'email' => 'nurse.meera.nair@careconnect.com',
                'profile' => [
                    'full_name' => 'Meera Nair',
                    'phone_number' => '+91 9876543212',
                    'profile_headline' => 'Diabetes Management Nurse',
                    'written_bio' => 'Certified diabetes educator with expertise in insulin management and dietary planning. Passionate about empowering patients to manage their condition effectively.',
                    'specializations' => json_encode(['Diabetes Care', 'Palliative Care']),
                    'credentials_licenses' => json_encode(['RN', 'CDE', 'BLS']),
                    'address_line' => 'TB Road',
                    'city' => 'Kottayam',
                    'state' => 'Kerala',
                    'postal_code' => '686001',
                    'base_rate_hourly_min' => 350,
                    'base_rate_hourly_max' => 700,
                    'is_verified' => true,
                    'is_active' => true,
                    'average_rating' => 4.9,
                    'profile_picture' => 'images/nurses/nurse3.png',
                ]
            ],
        ];

        foreach ($nurseAccounts as $account) {
            $user = User::create([
                'name' => $account['name'],
                'email' => $account['email'],
                'password' => Hash::make('password123'),
                'role' => 'nurse',
            ]);

            $profileData = $account['profile'];
            $profileData['user_id'] = $user->id;
            NurseProfile::create($profileData);
        }

        // Fixed Patient Test Accounts
        $patientAccounts = [
            [
                'name' => 'Suresh Menon',
                'email' => 'patient.suresh.menon@careconnect.com',
                'profile' => [
                    'patient_full_name' => 'Suresh Menon',
                    'date_of_birth' => '1950-05-15',
                    'gender' => 'male',
                    'primary_need_category' => 'Elderly Care',
                    'description' => 'Retired teacher requiring assistance with daily activities and companionship.',
                    'mobility_level' => 'cane_walker',
                    'service_type' => 'part_time',
                    'urgency_level' => 'planning',
                    'primary_language' => 'English',
                    'medication_assistance_level' => 'self_managed',
                    'address_line' => 'Palarivattom',
                    'city' => 'Kochi',
                    'state' => 'Kerala',
                    'postal_code' => '682001',
                    'budget_rate_period' => 'hour',
                    'budget_min_rate' => 200,
                    'budget_max_rate' => 400,
                    'is_active' => true,
                ]
            ],
            [
                'name' => 'Lakshmi Pillai',
                'email' => 'patient.lakshmi.pillai@careconnect.com',
                'profile' => [
                    'patient_full_name' => 'Lakshmi Pillai',
                    'date_of_birth' => '1945-08-22',
                    'gender' => 'female',
                    'primary_need_category' => 'Dementia Care',
                    'description' => 'Requires specialized dementia care and constant supervision.',
                    'mobility_level' => 'wheelchair',
                    'service_type' => 'full_time',
                    'urgency_level' => 'urgent',
                    'primary_language' => 'English',
                    'medication_assistance_level' => 'self_managed',
                    'address_line' => 'Civil Station',
                    'city' => 'Kollam',
                    'state' => 'Kerala',
                    'postal_code' => '691001',
                    'budget_rate_period' => 'hour',
                    'budget_min_rate' => 300,
                    'budget_max_rate' => 600,
                    'is_active' => true,
                ]
            ],
        ];

        foreach ($patientAccounts as $account) {
            $user = User::create([
                'name' => $account['name'],
                'email' => $account['email'],
                'password' => Hash::make('password123'),
                'role' => 'patient',
            ]);

            $profileData = $account['profile'];
            $profileData['user_id'] = $user->id;
            PatientProfile::create($profileData);
        }

        $this->command->info('✅ Created 3 fixed nurse test accounts');
        $this->command->info('✅ Created 2 fixed patient test accounts');
        $this->command->info('');
        $this->command->info('Nurse Login Credentials:');
        $this->command->info('  • nurse.pushpa.kurian@careconnect.com / password123');
        $this->command->info('  • nurse.rajesh.kumar@careconnect.com / password123');
        $this->command->info('  • nurse.meera.nair@careconnect.com / password123');
        $this->command->info('');
        $this->command->info('Patient Login Credentials:');
        $this->command->info('  • patient.suresh.menon@careconnect.com / password123');
        $this->command->info('  • patient.lakshmi.pillai@careconnect.com / password123');
    }
}
