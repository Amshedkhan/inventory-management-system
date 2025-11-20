<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            ['name' => 'Pending', 'class' => 'bg-warning'],
            ['name' => 'Approved', 'class' => 'bg-success'],
            ['name' => 'In Process', 'class' => 'bg-info'],
            ['name' => 'Rejected', 'class' => 'bg-danger'],
        ];

        DB::table('statuses')->insert($statuses);
    }
}
