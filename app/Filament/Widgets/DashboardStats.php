<?php

namespace App\Filament\Widgets;

use App\Models\ProductSubscription;
use App\Models\User;
use Carbon\Carbon;
use Filament\Notifications\Notification;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Cache;

/**
 * Dashboard statistics widget.
 *
 * This widget aggregates key business metrics for the admin dashboard.
 * It displays the total revenue from paid subscriptions, the number of new
 * customers and orders created today, and the total number of customers in
 * the system. When new orders are detected, a notification is emitted via
 * Filament's notification system so that administrators are promptly
 * informed. This widget can be registered globally in the panel provider
 * to appear on the default dashboard page.
 */
class DashboardStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    /**
     * Calculate and return the statistical cards to display.
     *
     * @return array<int, Stat>
     */
    protected function getStats(): array
    {
        $stats = Cache::remember('dashboard_stats', 60, function () {
            $today = Carbon::today();
            $startDate = $today->copy()->subDays(6);
            $yesterday = $today->copy()->subDay();

            // Aggregate values
            $revenue = ProductSubscription::where('is_paid', true)->sum('total_amount');
            $revenueToday = ProductSubscription::where('is_paid', true)
                ->whereDate('created_at', $today)
                ->sum('total_amount');
            $revenueYesterday = ProductSubscription::where('is_paid', true)
                ->whereDate('created_at', $yesterday)
                ->sum('total_amount');

            $newOrders = ProductSubscription::whereDate('created_at', $today)->count();
            $newOrdersYesterday = ProductSubscription::whereDate('created_at', $yesterday)->count();

            $newCustomers = User::whereDate('created_at', $today)->count();
            $newCustomersYesterday = User::whereDate('created_at', $yesterday)->count();

            $totalCustomers = User::count();
            $activeSubscriptions = ProductSubscription::where('is_paid', true)
                ->where(function ($q) {
                    $q->whereNull('qris_expires_at')
                        ->orWhere('qris_expires_at', '>', now());
                })
                ->count();

            // 7-day trends using grouped queries
            $subscriptionsByDate = ProductSubscription::query()
                ->selectRaw('DATE(created_at) as d, SUM(CASE WHEN is_paid = 1 THEN total_amount ELSE 0 END) as revenue, COUNT(*) as orders')
                ->whereDate('created_at', '>=', $startDate)
                ->whereDate('created_at', '<=', $today)
                ->groupBy('d')
                ->pluck('revenue', 'd',);

            $ordersByDate = ProductSubscription::query()
                ->selectRaw('DATE(created_at) as d, COUNT(*) as orders')
                ->whereDate('created_at', '>=', $startDate)
                ->whereDate('created_at', '<=', $today)
                ->groupBy('d')
                ->pluck('orders', 'd');

            $customersByDate = User::query()
                ->selectRaw('DATE(created_at) as d, COUNT(*) as customers')
                ->whereDate('created_at', '>=', $startDate)
                ->whereDate('created_at', '<=', $today)
                ->groupBy('d')
                ->pluck('customers', 'd');

            $revenueTrend = [];
            $ordersTrend = [];
            $customersTrend = [];

            for ($i = 0; $i < 7; $i++) {
                $date = $startDate->copy()->addDays($i)->toDateString();
                $revenueTrend[] = (float) ($subscriptionsByDate[$date] ?? 0);
                $ordersTrend[] = (int) ($ordersByDate[$date] ?? 0);
                $customersTrend[] = (int) ($customersByDate[$date] ?? 0);
            }

            return [
                'revenue' => $revenue,
                'revenueToday' => $revenueToday,
                'revenueYesterday' => $revenueYesterday,
                'newOrders' => $newOrders,
                'newOrdersYesterday' => $newOrdersYesterday,
                'newCustomers' => $newCustomers,
                'newCustomersYesterday' => $newCustomersYesterday,
                'totalCustomers' => $totalCustomers,
                'activeSubscriptions' => $activeSubscriptions,
                'revenueTrend' => $revenueTrend,
                'ordersTrend' => $ordersTrend,
                'customersTrend' => $customersTrend,
            ];
        });

        $revenue = $stats['revenue'];
        $revenueToday = $stats['revenueToday'];
        $revenueYesterday = $stats['revenueYesterday'];
        $newOrders = $stats['newOrders'];
        $newOrdersYesterday = $stats['newOrdersYesterday'];
        $newCustomers = $stats['newCustomers'];
        $newCustomersYesterday = $stats['newCustomersYesterday'];
        $totalCustomers = $stats['totalCustomers'];
        $activeSubscriptions = $stats['activeSubscriptions'];
        $revenueTrend = $stats['revenueTrend'];
        $ordersTrend = $stats['ordersTrend'];
        $customersTrend = $stats['customersTrend'];

        // Calculate percentage changes
        $revenueChange = $revenueYesterday > 0
            ? round((($revenueToday - $revenueYesterday) / $revenueYesterday) * 100, 1)
            : 0;
        $ordersChange = $newOrdersYesterday > 0
            ? round((($newOrders - $newOrdersYesterday) / $newOrdersYesterday) * 100, 1)
            : 0;
        $customersChange = $newCustomersYesterday > 0
            ? round((($newCustomers - $newCustomersYesterday) / $newCustomersYesterday) * 100, 1)
            : 0;

        // Format descriptions
        $revDescription = abs($revenueChange) . '% ' . ($revenueChange >= 0 ? 'increase' : 'decrease') . ' from yesterday';
        $revIcon = $revenueChange >= 0 ? 'heroicon-o-arrow-trending-up' : 'heroicon-o-arrow-trending-down';
        $revColour = $revenueChange >= 0 ? 'success' : 'danger';

        $ordersDescription = abs($ordersChange) . '% ' . ($ordersChange >= 0 ? 'increase' : 'decrease') . ' from yesterday';
        $ordersIcon = $ordersChange >= 0 ? 'heroicon-o-arrow-trending-up' : 'heroicon-o-arrow-trending-down';
        $ordersColour = $ordersChange >= 0 ? 'success' : 'danger';

        $customersDescription = abs($customersChange) . '% ' . ($customersChange >= 0 ? 'increase' : 'decrease') . ' from yesterday';
        $customersIcon = $customersChange >= 0 ? 'heroicon-o-arrow-trending-up' : 'heroicon-o-arrow-trending-down';
        $customersColour = $customersChange >= 0 ? 'success' : 'danger';

        return [
            Stat::make('💰 Total Revenue', 'IDR ' . number_format($revenue, 0, ',', '.'))
                ->description($revDescription)
                ->descriptionIcon($revIcon)
                ->chart($revenueTrend)
                ->color($revColour)
                ->extraAttributes([
                    'class' => 'hover:scale-105 transition-transform',
                ]),

            Stat::make('📦 New Orders Today', $newOrders)
                ->description($ordersDescription)
                ->descriptionIcon($ordersIcon)
                ->chart($ordersTrend)
                ->color($ordersColour)
                ->extraAttributes([
                    'class' => 'hover:scale-105 transition-transform',
                ]),

            Stat::make('👥 New Customers Today', $newCustomers)
                ->description($customersDescription)
                ->descriptionIcon($customersIcon)
                ->chart($customersTrend)
                ->color($customersColour)
                ->extraAttributes([
                    'class' => 'hover:scale-105 transition-transform',
                ]),

            Stat::make('✅ Active Subscriptions', $activeSubscriptions)
                ->description('Total paid & active')
                ->descriptionIcon('heroicon-o-check-badge')
                ->color('info')
                ->extraAttributes([
                    'class' => 'hover:scale-105 transition-transform',
                ]),
        ];
    }
}
