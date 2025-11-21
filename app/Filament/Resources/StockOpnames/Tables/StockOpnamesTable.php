<?php

namespace App\Filament\Resources\StockOpnames\Tables;

use App\Enums\StockStatus;
use App\Models\StockOpname;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Notifications\Notification;

class StockOpnamesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reference_number')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('opname_date')
                    ->date()
                    ->sortable(),

                TextColumn::make('items_count')
                    ->counts('items')
                    ->label('Products Counted'),

                TextColumn::make('status')
                    ->badge()
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label('Created By')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options(StockStatus::class),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                    ->hidden(fn(StockOpname $record) => $record->status === StockStatus::Processed),

                // --- Process Opname Action ---
                Action::make('process')
                    ->label('Adjust Stock')
                    ->icon('heroicon-o-clipboard-document-check')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading('Finalize Stock Opname?')
                    ->modalDescription('This will overwrite the current system stock with the physical count provided. This cannot be undone.')
                    ->action(function (StockOpname $record) {
                        // 1. Update Product Stock to match Physical Count
                        foreach ($record->items as $item) {
                            $item->product->update([
                                'stock_quantity' => $item->physical_stock
                            ]);
                        }

                        // 2. Mark as Processed
                        $record->update([
                            'status' => StockStatus::Processed,
                            'user_id' => auth()->id(),
                        ]);

                        Notification::make()
                            ->title('Stock Adjusted Successfully')
                            ->success()
                            ->send();
                    })
                    ->visible(fn(StockOpname $record) => $record->status === StockStatus::Draft),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
