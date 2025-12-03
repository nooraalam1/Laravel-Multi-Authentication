<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Foundation\Auth\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = User::create([
            "name" => "user",
            "email"=> "user@gmail.com",
            "role" =>  "user",
            "password"=> Hash::make(123456789)
        ]);
        $role = User::create([
            "name" => "admin",
            "email"=> "admin@gmail.com",
            "role" =>  "admin",
            "password"=> Hash::make(123456789)
        ]);
        $role = User::create([
            "name" => "vendor",
            "email"=> "vendor@gmail.com",
            "role" =>  "vendor",
            "password"=> Hash::make(123456789)
        ]);
    }
}
