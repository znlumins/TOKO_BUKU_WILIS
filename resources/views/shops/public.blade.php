@extends('layout')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold display-6">Daftar Toko Buku</h2>
        <p class="text-muted">Temukan toko langgananmu di Pasar Buku Wilis</p>
    </div>

    <div class="row">
        @foreach($shops as $shop)
        <div class="col-md-6 mb-4">
            <div class="card shadow border-0 h-100 overflow-hidden">
                <div style="height: 250px; overflow: hidden; position: relative;">
                    <img src="{{ asset('storage/' . $shop->image) }}" class="w-100 h-100" style="object-fit: cover;">
                    <div style="position: absolute; top:0; left:0; width:100%; height:100%; background: linear-gradient(to bottom, transparent 60%, rgba(0,0,0,0.7));"></div>
                </div>
                <div class="card-body position-relative pt-4">
                    <div class="position-absolute top-0 start-0 translate-middle-y ms-4 bg-success text-white rounded-circle d-flex align-items-center justify-content-center shadow" style="width: 50px; height: 50px;">
                        <i class="fas fa-store fa-lg"></i>
                    </div>
                    <h4 class="fw-bold mb-1">{{ $shop->name }}</h4>
                    <p class="text-muted small mb-2">{{ $shop->location }}</p>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <small class="text-muted"><i class="far fa-clock me-1"></i> {{ $shop->open_hours }}</small>
                        <button type="button" class="btn btn-dark rounded-pill px-4 btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalToko{{ $shop->id }}">
                            Lihat Katalog <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL (POP UP) -->
        <div class="modal fade" id="modalToko{{ $shop->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0">
                    <div class="modal-header bg-black text-white">
                        <h5 class="modal-title fw-bold"><i class="fas fa-store me-2"></i> {{ $shop->name }}</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body bg-light">
                        <div class="row g-3">
                            @forelse($shop->books as $book)
                                <div class="col-6 col-md-3">
                                    <div class="card h-100 border-0 shadow-sm card-hover">
                                        <!-- LINK KE DETAIL BUKU -->
                                        <a href="{{ route('books.show', $book->id) }}" class="text-decoration-none text-dark">
                                            <div style="height: 220px; overflow: hidden;">
                                                <img src="{{ asset('storage/' . $book->image) }}" class="w-100 h-100" style="object-fit: cover;">
                                            </div>
                                            <div class="card-body p-3 text-center">
                                                <h6 class="fw-bold text-truncate mb-1">{{ $book->title }}</h6>
                                                <p class="text-muted small mb-2 text-truncate">{{ $book->author }}</p>
                                                <h6 class="text-primary fw-bold mb-0">Rp {{ number_format($book->price, 0, ',', '.') }}</h6>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-center py-5 text-muted">Belum ada buku di toko ini.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection