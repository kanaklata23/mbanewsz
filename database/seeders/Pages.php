<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Pages extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pages')->insert([[
            'page_name' => "About-us"
        ], [
            'page_name' => "Terms & Condition"
        ], [
            'page_name' => "Privacy Policy"
        ]]);
    }
}
