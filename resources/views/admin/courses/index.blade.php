@extends('admin.template')
@section('title', 'Data Kursus - Admin CourseHub')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Data Kursus</h3>
        <div>
            <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">Tambah Kursus</a>
            <a href="{{ route('admin.courses.pdf') }}" class="btn btn-danger" target="_blank">Cetak PDF</a>
        </div>
    </div>
    <div class="card shadow-sm"><div class="card-body">
        <table class="table table-bordered" id="table_course">
            <thead><tr><th>No</th><th>Gambar</th><th>Judul</th><th>Kategori</th><th>Instruktur</th><th>Harga</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach ($courses as $course)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><img src="{{ asset('assets/images/'.$course->image) }}" alt="{{ $course->title }}" class="img-thumbnail" style="max-width: 100px;"></td>
                        <td>{{ $course->title }}</td>
                        <td>{{ $course->category }}</td>
                        <td>{{ $course->instructor }}</td>
                        <td>{{ $course->formatted_price }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('admin.courses.edit', $course->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.courses.destroy', $course->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin menghapus kursus ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div></div>
</div>
@endsection
@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.datatables.net/2.3.8/js/dataTables.js"></script>
<script>$(document).ready(function () { $('#table_course').DataTable(); });</script>
@endsection
