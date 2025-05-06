<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ClassManagementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        DB::table("class_managements")->insert([
            [
                "title" => "Class Management 1",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "title" => "Class Management 2",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "title" => "Class Management 3",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "title" => "Class Management 4",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "title" => "Class Management 5",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "title" => "Class Management 6",
                "created_at" => now(),
                "updated_at" => now(),
            ],
        ]);
    }
}
