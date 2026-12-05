@extends('layouts.app')
@section('title', 'Artikel - CourseHub')
@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">Artikel &amp; Berita</h2>
    <div class="row g-4">
        @forelse ($articles as $article)
            <div class="col-md-6 col-lg-4">
                <div class="card course-card h-100 shadow-sm">
                    @if ($article->image)
                        <div class="course-img-wrapper"><img src="{{ asset('assets/images/'.$article->image) }}" alt="{{ $article->title }}" class="course-img"></div>
                    @endif
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $article->title }}</h5>
                        <p class="text-muted small mb-2">{{ $article->author }} &middot; {{ $article->created_at->format('d M Y') }}</p>
                        <p class="card-text">{{ \Illuminate\Support\Str::limit($article->content, 110) }}</p>
                        <a href="{{ route('articles.show', $article->slug) }}" class="btn btn-outline-primary btn-sm mt-auto align-self-start">Baca selengkapnya</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada artikel.</p>
        @endforelse
    </div>
</div>
@endsection
