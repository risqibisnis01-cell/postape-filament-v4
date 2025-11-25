<?php

namespace App\Filament\Resources\Employees\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Unique;

class EmployeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Section::make('Employment')
                            ->schema([
                                Forms\Components\TextInput::make('nik')
                                    ->label('Employee ID (NIK)')
                                    ->required()
                                    ->unique(ignoreRecord: true, modifyRuleUsing: function (Unique $rule) {
                                        return $rule->where('company_id', filament()->getTenant()->id);
                                    }),

                                // --- New Role Assignment Field ---
                                Forms\Components\Select::make('role_id')
                                    ->label('System Role')
                                    ->relationship('role', 'name', function ($query) {
                                        return $query->where('company_id', filament()->getTenant()->id);
                                    })
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->helperText('Determines what this user can access in the system.'),

                                Forms\Components\Select::make('department_id')
                                    ->relationship('department', 'name')
                                    ->live()
                                    ->afterStateUpdated(fn(Set $set) => $set('position_id', null)),

                                Forms\Components\Select::make('position_id')
                                    ->relationship('position', 'name', function ($query, Get $get) {
                                        $deptId = $get('department_id');
                                        if ($deptId) {
                                            return $query->where('department_id', $deptId);
                                        }
                                        return $query;
                                    })
                                    ->required()
                                    ->searchable()
                                    ->preload(),

                                Forms\Components\DatePicker::make('join_date')->required()->default(now()),

                                Forms\Components\Select::make('status')
                                    ->options(['active' => 'Active', 'resigned' => 'Resigned', 'terminated' => 'Terminated'])
                                    ->default('active')
                                    ->required(),
                            ])->columns(2),
                    ])->columnSpan(2),

                Group::make()
                    ->schema([
                        Section::make('User Account')
                            ->description('Link this employee to a login account.')
                            ->schema([
                                Forms\Components\Select::make('user_id')
                                    ->label('User Account')
                                    ->relationship('user', 'email')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    // ADDED: Unique validation scoped to the current company
                                    // Ensures one user cannot have multiple employee profiles in the same company
                                    ->unique(ignoreRecord: true, modifyRuleUsing: function (Unique $rule) {
                                        return $rule->where('company_id', filament()->getTenant()->id);
                                    })
                                    ->validationMessages([
                                        'unique' => 'This user is already assigned to another employee in this company.',
                                    ])
                                    ->createOptionForm([
                                        Forms\Components\TextInput::make('name')->required(),
                                        Forms\Components\TextInput::make('email')->email()->required()->unique('users', 'email'),
                                        Forms\Components\TextInput::make('password')
                                            ->password()
                                            ->required(),
                                    ])
                                    ->helperText('Select existing user or create a new one.'),
                            ]),
                    ])->columnSpan(1),
            ])->columns(3);
    }
}
