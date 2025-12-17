@extends('layout')

@section('content')

<!-- Header Info Toko -->
<div class="bg-black text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-3 text-center mb-3 mb-md-0">
                <img src="{{ asset('storage/' . $shop->image) }}" class="rounded-circle shadow" style="width: 180px; height: 180px; object-fit: cover; border: 5px solid white;">
            </div>
            <div class="col-md-9">
                <h1 class="fw-bold">{{ $shop->name }}</h1>
                <p class="text-secondary fs-5 mb-2"><i class="fas fa-map-marker-alt me-2"></i> {{ $shop->location }}</p>
                <div class="d-flex gap-2">
                    <span class="badge bg-warning text-dark"><i class="fas fa-star"></i> {{ $shop->rating }}</span>
                    <span class="badge bg-light text-dark"><i class="fas fa-clock"></i> {{ $shop->open_hours }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Katalog Buku -->
<div class="container py-5" style="min-height: 60vh;">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
        <h3 class="fw-bold">Koleksi Buku di {{ $shop->name }}</h3>
        <a href="{{ route('shops.public') }}" class="btn btn-outline-dark btn-sm">&larr; Kembali</a>
    </div>

    <div class="row g-4">
        @forelse($shop->books as $book)
        <div class="col-6 col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <div style="height: 300px; overflow: hidden; border-radius: 5px 5px 0 0;">
                    <img src="{{ asset('storage/' . $book->image) }}" class="w-100 h-100" style="object-fit: cover;">
                </div>
                <div class="card-body text-center">
                    <h5 class="fw-bold fs-6 mb-1 text-truncate">{{ $book->title }}</h5>
                    <p class="text-muted small mb-2">{{ $book->author }}</p>
                    <span class="fw-bold text-primary">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <div class="text-muted opacity-50">
                <i class="fas fa-box-open fa-4x mb-3"></i>
                <h4>Belum ada buku di toko ini.</h4>
            </div>
        </div>
        @endforelse
    </div>
</div>

@endsection