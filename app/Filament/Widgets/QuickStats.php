<?php

namespace App\Filament\Widgets;

use App\Models\ProductSubscription;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;

class QuickStats extends StatsOverviewWidget
{
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';

    protected function getStats(): array
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();

        // This month stats
        $ordersThisMonth = ProductSubscription::whereDate('created_at', '>=', $thisMonth)->count();
        $paidThisMonth = ProductSubscription::where('is_paid', true)
            ->whereDate('created_at', '>=', $thisMonth)
            ->count();
        $revenueThisMonth = ProductSubscription::where('is_paid', true)
            ->whereDate('created_at', '>=', $thisMonth)
            ->sum('total_amount');

        // Last month stats
        $ordersLastMonth = ProductSubscription::whereBetween('created_at', [
            $lastMonth,
            $lastMonth->copy()->endOfMonth()
        ])->count();

        // Pending orders
        $pendingOrders = ProductSubscription::where('is_paid', false)
            ->where(function ($q) {
                $q->whereNull('qris_expires_at')
                    ->orWhere('qris_expires_at', '>', now());
            })
            ->count();

        // Pending deliveries
        $pendingDeliveries = ProductSubscription::where('is_paid', true)
            ->where('sent_status', 'pending')
            ->count();

        // Conversion rate
        $conversionRate = $ordersThisMonth > 0
            ? round(($paidThisMonth / $ordersThisMonth) * 100, 1)
            : 0;

        // Average order value
        $avgOrderValue = $paidThisMonth > 0
            ? $revenueThisMonth / $paidThisMonth
            : 0;

        return [
            Stat::make('📈 This Month Orders', $ordersThisMonth)
                ->description('Total orders this month')
                ->descriptionIcon('heroicon-o-calendar')
                ->color('info')
                ->chart(array_fill(0, 7, $ordersThisMonth)),

            Stat::make('💳 Conversion Rate', $conversionRate . '%')
                ->description('Paid / Total orders')
                ->descriptionIcon('heroicon-o-chart-bar')
                ->color($conversionRate >= 50 ? 'success' : ($conversionRate >= 30 ? 'warning' : 'danger')),

            Stat::make('💵 Avg Order Value', 'IDR ' . number_format($avgOrderValue, 0, ',', '.'))
                ->description('Average per paid order')
                ->descriptionIcon('heroicon-o-calculator')
                ->color('success'),

            Stat::make('⏳ Pending Orders', $pendingOrders)
                ->description('Awaiting payment')
                ->descriptionIcon('heroicon-o-clock')
                ->color($pendingOrders > 0 ? 'warning' : 'success')
                ->url('/admin/product-subscriptions?tableFilters[payment_status][value]=pending'),

            Stat::make('📦 Pending Deliveries', $pendingDeliveries)
                ->description('Paid, not sent yet')
                ->descriptionIcon('heroicon-o-inbox')
                ->color($pendingDeliveries > 0 ? 'danger' : 'success')
                ->url('/admin/product-subscriptions?tableFilters[sent_status][value]=pending'),

            Stat::make('🎯 This Month Revenue', 'IDR ' . number_format($revenueThisMonth, 0, ',', '.'))
                ->description('Total paid this month')
                ->descriptionIcon('heroicon-o-banknotes')
                ->color('success'),
        ];
    }
}
