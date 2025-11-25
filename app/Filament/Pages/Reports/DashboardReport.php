<?php

namespace App\Filament\Pages\Reports;

use App\Filament\Widgets\FinancialStatsOverview;
use App\Filament\Widgets\RevenueChart;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class DashboardReport extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartPie;

    protected static string|UnitEnum|null $navigationGroup = 'Reports';

    protected static ?int $navigationSort = 0; // Top of the list

    protected static ?string $title = 'Executive Dashboard';

    // FIXED: Removed 'static'. This must match the parent Page class definition.
    protected string $view = 'filament.pages.reports.dashboard-report';

    public static function canAccess(): bool
    {
        return auth()->user()->can('view_financial_reports');
    }

    protected function getWidgets(): array
    {
        return [
            FinancialStatsOverview::class,
            RevenueChart::class,
        ];
    }
}
