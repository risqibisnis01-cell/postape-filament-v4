<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Models\SalesOrder;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class RevenueChart extends ChartWidget
{
    protected ?string $heading = 'Revenue (Last 30 Days)';

    protected ?string $maxHeight = '300px';

    // FIXED: Removed 'static' to match parent class definition
    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        // Fetch sales for last 30 days grouped by date
        $data = SalesOrder::query()
            ->where('status', OrderStatus::Completed)
            ->where('order_date', '>=', now()->subDays(30))
            ->select(
                DB::raw('DATE(order_date) as date'),
                DB::raw('SUM(grand_total) as total')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Format for Chart.js
        // We need to fill in missing days with 0 to make the line continuous
        $chartData = [];
        $labels = [];

        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $record = $data->firstWhere('date', $date);

            $labels[] = now()->subDays($i)->format('d M'); // Label: "24 Feb"
            $chartData[] = $record ? $record->total : 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Revenue',
                    'data' => $chartData,
                    'fill' => 'start',
                    'borderColor' => '#3b82f6', // Tailwind Blue-500
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
