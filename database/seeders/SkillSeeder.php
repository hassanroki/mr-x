<?php
namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Skill::insert([
            ['name' => 'SEO/SEM Marketing', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Statistical Analysis', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Web Development', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Network Security', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Adobe Software Suite', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'User Interface Design', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
