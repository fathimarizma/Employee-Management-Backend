<?php

namespace Modules\EmployeeManagement\tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\EmployeeManagement\app\Models\Employee;
use Tests\TestCase;

class EmployeeUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_updates_name_email_designation_and_salary_via_api(): void
    {
        $employee = Employee::create([
            'name' => 'Old Name',
            'email' => 'old@example.com',
            'phone' => '03001234567',
            'designation' => 'Intern',
            'monthly_salary_package' => 100000,
            'monthly_tax_value' => 0,
            'yearly_increasing_bonus' => 0,
            'monthly_net_salary' => 100000,
        ]);

        $response = $this->patchJson('/api/employees/' . $employee->id, [
            'name' => 'New Name',
            'email' => 'new@example.com',
            'phone' => '03009876543',
            'designation' => 'Manager',
            'monthly_salary_package' => 200000,
        ]);

        $response->assertOk();
        $response->assertJsonPath('data.name', 'New Name');
        $response->assertJsonPath('data.email', 'new@example.com');
        $response->assertJsonPath('data.designation', 'Manager');

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'name' => 'New Name',
            'email' => 'new@example.com',
            'designation' => 'Manager',
            'phone' => '03009876543',
            'monthly_salary_package' => '200000.00',
        ]);
    }
}
