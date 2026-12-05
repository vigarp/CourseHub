<?php

use App\Http\Controllers\AdminArticleController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminCompanyProfileController;
use App\Http\Controllers\AdminCourseController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminGalleryController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - UTS Rekayasa Web (CourseHub)
|--------------------------------------------------------------------------
| Mahasiswa : Vigar Rivai Putra
| NIM       : 251011700088
| Kelas     : 03SIFE003
| Tema      : Platform Belajar Online (courses)
*/

// Halaman Utama & Katalog Courses
Route::get('/', [CourseController::class, 'index'])->name('courses.index');

// Halaman Detail Course
Route::get('/courses/{slug}', [CourseController::class, 'show'])->name('courses.show');

// Halaman Publik Tambahan
Route::get('/tentang', [PageController::class, 'about'])->name('about');
Route::get('/galeri', [PageController::class, 'gallery'])->name('gallery');
Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('articles.show');

// Login Admin (Manual, Session)
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.process');
Route::get('/login', fn () => redirect()->route('admin.login'))->name('login');

// Route Admin (Wajib Login)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('courses/pdf', [AdminCourseController::class, 'cetakPdf'])->name('courses.pdf');
    Route::resource('courses', AdminCourseController::class)->except('show');
    Route::resource('articles', AdminArticleController::class)->except('show');
    Route::resource('galleries', AdminGalleryController::class)->except('show');

    Route::get('profile', [AdminCompanyProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [AdminCompanyProfileController::class, 'update'])->name('profile.update');
});
