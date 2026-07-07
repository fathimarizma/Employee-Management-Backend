<?php

namespace Modules\EmployeeManagement\app\Services;

/**
 * SalaryCalculatorService
 *
 * Pure business-logic class responsible for ALL salary related
 * calculations (tax, bonus, net salary). Kept separate from the
 * Repository so the calculation rules can be unit-tested in
 * isolation and reused anywhere (e.g. reports, imports, etc.).
 */
class SalaryCalculatorService
{
    /**
     * Designation => yearly bonus percentage map.
     * This keeps the salary rules easy to maintain.
     *
     * @var array<string, float>
     */
    private const BONUS_RATES = [
        'Manager'   => 0.05,
        'Senior'    => 0.03,
        'Associate' => 0.01,
        'Intern'    => 0.0,
    ];

    /**
     * Calculate the monthly tax value for a given salary.
     *
     * Rules:
     *  - salary >= 150,000              -> 150,000 * 5%
     *  - 100,000 <= salary < 150,000    -> 150,000 * 3%
     *  - salary < 100,000                -> 0
     */
    public function calculateTax(float $monthlySalaryPackage): float
    {
        if ($monthlySalaryPackage >= 150000) {
            return 150000 * 0.05;
        }

        if ($monthlySalaryPackage >= 100000) {
            return 150000 * 0.03;
        }

        return 0.0;
    }

    /**
     * Calculate the yearly increasing bonus based on designation.
     */
    public function calculateBonus(float $monthlySalaryPackage, string $designation): float
    {
        $rate = self::BONUS_RATES[$designation] ?? 0.0;

        return round($monthlySalaryPackage * $rate, 2);
    }

    /**
     * Calculate the monthly net salary (salary minus tax).
     */
    public function calculateMonthlyNetSalary(float $monthlySalaryPackage): float
    {
        return round($monthlySalaryPackage - $this->calculateTax($monthlySalaryPackage), 2);
    }

    /**
     * Build the full set of derived salary fields for a given
     * salary package + designation. Used by the Repository whenever
     * an employee is created or its salary is updated.
     *
     * @return array{monthly_tax_value: float, yearly_increasing_bonus: float, monthly_net_salary: float}
     */
    public function buildSalaryFields(float $monthlySalaryPackage, string $designation): array
    {
        return [
            'monthly_tax_value'       => $this->calculateTax($monthlySalaryPackage),
            'yearly_increasing_bonus' => $this->calculateBonus($monthlySalaryPackage, $designation),
            'monthly_net_salary'      => $this->calculateMonthlyNetSalary($monthlySalaryPackage),
        ];
    }
}
