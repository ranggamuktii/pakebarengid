<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ActivityFeedController extends Controller
{
    public function names(Request $request)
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

        // To avoid exposing a full list of realistic names in a public API
        // we return only the count of available names. The client will
        // generate neutral placeholder labels instead (e.g. "Member #12").

        $count = count($names); // default fallback

        return response()->json(['count' => max(0, (int) $count)]);
    }

    public function next(Request $request)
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

        $products = [
            "Netflix Premium",
            "Spotify Premium",
            "Disney+ Hotstar",
            "YouTube Premium",
            "Prime Video",
            "Apple Music",
        ];

        $preparedNames = $this->prepareNames($names);
        $name = $this->pickRandom($preparedNames, 'Pelanggan');
        $product = $this->pickRandom($products, 'Layanan');

        $payload = [
            'name' => $name,
            'product' => $product,
            'time' => now()->toDateTimeString(),
        ];

        // Tidak ada HTML/meta, hanya data polos
        return response()->json($payload);
    }

    public function broadcast(Request $request)
    {
        $preparedNames = $this->prepareNames([]);
        $name = $this->pickRandom($preparedNames, 'Pelanggan');
        $product = 'Layanan';
        $meta = "<span class=\"activity-user\">{$name}</span> menyelesaikan pesanan.";

        $payload = ['name' => $name, 'product' => $product, 'meta' => $meta];

        try {
            event(new \App\Events\ActivityCreated($payload));
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'error' => $e->getMessage()], 500);
        }

        return response()->json(['ok' => true]);
    }

    public function longpoll(Request $request)
    {
        // Atur delay lebih natural berdasarkan jam
        $delay = $this->getNaturalDelay();
        sleep($delay);

        $preparedNames = $this->prepareNames([]);
        if (empty($preparedNames)) {
            $preparedNames = ['Pelanggan'];
        }
        $name = $this->pickRandom($preparedNames, 'Pelanggan');
        $product = 'Layanan';

        $payload = [
            'name' => $name,
            'product' => $product,
            'time' => now()->toDateTimeString(),
        ];

        return response()->json($payload);
    }

    public function stream(Request $request)
    {
        $response = response()->stream(function () {
            set_time_limit(0);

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

            $preparedNames = $this->prepareNames($names);

            $products = [
                "Netflix Premium",
                "Spotify Premium",
                "Disney+ Hotstar",
                "YouTube Premium",
                "Prime Video",
            ];

            while (!connection_aborted()) {
                $delay = app(ActivityFeedController::class)->getNaturalDelay();
                sleep($delay);

                $name = $this->pickRandom($preparedNames, 'Pelanggan');
                $product = $this->pickRandom($products, 'Layanan');

                $payload = [
                    'name' => $name,
                    'product' => $product,
                    'time' => now()->toDateTimeString(),
                ];

                echo "data: " . json_encode($payload) . "\n\n";
                ob_flush();
                flush();
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'Connection' => 'keep-alive',
        ]);

        return $response;
    }

    // Delay natural: malam lebih jarang, prime time lebih sering
    private function getNaturalDelay()
    {
        $hour = (int)date('G');
        if ($hour >= 0 && $hour < 5) {
            // Dini hari: 60-120 detik
            return rand(60, 120);
        } elseif ($hour < 9) {
            // Pagi: 30-60 detik
            return rand(30, 60);
        } elseif ($hour < 17) {
            // Siang/sore: 15-40 detik
            return rand(15, 40);
        } elseif ($hour < 22) {
            // Prime time: 8-20 detik
            return rand(8, 20);
        } else {
            // Malam: 30-60 detik
            return rand(30, 60);
        }
    }

    private function prepareNames(array $names)
    {
        $clean = [];
        foreach ($names as $n) {
            if (!is_string($n)) continue;
            $s = trim(strip_tags($n));
            $s = preg_replace('/\s+/', ' ', $s);
            if ($s === '') continue;
            $clean[] = Str::title(strtolower($s));
        }

        $clean = array_values(array_unique($clean));

        // Selalu fallback ke minimal 1 nama jika kosong
        if (empty($clean)) {
            $clean = ['Pelanggan'];
        }

        shuffle($clean);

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
}
