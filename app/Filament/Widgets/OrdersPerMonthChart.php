<?php

namespace App\Filament\Widgets;

use App\Models\ProductSubscription;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

/**
 * Enhanced line chart widget showing orders and revenue per month.
 */
class OrdersPerMonthChart extends ChartWidget
{
    protected static ?int $sort = 3;
    protected static ?string $maxHeight = '300px';
    protected static ?string $pollingInterval = '60s';

    public function getHeading(): string
    {
        return '📊 Monthly Performance';
    }

    public function getDescription(): ?string
    {
        return 'Orders and revenue trends over the last 12 months';
    }

    public function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $endDate = Carbon::now();
        $startDate = $endDate->copy()->subMonths(11)->startOfMonth();

        // Get orders and revenue by month
        $monthlyData = ProductSubscription::query()
            ->whereNotNull('created_at')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, 
                        COUNT(*) as total_orders,
                        SUM(CASE WHEN is_paid = 1 THEN total_amount ELSE 0 END) as total_revenue,
                        SUM(CASE WHEN is_paid = 1 THEN 1 ELSE 0 END) as paid_orders")
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->keyBy('month');

        $labels = [];
        $ordersData = [];
        $revenueData = [];
        $paidOrdersData = [];

        for ($i = 0; $i < 12; $i++) {
            $month = $startDate->copy()->addMonths($i)->format('Y-m');
            $monthLabel = $startDate->copy()->addMonths($i)->format('M Y');

            $labels[] = $monthLabel;
            $ordersData[] = $monthlyData->get($month)->total_orders ?? 0;
            $revenueData[] = ($monthlyData->get($month)->total_revenue ?? 0) / 1000000;
            $paidOrdersData[] = $monthlyData->get($month)->paid_orders ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Total Orders',
                    'data' => $ordersData,
                    'borderColor' => 'rgb(59, 130, 246)',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'fill' => true,
                    'tension' => 0.4,
                    'yAxisID' => 'y',
                ],
                [
                    'label' => 'Paid Orders',
                    'data' => $paidOrdersData,
                    'borderColor' => 'rgb(34, 197, 94)',
                    'backgroundColor' => 'rgba(34, 197, 94, 0.1)',
                    'fill' => true,
                    'tension' => 0.4,
                    'yAxisID' => 'y',
                ],
                [
                    'label' => 'Revenue (Million IDR)',
                    'data' => $revenueData,
                    'borderColor' => 'rgb(251, 146, 60)',
                    'backgroundColor' => 'rgba(251, 146, 60, 0.1)',
                    'fill' => true,
                    'tension' => 0.4,
                    'yAxisID' => 'y1',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                ],
            ],
            'scales' => [
                'y' => [
                    'type' => 'linear',
                    'display' => true,
                    'position' => 'left',
                    'title' => [
                        'display' => true,
                        'text' => 'Orders Count',
                    ],
                ],
                'y1' => [
                    'type' => 'linear',
                    'display' => true,
                    'position' => 'right',
                    'title' => [
                        'display' => true,
                        'text' => 'Revenue (Million IDR)',
                    ],
                    'grid' => [
                        'drawOnChartArea' => false,
                    ],
                ],
            ],
        ];
    }
}
