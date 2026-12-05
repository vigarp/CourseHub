@extends('admin.template')
@section('title', 'Edit Artikel - Admin CourseHub')
@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Edit Artikel</h3>
    <div class="card shadow-sm"><div class="card-body">
        <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @include('admin.articles._form')
        </form>
    </div></div>
</div>
@endsection
