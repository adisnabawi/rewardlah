<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Department;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public static function adminRoutes(): array
    {
        return [
            ['GET', 'dashboard.employee'],
            ['GET', 'dashboard.employee.create'],
            ['POST', 'dashboard.employee.store'],
            ['GET', 'dashboard.department'],
            ['GET', 'dashboard.department.create'],
            ['POST', 'dashboard.department.store'],
            ['GET', 'dashboard.product'],
            ['POST', 'dashboard.product.add'],
        ];
    }

    #[DataProvider('adminRoutes')]
    public function test_employees_cannot_access_admin_routes(string $method, string $route): void
    {
        $employee = User::factory()->create();

        $this->actingAs($employee)->call($method, route($route))->assertForbidden();
    }

    public function test_admin_can_view_all_pages(): void
    {
        $company = Company::factory()->create();
        $department = Department::factory()->create(['company_id' => $company->id]);
        $admin = User::factory()->admin()->create(['company_id' => $company->id]);
        User::factory()->count(2)->create(['company_id' => $company->id, 'department_id' => $department->id]);
        Product::factory()->create();

        foreach (['index', 'mypoints', 'leaderboard', 'redeem', 'mentor', 'mentor.book.list', 'employee', 'employee.create', 'department', 'department.create', 'product'] as $route) {
            $this->actingAs($admin)->get(route('dashboard.'.$route))->assertOk();
        }
    }

    public function test_employee_pages_render_with_sparse_data(): void
    {
        // Single employee, no department: leaderboard/mentor used to crash here.
        $employee = User::factory()->create();

        foreach (['index', 'mypoints', 'leaderboard', 'redeem', 'mentor', 'mentor.book.list'] as $route) {
            $this->actingAs($employee)->get(route('dashboard.'.$route))->assertOk();
        }
    }

    public function test_admin_cannot_assign_employee_to_other_company_department(): void
    {
        $admin = User::factory()->admin()->create();
        $foreignDepartment = Department::factory()->create();

        $this->actingAs($admin)->post(route('dashboard.employee.store'), [
            'name' => 'New Hire',
            'email' => 'hire@example.com',
            'password' => 'password123',
            'department_id' => $foreignDepartment->id,
        ])->assertSessionHasErrors('department_id');
    }

    public function test_created_employee_cannot_be_given_elevated_attributes(): void
    {
        $company = Company::factory()->create();
        $admin = User::factory()->admin()->create(['company_id' => $company->id]);
        $department = Department::factory()->create(['company_id' => $company->id]);

        $this->actingAs($admin)->post(route('dashboard.employee.store'), [
            'name' => 'New Hire',
            'email' => 'hire@example.com',
            'password' => 'password123',
            'department_id' => $department->id,
            'level' => 1,
            'points' => 99999,
            'company_id' => 999,
        ])->assertRedirect(route('dashboard.employee'));

        $hire = User::where('email', 'hire@example.com')->firstOrFail();
        $this->assertFalse($hire->isAdmin());
        $this->assertEquals(0, $hire->points);
        $this->assertSame($company->id, $hire->company_id);
    }

    public function test_department_color_must_be_hex(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('dashboard.department.store'), [
            'name' => 'Ops',
            'color' => 'red;background:url(https://evil.test)',
        ])->assertSessionHasErrors('color');
    }
}
