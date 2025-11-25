<?php

namespace App\Policies;

use App\Models\StockTransaction;
use App\Models\User;

class StockTransactionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view_stock');
    }

    public function create(User $user): bool
    {
        return $user->can('adjust_stock');
    }

    // Optional: Prevent editing historical stock transactions
    public function update(User $user, StockTransaction $stockTransaction): bool
    {
        return false;
    }

    public function delete(User $user, StockTransaction $stockTransaction): bool
    {
        return false;
    }
}
