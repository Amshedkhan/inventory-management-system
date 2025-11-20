<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlertSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $alerts = [
            ['name' => 'Low Stock', 'class' => 'bg-warning'],
            ['name' => 'Expiring Soon', 'class' => 'bg-info'],
            ['name' => 'Expired', 'class' => 'bg-danger'],
        ];

        DB::table('alerts')->insert($alerts);
    }
}
