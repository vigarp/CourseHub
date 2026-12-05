<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top" style="z-index: 1030;">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('courses.index') }}">
            <span class="bg-primary text-white rounded px-2 py-1 fs-6">
                <i class="bi bi-mortarboard-fill"></i>
            </span>
            <span>Course<span class="text-primary">Hub</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('courses.index') && !request('category') ? 'active fw-semibold' : '' }}" href="{{ route('courses.index') }}">
                        <i class="bi bi-house-door me-1"></i> Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request('category') ? 'active fw-semibold' : '' }}" href="{{ route('courses.index') }}#katalog">
                        <i class="bi bi-grid me-1"></i> Katalog Kursus
                    </a>
                </li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('articles.*') ? 'active fw-semibold' : '' }}" href="{{ route('articles.index') }}"><i class="bi bi-newspaper me-1"></i> Artikel</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('gallery') ? 'active fw-semibold' : '' }}" href="{{ route('gallery') }}"><i class="bi bi-images me-1"></i> Galeri</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active fw-semibold' : '' }}" href="{{ route('about') }}"><i class="bi bi-building me-1"></i> Tentang</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2 small">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-primary">Dashboard Admin</a>
                @else
                    <a href="{{ route('admin.login') }}" class="btn btn-sm btn-outline-light">Login Admin</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
