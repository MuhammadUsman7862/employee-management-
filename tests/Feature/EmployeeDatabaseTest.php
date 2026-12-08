<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\EmployeeDocument;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class EmployeeDatabaseTest extends TestCase
{
    use DatabaseMigrations;

    private array $tables = ['departments', 'designations', 'employees', 'employee_documents'];

    public function test_migration_creates_all_tables_and_columns(): void
    {
        foreach ($this->tables as $table) {
            $this->assertTrue(Schema::hasTable($table), "$table missing");
            $this->assertTrue(Schema::hasColumns($table, ['id', 'created_at', 'updated_at', 'deleted_at']));
        }
        $this->assertTrue(Schema::hasColumns('employees', [
            'employee_code', 'email', 'department_id', 'designation_id', 'manager_id',
        ]));
    }

    public function test_migration_rollback_drops_all_tables(): void
    {
        Artisan::call('migrate:rollback');

        foreach ($this->tables as $table) {
            $this->assertFalse(Schema::hasTable($table), "$table still exists");
        }
    }

    public function test_migration_refresh_recreates_tables(): void
    {
        Department::factory()->create();

        Artisan::call('migrate:refresh');

        foreach ($this->tables as $table) {
            $this->assertTrue(Schema::hasTable($table));
        }
        $this->assertSame(0, Department::count());
    }

    public function test_seeding_creates_required_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertGreaterThanOrEqual(5, Department::count());
        $this->assertGreaterThanOrEqual(10, Designation::count());
        $this->assertGreaterThanOrEqual(50, Employee::count());
        $this->assertGreaterThan(0, EmployeeDocument::count());

        // Every employee has a department, designation and documents.
        Employee::with(['department', 'designation', 'documents'])->get()->each(function ($e) {
            $this->assertNotNull($e->department);
            $this->assertNotNull($e->designation);
            $this->assertGreaterThanOrEqual(2, $e->documents->count());
        });
    }

    public function test_factories_generate_related_records(): void
    {
        $employee = Employee::factory()->create();
        $doc = EmployeeDocument::factory()->create(['employee_id' => $employee->id]);

        $this->assertInstanceOf(Department::class, $employee->department);
        $this->assertInstanceOf(Designation::class, $employee->designation);
        $this->assertTrue($employee->documents->contains($doc));
    }

    public function test_unique_constraints(): void
    {
        $employee = Employee::factory()->create();

        $this->expectException(QueryException::class);
        Employee::factory()->create(['email' => $employee->email]);
    }

    public function test_cannot_delete_department_with_employees(): void
    {
        $employee = Employee::factory()->create();

        $this->expectException(QueryException::class);
        $employee->department->forceDelete();
    }

    public function test_cannot_delete_designation_with_employees(): void
    {
        $employee = Employee::factory()->create();

        $this->expectException(QueryException::class);
        $employee->designation->forceDelete();
    }

    public function test_force_deleting_employee_cascades_to_documents(): void
    {
        $employee = Employee::factory()->create();
        EmployeeDocument::factory()->count(3)->create(['employee_id' => $employee->id]);

        $employee->forceDelete();

        $this->assertSame(0, EmployeeDocument::withTrashed()->count());
    }

    public function test_soft_deleting_employee_soft_deletes_documents(): void
    {
        $employee = Employee::factory()->create();
        EmployeeDocument::factory()->count(2)->create(['employee_id' => $employee->id]);

        $employee->delete();

        $this->assertSoftDeleted('employees', ['id' => $employee->id]);
        $this->assertSame(0, EmployeeDocument::count());
        $this->assertSame(2, EmployeeDocument::onlyTrashed()->count());
    }

    public function test_deleting_manager_sets_subordinate_manager_to_null(): void
    {
        $manager = Employee::factory()->create();
        $staff = Employee::factory()->create(['manager_id' => $manager->id]);

        $manager->forceDelete();

        $this->assertNull($staff->fresh()->manager_id);
    }
}
