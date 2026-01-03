<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ExpenseModuleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            RoleSeeder::class,
            PermissionSeeder::class,
        ]);
    }

    public function test_super_admin_can_manage_expenses_and_categories(): void
    {
        $role = Role::where('slug', 'super-admin')->first();
        $user = User::factory()->create();
        $user->roles()->attach($role);

        Sanctum::actingAs($user);

        $category = ExpenseCategory::create(['name' => 'Travel']);
        $department = Department::create(['name' => 'Ops', 'code' => 'OPS']);

        $response = $this->postJson('/api/expenses', [
            'date' => now()->toDateString(),
            'amount' => 500,
            'category_id' => $category->id,
            'department_id' => $department->id,
            'description' => 'Test expense',
        ]);

        $response->assertCreated()->assertJsonStructure(['data' => ['id']]);

        $expenseId = $response->json('data.id');

        $this->putJson("/api/expenses/{$expenseId}", ['status' => 'approved'])->assertOk();
        $this->getJson("/api/expenses/{$expenseId}")->assertOk();
        $this->getJson('/api/expenses')->assertOk();

        Storage::fake('local');
        $attachment = UploadedFile::fake()->create('receipt.pdf', 100);
        $this->postJson("/api/expenses/{$expenseId}/attachments", [
            'file' => $attachment,
        ])->assertCreated();

        $this->deleteJson("/api/expenses/{$expenseId}")->assertOk();
    }
}
