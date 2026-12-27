<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@gmail.com',
            'role'     => 'admin',
            'status'   => 'aktif',
            'password' => Hash::make('12345'),
        ]);

        User::create([
            'name'     => 'Super Admin',
            'email'    => 'superadmin@gmail.com',
            'role'     => 'superadmin',
            'status'   => 'aktif',
            'password' => Hash::make('27052024'),
        ]);
    }
}
