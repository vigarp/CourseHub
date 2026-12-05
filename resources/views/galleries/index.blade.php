@extends('layouts.app')
@section('title', 'Galeri - CourseHub')
@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">Galeri</h2>
    <div class="row g-4">
        @forelse ($galleries as $gallery)
            <div class="col-sm-6 col-lg-4">
                <div class="card course-card h-100 shadow-sm">
                    <div class="course-img-wrapper"><img src="{{ asset('assets/images/'.$gallery->image) }}" alt="{{ $gallery->title }}" class="course-img"></div>
                    <div class="card-body">
                        <h6 class="card-title">{{ $gallery->title }}</h6>
                        <p class="card-text small text-muted mb-0">{{ $gallery->description }}</p>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada foto.</p>
        @endforelse
    </div>
</div>
@endsection
