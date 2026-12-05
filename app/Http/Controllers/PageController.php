<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\Gallery;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        $profile = CompanyProfile::current();

        return view('pages.about', compact('profile'));
    }

    public function gallery(): View
    {
        $galleries = Gallery::latest()->get();

        return view('galleries.index', compact('galleries'));
    }
}
