<?php

namespace App\Filament\Resources\PurchaseOrders\Pages;

use App\Filament\Resources\PurchaseOrders\PurchaseOrderResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Exports\PurchaseOrderExporter;
use Filament\Actions\ExportAction;


class ListPurchaseOrders extends ListRecords
{
    protected static string $resource = PurchaseOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportAction::make()
                ->exporter(PurchaseOrderExporter::class)
                ->label('Export to Excel')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success'),
            CreateAction::make(),
        ];
    }
}
