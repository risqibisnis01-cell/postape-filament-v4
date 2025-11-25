<?php

namespace App\Filament\Exports;

use App\Models\PurchaseOrder;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class PurchaseOrderExporter extends Exporter
{
    protected static ?string $model = PurchaseOrder::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('reference_number')->label('Ref No'),
            ExportColumn::make('order_date')->label('Date'),
            ExportColumn::make('supplier.name')->label('Supplier'),
            ExportColumn::make('status')->label('Status'),
            ExportColumn::make('total_amount')->label('Total Amount'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        return 'PO export completed. ' . number_format($export->successful_rows) . ' rows exported.';
    }
}
