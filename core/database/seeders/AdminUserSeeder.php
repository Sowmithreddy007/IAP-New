<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@specanciens.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'), // In production, we'll suggest changing this
                'role' => 'admin',
                'status' => 'approved',
            ]
        );
    }
}
