<?php

namespace App\Filament\Exports;

use App\Models\Customer;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class CustomerExporter extends Exporter
{
    protected static ?string $model = Customer::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('name')->label('Customer Name'),
            ExportColumn::make('email')->label('Email'),
            ExportColumn::make('phone')->label('Phone'),
            ExportColumn::make('tax_number')->label('Tax ID'),
            ExportColumn::make('address')->label('Address'),

            // Useful metric: How many orders have they made?
            ExportColumn::make('sales_orders_count')
                ->counts('salesOrders')
                ->label('Total Orders'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        return 'Customer export completed. ' . number_format($export->successful_rows) . ' rows exported.';
    }
}
