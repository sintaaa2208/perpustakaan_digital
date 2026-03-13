@extends('layouts.app')

@section('content')
<style>
    /* Animasi Pelangi Berjalan */
    @keyframes rainbow-animation {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .card-rainbow {
        border: none;
        border-radius: 20px;
        overflow: hidden;
        background: rgba(255, 255, 255, 0.9);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }

    /* Header dengan Gradasi Pelangi */
    .card-header-rainbow {
        background: linear-gradient(45deg, #ff0000, #ff7f00, #ffff00, #00ff00, #0000ff, #4b0082, #8b00ff);
        background-size: 400% 400%;
        animation: rainbow-animation 10s ease infinite;
        color: white;
        text-align: center;
        padding: 20px;
        border-bottom: none;
    }

    .card-header-rainbow h4 {
        margin: 0;
        font-weight: bold;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }

    /* Tombol Login Pelangi */
    .btn-rainbow {
        background: linear-gradient(45deg, #ff0000, #ff7f00, #ffff00, #00ff00, #0000ff, #4b0082, #8b00ff);
        background-size: 400% 400%;
        animation: rainbow-animation 5s ease infinite;
        border: none;
        color: white;
        font-weight: bold;
        padding: 12px;
        border-radius: 50px;
        transition: transform 0.2s;
    }

    .btn-rainbow:hover {
        transform: scale(1.03);
        color: white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .form-control:focus {
        border-color: #ff7f00;
        box-shadow: 0 0 8px rgba(255, 127, 0, 0.25);
    }

    .registrasi-link {
        background: -webkit-linear-gradient(left, #ff0000, #00ff00, #0000ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: bold;
    }
</style>

<div class="row justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="col-md-4">
        <div class="card card-rainbow shadow">
            <div class="card-header card-header-rainbow">
                <h4>Login Perpustakaan</h4>
            </div>
            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
                @endif
                
                @if($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="fw-bold text-secondary">Username</label>
                        <input type="text" name="username" class="form-control rounded-pill px-3" placeholder="Masukkan username" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold text-secondary">Password</label>
                        <input type="password" name="password" class="form-control rounded-pill px-3" placeholder="Masukkan password" required>
                    </div>
                    <button type="submit" class="btn btn-rainbow w-100 mt-2 shadow">MASUK</button>
                </form>

                <div class="mt-4 text-center">
                    <p class="text-muted">Belum punya akun? <a href="{{ route('register') }}" class="registrasi-link">Registrasi</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection