<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Berita - NewsPortal</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <h1 class="logo">NewsPortal</h1>
                <ul class="nav-menu">
                    <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                    
                    {{-- Menampilkan kategori dari database --}}
                    @php
                        $menuCategories = App\Models\Category::orderBy('name')->get();
                    @endphp
                    
                    @foreach($menuCategories as $cat)
                        <li>
                            <a href="{{ route('category.show', $cat->slug ?? $cat->id) }}">
                                {{ $cat->name }}
                            </a>
                        </li>
                    @endforeach
                    
                    <li><a href="/admin" class="btn-login"><i class="fas fa-lock"></i> Admin</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main>
        {{-- Hero Section --}}
        <section class="hero">
            <div class="container">
                <h2>Selamat Datang di Portal Berita Terkini</h2>
                <p>Dapatkan informasi terbaru dan terpercaya seputar teknologi, bisnis, dan gaya hidup.</p>
            </div>
        </section>

        {{-- Berita Terbaru / Featured News --}}
        <section class="content container">
            <div class="section-header">
                <h3><i class="fas fa-star"></i> Berita Terbaru</h3>
                <a href="{{ route('home') }}" class="view-all">Lihat Semua <i class="fas fa-arrow-right"></i></a>
            </div>

            @if(isset($featuredNews) && $featuredNews->count() > 0)
                <div class="news-grid">
                    @foreach($featuredNews as $news)
                        <article class="news-card">
                            {{-- Gambar Berita --}}
                            @if($news->image)
                                <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}">
                            @else
                                <img src="https://via.placeholder.com/300x200/3498db/ffffff?text=NewsPortal" alt="No Image">
                            @endif
                            
                            <div class="news-card-content">
                                {{-- Kategori --}}
                                <span class="category-badge">
                                    <i class="fas fa-folder"></i> 
                                    {{ $news->category->name ?? 'Umum' }}
                                </span>
                                
                                {{-- Judul --}}
                                <h4>
                                    <a href="{{ route('news.show', $news->slug) }}">
                                        {{ Str::limit($news->title, 60) }}
                                    </a>
                                </h4>
                                
                                {{-- Ringkasan --}}
                                <p>
                                    {{ Str::limit($news->excerpt ?? strip_tags($news->content), 120) }}
                                </p>
                                
                                {{-- Meta Info --}}
                                <div class="news-meta">
                                    <span><i class="far fa-user"></i> {{ $news->user->name ?? 'Admin' }}</span>
                                    <span><i class="far fa-calendar-alt"></i> {{ $news->created_at->format('d M Y') }}</span>
                                    <span><i class="far fa-eye"></i> {{ number_format($news->views ?? 0) }}</span>
                                </div>
                                
                                {{-- Read More --}}
                                <a href="{{ route('news.show', $news->slug) }}" class="read-more">
                                    Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-newspaper"></i>
                    <h4>Belum Ada Berita</h4>
                    <p>Silakan tambahkan berita melalui panel admin.</p>
                    <a href="/admin/news/create" class="btn btn-primary">Tambah Berita</a>
                </div>
            @endif
        </section>

        {{-- Semua Berita Published --}}
        <section class="content container">
            <div class="section-header">
                <h3><i class="fas fa-list"></i> Semua Berita</h3>
            </div>

            @php
                $allNews = App\Models\News::with(['category', 'user'])
                                         ->where('is_published', true)
                                         ->latest()
                                         ->take(6)
                                         ->get();
            @endphp

            @if($allNews->count() > 0)
                <div class="news-grid">
                    @foreach($allNews as $news)
                        <article class="news-card">
                            @if($news->image)
                                <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}">
                            @else
                                <img src="https://via.placeholder.com/300x200/2c3e50/ffffff?text=News" alt="No Image">
                            @endif
                            
                            <div class="news-card-content">
                                <span class="category-badge">
                                    <i class="fas fa-folder"></i> 
                                    {{ $news->category->name ?? 'Umum' }}
                                </span>
                                
                                <h4>
                                    <a href="{{ route('news.show', $news->slug) }}">
                                        {{ Str::limit($news->title, 60) }}
                                    </a>
                                </h4>
                                
                                <p>
                                    {{ Str::limit($news->excerpt ?? strip_tags($news->content), 100) }}
                                </p>
                                
                                <div class="news-meta">
                                    <span><i class="far fa-calendar-alt"></i> {{ $news->created_at->format('d M Y') }}</span>
                                    <span><i class="far fa-eye"></i> {{ number_format($news->views ?? 0) }}</span>
                                </div>
                                
                                <a href="{{ route('news.show', $news->slug) }}" class="read-more">
                                    Baca <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="empty-state small">
                    <i class="fas fa-newspaper"></i>
                    <p>Belum ada berita yang dipublikasikan.</p>
                </div>
            @endif
        </section>

        {{-- Kategori Populer --}}
        <section class="content container">
            <div class="section-header">
                <h3><i class="fas fa-tags"></i> Kategori</h3>
            </div>

            <div class="category-grid">
                @foreach($menuCategories as $cat)
                    @php
                        $newsCount = App\Models\News::where('category_id', $cat->id)
                                                    ->where('is_published', true)
                                                    ->count();
                    @endphp
                    <a href="{{ route('category.show', $cat->slug ?? $cat->id) }}" class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-folder-open"></i>
                        </div>
                        <div class="category-info">
                            <h4>{{ $cat->name }}</h4>
                            <span>{{ $newsCount }} Berita</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4><i class="fas fa-newspaper"></i> NewsPortal</h4>
                    <p>Portal berita terpercaya yang menyajikan informasi terkini dan akurat seputar teknologi, bisnis, olahraga, dan gaya hidup.</p>
                </div>
                
                <div class="footer-section">
                    <h4>Kategori</h4>
                    <ul>
                        @foreach($menuCategories->take(5) as $cat)
                            <li>
                                <a href="{{ route('category.show', $cat->slug ?? $cat->id) }}">
                                    <i class="fas fa-chevron-right"></i> {{ $cat->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Kontak</h4>
                    <ul>
                        <li><i class="fas fa-envelope"></i> info@newsportal.com</li>
                        <li><i class="fas fa-phone"></i> (021) 1234-5678</li>
                        <li><i class="fas fa-map-marker-alt"></i> Jakarta, Indonesia</li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2026 NewsPortal. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>