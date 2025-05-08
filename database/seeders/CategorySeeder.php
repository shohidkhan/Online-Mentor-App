<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        DB::table("categories")->insert([
            ["name" => "Academic"],
            ["name" => "Career"],
            ["name" => "Personal"],
            ["name" => "Social"],
            ["name" => "Financial"],
            ["name" => "Health"],
            ["name" => "Mental Health"],
            ["name" => "Family"],
            ["name" => "Relationships"],
            ["name" => "Time Management"],
        ]);
    }
}
