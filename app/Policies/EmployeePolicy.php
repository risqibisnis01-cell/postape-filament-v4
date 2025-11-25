<?php

namespace App\Policies;

use App\Models\Employee;
use App\Models\User;

class EmployeePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view_employees');
    }

    public function create(User $user): bool
    {
        return $user->can('manage_employees');
    }

    public function update(User $user, Employee $employee): bool
    {
        return $user->can('manage_employees');
    }

    public function delete(User $user, Employee $employee): bool
    {
        return $user->can('manage_employees');
    }
}
