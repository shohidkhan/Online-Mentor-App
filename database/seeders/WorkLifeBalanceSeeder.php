<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WorkLifeBalanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        DB::table('work_life_balances')->insert([
            [
                "title" => 'Work Life Balance 1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                "title" => 'Work Life Balance 2',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                "title" => 'Work Life Balance 3',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                "title" => 'Work Life Balance 4',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                "title" => 'Work Life Balance 5',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                "title" => 'Work Life Balance 6',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
