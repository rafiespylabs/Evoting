<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       // Admin user
        User::updateOrCreate(
            ['email' => 'admin@evote.com'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // Sample voter
        User::updateOrCreate(
            ['email' => 'voter@evote.com'],
            [
                'name' => 'Test Voter',
                'password' => Hash::make('voter123'),
                'role' => 'voter',
            ]
        );
    }
}
