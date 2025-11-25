<?php

namespace App\Filament\Resources\Suppliers\Pages;

use App\Filament\Exports\SupplierExporter; // Import Exporter
use App\Filament\Resources\Suppliers\SupplierResource;
use Filament\Actions;
use Filament\Actions\ExportAction; // Import Action
use Filament\Resources\Pages\ListRecords;

class ListSuppliers extends ListRecords
{
    protected static string $resource = SupplierResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportAction::make()
                ->exporter(SupplierExporter::class)
                ->label('Export Excel')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray'),

            Actions\CreateAction::make(),
        ];
    }
}
