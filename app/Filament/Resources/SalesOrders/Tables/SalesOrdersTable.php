<?php

namespace App\Filament\Resources\SalesOrders\Tables;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\StockStatus;
use App\Enums\StockTransactionType;
use App\Models\SalesOrder;
use App\Models\StockTransaction;
use App\Models\StockTransactionItem;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;

class SalesOrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reference_number')
                    ->searchable()
                    ->weight('bold'),

                TextColumn::make('customer.name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('order_date')
                    ->date()
                    ->sortable(),

                TextColumn::make('grand_total')
                    ->money('USD')
                    ->sortable(),

                TextColumn::make('status')
                    ->badge()
                    ->sortable(),

                TextColumn::make('payment_status')
                    ->badge()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options(OrderStatus::class),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                    ->hidden(fn(SalesOrder $record) => $record->status === OrderStatus::Completed),

                // --- Complete Order Action ---
                Action::make('complete')
                    ->label('Complete Order')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Finalize Order?')
                    ->modalDescription('This will deduct stock from inventory and mark the order as completed.')
                    ->action(function (SalesOrder $record) {
                        DB::transaction(function () use ($record) {
                            // 1. Create Stock Transaction (OUT)
                            $stockTrx = StockTransaction::create([
                                'type' => StockTransactionType::Out,
                                'status' => StockStatus::Processed, // Auto-process
                                'transaction_date' => now(),
                                'note' => 'Auto-generated from Sales Order ' . $record->reference_number,
                                'user_id' => auth()->id(),
                            ]);

                            // 2. Loop Items and Deduct Stock
                            foreach ($record->items as $item) {
                                // Add to transaction history
                                StockTransactionItem::create([
                                    'stock_transaction_id' => $stockTrx->id,
                                    'product_id' => $item->product_id,
                                    'quantity' => $item->quantity,
                                ]);

                                // Deduct actual product stock
                                $item->product->decrement('stock_quantity', $item->quantity);
                            }

                            // 3. Update Order Status
                            $record->update(['status' => OrderStatus::Completed]);
                        });

                        Notification::make()
                            ->title('Order Completed & Stock Deducted')
                            ->success()
                            ->send();
                    })
                    ->visible(fn(SalesOrder $record) => $record->status !== OrderStatus::Completed && $record->status !== OrderStatus::Cancelled),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
