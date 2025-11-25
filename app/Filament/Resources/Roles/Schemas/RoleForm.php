<?php

namespace App\Filament\Resources\Roles\Schemas;

use App\Models\Role;
use Filament\Forms;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Illuminate\Validation\Rules\Unique;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Group;


class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        // 1. Define the Groups
        $groups = [
            'Master Data' => ['products', 'categories'],
            'Stock Management' => ['stock', 'suppliers', 'purchase_orders'],
            'Sales' => ['sales', 'customers'],
            'Finance' => ['accounts', 'journal_entries', 'financial_reports'],
            'Workforce' => ['employees', 'departments', 'positions'],
            'System' => ['roles', 'audit_logs', 'company_settings', 'export_data'],
        ];

        // 2. Generate Components
        $permissionComponents = [];

        foreach ($groups as $groupLabel => $keywords) {
            $permissionComponents[] = Section::make($groupLabel)
                ->schema([
                    CheckboxList::make('permissions_' . Str::slug($groupLabel))
                        ->hiddenLabel()
                        ->options(function () use ($keywords) {
                            // Fetch permissions that match keywords
                            return Permission::all()
                                ->filter(function ($permission) use ($keywords) {
                                    foreach ($keywords as $keyword) {
                                        if (str_contains($permission->name, $keyword)) {
                                            return true;
                                        }
                                    }
                                    return false;
                                })
                                ->pluck('name', 'id'); // ID as value, Name as Label
                        })
                        ->bulkToggleable()
                        ->columns(3)

                        // --- STATE MANAGEMENT ---
                        // A. Load existing permissions into this specific list
                        ->afterStateHydrated(function (CheckboxList $component, ?Model $record) {
                            if (! $record) return;

                            // Get all permission IDs assigned to this Role
                            $rolePermissions = $record->permissions->pluck('id')->toArray();

                            // Filter to only include IDs valid for this specific list
                            $options = array_keys($component->getOptions());
                            $selected = array_intersect($rolePermissions, $options);

                            $component->state($selected);
                        }),
                    // REMOVED: ->dehydrated(false)
                    // We need this data to be passed to the Create/Edit page handlers so we can manually sync it.
                ])
                ->collapsible()
                ->compact();
        }

        return $schema
            ->components([
                Section::make('Role Details')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Role Name')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true, modifyRuleUsing: function (Unique $rule) {
                                return $rule->where('company_id', filament()->getTenant()->id);
                            }),
                    ])
                    ->columnSpanFull(), // Added to make the section full width

                // 3. Add the Grouped Sections
                Group::make()
                    ->schema($permissionComponents)
                    ->columnSpanFull(),
            ]);
    }
}
