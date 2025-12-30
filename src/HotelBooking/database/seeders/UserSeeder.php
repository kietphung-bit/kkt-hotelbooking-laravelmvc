<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Lấy các role theo schema mới
        $adminRole = Role::where('RoleCode', 'ADM')->first();
        $empRole = Role::where('RoleCode', 'EMP')->first();
        $cusRole = Role::where('RoleCode', 'CUS')->first();

        // Tạo tài khoản Admin với mã NV (theo business rules)
        User::create([
            'UserCode' => 'AD0000001',
            'UserName' => 'Quản trị viên',
            'UserEmail' => 'admin@email.com',
            'UserPassword' => Hash::make('Admin@123'),
            'UserGender' => User::GENDER_MALE, // Using model constant
            'UserBirthDate' => '1985-01-15',
            'UserAddress' => 'Hệ thống',
            'UserPhone' => '0901234567',
            'AvatarURL' => '/images/users/default.png',
            'RoleID' => $adminRole->RoleID,
            'password_changed' => true,
            'is_google_user' => false,
        ]);

        // Tạo tài khoản Nhân viên với mã NV (theo business rules)
        User::create([
            'UserCode' => User::generateUserCode('EMP'), // NV + 8 digits for ADM/EMP
            'UserName' => 'Nhân viên test',
            'UserEmail' => 'nhanvien@email.com',
            'UserPassword' => Hash::make('Nhanvien@123'),
            'UserGender' => User::GENDER_MALE, // Using model constant
            'UserBirthDate' => '1992-05-20',
            'UserAddress' => 'Hệ thống',
            'UserPhone' => '0907654321',
            'AvatarURL' => '/images/users/default.png',
            'RoleID' => $empRole->RoleID,
            'password_changed' => true,
            'is_google_user' => false,
        ]);

        // Tạo tài khoản Khách hàng với mã KH (theo business rules)
        User::create([
            'UserCode' => User::generateUserCode('CUS'), // KH + 8 digits for CUS
            'UserName' => 'Khách hàng test',
            'UserEmail' => 'khachhang@email.com',
            'UserPassword' => Hash::make('Khachhang@123'),
            'UserGender' => User::GENDER_FEMALE, // Using model constant
            'UserBirthDate' => '1995-08-10',
            'UserAddress' => 'Hệ thống',
            'UserPhone' => '0912345678',
            'AvatarURL' => '/images/users/default.png',
            'RoleID' => $cusRole->RoleID,
            'password_changed' => true,
            'is_google_user' => false, 
        ]);
    }
}
