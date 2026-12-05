<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        CompanyProfile::updateOrCreate(['id' => 1], [
            'name' => 'CourseHub',
            'tagline' => 'Platform Belajar Online',
            'about' => 'CourseHub adalah platform belajar online yang menyediakan kursus teknologi bersama instruktur berpengalaman.',
            'vision' => 'Menjadi platform belajar teknologi terdepan di Indonesia.',
            'mission' => "Menyediakan materi berkualitas.\nMembangun komunitas belajar yang aktif.",
            'address' => 'Universitas Pamulang, Tangerang Selatan',
            'phone' => '081234567890',
            'email' => 'halo@coursehub.test',
        ]);
    }
}
