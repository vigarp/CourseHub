<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin CourseHub')</title>
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.8/css/dataTables.dataTables.css">
    <style>
        body { background-color: #f8f9fa; }
        .admin-sidebar { width: 250px; height: 100vh; position: fixed; top: 0; left: 0; background-color: #343a40; color: #fff; padding-top: 20px; overflow-y: auto; }
        .admin-sidebar .nav-link { color: #fff; padding: 10px 20px; font-weight: 500; }
        .admin-sidebar .nav-link:hover, .admin-sidebar .nav-link.active { background-color: #495057; color: #fff; }
        .admin-content { margin-left: 250px; padding: 30px; }
        @media (max-width: 768px) {
            .admin-sidebar { width: 100%; position: relative; height: auto; }
            .admin-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="admin-sidebar shadow">
        <a class="navbar-brand fw-bold text-white px-3 d-flex align-items-center gap-2 mb-3 text-decoration-none" href="{{ route('admin.dashboard') }}">
            <span class="bg-primary rounded px-2 py-1"><i class="bi bi-mortarboard-fill"></i></span>
            Course<span class="text-primary">Hub</span> Admin
        </a>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}" href="{{ route('admin.courses.index') }}"><i class="bi bi-journal-bookmark me-2"></i>Kursus (Layanan)</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}" href="{{ route('admin.articles.index') }}"><i class="bi bi-newspaper me-2"></i>Artikel</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}" href="{{ route('admin.galleries.index') }}"><i class="bi bi-images me-2"></i>Galeri</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}" href="{{ route('admin.profile.edit') }}"><i class="bi bi-building me-2"></i>Profil Perusahaan</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('courses.index') }}" target="_blank"><i class="bi bi-globe me-2"></i>Lihat Website</a></li>
            <li class="nav-item px-3 mt-3">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100"><i class="bi bi-box-arrow-right me-1"></i>Logout</button>
                </form>
            </li>
        </ul>
    </div>

    <div class="admin-content">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @yield('content')
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    @yield('scripts')
</body>
</html>
