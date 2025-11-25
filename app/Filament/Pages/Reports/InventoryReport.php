<?php

namespace App\Filament\Pages\Reports;

use App\Models\Product;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\Summarizers\Summarizer;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Filament\Support\Enums\Alignment;
use Illuminate\Support\Facades\DB;
use UnitEnum;

class InventoryReport extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPresentationChartLine;
    protected static string|UnitEnum|null $navigationGroup = 'Reports';
    protected static ?int $navigationSort = 2;
    protected static ?string $title = 'Inventory Valuation';
    protected string $view = 'filament.pages.reports.inventory-report';

    public static function canAccess(): bool
    {
        return auth()->user()->can('view_financial_reports');
    }

    public function table(Table $table): Table
    {
        $currency = filament()->getTenant()?->currency ?? 'USD';

        return $table
            ->query(Product::query()->where('is_active', true))
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('sku')
                    ->label('SKU')
                    ->searchable(),

                TextColumn::make('stock_quantity')
                    ->label('Stock Qty')
                    ->numeric()
                    ->sortable()
                    ->alignment(Alignment::Right),

                TextColumn::make('cost_price')
                    ->label('Unit Cost')
                    ->money($currency) // Dynamic
                    ->sortable()
                    ->alignment(Alignment::Right),

                TextColumn::make('inventory_value')
                    ->label('Total Asset Value')
                    ->state(fn(Product $record) => $record->stock_quantity * $record->cost_price)
                    ->money($currency) // Dynamic
                    ->alignment(Alignment::Right)
                    ->weight('bold')
                    ->sortable(query: function ($query, $direction) {
                        return $query->orderByRaw('(stock_quantity * cost_price) ' . $direction);
                    })
                    ->summarize(
                        Summarizer::make()
                            ->label('Total Inventory Value')
                            ->money($currency) // Dynamic
                            ->using(fn($query) => $query->sum(DB::raw('stock_quantity * cost_price')))
                    ),
            ])
            ->defaultSort('name')
            ->striped()
            ->paginated([25, 50, 100, 'all']);
    }
}
