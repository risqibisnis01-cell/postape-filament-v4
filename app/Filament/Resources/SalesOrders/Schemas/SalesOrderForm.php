<?php

namespace App\Filament\Resources\SalesOrders\Schemas;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class SalesOrderForm
{
    public static function configure(Schema $schema): Schema
    {
        $currencySymbol = filament()->getTenant()?->currency_symbol ?? '$';

        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Section::make('Order Details')
                            ->schema([
                                TextInput::make('reference_number')
                                    ->default('SO-' . date('Ymd') . '-XXXX')
                                    ->disabled()
                                    ->dehydrated(false),

                                Select::make('customer_id')
                                    ->relationship('customer', 'name')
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
                                    ->options(OrderStatus::class)
                                    ->default(OrderStatus::Draft)
                                    ->required()
                                    ->native(false),

                                Select::make('payment_status')
                                    ->options(PaymentStatus::class)
                                    ->default(PaymentStatus::Pending)
                                    ->required()
                                    ->native(false),

                                Textarea::make('note')
                                    ->columnSpanFull(),
                            ])->columns(2),
                    ])->columnSpan(['lg' => 2]),

                Group::make()
                    ->schema([
                        Section::make('Financials')
                            ->schema([
                                TextInput::make('subtotal')
                                    ->numeric()
                                    ->readOnly()
                                    ->prefix($currencySymbol),

                                TextInput::make('tax_amount')
                                    ->label('Tax (10%)')
                                    ->numeric()
                                    ->prefix($currencySymbol)
                                    ->readOnly(),

                                TextInput::make('discount_amount')
                                    ->numeric()
                                    ->prefix($currencySymbol)
                                    ->default(0)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn(Set $set, Get $get) => self::updateTotals($get, $set)),

                                TextInput::make('grand_total')
                                    ->numeric()
                                    ->readOnly()
                                    ->prefix($currencySymbol)
                                    ->extraInputAttributes(['style' => 'font-weight: bold; font-size: 1.1rem']),
                            ]),
                    ])->columnSpan(['lg' => 1]),

                Section::make('Order Items')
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
                                            $set('unit_price', $product?->selling_price ?? 0);
                                            $set('cost_price', $product?->cost_price ?? 0);
                                            self::updateRowTotal($get, $set);
                                            self::updateTotals($get, $set);
                                        }
                                    }),

                                Hidden::make('cost_price')
                                    ->dehydrated(),

                                TextInput::make('quantity')
                                    ->numeric()
                                    ->default(1)
                                    ->minValue(1)
                                    ->required()
                                    ->columnSpan(1)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Set $set, Get $get) {
                                        self::updateRowTotal($get, $set);
                                        self::updateTotals($get, $set);
                                    }),

                                TextInput::make('unit_price')
                                    ->numeric()
                                    ->required()
                                    ->columnSpan(2)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Set $set, Get $get) {
                                        self::updateRowTotal($get, $set);
                                        self::updateTotals($get, $set);
                                    }),


                                TextInput::make('total_price')
                                    ->numeric()
                                    ->readOnly()
                                    ->columnSpan(2),
                            ])
                            ->columns(8)
                            ->live()
                            ->afterStateUpdated(fn(Get $get, Set $set) => self::updateTotals($get, $set)),
                    ])
                    ->columnSpanFull(),
            ])
            ->columns(3);
    }

    public static function updateRowTotal(Get $get, Set $set): void
    {
        $qty = (int) $get('quantity');
        $price = (float) $get('unit_price');
        $set('total_price', round($qty * $price, 2));
    }

    public static function updateTotals(Get $get, Set $set): void
    {
        $items = $get('items') ?? $get('../../items') ?? [];
        $subtotal = 0;

        foreach ($items as $item) {
            $qty = (int) ($item['quantity'] ?? 0);
            $price = (float) ($item['unit_price'] ?? 0);
            $rowTotal = $qty * $price;
            $subtotal += $rowTotal;
        }

        $tax = round($subtotal * 0.10, 2);
        $discount = (float) ($get('discount_amount') ?? $get('../../discount_amount') ?? 0);
        $grandTotal = $subtotal + $tax - $discount;

        $set('../../subtotal', number_format($subtotal, 2, '.', ''));
        $set('../../tax_amount', number_format($tax, 2, '.', ''));
        $set('../../grand_total', number_format($grandTotal, 2, '.', ''));

        if ($get('items') !== null) {
            $set('subtotal', number_format($subtotal, 2, '.', ''));
            $set('tax_amount', number_format($tax, 2, '.', ''));
            $set('grand_total', number_format($grandTotal, 2, '.', ''));
        }
    }
}
