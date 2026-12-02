<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    public function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        return $digits;
    }

    public function sendMessage(string $target, string $message): bool
    {
        $normalizedTarget = $this->normalizePhone($target);
        if ($normalizedTarget === '' || trim($message) === '') {
            return false;
        }

        $url = (string) (config('services.whatsapp.url') ?: env('WA_API_URL', 'https://api.fonnte.com/send'));
        $token = (string) (config('services.whatsapp.token') ?: env('WA_API_TOKEN', ''));

        if ($token === '') {
            Log::info('[WhatsApp Simulasi]', [
                'target' => $normalizedTarget,
                'message' => $message,
            ]);

            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->timeout(15)->post($url, [
                'target' => $normalizedTarget,
                'message' => $message,
                'countryCode' => '62',
            ]);

            if (! $response->successful()) {
                Log::warning('[WhatsApp API Gagal]', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'target' => $normalizedTarget,
                ]);

                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::error('[WhatsApp Exception]', [
                'error' => $e->getMessage(),
                'target' => $normalizedTarget,
            ]);

            return false;
        }
    }
}