<?php

namespace App\Filament\Resources\Roles\Pages;

use App\Filament\Resources\Roles\RoleResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class EditRole extends EditRecord
{
    protected static string $resource = RoleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        // 1. Extract Permission Fields
        $permissions = [];

        $roleData = collect($data)->filter(function ($value, $key) use (&$permissions) {
            if (Str::startsWith($key, 'permissions_') && is_array($value)) {
                $permissions = array_merge($permissions, $value);
                return false;
            }
            return true;
        })->toArray();

        // 2. Update Role
        $record->update($roleData);

        // 3. Sync Permissions
        // Using sync() ensures unselected permissions are removed
        $record->permissions()->sync($permissions);

        return $record;
    }
}
