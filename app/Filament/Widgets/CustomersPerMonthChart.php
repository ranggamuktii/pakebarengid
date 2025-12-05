<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\ChartWidget;

/**
 * Line chart widget that visualizes how many customers were created each month.
 *
 * This widget queries the User model and groups records by their year‑month
 * creation date, producing a count for each period. The returned data is
 * formatted for consumption by Filament's ChartWidget component, rendering
 * a line chart labelled "Customers per Month". The visibility of the
 * overridden methods matches the public visibility of the parent methods
 * defined on ChartWidget.
 */
class CustomersPerMonthChart extends ChartWidget
{
    protected static ?int $sort = 4;
    protected static ?string $maxHeight = '300px';

    /**
     * Provide a heading for the widget shown above the chart.
     */
    public function getHeading(): string
    {
        return '👥 Customer Growth';
    }

    public function getDescription(): ?string
    {
        return 'New customer registrations over the last 12 months';
    }

    /**
     * Specify the chart type.
     */
    public function getType(): string
    {
        return 'line';
    }

    /**
     * Build the data array for the chart.
     *
     * @return array<string, mixed>
     */
    protected function getData(): array
    {
        // Group users by year-month of their creation date and count them
        $data = User::query()
            ->whereNotNull('created_at')
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $labels = array_keys($data);
        $values = array_values($data);

        return [
            'datasets' => [
                [
                    'label' => 'Customers',
                    'data' => $values,
                    // Use a consistent accent colour for the line
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.3)',
                    'fill' => true,
                ],
            ],
            'labels' => $labels,
        ];
    }
}
