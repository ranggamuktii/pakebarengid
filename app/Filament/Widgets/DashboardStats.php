<?php

namespace App\Filament\Widgets;

use App\Models\ProductSubscription;
use App\Models\User;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Cache;

/**
 * Dashboard statistics widget with date range filtering.
 */
class DashboardStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    public ?string $filter = 'today';

    /**
     * Define the filters for the stats widget.
     */
    protected function getFilters(): ?array
    {
        return [
            'today' => 'Today',
            'yesterday' => 'Yesterday',
            'last_7_days' => 'Last 7 Days',
            'last_30_days' => 'Last 30 Days',
            'this_month' => 'This Month',
            'last_month' => 'Last Month',
        ];
    }

    /**
     * Get the date range based on the selected filter.
     * Returns current period and previous period for comparison.
     */
    protected function getDateRange(): array
    {
        $today = Carbon::today();

        return match ($this->filter) {
            'yesterday' => [
                'start' => $today->copy()->subDay(),
                'end' => $today->copy()->subDay()->endOfDay(),
                'prev_start' => $today->copy()->subDays(2),
                'prev_end' => $today->copy()->subDays(2)->endOfDay(),
            ],
            'last_7_days' => [
                'start' => $today->copy()->subDays(6),
                'end' => $today->copy()->endOfDay(),
                'prev_start' => $today->copy()->subDays(13),
                'prev_end' => $today->copy()->subDays(7)->endOfDay(),
            ],
            'last_30_days' => [
                'start' => $today->copy()->subDays(29),
                'end' => $today->copy()->endOfDay(),
                'prev_start' => $today->copy()->subDays(59),
                'prev_end' => $today->copy()->subDays(30)->endOfDay(),
            ],
            'this_month' => [
                'start' => $today->copy()->startOfMonth(),
                'end' => $today->copy()->endOfDay(),
                'prev_start' => $today->copy()->subMonth()->startOfMonth(),
                'prev_end' => $today->copy()->subMonth()->endOfMonth(),
            ],
            'last_month' => [
                'start' => $today->copy()->subMonth()->startOfMonth(),
                'end' => $today->copy()->subMonth()->endOfMonth(),
                'prev_start' => $today->copy()->subMonths(2)->startOfMonth(),
                'prev_end' => $today->copy()->subMonths(2)->endOfMonth(),
            ],
            default => [ // 'today'
                'start' => $today,
                'end' => $today->copy()->endOfDay(),
                'prev_start' => $today->copy()->subDay(),
                'prev_end' => $today->copy()->subDay()->endOfDay(),
            ],
        };
    }

    /**
     * Calculate and return the statistical cards to display.
     */
    protected function getStats(): array
    {
        $dateRange = $this->getDateRange();
        $cacheKey = 'dashboard_stats_' . $this->filter;

        $stats = Cache::remember($cacheKey, 60, function () use ($dateRange) {
            $startDate = $dateRange['start'];
            $endDate = $dateRange['end'];
            $prevStartDate = $dateRange['prev_start'];
            $prevEndDate = $dateRange['prev_end'];

            // Calculate revenue for current period
            $revenue = ProductSubscription::where('is_paid', true)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->sum('total_amount');

            // Calculate revenue for previous period
            $prevRevenue = ProductSubscription::where('is_paid', true)
                ->whereBetween('created_at', [$prevStartDate, $prevEndDate])
                ->sum('total_amount');

            // Calculate orders for current period
            $orders = ProductSubscription::whereBetween('created_at', [$startDate, $endDate])
                ->count();

            // Calculate orders for previous period
            $prevOrders = ProductSubscription::whereBetween('created_at', [$prevStartDate, $prevEndDate])
                ->count();

            // Calculate customers for current period
            $customers = User::whereBetween('created_at', [$startDate, $endDate])
                ->count();

            // Calculate customers for previous period
            $prevCustomers = User::whereBetween('created_at', [$prevStartDate, $prevEndDate])
                ->count();

            // Active subscriptions (global, not time-based)
            $activeSubscriptions = ProductSubscription::where('is_paid', true)
                ->where(function ($q) {
                    $q->whereNull('qris_expires_at')
                        ->orWhere('qris_expires_at', '>', now());
                })
                ->count();

            // Calculate 7-day trends for chart
            $chartStartDate = Carbon::today()->subDays(6);
            $chartEndDate = Carbon::today()->endOfDay();

            $subscriptionsByDate = ProductSubscription::query()
                ->selectRaw('DATE(created_at) as d, SUM(CASE WHEN is_paid = 1 THEN total_amount ELSE 0 END) as revenue')
                ->whereBetween('created_at', [$chartStartDate, $chartEndDate])
                ->groupBy('d')
                ->pluck('revenue', 'd');

            $ordersByDate = ProductSubscription::query()
                ->selectRaw('DATE(created_at) as d, COUNT(*) as orders')
                ->whereBetween('created_at', [$chartStartDate, $chartEndDate])
                ->groupBy('d')
                ->pluck('orders', 'd');

            $customersByDate = User::query()
                ->selectRaw('DATE(created_at) as d, COUNT(*) as customers')
                ->whereBetween('created_at', [$chartStartDate, $chartEndDate])
                ->groupBy('d')
                ->pluck('customers', 'd');

            $revenueTrend = [];
            $ordersTrend = [];
            $customersTrend = [];

            for ($i = 0; $i < 7; $i++) {
                $date = $chartStartDate->copy()->addDays($i)->toDateString();
                $revenueTrend[] = (float) ($subscriptionsByDate[$date] ?? 0);
                $ordersTrend[] = (int) ($ordersByDate[$date] ?? 0);
                $customersTrend[] = (int) ($customersByDate[$date] ?? 0);
            }

            return [
                'revenue' => $revenue,
                'prevRevenue' => $prevRevenue,
                'orders' => $orders,
                'prevOrders' => $prevOrders,
                'customers' => $customers,
                'prevCustomers' => $prevCustomers,
                'activeSubscriptions' => $activeSubscriptions,
                'revenueTrend' => $revenueTrend,
                'ordersTrend' => $ordersTrend,
                'customersTrend' => $customersTrend,
            ];
        });

        $revenue = $stats['revenue'];
        $prevRevenue = $stats['prevRevenue'];
        $orders = $stats['orders'];
        $prevOrders = $stats['prevOrders'];
        $customers = $stats['customers'];
        $prevCustomers = $stats['prevCustomers'];
        $activeSubscriptions = $stats['activeSubscriptions'];
        $revenueTrend = $stats['revenueTrend'];
        $ordersTrend = $stats['ordersTrend'];
        $customersTrend = $stats['customersTrend'];

        // Calculate percentage changes
        $revenueChange = $prevRevenue > 0
            ? round((($revenue - $prevRevenue) / $prevRevenue) * 100, 1)
            : ($revenue > 0 ? 100 : 0);

        $ordersChange = $prevOrders > 0
            ? round((($orders - $prevOrders) / $prevOrders) * 100, 1)
            : ($orders > 0 ? 100 : 0);

        $customersChange = $prevCustomers > 0
            ? round((($customers - $prevCustomers) / $prevCustomers) * 100, 1)
            : ($customers > 0 ? 100 : 0);

        // Format period label
        $periodLabel = match ($this->filter) {
            'today' => 'vs Yesterday',
            'yesterday' => 'vs 2 Days Ago',
            'last_7_days' => 'vs Previous 7 Days',
            'last_30_days' => 'vs Previous 30 Days',
            'this_month' => 'vs Last Month',
            'last_month' => 'vs 2 Months Ago',
            default => 'vs Yesterday',
        };

        // Format descriptions with percentage change
        $revenueDesc = ($revenueChange >= 0 ? '+' : '') . $revenueChange . '% ' . $periodLabel;
        $ordersDesc = ($ordersChange >= 0 ? '+' : '') . $ordersChange . '% ' . $periodLabel;
        $customersDesc = ($customersChange >= 0 ? '+' : '') . $customersChange . '% ' . $periodLabel;

        // Determine icons and colors
        $revenueIcon = $revenueChange >= 0 ? 'heroicon-o-arrow-trending-up' : 'heroicon-o-arrow-trending-down';
        $revenueColor = $revenueChange >= 0 ? 'success' : 'danger';

        $ordersIcon = $ordersChange >= 0 ? 'heroicon-o-arrow-trending-up' : 'heroicon-o-arrow-trending-down';
        $ordersColor = $ordersChange >= 0 ? 'success' : 'danger';

        $customersIcon = $customersChange >= 0 ? 'heroicon-o-arrow-trending-up' : 'heroicon-o-arrow-trending-down';
        $customersColor = $customersChange >= 0 ? 'success' : 'danger';

        return [
            Stat::make('💰 Total Revenue', 'IDR ' . number_format($revenue, 0, ',', '.'))
                ->description($revenueDesc)
                ->descriptionIcon($revenueIcon)
                ->chart($revenueTrend)
                ->color($revenueColor)
                ->extraAttributes([
                    'class' => 'hover:scale-105 transition-transform',
                ]),

            Stat::make('📦 Orders', $orders)
                ->description($ordersDesc)
                ->descriptionIcon($ordersIcon)
                ->chart($ordersTrend)
                ->color($ordersColor)
                ->extraAttributes([
                    'class' => 'hover:scale-105 transition-transform',
                ]),

            Stat::make('👥 New Customers', $customers)
                ->description($customersDesc)
                ->descriptionIcon($customersIcon)
                ->chart($customersTrend)
                ->color($customersColor)
                ->extraAttributes([
                    'class' => 'hover:scale-105 transition-transform',
                ]),

            Stat::make('✅ Active Subscriptions', $activeSubscriptions)
                ->description('Paid & active')
                ->descriptionIcon('heroicon-o-check-badge')
                ->color('info')
                ->extraAttributes([
                    'class' => 'hover:scale-105 transition-transform',
                ]),
        ];
    }
}
