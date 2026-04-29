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
    User::create([
        'name'          => 'Administrator',
        'username'      => 'admin',
        'email'         => 'admin@stockraflow.com',
        'password'      => Hash::make(env('SEED_ADMIN_PASSWORD', 'ChangeMe_Admin1!')),
        'role'          => 'admin',
        'status'        => 'active',
        'email_verified_at' => now(),
    ]);

    User::create([
        'name'          => 'John Staff',
        'username'      => 'jstaff',
        'email'         => 'staff@stockraflow.com',
        'password'      => Hash::make(env('SEED_STAFF_PASSWORD', 'ChangeMe_Staff1!')),
        'role'          => 'staff',
        'status'        => 'active',
        'email_verified_at' => now(),
    ]);
    }
}
