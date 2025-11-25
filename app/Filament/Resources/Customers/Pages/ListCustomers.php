<?php

namespace App\Filament\Resources\Customers\Pages;

use App\Filament\Exports\CustomerExporter; // Import Exporter
use App\Filament\Resources\Customers\CustomerResource;
use Filament\Actions;
use Filament\Actions\ExportAction; // Import Action
use Filament\Resources\Pages\ListRecords;

class ListCustomers extends ListRecords
{
    protected static string $resource = CustomerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportAction::make()
                ->exporter(CustomerExporter::class)
                ->label('Export Excel')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray'),

            Actions\CreateAction::make(),
        ];
    }
}
