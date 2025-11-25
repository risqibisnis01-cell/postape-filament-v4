<?php

namespace App\Filament\Exports;

use App\Models\Supplier;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class SupplierExporter extends Exporter
{
    protected static ?string $model = Supplier::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('name')->label('Supplier Name'),
            ExportColumn::make('contact_person')->label('Contact Person'),
            ExportColumn::make('email')->label('Email'),
            ExportColumn::make('phone')->label('Phone'),
            ExportColumn::make('address')->label('Address'),

            // Useful metric: How many POs have we sent them?
            ExportColumn::make('purchase_orders_count')
                ->counts('purchaseOrders')
                ->label('Total POs'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        return 'Supplier export completed. ' . number_format($export->successful_rows) . ' rows exported.';
    }
}
