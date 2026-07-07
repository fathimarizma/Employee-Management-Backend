<?php

namespace Modules\EmployeeManagement\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates the payload for PATCH /api/employees/{id}
 * Allows editing the employee's core profile fields plus salary.
 */
class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        // Use the current employee id to avoid conflicts when validating unique values.
        $employeeId = $this->route('id');

        // For PATCH updates we only require the phone and salary package
        // because the frontend edit form is intended to allow editing only
        // these two fields. Other profile fields are optional here.
        return [
            'name'                    => ['sometimes', 'string', 'max:255'],
            'email'                   => ['sometimes', 'email', 'max:255', Rule::unique('employees', 'email')->ignore($employeeId)],
            'phone'                   => [
                'required',
                'string',
                'max:30',
                Rule::unique('employees', 'phone')->ignore($employeeId),
            ],
            'designation'             => ['sometimes', 'in:Intern,Associate,Senior,Manager'],
            'monthly_salary_package'  => ['required', 'numeric', 'min:0'],
        ];
    }
}
