<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class WhatsAppNotifier
{
    /**
     * Kirim pesan WhatsApp lewat Fonnte.
     *
     * @param  string  $nomor  Nomor tujuan (format 62xxxxxxxxxx)
     * @param  string  $pesan  Isi pesan
     * @return array{ok: bool, respon: string}
     */
    public function kirim(string $nomor, string $pesan): array
    {
        $token = config('services.whatsapp.token');
        $url   = config('services.whatsapp.url', 'https://api.fonnte.com/send');

        if (empty($token)) {
            return [
                'ok'     => false,
                'respon' => 'WA_API_TOKEN belum diisi di file .env',
            ];
        }

        try {
            $response = Http::withHeaders(['Authorization' => $token])
                ->timeout(20)
                ->asForm()
                ->post($url, [
                    'target'      => $nomor,
                    'message'     => $pesan,
                    'countryCode' => '62',
                ]);

            $body = $response->json();
            $ok   = $response->successful() && (($body['status'] ?? false) === true);

            return [
                'ok'     => $ok,
                'respon' => mb_substr($response->body(), 0, 1000),
            ];
        } catch (Throwable $e) {
            Log::error('Gagal mengirim WhatsApp: ' . $e->getMessage());

            return [
                'ok'     => false,
                'respon' => mb_substr($e->getMessage(), 0, 1000),
            ];
        }
    }
}