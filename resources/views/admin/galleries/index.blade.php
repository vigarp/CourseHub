@extends('admin.template')
@section('title', 'Data Galeri - Admin CourseHub')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Data Galeri</h3>
        <a href="{{ route('admin.galleries.create') }}" class="btn btn-primary">Tambah Foto</a>
    </div>
    <div class="card shadow-sm"><div class="card-body">
        <table class="table table-bordered" id="table_gallery">
            <thead><tr><th>No</th><th>Foto</th><th>Judul</th><th>Deskripsi</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach ($galleries as $gallery)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><img src="{{ asset('assets/images/'.$gallery->image) }}" class="img-thumbnail" style="max-width: 100px;"></td>
                        <td>{{ $gallery->title }}</td>
                        <td>{{ $gallery->description }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('admin.galleries.edit', $gallery->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.galleries.destroy', $gallery->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin menghapus foto ini?')">Hapus</button>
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
<script>$(document).ready(function () { $('#table_gallery').DataTable(); });</script>
@endsection
