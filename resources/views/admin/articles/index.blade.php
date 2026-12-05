@extends('admin.template')
@section('title', 'Data Artikel - Admin CourseHub')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Data Artikel</h3>
        <a href="{{ route('admin.articles.create') }}" class="btn btn-primary">Tambah Artikel</a>
    </div>
    <div class="card shadow-sm"><div class="card-body">
        <table class="table table-bordered" id="table_article">
            <thead><tr><th>No</th><th>Gambar</th><th>Judul</th><th>Penulis</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach ($articles as $article)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if ($article->image)
                                <img src="{{ asset('assets/images/'.$article->image) }}" class="img-thumbnail" style="max-width: 100px;">
                            @else
                                <span class="text-muted">Tidak ada</span>
                            @endif
                        </td>
                        <td>{{ $article->title }}</td>
                        <td>{{ $article->author }}</td>
                        <td><span class="badge {{ $article->status === 'Terbit' ? 'bg-success' : 'bg-secondary' }}">{{ $article->status }}</span></td>
                        <td class="text-nowrap">
                            <a href="{{ route('admin.articles.edit', $article->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin menghapus artikel ini?')">Hapus</button>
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
<script>$(document).ready(function () { $('#table_article').DataTable(); });</script>
@endsection
