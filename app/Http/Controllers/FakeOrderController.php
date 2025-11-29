<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class FakeOrderController extends Controller
{
    /**
     * Return an array of public-friendly names for fake orders.
     * Source priority:
     * 1. public/data/indonesian-names.json (if exists)
     * 2. internal curated fallback list
     */
    public function names(Request $request)
    {
        $names = [];

        // try public dataset first
        $publicPath = public_path('data/indonesian-names.json');
        if (File::exists($publicPath)) {
            try {
                $content = File::get($publicPath);
                $decoded = json_decode($content, true);
                if (is_array($decoded)) {
                    $names = array_values($decoded);
                }
            } catch (\Throwable $e) {
                // ignore and fallback
            }
        }

        // fallback curated list (safe public display names)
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
                "Andi Mahendra",
                "Sari Permata",
                "Dian Prameswari",
                "Rizky Pamungkas",
                "Galih Mahesa",
                "Aulia Larasati",
                "Indra Hartanto",
                "Tama Yuliani",
                "Farhan Kurniawan",
                "Hana Rahmania",
                "Aditia Firmansyah",
                "Laras Permatasari",
                "Syifa Ramadhani",
                "Cahya Maheswari",
                "Nindy Herlina",
                "Bagas Wiratama",
                "Gita Maharani",
                "Raka Mahendra",
                "Intan Widjaja",
                "Yoga Suryadi",
                "Andra Pratomo",
                "Fajar Nugraha",
                "Alya Safitri",
                "Reza Hidayat",
                "Putra Adiputra",
                "Putri Maharani",
                "Fikri Rahman",
                "Arif Wibowo",
                "Nadia Prameswari",
                "Gilang Pamungkas",
                "Nisa Amira",
                "Dinda Khairunnisa",
                "Bima Prasetyo",
                "Mega Wulandari",
                "Yudha Ramadhan",
                "Tasya Anggraini",
                "Lutfi Hartanto",
                "Amira Yuliani",
                "Kevin Saputra",
                "Dimas Kurnia",
                "Ilham Firmansyah",
                "Novi Herlina",
                "Riza Ramadhani",
                "Chika Permata",
                "Ahmad Fauzan",
                "Mira Oktaviani",
                "Hafiz Rizqullah",
                "Marcelino Aditya",
                "Ananta Wijaya",
                "Kezia Meilani",
                "Abel Prasetya",
                "Raina Cahyani",
            ];
        }

        return response()->json($this->prepareNames($names));
    }

    /**
     * Return a single fake-order payload: { name, product, meta }
     * This keeps message composition on backend only.
     */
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
                "Andi Mahendra",
                "Sari Permata",
                "Dian Prameswari",
                "Rizky Pamungkas",
                "Galih Mahesa",
                "Aulia Larasati",
                "Indra Hartanto",
                "Tama Yuliani",
                "Farhan Kurniawan",
                "Hana Rahmania",
            ];
        }

        // lists for product and message composition
        $products = [
            "Netflix Premium",
            "Spotify Premium",
            "Disney+ Hotstar",
            "YouTube Premium",
            "Prime Video",
            "Apple Music",
            "HBO GO",
            "Viu Premium",
            "iQIYI VIP",
            "Canva Pro",
            "CapCut Pro",
            "Microsoft 365",
            "Zoom Pro",
            "Google One",
            "PlayStation Plus",
            "Xbox Game Pass",
            "Nintendo Switch Online",
            "Adobe Creative Cloud",
            "Coursera Plus",
        ];

        $indoCities = [
            "Jakarta",
            "Bandung",
            "Surabaya",
            "Bekasi",
            "Depok",
            "Tangerang",
            "Bogor",
            "Makassar",
            "Yogyakarta",
            "Semarang",
            "Malang",
            "Medan",
        ];

        $paymentChannels = [
            "BCA Mobile",
            "BRImo",
            "Livin Mandiri",
            "BNI Mobile",
            "GoPay",
            "OVO",
            "DANA",
        ];

        $progressPhrases = [
            "lagi diproses tim",
            "tinggal kami aktifin",
            "udah masuk antrian",
            "lagi di-lock slotnya",
            "sisa nunggu verifikasi",
            "lagi disusun aksesnya",
            "udah dikirim ke CS",
            "lagi ngecek bukti bayar",
        ];

        $timeDescriptors = [
            "baru aja",
            "barusan banget",
            "tadi siang",
            "sore ini",
            "malam ini",
        ];

        // pick random elements
        $pick = function ($arr) {
            return $arr[array_rand($arr)];
        };

        $preparedNames = $this->prepareNames($names);
        $name = $preparedNames[array_rand($preparedNames)] ?? 'Pelanggan';
        $product = $pick($products);
        $city = $pick($indoCities);
        $channel = $pick($paymentChannels);
        $timeWord = $pick($timeDescriptors);
        $progress = $pick($progressPhrases);

        $variants = [
            "<span class=\"fake-order-user\">{$name}</span> baru pesan!",
            "<span class=\"fake-order-user\">{$name}</span> sudah checkout!",
            "Pembayaran <span class=\"fake-order-user\">{$name}</span> sukses!",
            "Akses <span class=\"fake-order-user\">{$name}</span> lagi diproses!",
        ];

        $meta = $variants[array_rand($variants)];

        $payload = ['name' => $name, 'product' => $product, 'meta' => $meta];

        // optional broadcast for Echo clients
        try {
            event(new \App\Events\FakeOrderCreated($payload));
        } catch (\Throwable $e) {
            // ignore if broadcasting not configured
        }

        return response()->json($payload);
    }

    /**
     * Trigger a single broadcasted fake-order (for testing or admin use).
     */
    public function broadcast(Request $request)
    {
        $preparedNames = $this->prepareNames([]);
        $name = $preparedNames[array_rand($preparedNames)] ?? 'Pelanggan';
        $product = 'Layanan';
        $meta = "<span class=\"fake-order-user\">{$name}</span> baru pesan!";

        $payload = ['name' => $name, 'product' => $product, 'meta' => $meta];

        try {
            event(new \App\Events\FakeOrderCreated($payload));
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'error' => $e->getMessage()], 500);
        }

        return response()->json(['ok' => true]);
    }

    /**
     * Long-poll endpoint: hold request briefly then return a generated fake-order.
     */
    public function longpoll(Request $request)
    {
        // simulate waiting for event (max 20s)
        $wait = rand(1, 8);
        sleep($wait);

        $preparedNames = $this->prepareNames([]);
        $name = $preparedNames[array_rand($preparedNames)] ?? 'Pelanggan';
        $product = 'Layanan';
        $meta = "<span class=\"fake-order-user\">{$name}</span> baru pesan!";

        $payload = ['name' => $name, 'product' => $product, 'meta' => $meta];

        return response()->json($payload);
    }

    /**
     * Stream fake-order events to client via Server-Sent Events (SSE).
     * Note: this is a simple POC. In production use broadcasting or a dedicated event server.
     */
    public function stream(Request $request)
    {
        $response = response()->stream(function () {
            set_time_limit(0);

            // prepare names once per connection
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

            // helper pickers
            $products = [
                "Netflix Premium",
                "Spotify Premium",
                "Disney+ Hotstar",
                "YouTube Premium",
                "Prime Video",
                "Apple Music",
                "HBO GO",
                "Viu Premium",
            ];

            $progressPhrases = [
                "lagi diproses tim",
                "tinggal kami aktifin",
                "udah masuk antrian",
                "lagi di-lock slotnya",
            ];

            $timeDescriptors = ["baru aja", "barusan banget", "tadi siang", "sore ini"];

            while (!connection_aborted()) {
                // random delay between events (3-12s) — backend controls cadence
                $delay = rand(3, 12);
                sleep($delay);

                $name = $preparedNames[array_rand($preparedNames)] ?? 'Pelanggan';
                $product = $products[array_rand($products)];
                $meta = [
                    "<span class=\"fake-order-user\">{$name}</span> baru pesan!",
                    "<span class=\"fake-order-user\">{$name}</span> sudah checkout!",
                    "Pembayaran <span class=\"fake-order-user\">{$name}</span> sukses!",
                    "Akses <span class=\"fake-order-user\">{$name}</span> lagi diproses!",
                ][array_rand(range(0, 3))];

                $payload = ['name' => $name, 'product' => $product, 'meta' => $meta];

                // dispatch broadcast event as well so Echo clients receive it
                try {
                    event(new \App\Events\FakeOrderCreated($payload));
                } catch (\Throwable $e) {
                    // ignore if broadcasting not configured
                }

                // SSE format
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

    /**
     * Prepare names: sanitize, dedupe, format and limit to 60
     */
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
        shuffle($clean);

        return array_slice($clean, 0, 60);
    }
}
