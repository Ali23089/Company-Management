<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\Office;
use App\Models\Designation;
use App\Models\Department;
use App\Models\Team;
use App\Models\Employee;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Companies ─────────────────────────────────────────────────────────
        $techCorp  = Company::create(['name' => 'TechCorp',  'industry' => 'Software']);
        $retailCo  = Company::create(['name' => 'RetailCo',  'industry' => 'Retail']);

        // ── Offices ───────────────────────────────────────────────────────────
        $lahoreHQ       = Office::create(['company_id' => $techCorp->id,  'name' => 'Lahore HQ',         'address' => '12 Main Blvd Lahore']);
        $karachiBranch  = Office::create(['company_id' => $techCorp->id,  'name' => 'Karachi Branch',    'address' => '5 Sea View Karachi']);
        $islamabadOffice = Office::create(['company_id' => $retailCo->id, 'name' => 'Islamabad Office',  'address' => '8 Blue Area Islamabad']);

        // ── Designations ──────────────────────────────────────────────────────
        $juniorEngineer      = Designation::create(['title' => 'Junior Engineer',      'level' => 'L1']);
        $seniorEngineer      = Designation::create(['title' => 'Senior Engineer',      'level' => 'L2']);
        $engineeringManager  = Designation::create(['title' => 'Engineering Manager',  'level' => 'L3']);
        $hrSpecialist        = Designation::create(['title' => 'HR Specialist',        'level' => 'L1']);

        // ── Departments ───────────────────────────────────────────────────────
        $engLahore      = Department::create(['office_id' => $lahoreHQ->id,        'name' => 'Engineering']);
        $hrLahore       = Department::create(['office_id' => $lahoreHQ->id,        'name' => 'HR']);
        $engKarachi     = Department::create(['office_id' => $karachiBranch->id,   'name' => 'Engineering']);
        $finIslamabad   = Department::create(['office_id' => $islamabadOffice->id, 'name' => 'Finance']);

        // ── Teams ─────────────────────────────────────────────────────────────
        $frontend = Team::create(['department_id' => $engLahore->id,  'name' => 'Frontend']);
        $backend  = Team::create(['department_id' => $engLahore->id,  'name' => 'Backend']);
        $mobile   = Team::create(['department_id' => $engKarachi->id, 'name' => 'Mobile']);

        // ── Employees ─────────────────────────────────────────────────────────
        Employee::create([
            'department_id'  => $engLahore->id,
            'team_id'        => $frontend->id,
            'designation_id' => $seniorEngineer->id,
            'name'           => 'Ali Raza',
            'email'          => 'ali@techcorp.com',
            'hire_date'      => '2022-03-15',
        ]);

        Employee::create([
            'department_id'  => $engLahore->id,
            'team_id'        => $backend->id,
            'designation_id' => $juniorEngineer->id,
            'name'           => 'Sara Khan',
            'email'          => 'sara@techcorp.com',
            'hire_date'      => '2023-07-01',
        ]);

        Employee::create([
            'department_id'  => $engLahore->id,
            'team_id'        => null,
            'designation_id' => $engineeringManager->id,
            'name'           => 'Usman Malik',
            'email'          => 'usman@techcorp.com',
            'hire_date'      => '2020-01-10',
        ]);

        Employee::create([
            'department_id'  => $hrLahore->id,
            'team_id'        => null,
            'designation_id' => $hrSpecialist->id,
            'name'           => 'Ayesha Noor',
            'email'          => 'ayesha@techcorp.com',
            'hire_date'      => '2021-05-20',
        ]);
    }
}
