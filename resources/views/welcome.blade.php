<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pangestu Venture | News Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    @vite(['resources/css/app.css'])
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand brand-title" href="/">
            Pangestu<span class="brand-accent">Venture</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
    <li class="nav-item"><a class="nav-link fw-bold" href="/">Berita Utama</a></li>
    
    @guest
        <li class="nav-item ms-lg-3">
            <a href="{{ route('login') }}" class="nav-link text-secondary small">Login Admin</a>
        </li>
    @endguest

    @auth
        @if(Auth::user()->role === 'admin')
            <li class="nav-item ms-lg-3">
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm px-3">Dashboard</a>
            </li>
        @endif
    @endauth
</ul>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-8">
            <h4 class="fw-bold mb-4 border-start border-primary border-4 ps-3">Terbaru Hari Ini</h4>
            
            <div class="row">
                @forelse($posts as $post)
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                            @if($post->image)
                                <img src="{{ asset('storage/news_images/' . $post->image) }}" class="card-img-top" alt="{{ $post->title }}" style="height: 200px; object-fit: cover;">
                            @else
                                <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">No Image</div>
                            @endif
                            <div class="card-body">
                                <span class="badge bg-light text-primary mb-2">{{ $post->category->name }}</span>
                                <h5 class="card-title fw-bold">{{ Str::limit($post->title, 50) }}</h5>
                                <p class="card-text text-muted small">{{ Str::limit(strip_tags($post->content), 100) }}</p>
                                <a href="#" class="btn btn-link text-primary p-0 text-decoration-none fw-bold">Baca Selengkapnya →</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">Belum ada berita yang diterbitkan.</p>
                    </div>
                @endforelse
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $posts->links() }}
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                <h5 class="fw-bold mb-3">Kategori</h5>
                <div class="list-group list-group-flush">
                    @foreach($categories as $category)
                        <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-0 px-0 text-muted">
                            {{ $category->name }}
                            <span class="badge bg-light text-dark rounded-pill">{{ $category->posts_count ?? '0' }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4 bg-dark text-white text-center">
                <h5 class="fw-bold mb-3">Pangestu Insight</h5>
                <p class="small opacity-75">Dapatkan analisis pasar dan berita IT eksklusif langsung di dashboard kami.</p>
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm w-100">Login Admin</a>
                @endguest
            </div>
        </div>
    </div>
</div>

<footer class="bg-white border-top py-5">
    <div class="container text-center">
        <div class="brand-title mb-3">Pangestu<span class="brand-accent">Venture</span></div>
        <p class="text-muted small">&copy; 2026 PT Pangestu Venture. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>