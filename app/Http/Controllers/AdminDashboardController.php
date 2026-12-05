<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Course;
use App\Models\Gallery;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $totalCourses = Course::count();
        $totalArticles = Article::count();
        $totalGalleries = Gallery::count();
        $latestCourses = Course::latest()->take(5)->get();

        return view('admin.home', compact('totalCourses', 'totalArticles', 'totalGalleries', 'latestCourses'));
    }
}
