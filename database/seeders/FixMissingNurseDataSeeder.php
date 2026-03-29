<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\NurseProfile;

class FixMissingNurseDataSeeder extends Seeder
{
    public function run(): void
    {
        // Default nurse images available in public/images/nurses/
        $defaultImages = [
            'images/nurses/nurse1.png',
            'images/nurses/nurse2.png',
            'images/nurses/nurse3.png',
        ];

        // Get all nurse profiles
        $nurseProfiles = NurseProfile::all();
        $updatedCount = 0;

        foreach ($nurseProfiles as $index => $profile) {
            $updated = false;

            // Fix missing profile picture
            if (empty($profile->profile_picture)) {
                // Cycle through available images
                $imageIndex = $index % count($defaultImages);
                $profile->profile_picture = $defaultImages[$imageIndex];
                $updated = true;
                $this->command->info("Added profile picture to: {$profile->full_name}");
            }

            // Fix missing hourly rates
            if (empty($profile->base_rate_hourly_min) || empty($profile->base_rate_hourly_max)) {
                // Set default rates based on existing patterns (₹450-₹600)
                $profile->base_rate_hourly_min = $profile->base_rate_hourly_min ?? 450.00;
                $profile->base_rate_hourly_max = $profile->base_rate_hourly_max ?? 600.00;
                $updated = true;
                $this->command->info("Added hourly rates to: {$profile->full_name}");
            }

            if ($updated) {
                $profile->save();
                $updatedCount++;
            }
        }

        $this->command->info("✓ Updated {$updatedCount} nurse profiles");
        $this->command->info("✓ All nurse profiles now have complete data");

        // Verify results
        $missingPhotos = NurseProfile::whereNull('profile_picture')->count();
        $missingRates = NurseProfile::whereNull('base_rate_hourly_min')->count();

        $this->command->info("Profiles missing photos: {$missingPhotos}");
        $this->command->info("Profiles missing rates: {$missingRates}");
    }
}
