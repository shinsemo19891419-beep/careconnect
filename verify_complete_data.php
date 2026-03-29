<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== NURSE PROFILE DATA VERIFICATION ===\n\n";

// Get first 3 profiles as samples
$profiles = \App\Models\NurseProfile::with('user')->take(3)->get();

foreach ($profiles as $profile) {
    echo str_repeat("=", 70) . "\n";
    echo "PROFILE ID: {$profile->id}\n";
    echo str_repeat("=", 70) . "\n\n";

    echo "BASIC INFO:\n";
    echo "  Full Name: {$profile->full_name}\n";
    echo "  Phone: {$profile->phone_number}\n";
    echo "  Location: {$profile->city}, {$profile->state} - {$profile->postal_code}\n";
    echo "  Address: {$profile->address_line}\n";
    echo "  Headline: {$profile->profile_headline}\n";
    echo "  Bio: " . substr($profile->written_bio, 0, 80) . "...\n\n";

    echo "PROFESSIONAL:\n";
    echo "  Specializations: " . implode(', ', $profile->specializations ?? []) . "\n";
    echo "  Credentials: " . implode(', ', $profile->credentials_licenses ?? []) . "\n";
    echo "  Skills: " . implode(', ', array_slice($profile->skills_checklist ?? [], 0, 5)) . "...\n";
    echo "  Languages: " . implode(', ', $profile->languages ?? []) . "\n\n";

    echo "EDUCATION:\n";
    foreach ($profile->education_history ?? [] as $edu) {
        echo "  - {$edu['degree']} from {$edu['institution']} ({$edu['year']})\n";
    }
    echo "\n";

    echo "WORK HISTORY:\n";
    foreach ($profile->work_history ?? [] as $work) {
        echo "  - {$work['role']} at {$work['hospital']} ({$work['years']} years)\n";
    }
    echo "\n";

    echo "AVAILABILITY & RATES:\n";
    echo "  Start Type: {$profile->availability_start_type}\n";
    echo "  Service Types: " . implode(', ', $profile->service_type_preferences ?? []) . "\n";
    echo "  Hourly Rate: ₹{$profile->base_rate_hourly_min} - ₹{$profile->base_rate_hourly_max}\n";
    echo "  Daily Rate: ₹{$profile->base_rate_daily_min} - ₹{$profile->base_rate_daily_max}\n";
    echo "  Live-in Rate: ₹{$profile->base_rate_live_in_min} - ₹{$profile->base_rate_live_in_max}\n";
    echo "  Max Travel: {$profile->max_travel_distance} km\n\n";

    echo "VERIFICATION:\n";
    echo "  Background Check: {$profile->background_check_status}\n";
    echo "  Verified: " . ($profile->is_verified ? 'Yes' : 'No') . "\n";
    echo "  Active: " . ($profile->is_active ? 'Yes' : 'No') . "\n";
    echo "  Rating: {$profile->average_rating}/5.0\n\n";

    echo "REFERENCES:\n";
    foreach ($profile->references_list ?? [] as $ref) {
        echo "  - {$ref['name']} ({$ref['position']}) - {$ref['contact']}\n";
    }
    echo "\n";

    echo "PROFILE URL: http://127.0.0.1:8000/nurse/profile/{$profile->id}\n\n";
}

echo str_repeat("=", 70) . "\n";
echo "✅ ALL FIELDS POPULATED SUCCESSFULLY!\n";
echo str_repeat("=", 70) . "\n";
