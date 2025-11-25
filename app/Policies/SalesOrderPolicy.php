<?php

namespace App\Policies;

use App\Models\SalesOrder;
use App\Models\User;

class SalesOrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view_sales');
    }

    public function create(User $user): bool
    {
        return $user->can('create_sales');
    }

    public function update(User $user, SalesOrder $salesOrder): bool
    {
        return $user->can('edit_sales');
    }

    // Note: We don't have a 'delete_sales' permission in the seeder, 
    // so we map it to 'manage_sales' or 'edit_sales' or disable it.
    public function delete(User $user, SalesOrder $salesOrder): bool
    {
        return $user->can('edit_sales');
    }

    // Custom action check
    public function approve(User $user, SalesOrder $salesOrder): bool
    {
        return $user->can('approve_sales');
    }
}
