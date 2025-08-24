<?php

namespace Database\Seeders;

use App\Models\Resume;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ResumeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Resume::create([
            'downloadLink' => 'https://drive.google.com/file/d/1V3OEoQ4gdY8JjR4NWaRY8hwyhhm5oOJi/view',
        ]);
    }
}
