@extends('admin.template')
@section('title', 'Tambah Foto - Admin CourseHub')
@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Tambah Foto Galeri</h3>
    <div class="card shadow-sm"><div class="card-body">
        <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
            @include('admin.galleries._form')
        </form>
    </div></div>
</div>
@endsection
