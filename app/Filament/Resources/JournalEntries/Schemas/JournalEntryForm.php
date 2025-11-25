<?php

namespace App\Filament\Resources\JournalEntries\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class JournalEntryForm
{
    public static function configure(Schema $schema): Schema
    {
        $currencySymbol = filament()->getTenant()?->currency_symbol ?? '$';

        return $schema
            ->components([
                Section::make('Transaction Info')
                    ->schema([
                        TextInput::make('reference_number')
                            ->default('JE-' . date('Ymd') . '-XXXX')
                            ->disabled()
                            ->dehydrated(false),

                        DatePicker::make('date')
                            ->default(now())
                            ->required(),

                        Textarea::make('description')
                            ->required()
                            ->columnSpanFull(),
                    ])->columns(2),

                Section::make('Ledger Entries')
                    ->schema([
                        Repeater::make('items')
                            ->relationship()
                            ->schema([
                                Select::make('account_id')
                                    ->label('Account')
                                    ->relationship('account', 'name', function ($query) {
                                        // Order by code for easy finding
                                        return $query->where('company_id', filament()->getTenant()->id)->orderBy('code');
                                    })
                                    ->getOptionLabelFromRecordUsing(fn($record) => "{$record->code} - {$record->name}")
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->columnSpan(2),

                                TextInput::make('debit')
                                    ->numeric()
                                    ->default(0)
                                    ->live(onBlur: true)
                                    ->prefix($currencySymbol)
                                    ->afterStateUpdated(function (Set $set, $state) {
                                        // If debit is entered, credit must be 0
                                        if ($state > 0) {
                                            $set('credit', 0);
                                        }
                                    }),

                                TextInput::make('credit')
                                    ->numeric()
                                    ->default(0)
                                    ->live(onBlur: true)
                                    ->prefix($currencySymbol)
                                    ->afterStateUpdated(function (Set $set, $state) {
                                        // If credit is entered, debit must be 0
                                        if ($state > 0) {
                                            $set('debit', 0);
                                        }
                                    }),
                            ])
                            ->columns(4)
                            ->defaultItems(2)
                            ->addActionLabel('Add Line Item'),
                    ]),
            ])
            ->columns(1);
    }
}
