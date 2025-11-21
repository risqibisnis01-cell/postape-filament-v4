<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum StockStatus: string implements HasLabel, HasColor
{
      case Draft = 'draft';
      case Processed = 'processed';

      public function getLabel(): ?string
      {
            return match ($this) {
                  self::Draft => 'Draft',
                  self::Processed => 'Processed',
            };
      }

      public function getColor(): string|array|null
      {
            return match ($this) {
                  self::Draft => 'gray',
                  self::Processed => 'success',
            };
      }
}
