<?php

namespace App\Filament\Widgets;

use App\Models\ProductSubscription;
use App\Models\User;
use Carbon\Carbon;
use Filament\Notifications\Notification;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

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
        // Calculate revenue from paid subscriptions
        $revenue = ProductSubscription::where('is_paid', true)->sum('total_amount');

        // Determine the number of new orders and customers for today
        $today = Carbon::today();
        $newOrders = ProductSubscription::whereDate('created_at', $today)->count();
        $newCustomers = User::whereDate('created_at', $today)->count();

        // Count the total number of customers
        // $totalCustomers = User::count();

        // Trigger a notification if there are new orders
        if ($newOrders > 0) {
            Notification::make()
                ->title('New orders')
                ->body("There are {$newOrders} new order(s) today.")
                ->icon('heroicon-o-bell')
                ->success()
                ->send();
        }

        return [
            Stat::make('Revenue', 'IDR ' . number_format($revenue, 0, ',', '.'))
                ->description('Total revenue from paid orders')
                ->descriptionIcon('heroicon-o-currency-dollar')
                ->color('success'),

            Stat::make('New Customers', $newCustomers)
                ->description("Customers registered today")
                ->descriptionIcon('heroicon-o-user-plus')
                ->color('info'),

            Stat::make('New Orders', $newOrders)
                ->description("Orders created today")
                ->descriptionIcon('heroicon-o-shopping-cart')
                ->color('warning'),

            // Stat::make('Total Customers', $totalCustomers)
            //     ->description('All registered customers')
            //     ->descriptionIcon('heroicon-o-users')
            //     ->color('primary'),
        ];
    }
}
