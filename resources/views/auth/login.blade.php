@extends('layout')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card shadow-lg border-0" style="width: 400px;">
        <div class="card-header bg-black text-white text-center py-4">
            <h4 class="fw-bold mb-0">Login Admin</h4>
            <small>Toko Buku Wilis</small>
        </div>
        <div class="card-body p-4">
            
            <!-- Tampilkan Error jika ada -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="admin@wilis.com" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="******" required>
                </div>
                <button type="submit" class="btn btn-dark w-100 py-2 fw-bold">MASUK</button>
            </form>
        </div>
        <div class="card-footer text-center bg-white py-3">
            <a href="{{ route('home') }}" class="text-decoration-none text-muted small">&larr; Kembali ke Beranda</a>
        </div>
    </div>
</div>
@endsection