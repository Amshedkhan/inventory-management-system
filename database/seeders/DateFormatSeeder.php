<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DateFormatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('date_formats')->insert([
            ['format' => 'DD/MM/YYYY'],
            ['format' => 'MM/DD/YYYY'],
            ['format' => 'YYYY/MM/DD'],
        ]);
    }
}
