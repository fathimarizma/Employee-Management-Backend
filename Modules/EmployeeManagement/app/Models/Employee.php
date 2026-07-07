<?php

namespace Modules\EmployeeManagement\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Employee extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes.
     *
     * @var array<int, string>
     */
    // These attributes can be written in a single create or update operation.
    protected $fillable = [
        'name',
        'email',
        'phone',
        'designation',
        'monthly_salary_package',
        'monthly_tax_value',
        'yearly_increasing_bonus',
        'monthly_net_salary',
    ];

    /**
     * Attribute casting.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'monthly_salary_package'  => 'decimal:2',
        'monthly_tax_value'       => 'decimal:2',
        'yearly_increasing_bonus' => 'decimal:2',
        'monthly_net_salary'      => 'decimal:2',
    ];


    public function getYearlyNetSalaryAttribute(): float
    {
        return round(((float) $this->monthly_net_salary * 12) + (float) $this->yearly_increasing_bonus, 2);
    }
}
