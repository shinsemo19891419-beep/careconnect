<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\NurseProfile;

class UpdateNurseProfilePictures extends Seeder
{
    public function run(): void
    {
        // High-quality nurse/medical professional images from Unsplash
        $nurseImages = [
            'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=800&h=800&fit=crop',
            'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=800&h=800&fit=crop',
            'https://images.unsplash.com/photo-1582750433449-648ed127bb54?w=800&h=800&fit=crop',
            'https://images.unsplash.com/photo-1516574187841-693083f049ce?w=800&h=800&fit=crop',
            'https://images.unsplash.com/photo-1622253692010-333f2da6031d?w=800&h=800&fit=crop',
            'https://images.unsplash.com/photo-1532938911079-1da2dd17ff91?w=800&h=800&fit=crop',
        ];

        $profiles = NurseProfile::all();
        $updatedCount = 0;

        foreach ($profiles as $index => $profile) {
            // Assign image based on index for variety
            $imageIndex = $index % count($nurseImages);
            $profile->profile_picture = $nurseImages[$imageIndex];
            $profile->save();
            $updatedCount++;
        }

        $this->command->info("✓ Updated {$updatedCount} nurse profile pictures with Unsplash URLs");
        $this->command->info("✓ All profiles now have accessible images");
    }
}
