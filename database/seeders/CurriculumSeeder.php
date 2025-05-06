<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CurriculumSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('curriculums')->insert([
            [
                "title" => 'Curriculum 1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                "title" => 'Curriculum 2',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                "title" => 'Curriculum 3',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                "title" => 'Curriculum 4',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                "title" => 'Curriculum 5',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                "title" => 'Curriculum 6',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
