@extends('admin.template')
@section('title', 'Tambah Artikel - Admin CourseHub')
@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Tambah Artikel</h3>
    <div class="card shadow-sm"><div class="card-body">
        <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
            @include('admin.articles._form')
        </form>
    </div></div>
</div>
@endsection
