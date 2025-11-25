<?php

namespace App\Filament\Resources\PurchaseOrders\Schemas;

use App\Enums\PurchaseOrderStatus;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class PurchaseOrderForm
{
    public static function configure(Schema $schema): Schema
    {
        $currencySymbol = filament()->getTenant()?->currency_symbol ?? '$';

        return $schema
            ->components([
                Section::make('PO Details')
                    ->schema([
                        TextInput::make('reference_number')
                            ->default('PO-' . date('Ymd') . '-XXXX')
                            ->disabled()
                            ->dehydrated(false),

                        Select::make('supplier_id')
                            ->relationship('supplier', 'name')
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                TextInput::make('name')->required(),
                                TextInput::make('email')->email(),
                                TextInput::make('phone'),
                            ])
                            ->required(),

                        DatePicker::make('order_date')
                            ->default(now())
                            ->required(),

                        Select::make('status')
                            ->options(PurchaseOrderStatus::class)
                            ->default(PurchaseOrderStatus::Draft)
                            ->required()
                            ->native(false),

                        Textarea::make('note')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Items to Order')
                    ->schema([
                        Repeater::make('items')
                            ->relationship()
                            ->schema([
                                Select::make('product_id')
                                    ->relationship('product', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->distinct()
                                    ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                                    ->columnSpan(3)
                                    ->live()
                                    ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                        if ($state) {
                                            $product = Product::find($state);
                                            $set('unit_cost', $product?->cost_price ?? 0);
                                            self::updateRowTotal($get, $set);
                                            self::updateGrandTotal($get, $set);
                                        }
                                    }),

                                TextInput::make('quantity')
                                    ->numeric()
                                    ->default(1)
                                    ->minValue(1)
                                    ->required()
                                    ->columnSpan(1)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Set $set, Get $get) {
                                        self::updateRowTotal($get, $set);
                                        self::updateGrandTotal($get, $set);
                                    }),

                                TextInput::make('unit_cost')
                                    ->label('Unit Cost (Buy Price)')
                                    ->numeric()
                                    ->required()
                                    ->columnSpan(2)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Set $set, Get $get) {
                                        self::updateRowTotal($get, $set);
                                        self::updateGrandTotal($get, $set);
                                    }),

                                TextInput::make('total_cost')
                                    ->numeric()
                                    ->readOnly()
                                    ->columnSpan(2),
                            ])
                            ->columns(8)
                            ->live()
                            ->afterStateUpdated(fn(Get $get, Set $set) => self::updateGrandTotal($get, $set)),

                        TextInput::make('total_amount')
                            ->label('Grand Total')
                            ->numeric()
                            ->readOnly()
                            ->prefix($currencySymbol) // Dynamic
                            ->extraInputAttributes(['style' => 'font-weight: bold; font-size: 1.1rem; text-align: right']),
                    ]),
            ])
            ->columns(1);
    }

    public static function updateRowTotal(Get $get, Set $set): void
    {
        $qty = (int) $get('quantity');
        $cost = (float) $get('unit_cost');
        $set('total_cost', round($qty * $cost, 2));
    }

    public static function updateGrandTotal(Get $get, Set $set): void
    {
        $items = $get('items') ?? $get('../../items') ?? [];
        $total = 0;

        foreach ($items as $item) {
            $qty = (int) ($item['quantity'] ?? 0);
            $cost = (float) ($item['unit_cost'] ?? 0);
            $total += $qty * $cost;
        }

        if ($get('items') !== null) {
            $set('total_amount', number_format($total, 2, '.', ''));
        } else {
            $set('../../total_amount', number_format($total, 2, '.', ''));
        }
    }
}
