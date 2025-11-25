<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class FinancialStatsOverview extends BaseWidget
{
    // FIXED: Removed 'static'. Must match parent class definition.
    protected ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        $currency = filament()->getTenant()?->currency ?? 'USD';

        // 1. Calculate Revenue (Completed Orders)
        $revenue = SalesOrder::query()
            ->where('status', OrderStatus::Completed)
            ->sum('grand_total');

        // 2. Calculate Cost of Goods Sold (COGS) for Completed Orders
        $cogs = SalesOrderItem::query()
            ->whereHas('salesOrder', function ($query) {
                $query->where('status', OrderStatus::Completed);
            })
            ->sum(DB::raw('quantity * cost_price'));

        // 3. Gross Profit
        $profit = $revenue - $cogs;

        // 4. Open Orders Count
        $openOrders = SalesOrder::query()
            ->whereIn('status', [OrderStatus::Confirmed, OrderStatus::Processing])
            ->count();

        return [
            Stat::make('Total Revenue', $currency . ' ' . number_format($revenue, 2))
                ->description('All completed orders')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success')
                ->chart([7, 2, 10, 3, 15, 4, 17]),

            Stat::make('Gross Profit', $currency . ' ' . number_format($profit, 2))
                ->description('Revenue - Cost of Goods')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('info'),

            Stat::make('Open Orders', $openOrders)
                ->description('Needs processing')
                ->descriptionIcon('heroicon-m-clock')
                ->color($openOrders > 0 ? 'warning' : 'success'),
        ];
    }
}
