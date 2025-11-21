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
            ['name' => 'Pending', 'class' => 'py-1 px-4 w-fit border border-[#E2E8F0] bg-[#FEF9C2] text-[#894B00] rounded-full'],
            ['name' => 'Approved', 'class' => 'py-1 px-4 w-fit border border-[#E2E8F0] bg-[#DCFCE7] text-[#016630] rounded-full'],
            ['name' => 'In Process', 'class' => 'py-1 px-4 w-fit border border-[#E2E8F0] bg-[#DBEAFE] text-[#193CB8] rounded-full'],
            ['name' => 'Rejected', 'class' => 'py-1 px-4 w-fit border border-[#E2E8F0] bg-[#DCFCE7] text-[#016630] rounded-full'],
        ];

        DB::table('statuses')->insert($statuses);
    }
}
