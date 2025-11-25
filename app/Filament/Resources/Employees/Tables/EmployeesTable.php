<?php

namespace App\Filament\Resources\Employees\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;

class EmployeeTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nik')->label('ID')->searchable(),
                TextColumn::make('user.name')->label('Name')->searchable()->weight('bold'),
                TextColumn::make('role.name')
                    ->label('Access Role')
                    ->badge()
                    ->color('info')
                    ->icon('heroicon-o-shield-check'),
                TextColumn::make('position.name')->label('Position')->sortable(),
                TextColumn::make('department.name')->label('Dept')->sortable()->toggleable(),
                TextColumn::make('status')->badge()->color(fn(string $state): string => match ($state) {
                    'active' => 'success',
                    'resigned' => 'warning',
                    'terminated' => 'danger',
                }),
            ])
            ->filters([
                SelectFilter::make('department')->relationship('department', 'name'),
                SelectFilter::make('role')->relationship('role', 'name'),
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
