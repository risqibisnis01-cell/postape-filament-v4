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
use Filament\Tables\Actions\Action as TableAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Actions;
use Filament\Tables\Filters\SelectFilter;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\AccountingService; // Import Service

class SalesOrdersTable
{
    public static function configure(Table $table): Table
    {
        $currency = filament()->getTenant()?->currency ?? 'USD';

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
                    ->money($currency)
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

                Action::make('complete')
                    ->label('Complete Order')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Finalize Order?')
                    ->modalDescription('This will deduct stock and record revenue in the accounting ledger.')
                    ->action(function (SalesOrder $record) {
                        DB::transaction(function () use ($record) {
                            // 1. Stock Deduction
                            $stockTrx = StockTransaction::create([
                                'type' => StockTransactionType::Out,
                                'status' => StockStatus::Processed,
                                'transaction_date' => now(),
                                'note' => 'Auto-generated from Sales Order ' . $record->reference_number,
                                'user_id' => auth()->id(),
                            ]);

                            foreach ($record->items as $item) {
                                StockTransactionItem::create([
                                    'stock_transaction_id' => $stockTrx->id,
                                    'product_id' => $item->product_id,
                                    'quantity' => $item->quantity,
                                ]);

                                $item->product->decrement('stock_quantity', $item->quantity);
                            }

                            // 2. Accounting Entries (Automated)
                            $accounting = new AccountingService();
                            $accounting->createSalesJournal($record);

                            // 3. Update Status
                            $record->update(['status' => OrderStatus::Completed]);
                        });

                        Notification::make()
                            ->title('Order Completed, Stock Deducted & Journals Created')
                            ->success()
                            ->send();
                    })
                    ->visible(fn(SalesOrder $record) => $record->status !== OrderStatus::Completed && $record->status !== OrderStatus::Cancelled),

                Action::make('print_invoice')
                    ->label('Invoice')
                    ->icon('heroicon-o-printer')
                    ->color('gray')
                    ->action(function (SalesOrder $record) {
                        return response()->streamDownload(function () use ($record) {
                            echo Pdf::loadView('pdf.sales-invoice', ['record' => $record])->stream();
                        }, 'Invoice-' . $record->reference_number . '.pdf');
                    })
                    ->visible(
                        fn(SalesOrder $record) =>
                        $record->status !== OrderStatus::Completed
                            && $record->status !== OrderStatus::Cancelled
                            && auth()->user()->can('approve_sales') // <--- ENFORCE PERMISSION HERE
                    ),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
