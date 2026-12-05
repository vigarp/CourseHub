@extends('admin.template')
@section('title', 'Edit Foto - Admin CourseHub')
@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Edit Foto Galeri</h3>
    <div class="card shadow-sm"><div class="card-body">
        <form action="{{ route('admin.galleries.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @include('admin.galleries._form')
        </form>
    </div></div>
</div>
@endsection
