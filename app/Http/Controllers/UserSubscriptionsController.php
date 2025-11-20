<?php

namespace App\Http\Controllers;

use App\Models\ProductSubscription; // 1. Ganti DB dengan Model
use Illuminate\Support\Facades\Auth;

class UserSubscriptionsController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 2. Ganti query DB::table menjadi Eloquent dengan relasi
        $subscriptions = ProductSubscription::with('product')
            ->where('email', $user->email) // atau bisa juga where('user_id', $user->id)
            ->latest('id')
            ->paginate(10);

        $tab = 'subscriptions';

        return view('profile.menu', compact(
            'tab',
            'subscriptions'
        ));
    }
}
