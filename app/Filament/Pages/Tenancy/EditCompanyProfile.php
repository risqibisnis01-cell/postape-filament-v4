<?php

namespace App\Filament\Pages\Tenancy;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Tenancy\EditTenantProfile;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class EditCompanyProfile extends EditTenantProfile
{
    public static function getLabel(): string
    {
        return 'Company Profile';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Branding')
                    ->schema([
                        TextInput::make('name')
                            ->required(),

                        TextInput::make('slug')
                            ->required()
                            ->disabled(),

                        FileUpload::make('logo')
                            ->image()
                            ->directory('company-logos')
                            ->avatar(),

                        // Theme Color Selector
                        Select::make('theme_color')
                            ->label('System Theme Color')
                            ->options([
                                'amber' => 'Amber (Default)',
                                'blue' => 'Blue',
                                'cyan' => 'Cyan',
                                'emerald' => 'Emerald',
                                'fuchsia' => 'Fuchsia',
                                'gray' => 'Gray',
                                'green' => 'Green',
                                'indigo' => 'Indigo',
                                'lime' => 'Lime',
                                'orange' => 'Orange',
                                'pink' => 'Pink',
                                'purple' => 'Purple',
                                'red' => 'Red',
                                'rose' => 'Rose',
                                'sky' => 'Sky',
                                'teal' => 'Teal',
                                'violet' => 'Violet',
                                'yellow' => 'Yellow',
                            ])
                            ->required()
                            ->searchable(),
                    ])->columns(2),

                Section::make('Regional Settings')
                    ->schema([
                        Select::make('currency')
                            ->label('Currency Code')
                            ->options([
                                'USD' => 'USD - US Dollar',
                                'IDR' => 'IDR - Indonesian Rupiah',
                                'EUR' => 'EUR - Euro',
                                'GBP' => 'GBP - British Pound',
                                'JPY' => 'JPY - Japanese Yen',
                                'MYR' => 'MYR - Malaysian Ringgit',
                                'SGD' => 'SGD - Singapore Dollar',
                            ])
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Set $set, $state) {
                                // Auto-set symbol based on selection
                                $symbols = [
                                    'USD' => '$',
                                    'IDR' => 'Rp',
                                    'EUR' => '€',
                                    'GBP' => '£',
                                    'JPY' => '¥',
                                    'MYR' => 'RM',
                                    'SGD' => 'S$',
                                ];
                                $set('currency_symbol', $symbols[$state] ?? '$');
                            }),

                        TextInput::make('currency_symbol')
                            ->label('Currency Symbol')
                            ->required()
                            ->maxLength(5),
                    ])->columns(2),
            ]);
    }
}
