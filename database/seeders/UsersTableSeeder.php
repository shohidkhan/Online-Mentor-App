<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'Admin',
                'email' => 'admin@admin.com',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'role' => 'admin',
                'remember_token' => Str::random(10),
                'created_at' => now(),
            ],
            [
                'name' => 'Mentor',
                'email' => 'mentor@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'role' => 'mentor',
                'remember_token' => Str::random(10),
                'created_at' => now(),
            ],
            [
                'name' => 'Mentor1',
                'email' => 'mentor1@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'role' => 'mentor',
                'remember_token' => Str::random(10),
                'created_at' => now(),
            ],
            [
                'name' => 'Mentor2',
                'email' => 'mentor2@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'role' => 'mentor',
                'remember_token' => Str::random(10),
                'created_at' => now(),
            ],
            [
                'name' => 'Mentor3',
                'email' => 'mentor3@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'role' => 'mentor',
                'remember_token' => Str::random(10),
                'created_at' => now(),
            ],
            [
                'name' => 'Mentor4',
                'email' => 'mentor4@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'role' => 'mentor',
                'remember_token' => Str::random(10),
                'created_at' => now(),
            ],
            [
                'name' => 'Mentor5',
                'email' => 'mentor5@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'role' => 'mentor',
                'remember_token' => Str::random(10),
                'created_at' => now(),
            ],
            [
                'name' => 'Mentor6',
                'email' => 'mentor6@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'role' => 'mentor',
                'remember_token' => Str::random(10),
                'created_at' => now(),
            ],
            [
                'name' => 'Mentee',
                'email' => 'mentee@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'role' => 'mentee',
                'remember_token' => Str::random(10),
                'created_at' => now(),
            ],
            [
                'name' => 'Mentee1',
                'email' => 'mentee1@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'role' => 'mentee',
                'remember_token' => Str::random(10),
                'created_at' => now(),
            ],
            [
                'name' => 'Mentee2',
                'email' => 'mentee2@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'role' => 'mentee',
                'remember_token' => Str::random(10),
                'created_at' => now(),
            ],
        ]);
    }
}
