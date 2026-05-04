<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Super Admin',
            'email' => 'admin@dishub.test',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'admin',
            'nip' => '123456789012345678',
            'is_active' => true,
        ]);
    }
}
