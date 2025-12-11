<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Ram Thapa',
            'email' => 'ram@example.com',
            'phone' => '9800000001',
            'password' => Hash::make('password'), // login password
            'balance' => 1000.00,
        ]);

        User::create([
            'name' => 'Sita Sharma',
            'email' => 'sita@example.com',
            'phone' => '9800000002',
            'password' => Hash::make('password'),
            'balance' => 500.00,
        ]);
    }
}
