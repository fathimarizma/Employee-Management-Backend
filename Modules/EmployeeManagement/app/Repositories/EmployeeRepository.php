<?php

namespace Modules\EmployeeManagement\app\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Modules\EmployeeManagement\app\Models\Employee;
use Modules\EmployeeManagement\app\Services\SalaryCalculatorService;

/**
 * EmployeeRepository
 *
 * Concrete implementation of EmployeeRepositoryInterface.
 */
class EmployeeRepository implements EmployeeRepositoryInterface
{
    public function __construct(
        private readonly SalaryCalculatorService $calculator
    ) {}

    public function all(): Collection
    {
        return Employee::query()->latest()->get();
    }

    public function find(int $id): Employee
    {
        return Employee::query()->findOrFail($id);
    }

    public function create(array $data): Employee
    {
        $salaryFields = $this->calculator->buildSalaryFields(
            (float) $data['monthly_salary_package'],
            $data['designation']
        );

        return Employee::query()->create(array_merge($data, $salaryFields));
    }

    public function update(int $id, array $data): Employee
    {
        $employee = $this->find($id);

        $designation = $data['designation'] ?? $employee->designation;
        $salaryFields = $this->calculator->buildSalaryFields(
            (float) $data['monthly_salary_package'],
            $designation
        );

        $employee->update(array_merge(
            [
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'designation' => $designation,
                'monthly_salary_package' => $data['monthly_salary_package'],
            ],
            $salaryFields
        ));

        return $employee->fresh();
    }

    public function delete(int $id): bool
    {
        return (bool) $this->find($id)->delete();
    }

    public function searchByPhone(string $phone): Collection
    {
        return Employee::query()
            ->where('phone', 'like', '%' . $phone . '%')
            ->latest()
            ->get();
    }
}
