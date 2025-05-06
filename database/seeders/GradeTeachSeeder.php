<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GradeTeachSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table("grade_teaches")->insert([
            [
                "title" => "Grade Teach 1",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "title" => "Grade Teach 2",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "title" => "Grade Teach 3",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "title" => "Grade Teach 4",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "title" => "Grade Teach 5",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "title" => "Grade Teach 6",
                "created_at" => now(),
                "updated_at" => now(),
            ],
        ]);
    }
}
