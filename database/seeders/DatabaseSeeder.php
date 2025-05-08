<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(UsersTableSeeder::class);
        $this->call(SocialMediaSeeder::class);
        $this->call(SystemSettingSeeder::class);
        $this->call(DynamicPageSeeder::class);
        $this->call(CurriculumSeeder::class);
        $this->call(ClassManagementSeeder::class);
        $this->call(ParentCommunicationSeeder::class);
        $this->call(ManagingStressSeeder::class);
        $this->call(GradeTeachSeeder::class);
        $this->call(WorkLifeBalanceSeeder::class);
        $this->call(ConflictWithColleagueSeeder::class);
        $this->call(CategorySeeder::class);
    }
}
