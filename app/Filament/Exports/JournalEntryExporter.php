<?php

namespace App\Filament\Exports;

use App\Models\JournalEntry;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class JournalEntryExporter extends Exporter
{
    protected static ?string $model = JournalEntry::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('date')->label('Date'),
            ExportColumn::make('reference_number')->label('Ref No'),
            ExportColumn::make('description')->label('Description'),

            // Polymorphic relation (What triggered this?)
            ExportColumn::make('reference_type')
                ->label('Source')
                ->formatStateUsing(fn($state) => class_basename($state)),

            ExportColumn::make('total_amount')->label('Amount'),
            ExportColumn::make('created_at')->label('Created At'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        return 'Journal export completed. ' . number_format($export->successful_rows) . ' rows exported.';
    }
}
