<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum AccountType: string implements HasLabel, HasColor
{
    case Asset = 'asset';
    case Liability = 'liability';
    case Equity = 'equity';
    case Revenue = 'revenue';
    case Expense = 'expense';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Asset => 'Asset (1xxxx)',
            self::Liability => 'Liability (2xxxx)',
            self::Equity => 'Equity (3xxxx)',
            self::Revenue => 'Revenue (4xxxx)',
            self::Expense => 'Expense (5xxxx)',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Asset => 'success',     // Green
            self::Liability => 'warning', // Yellow
            self::Equity => 'info',       // Blue
            self::Revenue => 'success',   // Green
            self::Expense => 'danger',    // Red
        };
    }
}
