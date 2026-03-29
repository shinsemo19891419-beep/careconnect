<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\NurseProfile;
use App\Models\PatientProfile;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateSampleData extends Command
{
    protected $signature = 'app:create-sample-data';
    protected $description = 'Create 5 sample nurses and 5 sample patients with complete profiles';

    public function handle()
    {
        $this->info('Creating 5 Nurse Accounts...');

        // Nurse 1
        $nurse1 = User::create([
            'name' => 'Sarah Johnson',
            'email' => 'sarah.nurse@test.com',
            'password' => Hash::make('password123'),
            'role' => 'nurse',
            'email_verified_at' => now(),
        ]);
        NurseProfile::create([
            'user_id' => $nurse1->id,
            'full_name' => 'Sarah Marie Johnson',
            'phone_number' => '555-0101',
            'profile_headline' => 'Geriatric Care Specialist',
            'written_bio' => 'Compassionate nurse with over 8 years of experience in elderly care. Specialized in dementia and Alzheimers care with a gentle, patient-centered approach.',
            'specializations' => ['Geriatric Care', 'Dementia Care'],
            'credentials_licenses' => ['RN', 'CNA', 'Dementia Care Specialist'],
            'address_line' => '123 Main St',
            'city' => 'Los Angeles',
            'state' => 'California',
            'postal_code' => '90001',
            'base_rate_hourly_min' => 25.00,
            'base_rate_hourly_max' => 45.00,
            'is_verified' => true,
            'is_active' => true,
            'average_rating' => 4.8,
        ]);
        $this->line('✓ Created: Sarah Johnson (Geriatric Care)');

        // Nurse 2
        $nurse2 = User::create([
            'name' => 'Michael Chen',
            'email' => 'michael.nurse@test.com',
            'password' => Hash::make('password123'),
            'role' => 'nurse',
            'email_verified_at' => now(),
        ]);
        NurseProfile::create([
            'user_id' => $nurse2->id,
            'full_name' => 'Michael Chen',
            'phone_number' => '555-0102',
            'profile_headline' => 'Post-Surgery Recovery Specialist',
            'written_bio' => 'Experienced in post-operative care and rehabilitation. Dedicated to helping patients recover safely and comfortably in their homes with personalized care plans.',
            'specializations' => ['Post-Surgery Care', 'Rehabilitation'],
            'credentials_licenses' => ['RN', 'Surgical Care Certified'],
            'address_line' => '456 Oak Ave',
            'city' => 'San Francisco',
            'state' => 'California',
            'postal_code' => '94102',
            'base_rate_hourly_min' => 30.00,
            'base_rate_hourly_max' => 50.00,
            'is_verified' => true,
            'is_active' => true,
            'average_rating' => 4.9,
        ]);
        $this->line('✓ Created: Michael Chen (Post-Surgery Care)');

        // Nurse 3
        $nurse3 = User::create([
            'name' => 'Emily Rodriguez',
            'email' => 'emily.nurse@test.com',
            'password' => Hash::make('password123'),
            'role' => 'nurse',
            'email_verified_at' => now(),
        ]);
        NurseProfile::create([
            'user_id' => $nurse3->id,
            'full_name' => 'Emily Rodriguez',
            'phone_number' => '555-0103',
            'profile_headline' => 'Chronic Disease Management Expert',
            'written_bio' => 'Skilled in managing chronic conditions including diabetes, heart disease, and respiratory issues. Patient advocate with excellent communication skills.',
            'specializations' => ['Chronic Disease', 'Diabetes Care'],
            'credentials_licenses' => ['RN', 'BSN', 'Diabetes Educator'],
            'address_line' => '789 Pine Rd',
            'city' => 'San Diego',
            'state' => 'California',
            'postal_code' => '92101',
            'base_rate_hourly_min' => 28.00,
            'base_rate_hourly_max' => 48.00,
            'is_verified' => true,
            'is_active' => true,
            'average_rating' => 5.0,
        ]);
        $this->line('✓ Created: Emily Rodriguez (Chronic Disease)');

        // Nurse 4
        $nurse4 = User::create([
            'name' => 'David Thompson',
            'email' => 'david.nurse@test.com',
            'password' => Hash::make('password123'),
            'role' => 'nurse',
            'email_verified_at' => now(),
        ]);
        NurseProfile::create([
            'user_id' => $nurse4->id,
            'full_name' => 'David Thompson',
            'phone_number' => '555-0104',
            'profile_headline' => 'Palliative Care Specialist',
            'written_bio' => 'Compassionate palliative care specialist focused on comfort and quality of life. Expert in pain management and end-of-life care with a holistic approach.',
            'specializations' => ['Palliative Care', 'Pain Management'],
            'credentials_licenses' => ['RN', 'MSN', 'Palliative Care Certified'],
            'address_line' => '321 Elm St',
            'city' => 'Sacramento',
            'state' => 'California',
            'postal_code' => '95814',
            'base_rate_hourly_min' => 35.00,
            'base_rate_hourly_max' => 55.00,
            'is_verified' => true,
            'is_active' => true,
            'average_rating' => 4.7,
        ]);
        $this->line('✓ Created: David Thompson (Palliative Care)');

        // Nurse 5
        $nurse5 = User::create([
            'name' => 'Jennifer Lee',
            'email' => 'jennifer.nurse@test.com',
            'password' => Hash::make('password123'),
            'role' => 'nurse',
            'email_verified_at' => now(),
        ]);
        NurseProfile::create([
            'user_id' => $nurse5->id,
            'full_name' => 'Jennifer Lee',
            'phone_number' => '555-0105',
            'profile_headline' => 'Home Health Care Expert',
            'written_bio' => 'Versatile home health nurse with experience in wound care, medication management, and vital sign monitoring. Warm and professional caregiver.',
            'specializations' => ['Home Health', 'Wound Care'],
            'credentials_licenses' => ['RN', 'Home Health Certified'],
            'address_line' => '654 Maple Dr',
            'city' => 'Oakland',
            'state' => 'California',
            'postal_code' => '94601',
            'base_rate_hourly_min' => 27.00,
            'base_rate_hourly_max' => 47.00,
            'is_verified' => true,
            'is_active' => true,
            'average_rating' => 4.6,
        ]);
        $this->line('✓ Created: Jennifer Lee (Home Health)');

        $this->info("\nCreating 5 Patient Accounts...");

        // Patient 1
        $patient1 = User::create([
            'name' => 'Robert Williams',
            'email' => 'robert.patient@test.com',
            'password' => Hash::make('password123'),
            'role' => 'patient',
            'email_verified_at' => now(),
        ]);
        PatientProfile::create([
            'user_id' => $patient1->id,
            'patient_full_name' => 'Robert James Williams',
            'date_of_birth' => '1945-03-15',
            'gender' => 'male',
            'primary_need_category' => 'Elderly Care',
            'description' => 'Active senior needing assistance with daily activities and medication management. Enjoys gardening and reading.',
            'mobility_level' => 'cane_walker',
            'service_type' => 'part_time',
            'urgency_level' => 'planning',
            'primary_language' => 'English',
            'medication_assistance_level' => 'assistance_organization',
            'address_line' => '123 Senior Ln',
            'city' => 'Los Angeles',
            'state' => 'California',
            'postal_code' => '90001',
            'budget_rate_period' => 'hour',
            'budget_min_rate' => 20.00,
            'budget_max_rate' => 40.00,
            'is_active' => true,
        ]);
        $this->line('✓ Created: Robert Williams (Elderly Care)');

        // Patient 2
        $patient2 = User::create([
            'name' => 'Margaret Davis',
            'email' => 'margaret.patient@test.com',
            'password' => Hash::make('password123'),
            'role' => 'patient',
            'email_verified_at' => now(),
        ]);
        PatientProfile::create([
            'user_id' => $patient2->id,
            'patient_full_name' => 'Margaret Ann Davis',
            'date_of_birth' => '1938-07-22',
            'gender' => 'female',
            'primary_need_category' => 'Dementia Care',
            'description' => 'Early stage dementia requiring supervision and companionship. Loves music and gentle walks.',
            'mobility_level' => 'independent',
            'service_type' => 'full_time',
            'urgency_level' => 'urgent',
            'primary_language' => 'English',
            'medication_assistance_level' => 'reminders_only',
            'address_line' => '456 Memory Ave',
            'city' => 'San Francisco',
            'state' => 'California',
            'postal_code' => '94102',
            'budget_rate_period' => 'hour',
            'budget_min_rate' => 25.00,
            'budget_max_rate' => 45.00,
            'is_active' => true,
        ]);
        $this->line('✓ Created: Margaret Davis (Dementia Care)');

        // Patient 3
        $patient3 = User::create([
            'name' => 'James Miller',
            'email' => 'james.patient@test.com',
            'password' => Hash::make('password123'),
            'role' => 'patient',
            'email_verified_at' => now(),
        ]);
        PatientProfile::create([
            'user_id' => $patient3->id,
            'patient_full_name' => 'James Robert Miller',
            'date_of_birth' => '1950-11-08',
            'gender' => 'male',
            'primary_need_category' => 'Post-Surgery Care',
            'description' => 'Recent hip replacement surgery. Needs help with mobility, bathing, and physical therapy exercises.',
            'mobility_level' => 'wheelchair',
            'service_type' => 'shift_based',
            'urgency_level' => 'immediate',
            'primary_language' => 'English',
            'medication_assistance_level' => 'full_administration',
            'address_line' => '789 Recovery Rd',
            'city' => 'San Diego',
            'state' => 'California',
            'postal_code' => '92101',
            'budget_rate_period' => 'hour',
            'budget_min_rate' => 30.00,
            'budget_max_rate' => 50.00,
            'is_active' => true,
        ]);
        $this->line('✓ Created: James Miller (Post-Surgery Care)');

        // Patient 4
        $patient4 = User::create([
            'name' => 'Patricia Garcia',
            'email' => 'patricia.patient@test.com',
            'password' => Hash::make('password123'),
            'role' => 'patient',
            'email_verified_at' => now(),
        ]);
        PatientProfile::create([
            'user_id' => $patient4->id,
            'patient_full_name' => 'Patricia Elena Garcia',
            'date_of_birth' => '1942-05-30',
            'gender' => 'female',
            'primary_need_category' => 'Chronic Disease Management',
            'description' => 'Diabetes and heart condition management. Needs help with medication, meal preparation, and monitoring vital signs.',
            'mobility_level' => 'independent',
            'service_type' => 'part_time',
            'urgency_level' => 'planning',
            'primary_language' => 'English',
            'medication_assistance_level' => 'assistance_organization',
            'address_line' => '321 Health St',
            'city' => 'Sacramento',
            'state' => 'California',
            'postal_code' => '95814',
            'budget_rate_period' => 'hour',
            'budget_min_rate' => 22.00,
            'budget_max_rate' => 42.00,
            'is_active' => true,
        ]);
        $this->line('✓ Created: Patricia Garcia (Chronic Disease)');

        // Patient 5
        $patient5 = User::create([
            'name' => 'Charles Anderson',
            'email' => 'charles.patient@test.com',
            'password' => Hash::make('password123'),
            'role' => 'patient',
            'email_verified_at' => now(),
        ]);
        PatientProfile::create([
            'user_id' => $patient5->id,
            'patient_full_name' => 'Charles Edward Anderson',
            'date_of_birth' => '1948-09-12',
            'gender' => 'male',
            'primary_need_category' => 'Palliative Care',
            'description' => 'Advanced cancer patient requiring pain management and comfort care. Family seeks compassionate support.',
            'mobility_level' => 'bed_bound',
            'service_type' => 'live_in',
            'urgency_level' => 'immediate',
            'primary_language' => 'English',
            'medication_assistance_level' => 'full_administration',
            'address_line' => '654 Comfort Way',
            'city' => 'Oakland',
            'state' => 'California',
            'postal_code' => '94601',
            'budget_rate_period' => 'hour',
            'budget_min_rate' => 35.00,
            'budget_max_rate' => 60.00,
            'is_active' => true,
        ]);
        $this->line('✓ Created: Charles Anderson (Palliative Care)');

        $this->newLine();
        $this->info('========================================');
        $this->info('✅ SUCCESS! Created 5 nurses and 5 patients');
        $this->info('All accounts use password: password123');
        $this->info('========================================');

        return 0; // Command::SUCCESS
    }
}
