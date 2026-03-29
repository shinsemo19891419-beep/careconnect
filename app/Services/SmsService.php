<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

interface SmsServiceInterface
{
    public function send(string $to, string $message): bool;
}

class SmsService implements SmsServiceInterface
{
    /**
     * Send SMS (uses mock or real service based on config)
     */
    public function send(string $to, string $message): bool
    {
        if (config('services.sms.mock', true)) {
            return $this->sendMock($to, $message);
        }

        return $this->sendTwilio($to, $message);
    }

    /**
     * Mock SMS sending (for development)
     */
    private function sendMock(string $to, string $message): bool
    {
        Log::info("📱 SMS (MOCK) to {$to}: {$message}");
        return true;
    }

    /**
     * Send SMS via Twilio
     */
    private function sendTwilio(string $to, string $message): bool
    {
        try {
            $twilio = new \Twilio\Rest\Client(
                config('services.twilio.sid'),
                config('services.twilio.token')
            );

            $twilio->messages->create($to, [
                'from' => config('services.twilio.from'),
                'body' => $message
            ]);

            Log::info("📱 SMS sent to {$to}");
            return true;
        } catch (\Exception $e) {
            Log::error("SMS Error: " . $e->getMessage());
            return false;
        }
    }
}
