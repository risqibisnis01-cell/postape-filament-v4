<?php

namespace App\Filament\Exports;

use App\Models\SalesOrder;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class SalesOrderExporter extends Exporter
{
    protected static ?string $model = SalesOrder::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('reference_number')->label('Ref No'),
            ExportColumn::make('order_date')->label('Date'),
            ExportColumn::make('customer.name')->label('Customer'),
            ExportColumn::make('status')->label('Status'),
            ExportColumn::make('payment_status')->label('Payment'),

            ExportColumn::make('subtotal')->label('Subtotal'),
            ExportColumn::make('tax_amount')->label('Tax'),
            ExportColumn::make('discount_amount')->label('Discount'),
            ExportColumn::make('grand_total')->label('Grand Total'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        return 'Sales export completed. ' . number_format($export->successful_rows) . ' rows exported.';
    }
}
