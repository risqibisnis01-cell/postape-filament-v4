<?php

namespace App\Models;

use App\Enums\AccountType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Account extends Model
{
    protected $guarded = [];

    protected $casts = [
        'type' => AccountType::class,
        'is_system' => 'boolean',
        'balance' => 'decimal:2',
    ];

    // --- Tenancy Relationship ---
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    // --- Hierarchy ---
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Account::class, 'parent_id');
    }

    // --- Ledger ---
    public function journalEntryItems(): HasMany
    {
        return $this->hasMany(JournalEntryItem::class);
    }
}
