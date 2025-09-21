<?php

namespace App\Http\Controllers;

use App\Models\ProductSubscription; // <-- TAMBAHKAN INI
use App\Models\GroupParticipant; // <-- TAMBAHKAN INI JIKA ANDA PUNYA MODELNYA
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProfileMenuController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil user dengan cara yang lebih aman.
        $user = $request->user();

        // 2. Tambahkan pengaman jika user tiba-tiba null.
        if (!$user) {
            // Ini seharusnya tidak akan pernah terjadi karena ada middleware,
            // tapi ini adalah praktik yang baik.
            return redirect()->route('login');
        }

        // NORMALISASI TAB + FALLBACK
        $allowed = ['dashboard', 'subscriptions', 'settings'];
        $rawTab  = strtolower(trim($request->query('tab', 'dashboard')));
        $tab     = in_array($rawTab, $allowed, true) ? $rawTab : 'dashboard';

        // siapkan default agar view tidak error
        $total = $paid = $unpaid = $groups = 0;
        $recent = collect();
        $subscriptions = null;

        if ($tab === 'dashboard') {
            // 3. Gunakan Eloquent Model, ini lebih bersih dan aman
            $total  = ProductSubscription::where('email', $user->email)->count();
            $paid   = ProductSubscription::where('email', 'email', $user->email)->where('is_paid', true)->count();
            $unpaid = $total - $paid;

            // Jika Anda punya model GroupParticipant, gunakan ini:
            // $groups = GroupParticipant::where('email', 'email', $user->email)->count();
            // Jika tidak, biarkan yang lama:
            $groups = DB::table('group_participants')->where('email', $user->email)->count();

            $recent = ProductSubscription::with('product') // Menggunakan relasi Eloquent
                ->where('email', $user->email)
                ->latest('id') // Cara singkat untuk orderByDesc('id')
                ->limit(5)
                ->get();
        }

        if ($tab === 'subscriptions') {
            $subscriptions = ProductSubscription::with('product')
                ->where('email', $user->email)
                ->latest('id')
                ->paginate(10)
                ->withQueryString();
        }

        return view('profile.menu', compact(
            'tab',
            'total',
            'paid',
            'unpaid',
            'groups',
            'recent',
            'subscriptions',
            'user'
        ));
    }
}
