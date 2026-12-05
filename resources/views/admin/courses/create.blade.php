@extends('admin.template')
@section('title', 'Tambah Kursus - Admin CourseHub')
@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Tambah Kursus</h3>
    <div class="card shadow-sm"><div class="card-body">
        <form action="{{ route('admin.courses.store') }}" method="POST" enctype="multipart/form-data">
            @include('admin.courses._form')
        </form>
    </div></div>
</div>
@endsection
