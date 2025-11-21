<?php

namespace App\Filament\Resources\StockTransactions\Tables;

use App\Enums\StockStatus;
use App\Enums\StockTransactionType;
use App\Models\StockTransaction;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Colors\Color;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Model;
use Filament\Notifications\Notification;
use Filament\Support\Facades\FilamentIcon;

class StockTransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reference_number')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('type')
                    ->badge()
                    ->sortable(),

                TextColumn::make('transaction_date')
                    ->date()
                    ->sortable(),

                TextColumn::make('items_count')
                    ->counts('items')
                    ->label('Items'),

                TextColumn::make('status')
                    ->badge()
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label('Created By')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('type')
                    ->options(StockTransactionType::class),
                SelectFilter::make('status')
                    ->options(StockStatus::class),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                    ->hidden(fn(StockTransaction $record) => $record->status === StockStatus::Processed),

                // --- The Process Action ---
                Action::make('process')
                    ->label('Process Stock')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Process Transaction?')
                    ->modalDescription('This will update the stock quantity for all items in this transaction. This action cannot be undone.')
                    ->action(function (StockTransaction $record) {
                        // 1. Update Stock Logic
                        foreach ($record->items as $item) {
                            $product = $item->product;

                            if ($record->type === StockTransactionType::In) {
                                $product->increment('stock_quantity', $item->quantity);
                            } else {
                                // Optional: Check for negative stock
                                // if ($product->stock_quantity < $item->quantity) { ... }
                                $product->decrement('stock_quantity', $item->quantity);
                            }
                        }

                        // 2. Mark as Processed
                        $record->update([
                            'status' => StockStatus::Processed,
                            'user_id' => auth()->id(), // Track who processed it
                        ]);

                        Notification::make()
                            ->title('Transaction Processed')
                            ->success()
                            ->send();
                    })
                    ->visible(fn(StockTransaction $record) => $record->status === StockStatus::Draft),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
