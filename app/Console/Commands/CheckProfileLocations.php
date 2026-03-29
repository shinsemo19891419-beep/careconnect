<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\NurseProfile;
use App\Models\PatientProfile;

class CheckProfileLocations extends Command
{
    protected $signature = 'profiles:check-locations';
    protected $description = 'Check the locations of all nurse and patient profiles';

    public function handle()
    {
        $this->info('=== Nurse Profiles ===');
        $nurses = NurseProfile::select('id', 'full_name', 'city', 'state', 'postal_code')->get();

        foreach ($nurses as $nurse) {
            $this->line("{$nurse->full_name} - {$nurse->city}, {$nurse->state} {$nurse->postal_code}");
        }

        $this->info("\n=== Patient Profiles ===");
        $patients = PatientProfile::select('id', 'patient_full_name', 'city', 'state', 'postal_code')->get();

        foreach ($patients as $patient) {
            $this->line("{$patient->patient_full_name} - {$patient->city}, {$patient->state} {$patient->postal_code}");
        }

        $this->info("\nTotal Nurses: " . $nurses->count());
        $this->info("Total Patients: " . $patients->count());
    }
}
