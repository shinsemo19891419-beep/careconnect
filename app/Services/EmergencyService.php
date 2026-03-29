<?php

namespace App\Services;

use App\Models\PatientProfile;
use App\Models\SosAlert;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class EmergencyService
{
    /**
     * Trigger an SOS alert for a patient based on critical health readings.
     *
     * @param  PatientProfile  $patientProfile
     * @param  string          $reason       Human-readable description of the critical condition
     * @param  string          $triggerType  One of: manual, auto_bp, auto_sugar, auto_spo2, auto_resp
     * @return SosAlert|null
     */
    public function triggerSOS(PatientProfile $patientProfile, string $reason, string $triggerType = 'manual'): ?SosAlert
    {
        try {
            // Build a readable location string from the patient profile address
            $locationParts = array_filter([
                $patientProfile->address_line ?? null,
                $patientProfile->city ?? null,
                $patientProfile->state ?? null,
                $patientProfile->postal_code ?? null,
            ]);

            $location = !empty($locationParts)
                ? implode(', ', $locationParts)
                : 'Location not specified';

            // Normalise trigger_type to an accepted enum value
            $allowedTypes = ['manual', 'auto_bp', 'auto_sugar', 'auto_spo2', 'auto_resp'];
            if (!in_array($triggerType, $allowedTypes, true)) {
                $triggerType = 'manual';
            }

            $alert = SosAlert::create([
                'patient_profile_id' => $patientProfile->id,
                'triggered_by_user_id' => Auth::id() ?? $patientProfile->user_id,
                'reason' => $reason,
                'location' => $location,
                'trigger_type' => $triggerType,
                'status' => 'active',
            ]);

            Log::warning('SOS Alert triggered', [
                'patient_profile_id' => $patientProfile->id,
                'trigger_type' => $triggerType,
                'reason' => $reason,
            ]);

            return $alert;
        } catch (\Throwable $e) {
            Log::error('Failed to create SOS alert: ' . $e->getMessage(), [
                'patient_profile_id' => $patientProfile->id,
                'reason' => $reason,
            ]);

            return null;
        }
    }

    /**
     * Acknowledge an active SOS alert.
     */
    public function acknowledgeAlert(SosAlert $alert): SosAlert
    {
        $alert->update([
            'status' => 'acknowledged',
            'acknowledged_at' => now(),
        ]);

        return $alert;
    }

    /**
     * Resolve an SOS alert.
     */
    public function resolveAlert(SosAlert $alert): SosAlert
    {
        $alert->update([
            'status' => 'resolved',
            'resolved_at' => now(),
        ]);

        return $alert;
    }
}
