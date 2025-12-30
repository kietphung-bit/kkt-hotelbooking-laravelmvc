<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        Role::create(['RoleCode' => 'ADM', 'RoleName' => 'Quản trị viên']);
        Role::create(['RoleCode' => 'EMP', 'RoleName' => 'Nhân viên']);
        Role::create(['RoleCode' => 'CUS', 'RoleName' => 'Khách hàng']);
    }
}
