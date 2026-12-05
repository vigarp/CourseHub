@extends('layouts.app')
@section('title', 'Tentang Kami - CourseHub')
@section('content')
<div class="container py-5" style="max-width: 900px;">
    <h2 class="fw-bold">{{ $profile->name }}</h2>
    @if ($profile->tagline)<p class="lead text-muted">{{ $profile->tagline }}</p>@endif
    @if ($profile->image)
        <img src="{{ asset('assets/images/'.$profile->image) }}" alt="{{ $profile->name }}" class="img-fluid rounded mb-4" style="max-height: 280px;">
    @endif
    <h5 class="mt-3">Tentang Kami</h5>
    <p style="white-space: pre-line;">{{ $profile->about }}</p>
    @if ($profile->vision)<h5>Visi</h5><p style="white-space: pre-line;">{{ $profile->vision }}</p>@endif
    @if ($profile->mission)<h5>Misi</h5><p style="white-space: pre-line;">{{ $profile->mission }}</p>@endif
    <h5>Kontak</h5>
    <ul class="list-unstyled">
        @if ($profile->address)<li><i class="bi bi-geo-alt me-2"></i>{{ $profile->address }}</li>@endif
        @if ($profile->phone)<li><i class="bi bi-telephone me-2"></i>{{ $profile->phone }}</li>@endif
        @if ($profile->email)<li><i class="bi bi-envelope me-2"></i>{{ $profile->email }}</li>@endif
    </ul>
</div>
@endsection
