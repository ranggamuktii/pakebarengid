<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfileMenuController extends Controller
{
    public function index(Request $request)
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

        $subscriptions = DB::table('product_subscriptions')
            ->leftJoin('products', 'products.id', '=', 'product_subscriptions.product_id')
            ->where('product_subscriptions.email', $email)
            ->orderByDesc('product_subscriptions.id')
            ->select([
                'product_subscriptions.id',
                'product_subscriptions.booking_trx_id',
                'product_subscriptions.is_paid',
                'product_subscriptions.total_amount',
                'product_subscriptions.total_tax_amount',
                'product_subscriptions.duration',
                'products.name as product_name',
                'products.slug as product_slug',
            ])
            ->paginate(10);

        $subscriptions->appends(['tab' => 'subscriptions']);

        return view('profile.menu', compact(
            'total',
            'paid',
            'unpaid',
            'subscriptions'
        ));
    }
}
