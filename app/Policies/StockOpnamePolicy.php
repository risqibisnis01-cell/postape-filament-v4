<?php

namespace App\Policies;

use App\Models\StockOpname;
use App\Models\User;

class StockOpnamePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view_stock');
    }

    public function create(User $user): bool
    {
        return $user->can('opname_stock');
    }

    public function update(User $user, StockOpname $stockOpname): bool
    {
        return $user->can('opname_stock');
    }

    public function delete(User $user, StockOpname $stockOpname): bool
    {
        return $user->can('opname_stock');
    }
}
