<?php

namespace App\Policies;

use App\Models\PurchaseOrder;
use App\Models\User;

class PurchaseOrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view_purchase_orders');
    }

    public function create(User $user): bool
    {
        return $user->can('create_purchase_orders');
    }

    public function update(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can('edit_purchase_orders');
    }

    public function delete(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can('edit_purchase_orders');
    }

    // Custom action: Receive Goods
    public function receive(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can('receive_goods');
    }
}
