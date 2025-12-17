<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Buku Wilis</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        /* Navbar */
        .navbar { background-color: #000; padding: 15px 0; }
        .navbar-brand { color: #fff !important; font-weight: 700; font-size: 22px; }
        .nav-link { color: #bbb !important; margin: 0 10px; font-weight: 500; }
        .nav-link:hover { color: #fff !important; }
        
        /* Tombol Custom */
        .btn-icon { background: white; color: black; width: 35px; height: 35px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; }
        .btn-wilis { background-color: white; color: black; border-radius: 50px; padding: 10px 30px; font-weight: 700; text-decoration: none; display: inline-block; transition: 0.3s; border: 2px solid white; }
        .btn-wilis:hover { background-color: transparent; color: white; }
        .btn-wilis-outline { background-color: transparent; color: black; border-radius: 50px; padding: 10px 30px; font-weight: 700; text-decoration: none; display: inline-block; border: 2px solid black; }

        /* Footer */
        footer { background-color: #f8f9fa; padding: 60px 0 30px 0; font-size: 14px; color: #666; }
        
        /* Link Admin Tersembunyi */
        .hidden-admin-link { color: #e0e0e0; text-decoration: none; font-size: 12px; transition: 0.3s; }
        .hidden-admin-link:hover { color: #666; }
        
        /* Hover Effect */
        .card:hover .hover-overlay { opacity: 1 !important; }
        .card-hover:hover { transform: translateY(-5px); transition: 0.3s; }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Toko Buku Wilis</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('history') }}">Sejarah</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('shops.public') }}">Daftar Toko</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('gallery.public') }}">Galeri</a></li>

                    <!-- LOGIKA NAVBAR ADMIN -->
                    @auth
                        <!-- Jika SUDAH Login -->
                        <li class="nav-item dropdown ms-2">
                            <a class="nav-link dropdown-toggle text-white fw-bold bg-secondary rounded px-3 py-1" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-1"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow">
                                <li><h6 class="dropdown-header">Menu Admin</h6></li>
                                
                                <!-- Kelola Buku -->
                                <li><a class="dropdown-item" href="{{ route('books.index') }}">
                                    <i class="fas fa-book me-2"></i> Kelola Buku
                                </a></li>

                                <!-- Kelola Toko -->
                                <li><a class="dropdown-item" href="{{ route('shops.index') }}">
                                    <i class="fas fa-store me-2"></i> Kelola Toko
                                </a></li>

                                <!-- Kelola Galeri -->
                                <li><a class="dropdown-item" href="{{ route('galleries.index') }}">
                                    <i class="fas fa-images me-2"></i> Kelola Galeri
                                </a></li>
                                
                                <li><hr class="dropdown-divider"></li>
                                
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger fw-bold">
                                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <h5 class="fw-bold text-dark mb-3">Toko Buku Wilis</h5>
                    <p class="text-muted">
                        Bersama Pasar Buku Wilis Malang, kita wujudkan revolusi literasi digital, dari pasar buku tradisional yang membuka wawasan bangsa.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-1"><i class="fas fa-map-marker-alt me-2"></i> Jl. Simpang Wilis Indah, Malang</p>
                    <p class="mt-4 mb-0">2025 © Copyright Toko Buku Wilis</p>
                    
                    <!-- Link Admin Tersembunyi -->
                    @guest
                        <div class="mt-3">
                            <a href="{{ route('login') }}" class="hidden-admin-link">
                                <i class="fas fa-lock me-1"></i> Admin Area
                            </a>
                        </div>
                    @endguest

                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>