<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $news->title }} - NewsPortal</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <h1 class="logo">NewsPortal</h1>
                <ul class="nav-menu">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="/admin">Admin</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main>
        <div class="container py-4">
            <div class="row">
                <div class="col-lg-8">
                    {{-- Breadcrumb --}}
                    <nav aria-label="breadcrumb" class="mb-3">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item">{{ $news->category->name ?? 'Kategori' }}</li>
                            <li class="breadcrumb-item active">{{ Str::limit($news->title, 30) }}</li>
                        </ol>
                    </nav>

                    {{-- Judul --}}
                    <h1 class="mb-3">{{ $news->title }}</h1>

                    {{-- Meta Info --}}
                    <div class="d-flex align-items-center text-muted mb-4">
                        <div class="me-4">
                            <i class="far fa-user"></i> {{ $news->user->name ?? 'Admin' }}
                        </div>
                        <div class="me-4">
                            <i class="far fa-calendar-alt"></i> 
                            {{ $news->published_at?->format('d M Y H:i') ?? $news->created_at->format('d M Y') }}
                        </div>
                        <div>
                            <i class="far fa-eye"></i> {{ number_format($news->views) }} views
                        </div>
                    </div>

                    {{-- Gambar --}}
                    @if($news->image)
                    <div class="mb-4">
                        <img src="{{ asset('storage/' . $news->image) }}" 
                             alt="{{ $news->title }}" 
                             class="img-fluid rounded w-100" 
                             style="max-height: 500px; object-fit: cover;">
                    </div>
                    @endif

                    {{-- Konten --}}
                    <div class="news-content mb-4">
                        {!! $news->content !!}
                    </div>

                    {{-- Kembali --}}
                    <a href="{{ route('home') }}" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                    </a>
                </div>

                {{-- Sidebar --}}
                <div class="col-lg-4">
                    @if(isset($relatedNews) && $relatedNews->count() > 0)
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Berita Terkait</h5>
                        </div>
                        <div class="card-body">
                            @foreach($relatedNews as $related)
                            <div class="related-news-item mb-3">
                                <a href="{{ route('news.show', $related->slug) }}" class="text-decoration-none">
                                    <h6 class="mb-1 text-dark">{{ $related->title }}</h6>
                                    <small class="text-muted">
                                        <i class="far fa-calendar-alt"></i> 
                                        {{ $related->created_at->format('d M Y') }}
                                    </small>
                                </a>
                            </div>
                            @if(!$loop->last)<hr>@endif
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2026 NewsPortal. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>