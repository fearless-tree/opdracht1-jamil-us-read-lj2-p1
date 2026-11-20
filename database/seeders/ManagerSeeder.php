<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class ManagerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(['email' => 'manager@test.com'], [
            'name' => 'Jamin Manager',
            'password' => 'password',
            'role' => 'manager',
            'email_verified_at' => now(),
        ]);
    }
}
