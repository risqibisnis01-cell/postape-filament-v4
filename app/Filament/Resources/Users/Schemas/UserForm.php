<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('User Details')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),

                        Forms\Components\TextInput::make('password')
                            ->password()
                            ->dehydrated(fn($state) => filled($state)) // Only save if user typed something
                            ->required(fn(string $context): bool => $context === 'create'),

                        Forms\Components\Select::make('roles')
                            ->relationship('roles', 'name', function ($query) {
                                // FIXED: Ambiguous column 'company_id'
                                // We must explicitly say 'roles.company_id' because the join adds a pivot table
                                // which also has a 'company_id' column.
                                return $query->where('roles.company_id', filament()->getTenant()->id);
                            })
                            ->saveRelationshipsUsing(function ($record, $state) {
                                // Explicitly set the team context to the current tenant
                                setPermissionsTeamId(filament()->getTenant()->id);

                                // Use Spatie's syncRoles() which respects the team/company_id
                                // unlike standard Eloquent sync() which creates the 1364 error
                                $record->syncRoles($state);
                            })
                            ->multiple()
                            ->preload()
                            ->searchable(),
                    ])->columns(2),
            ]);
    }
}
