<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            // Create the main employee record with profile and salary fields.
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->unique();
            $table->enum('designation', ['Intern', 'Associate', 'Senior', 'Manager']);

            // Raw input
            $table->decimal('monthly_salary_package', 12, 2);

            // Auto-calculated fields (see SalaryCalculatorService)
            $table->decimal('monthly_tax_value', 12, 2)->default(0);
            $table->decimal('yearly_increasing_bonus', 12, 2)->default(0);
            $table->decimal('monthly_net_salary', 12, 2)->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
