<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin_Employee;

class AdminEmployeeSeeder extends Seeder
{
    public function run()
    {
        Admin_Employee::create([
            'a_e_id' => 'A001',
            'name' => 'Somchai Admin',
            'first_name' => 'Somchai',
            'last_name' => 'Admin',
            'password' => Hash::make('123456'),
            'position' => 'admin',
        ]);
        Admin_Employee::create([
            'a_e_id' => 'E001',
            'name' => 'Somsri Employee',
            'first_name' => 'Somsri',
            'last_name' => 'Employee',
            'password' => Hash::make('123456'),
            'position' => 'employee',
        ]);

        Admin_Employee::create([
            'a_e_id' => 'E002',
            'name' => 'Anucha Wongchai',
            'first_name' => 'Anucha',
            'last_name' => 'Wongchai',
            'password' => Hash::make('123456'),
            'position' => 'employee',
        ]);

        Admin_Employee::create([
            'a_e_id' => 'E003',
            'name' => 'Kanyarat Ploysri',
            'first_name' => 'Kanyarat',
            'last_name' => 'Ploysri',
            'password' => Hash::make('123456'),
            'position' => 'employee',
        ]);

        Admin_Employee::create([
            'a_e_id' => 'E004',
            'name' => 'Chakrit Boonmee',
            'first_name' => 'Chakrit',
            'last_name' => 'Boonmee',
            'password' => Hash::make('123456'),
            'position' => 'employee',
        ]);

    }
}