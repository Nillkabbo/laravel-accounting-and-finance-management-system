<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            'auth',
            'dashboard',
            'income',
            'expense',
            'payroll',
            'journal',
            'budget',
            'reporting',
            'settings',
            'audit',
            'backup',
        ];

        $actions = ['view', 'create', 'update', 'delete'];

        foreach ($modules as $module) {
            foreach ($actions as $action) {
                Permission::updateOrCreate(
                    ['slug' => "{$module}.{$action}"],
                    [
                        'name' => ucfirst($action) . ' ' . ucfirst($module),
                        'description' => "Allows the user to {$action} {$module} resources.",
                    ]
                );
            }
        }
    }
}
