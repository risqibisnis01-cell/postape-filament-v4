<?php

namespace App\Filament\Resources\JournalEntries\Pages;

use App\Filament\Exports\JournalEntryExporter; // Import Exporter
use App\Filament\Resources\JournalEntries\JournalEntryResource;
use Filament\Actions;
use Filament\Actions\ExportAction; // Import Action
use Filament\Resources\Pages\ListRecords;

class ListJournalEntries extends ListRecords
{
    protected static string $resource = JournalEntryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportAction::make()
                ->exporter(JournalEntryExporter::class)
                ->label('Export Excel')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray'),

            Actions\CreateAction::make(),
        ];
    }
}
