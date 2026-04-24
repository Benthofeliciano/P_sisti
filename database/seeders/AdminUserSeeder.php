<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin',
          //  'first_name' => 'Administrateur',
          //  'last_name' => 'SISTI',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
          //  'phone' => '+229 00 00 00 00',
            'is_active' => true,
        ]);
    }
}
