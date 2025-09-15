<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class UserDashboardController extends Controller
{
    public function index()
    {
        $email = \Illuminate\Support\Facades\Auth::user()->email;

        $total = DB::table('product_subscriptions')->where('email', $email)->count();
        $paid  = DB::table('product_subscriptions')->where('email', $email)->where('is_paid', true)->count();
        $unpaid = $total - $paid;

        $groups = DB::table('group_participants')->where('email', $email)->count();

        $recent = DB::table('product_subscriptions')
            ->leftJoin('products', 'products.id', '=', 'product_subscriptions.product_id')
            ->where('product_subscriptions.email', $email)
            ->orderByDesc('product_subscriptions.id')
            ->limit(5)
            ->get([
                'product_subscriptions.booking_trx_id',
                'product_subscriptions.is_paid',
                'product_subscriptions.total_amount',
                'product_subscriptions.total_tax_amount',
                'products.name as product_name',
            ]);

        $tab = 'dashboard';

        return view('profile.menu', compact('tab', 'total', 'paid', 'unpaid', 'groups', 'recent'));
    }
}
