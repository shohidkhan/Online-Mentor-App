<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConflictWithColleagueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table("conflict_with_colleagues")->insert([
            [
                "title" => "Conflict With Colleague 1",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "title" => "Conflict With Colleague 2",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "title" => "Conflict With Colleague 3",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "title" => "Conflict With Colleague 4",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "title" => "Conflict With Colleague 5",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "title" => "Conflict With Colleague 6",
                "created_at" => now(),
                "updated_at" => now(),
            ],
        ]); 
    }
}
