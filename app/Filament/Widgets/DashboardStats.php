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


    protected static ?int $sort = 2;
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

            // Aggregate values
            $revenue = ProductSubscription::where('is_paid', true)->sum('total_amount');
            $newOrders = ProductSubscription::whereDate('created_at', $today)->count();
            $newCustomers = User::whereDate('created_at', $today)->count();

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
                'newOrders' => $newOrders,
                'newCustomers' => $newCustomers,
                'revenueTrend' => $revenueTrend,
                'ordersTrend' => $ordersTrend,
                'customersTrend' => $customersTrend,
            ];
        });

        $revenue = $stats['revenue'];
        $newOrders = $stats['newOrders'];
        $newCustomers = $stats['newCustomers'];
        $revenueTrend = $stats['revenueTrend'];
        $ordersTrend = $stats['ordersTrend'];
        $customersTrend = $stats['customersTrend'];

        // Calculate changes between the first and last points in the trend
        $revChange = $revenueTrend[6] - $revenueTrend[0];
        $ordersChange = $ordersTrend[6] - $ordersTrend[0];
        $customersChange = $customersTrend[6] - $customersTrend[0];

        // Format descriptions and determine icons/colours based on change direction
        $revDescription = number_format(abs($revChange)) . ' ' . ($revChange >= 0 ? 'increase' : 'decrease');
        $revIcon      = $revChange      >= 0 ? 'heroicon-o-arrow-trending-up' : 'heroicon-o-arrow-trending-down';
        $revColour = $revChange >= 0 ? 'success' : 'danger';

        $ordersDescription = number_format(abs($ordersChange)) . ' ' . ($ordersChange >= 0 ? 'increase' : 'decrease');
        $ordersIcon   = $ordersChange   >= 0 ? 'heroicon-o-arrow-trending-up' : 'heroicon-o-arrow-trending-down';
        $ordersColour = $ordersChange >= 0 ? 'success' : 'danger';

        $customersDescription = number_format(abs($customersChange)) . ' ' . ($customersChange >= 0 ? 'increase' : 'decrease');
        $customersIcon = $customersChange >= 0 ? 'heroicon-o-arrow-trending-up' : 'heroicon-o-arrow-trending-down';
        $customersColour = $customersChange >= 0 ? 'success' : 'danger';

        return [
            Stat::make('Revenue', 'IDR ' . number_format($revenue, 0, ',', '.'))
                ->description($revDescription)
                ->descriptionIcon($revIcon)
                ->chart($revenueTrend)
                ->color($revColour),

            Stat::make('New Customers', $newCustomers)
                ->description($customersDescription)
                ->descriptionIcon($customersIcon)
                ->chart($customersTrend)
                ->color($customersColour),

            Stat::make('New Orders', $newOrders)
                ->description($ordersDescription)
                ->descriptionIcon($ordersIcon)
                ->chart($ordersTrend)
                ->color($ordersColour),

            // Stat::make('Total Customers', $totalCustomers)
            //     ->description('All registered customers')
            //     ->descriptionIcon('heroicon-o-users')
            //     ->color('primary'),
        ];
    }
}
