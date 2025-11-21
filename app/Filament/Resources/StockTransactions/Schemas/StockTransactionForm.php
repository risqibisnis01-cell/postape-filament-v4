<?php

namespace App\Filament\Resources\StockTransactions\Schemas;

use App\Enums\StockStatus;
use App\Enums\StockTransactionType;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

class StockTransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Section::make('Transaction Details')
                            ->schema([
                                TextInput::make('reference_number')
                                    ->label('Reference No.')
                                    ->default('TRX-' . date('Ymd') . '-XXXX')
                                    ->disabled()
                                    ->dehydrated(false),

                                DatePicker::make('transaction_date')
                                    ->label('Date')
                                    ->default(now())
                                    ->required(),

                                ToggleButtons::make('type')
                                    ->options(StockTransactionType::class)
                                    ->inline()
                                    ->default(StockTransactionType::In)
                                    ->required(),

                                Select::make('status')
                                    ->options(StockStatus::class)
                                    ->default(StockStatus::Draft)
                                    ->required()
                                    ->native(false)
                                    ->disabled(), // Status is managed via Actions, not manually editable

                                Textarea::make('note')
                                    ->columnSpanFull(),
                            ])->columns(2),
                    ])->columnSpan(['lg' => 1]),

                Group::make()
                    ->schema([
                        Section::make('Transaction Items')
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
                                            ->columnSpan(2),

                                        TextInput::make('quantity')
                                            ->numeric()
                                            ->default(1)
                                            ->minValue(1)
                                            ->required()
                                            ->columnSpan(1),
                                    ])
                                    ->columns(3)
                                    ->defaultItems(1)
                                    ->addActionLabel('Add Product'),
                            ]),
                    ])->columnSpan(['lg' => 2]),
            ])
            ->columns(3)
            ->disabled(fn(?Model $record) => $record?->status === StockStatus::Processed);
    }
}
