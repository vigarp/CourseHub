<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['title' => 'Kelas Laravel', 'description' => 'Suasana kelas Full Stack Laravel.', 'image' => 'course-laravel.svg'],
            ['title' => 'Workshop Flutter', 'description' => 'Workshop pembuatan aplikasi mobile.', 'image' => 'course-flutter.svg'],
            ['title' => 'Bootcamp DevOps', 'description' => 'Praktik CI/CD dan container.', 'image' => 'course-devops.svg'],
        ];

        foreach ($items as $item) {
            Gallery::updateOrCreate(['title' => $item['title']], $item);
        }
    }
}
