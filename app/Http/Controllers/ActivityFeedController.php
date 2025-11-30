<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ActivityFeedController extends Controller
{
    /**
     * Ambil raw nama dari JSON (kalau ada) + fallback.
     */
    private function loadBaseNames(): array
    {
        $names = [];

        $publicPath = public_path('data/indonesian-names.json');

        if (File::exists($publicPath)) {
            try {
                $content = File::get($publicPath);
                $decoded = json_decode($content, true);

                if (is_array($decoded)) {
                    $names = array_values($decoded);
                }
            } catch (\Throwable $e) {
                // boleh log kalau mau
            }
        }

        if (empty($names)) {
            $names = [
                "Rangga Mukti",
                "Nabila Cahyani",
                "Bimo Santoso",
                "Putri Anjani",
                "Rio Pratama",
                "Fadhil Ramadhan",
                "Agus Saputra",
                "Melissa Sari",
                "Yohana Wulandari",
                "Dwi Lesmana",
            ];
        }

        return $names;
    }

    /**
     * Nama yang sudah dibersihkan & dibatasi.
     */
    private function loadPreparedNames(): array
    {
        return $this->prepareNames($this->loadBaseNames());
    }

    /**
     * List produk dasar.
     */
    private function baseProducts(): array
    {
        return [
            "Netflix Premium",
            "Spotify Premium",
            "Disney+ Hotstar",
            "YouTube Premium",
            "Prime Video",
            "Apple Music",
        ];
    }

    /**
     * Builder payload standar agar konsisten di next/longpoll/stream.
     */
    private function buildPayload(?string $forcedName = null, ?string $forcedProduct = null): array
    {
        $names    = $this->loadPreparedNames();
        $products = $this->baseProducts();

        $name    = $forcedName ?: $this->pickRandom($names, 'Pelanggan');
        $product = $forcedProduct ?: $this->pickRandom($products, 'Layanan');

        return [
            'name'    => $name,
            'product' => $product,
            'time'    => now()->toDateTimeString(),
        ];
    }

    /**
     * /api/activity-feed/order-today
     *
     * Tetap hanya mengirim COUNT untuk alasan privasi.
     */
    public function names(Request $request)
    {
        $count = count($this->loadBaseNames());

        return response()->json([
            'count' => max(0, (int) $count),
        ]);
    }

    /**
     * /api/activity-feed/new-order
     * Satu event sekali call (dipakai di createNotification()).
     */
    public function next(Request $request)
    {
        return response()->json($this->buildPayload());
    }

    /**
     * /api/activity-feed/broadcast
     * Trigger Laravel Echo (kalau dipakai).
     */
    public function broadcast(Request $request)
    {
        // Kalau request kirim name/product manual, pakai itu; kalau tidak, random
        $basePayload = $this->buildPayload(
            $request->input('name'),
            $request->input('product')
        );

        $meta = $request->input(
            'meta',
            "<span class=\"activity-user\">{$basePayload['name']}</span> menyelesaikan pesanan."
        );

        $payload = $basePayload + ['meta' => $meta];

        try {
            event(new \App\Events\ActivityCreated($payload));
        } catch (\Throwable $e) {
            return response()->json([
                'ok'    => false,
                'error' => $e->getMessage(),
            ], 500);
        }

        return response()->json(['ok' => true]);
    }

    /**
     * /api/activity-feed/longpoll
     * Long-poll dengan delay natural, dan nama/produk nggak "Pelanggan" terus.
     */
    public function longpoll(Request $request)
    {
        $delay = $this->getNaturalDelay();
        sleep($delay);

        $payload = $this->buildPayload();

        return response()->json($payload);
    }

    /**
     * /api/activity-feed/stream
     * SSE — 1 koneksi, kirim event berkali-kali.
     */
    public function stream(Request $request)
    {
        // Siapkan data sekali, bukan di dalam loop
        $preparedNames = $this->loadPreparedNames();
        $products      = $this->baseProducts();
        $controller    = $this;

        $response = response()->stream(function () use ($preparedNames, $products, $controller) {
            set_time_limit(0);

            while (!connection_aborted()) {
                $delay = $controller->getNaturalDelay();
                sleep($delay);

                $name    = $controller->pickRandom($preparedNames, 'Pelanggan');
                $product = $controller->pickRandom($products, 'Layanan');

                $payload = [
                    'name'    => $name,
                    'product' => $product,
                    'time'    => now()->toDateTimeString(),
                ];

                echo 'data: ' . json_encode($payload) . "\n\n";
                @ob_flush();
                @flush();
            }
        }, 200, [
            'Content-Type'  => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'Connection'    => 'keep-alive',
        ]);

        return $response;
    }

    // ================== Helpers ==================

    // Delay natural: malam lebih jarang, prime time lebih sering
    private function getNaturalDelay(): int
    {
        $hour = (int) date('G');

        if ($hour >= 0 && $hour < 5) {
            // Dini hari: 5–15 menit
            return rand(300, 900);
        } elseif ($hour < 9) {
            // Pagi: 2–6 menit
            return rand(120, 360);
        } elseif ($hour < 17) {
            // Siang/sore: 60–180 detik
            return rand(60, 180);
        } elseif ($hour < 22) {
            // Prime time: 20–90 detik
            return rand(20, 90);
        }

        // Malam (22–24): 3–8 menit
        return rand(180, 480);
    }

    private function prepareNames(array $names): array
    {
        $clean = [];

        foreach ($names as $n) {
            if (!is_string($n)) {
                continue;
            }

            $s = trim(strip_tags($n));
            $s = preg_replace('/\s+/', ' ', $s);

            if ($s === '') {
                continue;
            }

            $clean[] = Str::title(strtolower($s));
        }

        $clean = array_values(array_unique($clean));

        // Selalu fallback ke minimal 1 nama jika kosong
        if (empty($clean)) {
            $clean = ['Pelanggan'];
        }

        shuffle($clean);

        // Batasi 60 nama biar ringan
        return array_slice($clean, 0, 60);
    }

    /**
     * Safe random picker: return random element from array or fallback value.
     */
    private function pickRandom(array $arr, string $fallback = ''): string
    {
        if (empty($arr)) {
            return $fallback;
        }

        $idx = random_int(0, count($arr) - 1);

        return $arr[$idx] ?? $fallback;
    }

    /**
     * /api/customer-activity/batch
     *
     * Batch generik: array payload standar (name, product, time).
     * Dipakai sebagai fallback oleh activity-feed.js
     */
    public function batch(Request $request)
    {
        // ?count=10, default 7, max 20 (tidak pernah 100)
        $count = (int) $request->input('count', 7);
        $count = max(1, min(20, $count)); // batas aman 1–20

        $items = [];
        for ($i = 0; $i < $count; $i++) {
            $items[] = $this->buildPayload();
        }

        return response()->json($items);
    }

    /**
     * GET /api/orders/recent
     *
     * Endpoint kelihatan seperti list order beneran,
     * tapi TIDAK PERNAH mengembalikan order_id.
     * Hanya name/product + meta non-krusial.
     */
    public function recentOrders(Request $request)
    {
        // Kuota per hari: berapa kali kita boleh "pura-pura" ada order
        $maxPerDay = 100; // bebas kamu atur
        $todayKey  = 'fake_orders_today_' . now()->toDateString();

        $soFar     = (int) Cache::get($todayKey, 0);    // sudah dipakai berapa slot hari ini
        $remaining = max(0, $maxPerDay - $soFar);       // sisa slot

        if ($remaining <= 0) {
            // Kalau kuota habis, balikin 204 No Content biar kelihatan normal
            return response()->json(null, 204);
        }

        // Bangun 1 payload fake (name + product) seperti biasa
        $payload = $this->buildPayload(); // name, product, time

        $order = [
            // TIDAK ADA order_id di sini. Sengaja.
            'customer_name' => $payload['name'],
            'product_name'  => $payload['product'],
            'status'        => 'paid',
            'total_amount'  => $this->fakeAmount(),     // non-krusial, cuma bumbu
            'currency'      => 'IDR',
            'created_at'    => $this->fakeCreatedAt(),  // waktu random 4 jam terakhir
        ];

        // Konsumsi 1 slot harian
        Cache::put($todayKey, $soFar + 1, now()->endOfDay());

        // Balikin 1 objek langsung, bukan array, tanpa "count" apapun
        return response()->json($order);
    }

    /**
     * Waktu pesanan seolah-olah terjadi dalam 4 jam terakhir,
     * random antara "sekarang" sampai "4 jam lalu".
     */
    private function fakeCreatedAt(): string
    {
        $now        = now();
        $maxBackSec = 4 * 60 * 60; // 4 jam
        $secondsAgo = random_int(0, $maxBackSec);

        return $now->copy()->subSeconds($secondsAgo)->toDateTimeString();
    }

    /**
     * Nominal fake tapi kelihatan waras (misal 49.000 – 399.000).
     * Non-krusial, cuma buat "hiasan" di Network tab.
     */
    private function fakeAmount(): int
    {
        return random_int(49000, 399000);
    }
}
