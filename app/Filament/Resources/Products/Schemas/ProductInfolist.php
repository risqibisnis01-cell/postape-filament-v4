<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Infolists;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Group;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Section::make('Product Identity')
                            ->schema([
                                Infolists\Components\TextEntry::make('name'),
                                Infolists\Components\TextEntry::make('slug'),
                                Infolists\Components\TextEntry::make('category.name')
                                    ->label('Category')
                                    ->badge()
                                    ->color('info'),
                                Infolists\Components\TextEntry::make('description')
                                    ->columnSpanFull()
                                    ->placeholder('No description available.'),
                            ])->columns(2),

                        Section::make('Inventory & Codes')
                            ->schema([
                                Infolists\Components\TextEntry::make('sku')->label('SKU'),
                                Infolists\Components\TextEntry::make('barcode'),
                                Infolists\Components\TextEntry::make('stock_quantity'),
                                Infolists\Components\TextEntry::make('security_stock')
                                    ->label('Alert Level'),
                            ])->columns(4),
                    ])->columnSpan(['lg' => 2]),

                Group::make()
                    ->schema([
                        Section::make('Image')
                            ->schema([
                                Infolists\Components\ImageEntry::make('image')
                                    ->hiddenLabel()
                                    ->width('100%')
                                    ->height('auto'),
                            ]),

                        Section::make('Pricing')
                            ->schema([
                                Infolists\Components\TextEntry::make('cost_price')
                                    ->money('USD'),
                                Infolists\Components\TextEntry::make('selling_price')
                                    ->money('USD'),
                            ]),

                        Section::make('Status')
                            ->schema([
                                Infolists\Components\IconEntry::make('is_active')
                                    ->boolean(),
                                Infolists\Components\IconEntry::make('is_featured')
                                    ->label('Featured')
                                    ->boolean(),
                            ]),
                    ])->columnSpan(['lg' => 1]),
            ])->columns(3);
    }
}
