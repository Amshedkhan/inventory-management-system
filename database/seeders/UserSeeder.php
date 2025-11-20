<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Super Admin
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@example.com',
            'password' => Hash::make('password123'),
            'designation' => 'Administrator',
            'department' => 'IT',
            'contact_no' => '1234567890'
        ]);
        $superAdmin->assignRole('Super Admin');

        // Requestor
        $requestor = User::create([
            'name' => 'Requestor User',
            'email' => 'requestor@example.com',
            'password' => Hash::make('password123'),
            'designation' => 'Staff',
            'department' => 'Operations',
            'contact_no' => '0987654321'
        ]);
        $requestor->assignRole('Requestor');

        // Issuer
        $issuer = User::create([
            'name' => 'Issuer User',
            'email' => 'issuer@example.com',
            'password' => Hash::make('password123'),
            'designation' => 'Staff',
            'department' => 'Warehouse',
            'contact_no' => '1122334455'
        ]);
        $issuer->assignRole('Issuer');
    }
}
