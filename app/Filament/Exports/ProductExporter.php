<?php

namespace App\Filament\Exports;

use App\Models\Product;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class ProductExporter extends Exporter
{
    protected static ?string $model = Product::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('sku')->label('SKU'),
            ExportColumn::make('name')->label('Product Name'),
            ExportColumn::make('category.name')->label('Category'),
            ExportColumn::make('stock_quantity')->label('Stock'),
            ExportColumn::make('cost_price')->label('Cost Price'),
            ExportColumn::make('selling_price')->label('Selling Price'),

            // Calculated Column: Total Asset Value
            ExportColumn::make('total_value')
                ->label('Total Asset Value')
                ->state(function (Product $record): float {
                    return $record->stock_quantity * $record->cost_price;
                }),

            ExportColumn::make('is_active')
                ->label('Active')
                ->formatStateUsing(fn($state) => $state ? 'Yes' : 'No'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your product export has completed and ' . number_format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }
}
