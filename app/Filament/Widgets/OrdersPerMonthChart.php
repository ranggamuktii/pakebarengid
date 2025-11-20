<?php

namespace App\Filament\Widgets;

use App\Models\ProductSubscription;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

/**
 * Line chart widget that shows how many orders were created each month.
 *
 * The chart groups product subscriptions by the year and month of their
 * creation date and counts the number of records in each group. The data
 * returned conforms to the structure expected by Filament's ChartWidget
 * component. It displays a line chart labelled “Orders per Month”.
 */
class OrdersPerMonthChart extends ChartWidget
{

    protected static ?int $sort = 2;
    /**
     * Provide a heading for the widget shown above the chart.
     *
     * This method overrides the parent ChartWidget::getHeading() method which
     * is declared as public. In PHP, the visibility of an overridden method
     * cannot be reduced. Declaring this method as public aligns the
     * visibility with the parent class and avoids a fatal error.
     */
    public function getHeading(): string
    {
        return 'Orders per Month';
    }

    /**
     * Specify the chart type. The line chart highlights trends over time.
     *
     * Like getHeading(), this method needs to match the visibility of the
     * parent method on ChartWidget. Declaring it public ensures that the
     * signature remains compatible with the base class.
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
        // Group subscriptions by year-month and count them
        $data = ProductSubscription::query()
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
                    'label' => 'Orders',
                    'data' => $values,
                    // Use a consistent primary colour for the line
                    'borderColor' => '#298c47',
                    'backgroundColor' => 'rgba(41, 140, 71, 0.3)',
                    'fill' => true,
                ],
            ],
            'labels' => $labels,
        ];
    }
}
