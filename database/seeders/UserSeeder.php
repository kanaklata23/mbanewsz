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
            'first_name' => "Super",
            'user_type' => 1,
            'last_name' => "User",
            'email' => "admin@gmail.com",
            'phone' => "9876543210",
            'p' => "123456",
            'password' => md5("123456"),
        ]);
    }
}
