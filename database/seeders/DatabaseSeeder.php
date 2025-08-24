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
        // User::factory(10)->create();

        User::factory()->create([
            'name'  => 'Test User',
            'email' => 'test@example.com',
        ]);

        // About
        $this->call(AboutSeeder::class);

        // Education
        $this->call(EducationSeeder::class);

        // Experience
        $this->call(ExperienceSeeder::class);

        // Hero Property
        $this->call(HeroPropertySeeder::class);

        // Language
        $this->call(LanguageSeeder::class);

        // Project
        $this->call(ProjectSeeder::class);

        // Resume
        $this->call(ResumeSeeder::class);

        // Skill
        $this->call(SkillSeeder::class);

        // Social
        $this->call(SocialSeeder::class);

    }
}
