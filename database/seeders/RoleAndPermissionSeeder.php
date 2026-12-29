<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Role di Database
        $superAdminRole = Role::firstOrCreate(['name' => 'super-admin']);
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $managerRole = Role::firstOrCreate(['name' => 'manager']);
        $staffRole = Role::firstOrCreate(['name' => 'staff']);
        $customerRole = Role::firstOrCreate(['name' => 'customer']);

        // 2. Buat User Baru dan LANGSUNG KONEKSIKAN ke Role
        
        // Contoh User 1: Akun Super Admin
        $superAdmin = User::firstOrCreate(
            ['email' => 'super@admin.com'],
            [
                'name' => 'Super Rafli',
                'password' => Hash::make('123'), // ganti dengan password Anda
            ]
        );
        // Ini perintah Spatie untuk mengoneksikan ke tabel model_has_roles
        $superAdmin->assignRole($superAdminRole); 


        // Contoh User 2: Akun Admin Biasa
        $adminBiasa = User::firstOrCreate(
            ['email' => 'admin@mail.com'],
            [
                'name' => 'Aldi Admin',
                'password' => Hash::make('123'),
            ]
        );
        $adminBiasa->assignRole($adminRole); // Dikoneksikan sebagai admin


        // Contoh User 3: Akun Manager
        $managerB = User::firstOrCreate(
            ['email' => 'manager@mail.com'],
            [
                'name' => 'Aldi Manager',
                'password' => Hash::make('123'),
            ]
        );
        $managerB->assignRole($managerRole); // Dikoneksikan sebagai manager


        // Contoh User 3: Akun staff
        $staffB = User::firstOrCreate(
            ['email' => 'staff@mail.com'],
            [
                'name' => 'Aldi Staff',
                'password' => Hash::make('123'),
            ]
        );
        $staffB->assignRole($staffRole); // Dikoneksikan sebagai staff


        // Contoh User 3: Akun customer
        $customerB = User::firstOrCreate(
            ['email' => 'customer@mail.com'],
            [
                'name' => 'Aldi Customer',
                'password' => Hash::make('123'),
            ]
        );
        $customerB->assignRole($customerRole); // Dikoneksikan sebagai customer
    }
}