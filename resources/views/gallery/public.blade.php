@extends('layout')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold display-5">Galeri Pasar Buku Wilis</h2>
        <p class="text-muted">Dokumentasi kegiatan dan suasana di pasar buku tercinta kita.</p>
    </div>

    <div class="row g-4">
        @forelse($galleries as $gallery)
        <div class="col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm h-100 overflow-hidden card-hover">
                <!-- FOTO (Klik untuk memperbesar) -->
                <a href="#" data-bs-toggle="modal" data-bs-target="#imgModal{{ $gallery->id }}">
                    <div style="height: 250px; overflow: hidden;">
                        <img src="{{ asset('storage/' . $gallery->image) }}" class="w-100 h-100" style="object-fit: cover; transition: 0.3s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                    </div>
                </a>
                <div class="card-body text-center bg-light">
                    <p class="card-text fw-bold text-dark mb-0">{{ $gallery->caption }}</p>
                </div>
            </div>
        </div>

        <!-- MODAL (POP UP GAMBAR BESAR) -->
        <div class="modal fade" id="imgModal{{ $gallery->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content bg-transparent border-0">
                    <div class="modal-header border-0">
                        <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img src="{{ asset('storage/' . $gallery->image) }}" class="img-fluid rounded shadow-lg">
                        <h5 class="text-white mt-3 fw-bold">{{ $gallery->caption }}</h5>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <div class="text-muted">
                <i class="fas fa-images fa-3x mb-3"></i>
                <p>Belum ada foto di galeri saat ini.</p>
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection