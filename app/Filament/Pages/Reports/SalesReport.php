<?php

namespace App\Filament\Pages\Reports;

use App\Enums\OrderStatus;
use App\Models\SalesOrder;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Components\DatePicker;
use Filament\Support\Enums\Alignment;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class SalesReport extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCurrencyDollar;
    protected static string|UnitEnum|null $navigationGroup = 'Reports';
    protected static ?int $navigationSort = 1;
    protected static ?string $title = 'Sales Revenue Report';
    protected string $view = 'filament.pages.reports.sales-report';

    public static function canAccess(): bool
    {
        return auth()->user()->can('view_financial_reports');
    }

    public function table(Table $table): Table
    {
        $currency = filament()->getTenant()?->currency ?? 'USD';

        return $table
            ->query(SalesOrder::query())
            ->columns([
                TextColumn::make('order_date')
                    ->date()
                    ->sortable(),

                TextColumn::make('reference_number')
                    ->searchable(),

                TextColumn::make('customer.name')
                    ->searchable(),

                TextColumn::make('status')
                    ->badge(),

                TextColumn::make('subtotal')
                    ->money($currency)
                    ->alignment(Alignment::Right)
                    ->summarize(Sum::make()->money($currency)->label('Net Sales')),

                TextColumn::make('tax_amount')
                    ->label('Tax')
                    ->money($currency)
                    ->alignment(Alignment::Right)
                    ->summarize(Sum::make()->money($currency)),

                TextColumn::make('grand_total')
                    ->money($currency)
                    ->weight('bold')
                    ->alignment(Alignment::Right)
                    ->summarize(Sum::make()->money($currency)->label('Total Revenue')),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(OrderStatus::class)
                    ->default(OrderStatus::Completed->value),

                Filter::make('order_date')
                    ->schema([
                        DatePicker::make('created_from')->label('From Date'),
                        DatePicker::make('created_until')->label('To Date'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn(Builder $query, $date) => $query->whereDate('order_date', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn(Builder $query, $date) => $query->whereDate('order_date', '<=', $date),
                            );
                    }),
            ])
            ->defaultSort('order_date', 'desc')
            ->striped();
    }
}
