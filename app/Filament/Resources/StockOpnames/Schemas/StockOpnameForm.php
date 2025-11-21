<?php

namespace App\Filament\Resources\StockOpnames\Schemas;

use App\Enums\StockStatus;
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
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Database\Eloquent\Model;

class StockOpnameForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Section::make('Opname Details')
                            ->schema([
                                TextInput::make('reference_number')
                                    ->label('Reference No.')
                                    ->default('OPN-' . date('Ymd') . '-XXXX')
                                    ->disabled()
                                    ->dehydrated(false),

                                DatePicker::make('opname_date')
                                    ->label('Date')
                                    ->default(now())
                                    ->required(),

                                Select::make('status')
                                    ->options(StockStatus::class)
                                    ->default(StockStatus::Draft)
                                    ->required()
                                    ->native(false)
                                    ->disabled(),

                                Textarea::make('note')
                                    ->columnSpanFull(),
                            ])->columns(2),
                    ])->columnSpan(['lg' => 1]),

                Group::make()
                    ->schema([
                        Section::make('Stock Count Items')
                            ->schema([
                                Repeater::make('items')
                                    ->relationship()
                                    ->schema([
                                        // 1. Product Selection
                                        Select::make('product_id')
                                            ->relationship('product', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->required()
                                            ->distinct()
                                            ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                                            ->columnSpan(3)
                                            ->live() // Important: Listen for changes
                                            ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                                // Auto-fill System Stock when product is chosen
                                                if ($state) {
                                                    $product = Product::find($state);
                                                    $systemStock = $product?->stock_quantity ?? 0;
                                                    $set('system_stock', $systemStock);

                                                    // Recalculate difference if physical stock exists
                                                    $physical = (int) $get('physical_stock');
                                                    $set('difference', $physical - $systemStock);
                                                }
                                            }),

                                        // 2. Current System Stock (Read-only)
                                        TextInput::make('system_stock')
                                            ->label('System')
                                            ->disabled()
                                            ->dehydrated() // Save to DB for audit history
                                            ->required()
                                            ->numeric()
                                            ->default(0)
                                            ->columnSpan(1),

                                        // 3. Actual Physical Count (User Input)
                                        TextInput::make('physical_stock')
                                            ->label('Physical')
                                            ->required()
                                            ->numeric()
                                            ->default(0)
                                            ->live(onBlur: true) // Recalculate when user leaves field
                                            ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                                $system = (int) $get('system_stock');
                                                $set('difference', (int) $state - $system);
                                            })
                                            ->columnSpan(1),

                                        // 4. Difference (Calculated)
                                        TextInput::make('difference')
                                            ->label('Diff')
                                            ->disabled()
                                            ->dehydrated() // Save to DB
                                            ->numeric()
                                            ->default(0)
                                            ->columnSpan(1),
                                    ])
                                    ->columns(6)
                                    ->defaultItems(1)
                                    ->addActionLabel('Add Product to Count'),
                            ]),
                    ])->columnSpan(['lg' => 2]),
            ])
            ->columns(3)
            ->disabled(fn(?Model $record) => $record?->status === StockStatus::Processed);
    }
}
