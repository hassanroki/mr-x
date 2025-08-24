<?php
namespace Database\Seeders;

use App\Models\HeroProperty;
use Illuminate\Database\Seeder;

class HeroPropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        HeroProperty::create([
            'keyLine'     => 'Design · Development · Marketing',
            'title'       => 'Get online and grow fast',
            'short_title' => 'I can help your business to',
            'image'       => 'assets/imgs/profile.png',
        ]);
    }
}
