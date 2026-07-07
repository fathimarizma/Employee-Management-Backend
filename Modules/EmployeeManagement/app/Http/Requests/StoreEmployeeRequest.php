<?php

namespace Modules\EmployeeManagement\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates the payload for POST /api/employees
 */
class StoreEmployeeRequest extends FormRequest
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
        // Define the required fields and validation rules for creating an employee.
        return [
            'name'                    => ['required', 'string', 'max:255'],
            'email'                   => ['required', 'email', 'max:255', 'unique:employees,email'],
            'phone'                   => ['required', 'string', 'max:30', 'unique:employees,phone'],
            'designation'             => ['required', 'in:Intern,Associate,Senior,Manager'],
            'monthly_salary_package'  => ['required', 'numeric', 'min:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.unique' => 'This email is already registered to another employee.',
            'phone.unique' => 'This phone number is already registered to another employee.',
        ];
    }
}
