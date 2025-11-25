<?php

namespace App\Filament\Resources\Accounts\Tables;

use App\Enums\AccountType;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;

class AccountTable
{
    public static function configure(Table $table): Table
    {
        $currency = filament()->getTenant()?->currency ?? 'USD';

        return $table
            ->columns([
                TextColumn::make('code')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record->parent ? 'Parent: ' . $record->parent->name : null),

                TextColumn::make('type')
                    ->badge()
                    ->sortable(),

                TextColumn::make('balance')
                    ->money($currency)
                    ->sortable()
                    ->alignment('right'),
            ])
            ->defaultSort('code')
            ->filters([
                SelectFilter::make('type')
                    ->options(AccountType::class),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
