<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    /* Mengubah latar belakang: Perpaduan Ungu Muda dan Biru Lembut */
    body {
        background: linear-gradient(135deg, #e1f5fe 0%, #f3e5f5 100%) !important;
        min-height: 100vh;
    }

    /* Navigasi: Gradasi Biru ke Ungu (Vibrant tapi Soft) */
    .navbar-custom {
        background: linear-gradient(45deg, #5c6bc0 0%, #ab47bc 100%) !important;
        border-bottom: 3px solid #ec407a; /* Aksen Pink pada border */
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    /* Warna teks navigasi */
    .navbar-dark .navbar-nav .nav-link {
        color: rgba(255, 255, 255, 0.85);
        transition: 0.3s;
    }

    .navbar-dark .navbar-nav .nav-link:hover {
        color: #ffffff;
        transform: translateY(-2px);
    }

    /* Tombol Logout: Transparan Putih, Hover ke Merah Muda/Pink */
    .btn-logout {
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.4);
        color: white;
        transition: 0.3s;
    }

    .btn-logout:hover {
        background: #ef5350; /* Merah lembut (tidak terlalu mencolok) */
        border-color: #ef5350;
        color: white;
        box-shadow: 0 4px 8px rgba(239, 83, 80, 0.3);
    }
</style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Perpustakaan Digital</a>
            @auth
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="/dashboard">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="/buku">Daftar Buku</a></li>
                    
                    
                    @if(auth()->user()->role == 'administrator' || auth()->user()->role == 'petugas')
                    <li class="nav-item"><a class="nav-link" href="/kategori">Kategori Buku</a></li>
                    <li class="nav-item"><a class="nav-link" href="/laporan">Laporan</a></li>
                    @endif

                    <li class="nav-item"><a class="nav-link" href="/peminjaman">Peminjaman</a></li>

                    @if(auth()->user()->role == 'peminjam')
                    <li class="nav-item"><a class="nav-link" href="/koleksi">Koleksi Pribadi</a></li>
                    @endif
                </ul>
                <form action="{{ route('logout') }}" method="POST" class="d-flex">
                    @csrf
                    <button class="btn btn-logout btn-sm px-3 rounded-pill" type="submit">Logout</button>
                </form>
            </div>
            @endauth
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>