<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Create Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@adminv.com',
            'password' => Hash::make('qwer1234'),
            'is_admin' => true,
        ]);
    }
}
