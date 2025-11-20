<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TimezoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('timezones')->insert([
            ['name' => 'UTC'],
            ['name' => 'America/New_York'],
            ['name' => 'Europe/London'],
            ['name' => 'Asia/Dubai'],
            ['name' => 'Asia/Karachi'],
            ['name' => 'Asia/Tokyo'],
        ]);
    }
}
