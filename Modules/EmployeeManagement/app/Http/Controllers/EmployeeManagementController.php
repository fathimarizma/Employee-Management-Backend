<?php

namespace Modules\EmployeeManagement\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\EmployeeManagement\app\Http\Requests\StoreEmployeeRequest;
use Modules\EmployeeManagement\app\Http\Requests\UpdateEmployeeRequest;
use Modules\EmployeeManagement\app\Http\Resources\EmployeeResource;
use Modules\EmployeeManagement\app\Repositories\EmployeeRepositoryInterface;


class EmployeeManagementController extends Controller
{

    public function __construct(
        private readonly EmployeeRepositoryInterface $employees
    ) {}


    public function index(): JsonResponse
    {
        // Load all employees and return them in a JSON response.
        $employees = $this->employees->all();

        return response()->json([
            'data' => EmployeeResource::collection($employees),
        ]);
    }

    /**
     * POST /api/employees
     * Creates a new employee. Tax / bonus / net salary are calculated
     * automatically inside the repository.
     */
    public function store(StoreEmployeeRequest $request): JsonResponse
    {
        $employee = $this->employees->create($request->validated());

        return response()->json([
            'message' => 'Employee created successfully.',
            'data'    => new EmployeeResource($employee),
        ], 201);
    }

    /**
     * PATCH /api/employees/{id}
     * Only phone & monthly_salary_package are editable — tax, bonus and
     * net salary are recalculated automatically from the new salary.
     */
    public function update(UpdateEmployeeRequest $request, int $id): JsonResponse
    {
        $employee = $this->employees->update($id, $request->validated());

        return response()->json([
            'message' => 'Employee updated successfully.',
            'data'    => new EmployeeResource($employee),
        ]);
    }

    /**
     * DELETE /api/employees/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        $this->employees->delete($id);

        return response()->json([
            'message' => 'Employee deleted successfully.',
        ]);
    }

    /**
     * GET /api/employees/search/phone?q=0300...
     * Searches employees by (partial) phone number.
     */
    public function searchByPhone(Request $request): JsonResponse
    {
        $request->validate([
            'q' => ['required', 'string', 'min:2'],
        ]);

        $employees = $this->employees->searchByPhone($request->query('q'));

        // Empty collection is still a valid (200) response — the frontend
        // decides how to present "no results" rather than treating it as an error.
        return response()->json([
            'data' => EmployeeResource::collection($employees),
        ]);
    }
}
