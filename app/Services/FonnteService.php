<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    public function send(string $target, string $message, array $opts = []): array
    {
        $url   = config('services.fonnte.base') . '/send';
        $token = config('services.fonnte.token');

        // Fonnte butuh Authorization header & multipart POST
        $payload = array_filter([
            'target'      => $target,               // contoh: 08123xxx atau 62812xxx
            'message'     => $message,              // text
            'countryCode' => (string)($opts['countryCode'] ?? config('services.fonnte.country')), // WAJIB string
            // Opsional lain dari Fonnte bisa ditambah di sini (schedule, device, etc)
        ], fn($v) => $v !== null && $v !== '');

        $res = Http::withHeaders(['Authorization' => $token])
            ->asMultipart()
            ->post($url, $payload);

        if ($res->failed()) {
            Log::warning('Fonnte send failed', ['status' => $res->status(), 'body' => $res->body()]);
        }

        return $res->json() ?? ['ok' => false, 'raw' => $res->body()];
    }

    /** helper: kirim ke banyak nomor dipisah koma */
    public function sendToMany(string $numbersCsv, string $message): void
    {
        foreach (array_filter(array_map('trim', explode(',', $numbersCsv))) as $n) {
            $this->send($n, $message);
        }
    }
}
