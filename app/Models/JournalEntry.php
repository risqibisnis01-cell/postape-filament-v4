<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Str;

class JournalEntry extends Model
{
    protected $guarded = [];

    protected $casts = [
        'date' => 'date',
        'total_amount' => 'decimal:2',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->reference_number)) {
                $model->reference_number = 'JE-' . date('Ymd') . '-' . strtoupper(Str::random(4));
            }
        });
    }

    // --- Tenancy Relationship ---
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    // --- Relationships ---
    public function items(): HasMany
    {
        return $this->hasMany(JournalEntryItem::class);
    }

    /**
     * Links to the source document (e.g., SalesOrder, PurchaseOrder)
     */
    public function reference(): MorphTo
    {
        return $this->morphTo();
    }
}
