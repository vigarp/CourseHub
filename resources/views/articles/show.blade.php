@extends('layouts.app')
@section('title', $article->title.' - CourseHub')
@section('content')
<div class="container py-5" style="max-width: 800px;">
    <a href="{{ route('articles.index') }}" class="text-decoration-none small">&larr; Kembali ke artikel</a>
    <h1 class="fw-bold mt-3">{{ $article->title }}</h1>
    <p class="text-muted">{{ $article->author }} &middot; {{ $article->created_at->format('d M Y') }}</p>
    @if ($article->image)
        <img src="{{ asset('assets/images/'.$article->image) }}" alt="{{ $article->title }}" class="img-fluid rounded mb-4">
    @endif
    <div style="white-space: pre-line;">{{ $article->content }}</div>
</div>
@endsection
