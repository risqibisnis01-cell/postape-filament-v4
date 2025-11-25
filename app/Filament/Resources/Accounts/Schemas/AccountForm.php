<?php

namespace App\Filament\Resources\Accounts\Schemas;

use App\Enums\AccountType;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Illuminate\Validation\Rules\Unique;

class AccountForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Account Details')
                    ->schema([
                        Forms\Components\TextInput::make('code')
                            ->label('Account Code')
                            ->required()
                            ->maxLength(20)
                            // Scoped Unique per Company
                            ->unique(ignoreRecord: true, modifyRuleUsing: function (Unique $rule) {
                                return $rule->where('company_id', filament()->getTenant()->id);
                            })
                            ->disabled(fn($record) => $record?->is_system),

                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\Select::make('type')
                            ->options(AccountType::class)
                            ->required()
                            ->searchable()
                            ->disabled(fn($record) => $record?->is_system), // Cannot change type of system accounts

                        Forms\Components\Select::make('parent_id')
                            ->label('Parent Account')
                            ->relationship('parent', 'name', function ($query) {
                                return $query->where('company_id', filament()->getTenant()->id);
                            })
                            ->searchable()
                            ->preload()
                            ->placeholder('No Parent (Top Level)'),

                        Forms\Components\TextInput::make('balance')
                            ->label('Current Balance')
                            ->numeric()
                            ->prefix(filament()->getTenant()?->currency_symbol ?? '$')
                            ->disabled() // Balance is calculated, not edited manually
                            ->dehydrated(false),
                    ])->columns(2),
            ]);
    }
}
