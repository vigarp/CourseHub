@extends('admin.template')
@section('title', 'Edit Kursus - Admin CourseHub')
@section('content')
<div class="container-fluid">
    <h3 class="mb-3">Edit Kursus</h3>
    <div class="card shadow-sm"><div class="card-body">
        <form action="{{ route('admin.courses.update', $course->id) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @include('admin.courses._form')
        </form>
    </div></div>
</div>
@endsection
