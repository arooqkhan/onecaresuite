<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'status' => 'active',
            'title' => 'Mr',
            'firstname' => 'Farooq',
            'lastname' => 'Khan',
            'sex' => 'male',
            'dob' => '1995-01-01',
            'email' => 'farooq@example.com',
            'password' => Hash::make('password123'),
            'address' => 'Rawalpindi',
            'country' => 'Pakistan',
            'city' => 'Rawalpindi',
            'number' => '03001234567',
            'role' => 'admin',
            'image' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        
    }




}
