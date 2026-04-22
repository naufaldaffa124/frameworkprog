<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - NewsPortal</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="admin-wrapper">
        {{-- Sidebar --}}
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-cog"></i> Admin Panel</h2>
            </div>
            
            <ul class="sidebar-menu">
                {{-- Dashboard --}}
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                
                {{-- Manajemen Kategori - PERBAIKAN: admin.categories.index --}}
                <li>
                    <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <i class="fas fa-tags"></i>
                        <span>Manajemen Kategori</span>
                    </a>
                </li>
                
                {{-- Manajemen Berita (Disabled) --}}
                <li>
                    <a href="{{ route('admin.news.index') }}" class="{{ request()->routeIs('admin.news.*') ? 'active' : '' }}">
                        <i class="fas fa-newspaper"></i>
                        <span>Manajemen Berita</span>
                    </a>
                </li>
                {{-- Pengguna (Disabled) --}}
                <li>
                    <a href="#" class="menu-disabled">
                        <i class="fas fa-users"></i>
                        <span>Pengguna</span>
                    </a>
                </li>
                
                <li class="menu-divider"></li>
                
                {{-- Kembali ke Situs --}}
                <li>
                    <a href="{{ route('home') }}" class="menu-home">
                        <i class="fas fa-home"></i>
                        <span>Kembali ke Situs</span>
                    </a>
                </li>
            </ul>
        </aside>

        {{-- Main Content --}}
        <main class="main-content">
            <header class="top-bar">
                <div class="page-title">
                    <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
                    <p class="breadcrumb-text">Selamat datang kembali, Admin</p>
                </div>
                <div class="user-info">
                    <div class="user-avatar">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <div class="user-details">
                        <span class="user-name">Admin Portal</span>
                        <span class="user-role">Administrator</span>
                    </div>
                    <button class="logout-btn" onclick="confirmLogout()">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </div>
            </header>

            <div class="content-area">
                @if(isset($stats))
                    {{-- Welcome Section --}}
                    <div class="welcome-card">
                        <div class="welcome-content">
                            <h2>Selamat Datang di Panel Admin</h2>
                            <p>Kelola konten portal berita Anda melalui menu di samping.</p>
                        </div>
                        <div class="welcome-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>

                    {{-- Statistik --}}
                    <div class="stats-grid">
                        <div class="stat-card stat-blue">
                            <div class="stat-icon"><i class="fas fa-newspaper"></i></div>
                            <div class="stat-content">
                                <h3>Total Berita</h3>
                                <p class="stat-value">{{ number_format($stats['total_news'] ?? 0) }}</p>
                            </div>
                        </div>
                        <div class="stat-card stat-green">
                            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                            <div class="stat-content">
                                <h3>Berita Published</h3>
                                <p class="stat-value">{{ number_format($stats['published_news'] ?? 0) }}</p>
                            </div>
                        </div>
                        <div class="stat-card stat-orange">
                            <div class="stat-icon"><i class="fas fa-tags"></i></div>
                            <div class="stat-content">
                                <h3>Total Kategori</h3>
                                <p class="stat-value">{{ number_format($stats['total_categories'] ?? 0) }}</p>
                            </div>
                        </div>
                        <div class="stat-card stat-purple">
                            <div class="stat-icon"><i class="fas fa-eye"></i></div>
                            <div class="stat-content">
                                <h3>Total Views</h3>
                                <p class="stat-value">{{ number_format($stats['total_views'] ?? 0) }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Quick Actions - PERBAIKAN: admin.categories.* --}}
                    <div class="quick-actions">
                        <h3><i class="fas fa-bolt"></i> Aksi Cepat</h3>
                        <div class="action-buttons">
                            <a href="{{ route('admin.categories.index') }}" class="action-btn action-primary">
                                <i class="fas fa-list"></i>
                                <span>Lihat Semua Kategori</span>
                            </a>
                            <a href="{{ route('admin.categories.create') }}" class="action-btn action-success">
                                <i class="fas fa-plus-circle"></i>
                                <span>Tambah Kategori Baru</span>
                            </a>
                        </div>
                    </div>
                @else
                    @yield('content')
                @endif
            </div>
        </main>
    </div>

    <script>
        function confirmLogout() {
            Swal.fire({
                title: 'Konfirmasi Logout',
                text: "Anda akan keluar dari panel admin.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3498db',
                cancelButtonColor: '#e74c3c',
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ route('home') }}";
                }
            });
            return false;
        }

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                timer: 2500,
                showConfirmButton: true
            });
        @endif
    </script>

    @stack('scripts')
</body>
</html>