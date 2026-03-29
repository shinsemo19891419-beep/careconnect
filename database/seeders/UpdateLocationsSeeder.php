<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\NurseProfile;
use App\Models\PatientProfile;

class UpdateLocationsSeeder extends Seeder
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

        // Update all nurse profiles
        $nurses = NurseProfile::all();
        foreach ($nurses as $nurse) {
            $location = $locations[array_rand($locations)];
            $nurse->update([
                'city' => $location['city'],
                'state' => $location['state'],
                'postal_code' => $location['postal_code'],
            ]);
        }

        // Update all patient profiles
        $patients = PatientProfile::all();
        foreach ($patients as $patient) {
            $location = $locations[array_rand($locations)];
            $patient->update([
                'city' => $location['city'],
                'state' => $location['state'],
                'postal_code' => $location['postal_code'],
            ]);
        }

        $this->command->info('Updated ' . $nurses->count() . ' nurse profiles with new Kerala locations.');
        $this->command->info('Updated ' . $patients->count() . ' patient profiles with new Kerala locations.');
        $this->command->info('Locations used: Kochi, Kollam, Kottayam, Calicut, Thrissur');
    }
}
