<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Permission\Models\Role;

class Employee extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'join_date' => 'date',
    ];

    // The logic belongs HERE, because it listens for when an EMPLOYEE is saved
    protected static function booted()
    {
        static::saved(function (Employee $employee) {
            if ($employee->user_id) {
                $user = $employee->user;

                // 1. Ensure the user is attached to this company
                $user->companies()->syncWithoutDetaching([$employee->company_id]);

                // 2. Set Permissions Context
                setPermissionsTeamId($employee->company_id);

                // 3. Sync Role
                if ($employee->role_id) {
                    $user->syncRoles([$employee->role_id]);
                } else {
                    $user->roles()->detach();
                }
            }
        });
    }

    // ... relationships ...
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }
}
