<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            ChartOfAccountSeeder::class,
            // LedgerSeeder removed (merged into FinanceSeeder)
            FinanceSeeder::class,
            AuditSeeder::class,
            BackupSeeder::class,
            SettingsSeeder::class,
        ]);

        $user = User::firstOr(function () {
            return User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        });

        $superAdmin = Role::where('slug', 'super-admin')->first();

        if ($superAdmin) {
            $user->roles()->syncWithoutDetaching([$superAdmin->id]);
        }
    }
}
