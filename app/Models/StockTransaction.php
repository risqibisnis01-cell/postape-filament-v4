<?php

namespace App\Models;

use App\Enums\StockStatus;
use App\Enums\StockTransactionType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class StockTransaction extends Model
{
    protected $guarded = [];

    protected $casts = [
        'type' => StockTransactionType::class,
        'status' => StockStatus::class,
        'transaction_date' => 'date',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->reference_number)) {
                $model->reference_number = 'TRX-' . date('Ymd') . '-' . strtoupper(Str::random(4));
            }
        });
    }

    public function items(): HasMany
    {
        return $this->hasMany(StockTransactionItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
