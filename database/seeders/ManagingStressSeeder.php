<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ManagingStressSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        DB::table("managing_stresses")->insert([
            [
                "title" => "Managing Stress 1",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "title" => "Managing Stress 2",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "title" => "Managing Stress 3",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "title" => "Managing Stress 4",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "title" => "Managing Stress 5",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "title" => "Managing Stress 6",
                "created_at" => now(),
                "updated_at" => now(),
            ],
        ]);
    }
}
