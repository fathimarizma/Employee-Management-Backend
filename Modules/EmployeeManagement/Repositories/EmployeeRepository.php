<?php

//  namespace Modules\EmployeeManagement\app\Repositories;

namespace    Modules\EmployeeManagement\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Modules\EmployeeManagement\app\Models\Employee;
use Modules\EmployeeManagement\app\Services\SalaryCalculatorService;

/**
 * EmployeeRepository
 *
 * Concrete implementation of EmployeeRepositoryInterface.
 * All direct database (Eloquent) operations live here — Controllers
 * never touch the Employee model directly.
 */
class EmployeeRepository implements EmployeeRepositoryInterface
{
    /**
     * Inject the salary calculator so derived values stay consistent.
     * @param SalaryCalculatorService $calculator Injected so tax/bonus/net
     *                                             values are always calculated
     *                                             the same way, in one place.
     */
    public function __construct(
        private readonly SalaryCalculatorService $calculator
    ) {}

    /**
     * {@inheritDoc}
     */
    public function all(): Collection
    {
        return Employee::query()->latest()->get();
    }

    /**
     * {@inheritDoc}
     */
    public function find(int $id): Employee
    {
        return Employee::query()->findOrFail($id);
    }

    /**
     * {@inheritDoc}
     */
    public function create(array $data): Employee
    {
        $salaryFields = $this->calculator->buildSalaryFields(
            (float) $data['monthly_salary_package'],
            $data['designation']
        );

        return Employee::query()->create(array_merge($data, $salaryFields));
    }

    /**
     * {@inheritDoc}
     *
     * Only phone & monthly_salary_package are editable per spec.
     * Designation cannot change here, so we reuse the existing
     * employee's designation when recalculating the bonus.
     */
    public function update(int $id, array $data): Employee
    {
        // Update the employee and recalculate salary-based values.
        $employee = $this->find($id);

        $salaryFields = $this->calculator->buildSalaryFields(
            (float) $data['monthly_salary_package'],
            $employee->designation
        );

        $employee->update(array_merge(
            ['phone' => $data['phone']],
            ['monthly_salary_package' => $data['monthly_salary_package']],
            $salaryFields
        ));

        return $employee->fresh();
    }

    /**
     * {@inheritDoc}
     */
    public function delete(int $id): bool
    {
        return (bool) $this->find($id)->delete();
    }

    /**
     * {@inheritDoc}
     */
    public function searchByPhone(string $phone): Collection
    {
        return Employee::query()
            ->where('phone', 'like', '%' . $phone . '%')
            ->latest()
            ->get();
    }
}
