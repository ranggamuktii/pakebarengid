<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\ProductSubscription;
use Illuminate\Support\Facades\Cache;

class ProductSubscriptionStats extends StatsOverviewWidget
{
    public static function canView(): bool
    {
        return false;
    }
    protected function getStats(): array
    {
        $stats = Cache::remember('product_subscription_stats', 60, function () {
            $totalTransactions = ProductSubscription::count();

            $approvedQuery = ProductSubscription::where('is_paid', true);

            return [
                'totalTransactions' => $totalTransactions,
                'approvedTransactions' => (clone $approvedQuery)->count(),
                'totalRevenue' => (clone $approvedQuery)->sum('total_amount'),
            ];
        });

        $totalTransactions = $stats['totalTransactions'];
        $approvedTransactions = $stats['approvedTransactions'];
        $totalRevenue = $stats['totalRevenue'];

        return [
            Stat::make('Total Transactions', $totalTransactions)
                ->description('All transactions')
                ->descriptionIcon('heroicon-o-currency-dollar'),

            Stat::make('Approved Transactions', $approvedTransactions)
                ->description('Approved transactions')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('success'),

            Stat::make('Total Revenue', 'IDR ' . number_format($totalRevenue))
                ->description('Revenue from approved transactions')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('success'),
        ];
    }
}
