<?php
namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Project
        Project::insert([
            [
                'title'         => 'Portfolio Website',
                'previewLink'   => 'https://example.com/portfolio',
                'thumbnailLink' => 'https://dummyimage.com/300x400/000/fff',
                'details'       => 'A personal portfolio website showcasing projects and skills.',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'title'         => 'E-commerce Platform',
                'previewLink'   => 'https://example.com/ecommerce',
                'thumbnailLink' => 'https://dummyimage.com/300x400/000/fff',
                'details'       => 'An online store with shopping cart, checkout, and payment integration.',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'title'         => 'Blog Application',
                'previewLink'   => 'https://example.com/blog',
                'thumbnailLink' => 'https://dummyimage.com/300x400/000/fff',
                'details'       => 'A blog platform with user authentication, categories, and comments.',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'title'         => 'Inventory System',
                'previewLink'   => 'https://example.com/inventory',
                'thumbnailLink' => 'https://dummyimage.com/300x400/000/fff',
                'details'       => 'A stock management system with barcode scanning and reporting.',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'title'         => 'Learning Management System',
                'previewLink'   => 'https://example.com/lms',
                'thumbnailLink' => 'https://dummyimage.com/300x400/000/fff',
                'details'       => 'An online education platform with courses, quizzes, and progress tracking.',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
        ]);
    }
}
