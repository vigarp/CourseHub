@extends('admin.template')
@section('title', 'Dashboard - Admin CourseHub')
@section('content')
<div class="container-fluid">
    <h3 class="mb-1">Dashboard</h3>
    <p class="text-muted">Selamat datang, {{ auth()->user()->name }}.</p>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card text-bg-primary shadow-sm"><div class="card-body">
                <div class="small">Total Kursus</div><div class="display-6 fw-bold">{{ $totalCourses }}</div>
                <a href="{{ route('admin.courses.index') }}" class="text-white small">Kelola kursus &rarr;</a>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card text-bg-success shadow-sm"><div class="card-body">
                <div class="small">Total Artikel</div><div class="display-6 fw-bold">{{ $totalArticles }}</div>
                <a href="{{ route('admin.articles.index') }}" class="text-white small">Kelola artikel &rarr;</a>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card text-bg-warning shadow-sm"><div class="card-body">
                <div class="small">Total Foto Galeri</div><div class="display-6 fw-bold">{{ $totalGalleries }}</div>
                <a href="{{ route('admin.galleries.index') }}" class="text-dark small">Kelola galeri &rarr;</a>
            </div></div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header fw-semibold">Kursus Terbaru</div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead><tr><th>Judul</th><th>Kategori</th><th>Harga</th></tr></thead>
                        <tbody>
                            @forelse ($latestCourses as $course)
                                <tr><td>{{ $course->title }}</td><td>{{ $course->category }}</td><td>{{ $course->formatted_price }}</td></tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted">Belum ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header fw-semibold">Menu Pengelolaan</div>
                <div class="list-group list-group-flush">
                    <a class="list-group-item list-group-item-action" href="{{ route('admin.courses.index') }}"><i class="bi bi-journal-bookmark me-2"></i>Kursus</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('admin.articles.index') }}"><i class="bi bi-newspaper me-2"></i>Artikel</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('admin.galleries.index') }}"><i class="bi bi-images me-2"></i>Galeri</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('admin.profile.edit') }}"><i class="bi bi-building me-2"></i>Profil Perusahaan</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('admin.courses.pdf') }}" target="_blank"><i class="bi bi-file-earmark-pdf me-2"></i>Laporan PDF Kursus</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
