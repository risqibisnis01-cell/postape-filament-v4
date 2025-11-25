<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Group;
use Illuminate\Support\Str;
use App\Filament\Resources\Categories\Schemas\CategoryForm;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Illuminate\Validation\Rules\Unique;
use Filament\Support\RawJs;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        // Get dynamic currency symbol
        $currencySymbol = filament()->getTenant()?->currency_symbol ?? '$';

        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Section::make('Product Identity')
                            ->schema([
                                TextInput::make('name')
                                    ->required()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Set $set, $state) {
                                        $set('slug', Str::slug($state));
                                    }),

                                TextInput::make('slug')
                                    ->required()
                                    ->unique(ignoreRecord: true, modifyRuleUsing: function (Unique $rule) {
                                        return $rule->where('company_id', filament()->getTenant()->id);
                                    }),

                                Select::make('category_id')
                                    ->relationship('category', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->createOptionForm(fn(Schema $schema) => CategoryForm::configure($schema))
                                    ->required(),

                                Textarea::make('description')
                                    ->columnSpanFull(),
                            ]),

                        Section::make('Inventory & Codes')
                            ->schema([
                                TextInput::make('sku')
                                    ->label('SKU')
                                    ->default(fn() => strtoupper(Str::random(8)))
                                    ->required()
                                    ->unique(ignoreRecord: true, modifyRuleUsing: function (Unique $rule) {
                                        return $rule->where('company_id', filament()->getTenant()->id);
                                    }),

                                TextInput::make('barcode')
                                    ->label('Barcode (ISBN/UPC)')
                                    ->numeric()
                                    ->unique(ignoreRecord: true, modifyRuleUsing: function (Unique $rule) {
                                        return $rule->where('company_id', filament()->getTenant()->id);
                                    }),

                                TextInput::make('stock_quantity')
                                    ->numeric()
                                    ->default(0)
                                    ->required(),

                                TextInput::make('security_stock')
                                    ->label('Low Stock Alert')
                                    ->numeric()
                                    ->default(10)
                                    ->required(),
                            ])->columns(2),
                    ])->columnSpan(['lg' => 2]),

                Group::make()
                    ->schema([
                        Section::make('Pricing')
                            ->schema([
                                TextInput::make('cost_price')
                                    ->label('Cost Price')
                                    ->prefix($currencySymbol)
                                    ->default(0)
                                    ->required()
                                    // Frontend: Apply currency mask
                                    ->mask(RawJs::make('$money($input)'))
                                    // Backend: Clean the data (remove commas) BEFORE validation/saving
                                    ->stripCharacters(',')
                                    ->numeric(), // Validates that the cleaned result is a number

                                TextInput::make('selling_price')
                                    ->label('Selling Price')
                                    ->prefix($currencySymbol)
                                    ->default(0)
                                    ->required()
                                    // Frontend: Apply currency mask
                                    ->mask(RawJs::make('$money($input)'))
                                    // Backend: Clean the data (remove commas)
                                    ->stripCharacters(',')
                                    ->numeric(),
                            ]),

                        Section::make('Status')
                            ->schema([
                                Toggle::make('is_active')
                                    ->default(true),
                                Toggle::make('is_featured')
                                    ->label('Featured on POS')
                                    ->default(false),
                            ]),

                        Section::make('Image')
                            ->schema([
                                FileUpload::make('image')
                                    ->image()
                                    ->disk('public')
                                    ->directory('products')
                                    ->visibility('public')
                                    ->imageResizeMode('cover')
                                    ->imageCropAspectRatio('1:1')
                                    ->imageResizeTargetWidth('500')
                                    ->imageResizeTargetHeight('500')
                                    ->nullable(),
                            ]),
                    ])->columnSpan(['lg' => 1]),
            ])->columns(3);
    }
}
