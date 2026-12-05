<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Tips Belajar Coding Efektif untuk Pemula',
                'slug' => 'tips-belajar-coding-efektif-untuk-pemula',
                'author' => 'Tim CourseHub',
                'content' => "Belajar coding membutuhkan konsistensi. Mulailah dari dasar, latih setiap hari, dan buat proyek kecil sebagai portofolio.\n\nJangan takut salah; debugging adalah bagian penting dari proses belajar.",
                'image' => 'course-laravel.svg',
                'status' => 'Terbit',
            ],
            [
                'title' => 'Mengenal Laravel 13: Apa yang Baru?',
                'slug' => 'mengenal-laravel-13-apa-yang-baru',
                'author' => 'Tim CourseHub',
                'content' => 'Laravel 13 membawa peningkatan developer experience, atribut model, dan ekosistem tooling yang semakin matang untuk membangun aplikasi web modern.',
                'image' => 'course-react.svg',
                'status' => 'Terbit',
            ],
            [
                'title' => 'Roadmap Menjadi Data Scientist',
                'slug' => 'roadmap-menjadi-data-scientist',
                'author' => 'Tim CourseHub',
                'content' => 'Mulai dari Python, statistika, hingga machine learning. Artikel ini merangkum jalur belajar yang realistis untuk pemula.',
                'image' => 'course-python.svg',
                'status' => 'Draft',
            ],
        ];

        foreach ($articles as $article) {
            Article::updateOrCreate(['slug' => $article['slug']], $article);
        }
    }
}
