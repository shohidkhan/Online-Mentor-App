<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ParentCommunicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        DB::table("parent_communications")->insert([
            [
                "title" => "Parent Communication 1",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "title" => "Parent Communication 2",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "title" => "Parent Communication 3",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "title" => "Parent Communication 4",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "title" => "Parent Communication 5",
                "created_at" => now(),
                "updated_at" => now(),
            ],
            [
                "title" => "Parent Communication 6",
                "created_at" => now(),
                "updated_at" => now(),
            ],
        ]);
    }
}
