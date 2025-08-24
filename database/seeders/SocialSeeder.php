<?php
namespace Database\Seeders;

use App\Models\Social;
use Illuminate\Database\Seeder;

class SocialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Social::create([
            'twitterLink'  => 'https://twitter.com/demo_user',
            'githubLink'   => 'https://github.com/demo_user',
            'linkedinLink' => 'https://linkedin.com/in/demo_user',
            'facebookLink' => 'https://facebook.com/demo_user',
            'created_at'   => now(),
            'updated_at'   => now(),
        ],
        );
    }
}
