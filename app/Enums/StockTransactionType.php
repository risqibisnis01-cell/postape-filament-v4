<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum StockTransactionType: string implements HasLabel, HasColor
{
      case In = 'IN';
      case Out = 'OUT';

      public function getLabel(): ?string
      {
            return match ($this) {
                  self::In => 'Stock In (Purchase/Return)',
                  self::Out => 'Stock Out (Sales/Damage)',
            };
      }

      public function getColor(): string|array|null
      {
            return match ($this) {
                  self::In => 'success',
                  self::Out => 'danger',
            };
      }
}
