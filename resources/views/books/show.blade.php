@extends('layout')

@section('content')
<div class="container py-5">
    
    <!-- Tombol Kembali -->
    <a href="{{ url()->previous() }}" class="btn btn-outline-dark rounded-pill mb-4">
        <i class="fas fa-arrow-left me-2"></i> Kembali
    </a>

    <div class="card shadow border-0 overflow-hidden">
        <div class="row g-0">
            
            <!-- Gambar Buku -->
            <div class="col-md-5 bg-light d-flex align-items-center justify-content-center p-5">
                <img src="{{ asset('storage/' . $book->image) }}" class="img-fluid rounded shadow-lg" 
                     style="max-height: 500px; width: auto;" alt="{{ $book->title }}">
            </div>

            <!-- Info Buku -->
            <div class="col-md-7">
                <div class="card-body p-5">
                    <h5 class="text-secondary text-uppercase small fw-bold ls-1 mb-2">Detail Buku</h5>
                    <h1 class="fw-bold display-5 mb-2">{{ $book->title }}</h1>
                    <p class="fs-5 text-muted mb-4">Penulis: <span class="fw-bold text-dark">{{ $book->author }}</span></p>

                    <h2 class="text-primary fw-bold mb-4">Rp {{ number_format($book->price, 0, ',', '.') }}</h2>

                    <div class="mb-4">
                        <h6 class="fw-bold">Deskripsi:</h6>
                        <p class="text-muted" style="line-height: 1.8;">{{ $book->description }}</p>
                    </div>

                    <div class="mb-5">
                        <h6 class="fw-bold mb-2">Tersedia di Toko:</h6>
                        <div class="d-flex flex-wrap gap-2">
                            @forelse($book->shops as $shop)
                                <div class="badge bg-white text-dark border p-2 d-flex align-items-center">
                                    <i class="fas fa-store text-success me-2"></i>
                                    <div class="text-start">
                                        <div class="fw-bold">{{ $shop->name }}</div>
                                        <small class="text-muted" style="font-size: 10px;">{{ $shop->location }}</small>
                                    </div>
                                </div>
                            @empty
                                <span class="badge bg-danger">Stok Kosong</span>
                            @endforelse
                        </div>
                    </div>

                    <!-- TOMBOL WHATSAPP -->
                    <div class="d-grid">
                        @if($book->shops->isNotEmpty())
                            {{-- GANTI NOMOR DI BAWAH INI DENGAN NOMOR ASLI --}}
                            <a href="https://wa.me/6281234567890?text=Halo%20Admin,%20saya%20tertarik%20membeli%20buku%20*{{ urlencode($book->title) }}*%20seharga%20Rp%20{{ number_format($book->price, 0, ',', '.') }}." 
                               target="_blank" 
                               class="btn btn-success btn-lg rounded-pill fw-bold">
                                <i class="fab fa-whatsapp fa-lg me-2"></i> Beli Sekarang via WhatsApp
                            </a>
                            <small class="text-muted text-center mt-2 fst-italic">Anda akan diarahkan ke WhatsApp Admin</small>
                        @else
                            <button class="btn btn-secondary btn-lg rounded-pill" disabled>Stok Habis</button>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection