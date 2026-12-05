<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        $articles = Article::where('status', 'Terbit')->latest()->get();

        return view('articles.index', compact('articles'));
    }

    public function show(string $slug): View
    {
        $article = Article::where('slug', $slug)->where('status', 'Terbit')->firstOrFail();

        return view('articles.show', compact('article'));
    }
}
