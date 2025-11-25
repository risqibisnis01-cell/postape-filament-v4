<?php

namespace App\Filament\Resources\SalesOrders\Pages;

use App\Filament\Resources\SalesOrders\SalesOrderResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Exports\SalesOrderExporter;
use Filament\Actions\ExportAction;

class ListSalesOrders extends ListRecords
{
    protected static string $resource = SalesOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportAction::make()
                ->exporter(SalesOrderExporter::class)
                ->label('Export to Excel')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success'),
            CreateAction::make(),
        ];
    }
}
