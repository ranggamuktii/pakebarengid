<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class UserSubscriptionsController extends Controller
{
    public function index()
    {
        $email = \Illuminate\Support\Facades\Auth::user()->email;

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

        $tab = 'subscriptions';

        return view('profile.menu', compact(
            'tab',
            'subscriptions'
        ));
    }
}
