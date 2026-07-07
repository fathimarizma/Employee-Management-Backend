<?php

namespace Modules\EmployeeManagement\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Modules\EmployeeManagement\app\Models\Employee;

/**
 * EmployeeRepositoryInterface
 *
 * Contract that any Employee repository implementation must follow.
 * Controllers depend on this interface (not the concrete class),
 * which is bound in EmployeeManagementServiceProvider. This keeps the
 * Controller decoupled from Eloquent (Dependency Inversion Principle).
 */
interface EmployeeRepositoryInterface
{
    // Define the repository contract for employee data access.
    /**
     * Get every employee, newest first.
     */
    public function all(): Collection;

    /**
     * Find a single employee by primary key.
     */
    public function find(int $id): Employee;

    /**
     * Persist a new employee. Salary-derived fields are calculated
     * internally before saving.
     *
     * @param array<string, mixed> $data
     */
    public function create(array $data): Employee;

    /**
     * Update an existing employee's phone & salary package.
     * Salary-derived fields are recalculated automatically.
     *
     * @param array<string, mixed> $data
     */
    public function update(int $id, array $data): Employee;

    /**
     * Delete an employee by id.
     */
    public function delete(int $id): bool;

    /**
     * Search employees whose phone number contains the given string.
     */
    public function searchByPhone(string $phone): Collection;
}
