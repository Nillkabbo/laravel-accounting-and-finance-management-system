<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'Super Admin', 'slug' => 'super-admin', 'description' => 'Has access to every feature.'],
            ['name' => 'Admin', 'slug' => 'admin', 'description' => 'Manages system settings and teams.'],
            ['name' => 'Accountant', 'slug' => 'accountant', 'description' => 'Handles income, expenses, and ledgers.'],
            ['name' => 'Manager', 'slug' => 'manager', 'description' => 'Oversees departments and approvals.'],
            ['name' => 'Viewer', 'slug' => 'viewer', 'description' => 'Read-only access to the dashboard and reports.'],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['slug' => $role['slug']], $role);
        }
    }
}
