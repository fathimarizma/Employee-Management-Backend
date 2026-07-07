<?php

namespace Modules\EmployeeManagement\app\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\EmployeeManagement\app\Repositories\EmployeeRepository;
use Modules\EmployeeManagement\app\Repositories\EmployeeRepositoryInterface;

/**
 * EmployeeManagementServiceProvider
 *
 * Boots the EmployeeManagement module: registers routes/migrations
 * and — most importantly — binds the repository interface to its
 * concrete implementation so it can be injected into the Controller.
 */
class EmployeeManagementServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'EmployeeManagement';

    protected string $moduleNameLower = 'employeemanagement';

    /**
     * Register module services.
     */
    public function register(): void
    {
        // Bind the interface to the concrete repository implementation.


        $this->app->bind(EmployeeRepositoryInterface::class, EmployeeRepository::class);

        $this->app->register(RouteServiceProvider::class);
        $this->app->register(EventServiceProvider::class);
    }


    public function boot(): void
    {
        // Load the module migrations so the employee table is available.
        $this->loadMigrationsFrom(module_path($this->moduleName, 'database/migrations'));
    }
}
