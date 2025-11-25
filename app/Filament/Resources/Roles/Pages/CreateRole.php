<?php

namespace App\Filament\Resources\Roles\Pages;

use App\Filament\Resources\Roles\RoleResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CreateRole extends CreateRecord
{
    protected static string $resource = RoleResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        // 1. Extract Permission Fields (keys starting with 'permissions_')
        $permissions = [];
        // Only keep fields that actually exist in the roles table (like 'name', 'company_id')
        // We remove the temporary permission arrays from the main data
        $roleData = collect($data)->filter(function ($value, $key) use (&$permissions) {
            if (Str::startsWith($key, 'permissions_') && is_array($value)) {
                $permissions = array_merge($permissions, $value);
                return false; // Exclude from role creation data
            }
            return true; // Keep other fields
        })->toArray();

        // 2. Create Role
        $record = static::getModel()::create($roleData);

        // 3. Sync Permissions
        if (!empty($permissions)) {
            $record->permissions()->sync($permissions);
        }

        return $record;
    }
}
