<?php

namespace App\Filament\Resources\PurchaseOrders\Tables;

use App\Enums\PurchaseOrderStatus;
use App\Enums\StockStatus;
use App\Enums\StockTransactionType;
use App\Models\PurchaseOrder;
use App\Models\StockTransaction;
use App\Models\StockTransactionItem;
use Filament\Tables\Actions\Action as TableAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\AccountingService; // Import Service

class PurchaseOrderTable
{
    public static function configure(Table $table): Table
    {
        $currency = filament()->getTenant()?->currency ?? 'USD';

        return $table
            ->columns([
                TextColumn::make('reference_number')
                    ->searchable()
                    ->weight('bold'),

                TextColumn::make('supplier.name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('order_date')
                    ->date()
                    ->sortable(),

                TextColumn::make('total_amount')
                    ->money($currency) // Dynamic
                    ->sortable(),

                TextColumn::make('status')
                    ->badge()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options(PurchaseOrderStatus::class),
            ])
            ->recordActions([
                EditAction::make()
                    ->hidden(fn(PurchaseOrder $record) => $record->status === PurchaseOrderStatus::Received || $record->status === PurchaseOrderStatus::Cancelled),

                Action::make('receive')
                    ->label('Receive Goods')
                    ->icon('heroicon-o-archive-box-arrow-down')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Receive Items?')
                    ->modalDescription('This will add stock, update cost prices, and record the asset value in the ledger.')
                    ->action(function (PurchaseOrder $record) {
                        DB::transaction(function () use ($record) {
                            // 1. Stock Transaction (IN)
                            $stockTrx = StockTransaction::create([
                                'type' => StockTransactionType::In,
                                'status' => StockStatus::Processed,
                                'transaction_date' => now(),
                                'note' => 'Auto-generated from PO ' . $record->reference_number,
                                'user_id' => auth()->id(),
                            ]);

                            foreach ($record->items as $item) {
                                StockTransactionItem::create([
                                    'stock_transaction_id' => $stockTrx->id,
                                    'product_id' => $item->product_id,
                                    'quantity' => $item->quantity,
                                ]);

                                $item->product->increment('stock_quantity', $item->quantity);
                                $item->product->update(['cost_price' => $item->unit_cost]);
                            }

                            // 2. Automated Accounting
                            $accounting = new AccountingService();
                            $accounting->createPurchaseJournal($record);

                            // 3. Update PO Status
                            $record->update(['status' => PurchaseOrderStatus::Received]);
                        });

                        Notification::make()
                            ->title('Goods Received & Ledger Updated')
                            ->success()
                            ->send();
                    })
                    ->visible(fn(PurchaseOrder $record) => $record->status !== PurchaseOrderStatus::Received && $record->status !== PurchaseOrderStatus::Cancelled),

                Action::make('print')
                    ->label('Print PO')
                    ->icon('heroicon-o-printer')
                    ->color('gray')
                    ->action(function (PurchaseOrder $record) {
                        return response()->streamDownload(function () use ($record) {
                            echo Pdf::loadView('pdf.purchase-order', ['record' => $record])->stream();
                        }, 'PO-' . $record->reference_number . '.pdf');
                    })
                    ->visible(
                        fn(PurchaseOrder $record) =>
                        $record->status !== PurchaseOrderStatus::Received
                            && $record->status !== PurchaseOrderStatus::Cancelled
                            && auth()->user()->can('receive_goods') // <--- ENFORCE PERMISSION HERE
                    ),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
