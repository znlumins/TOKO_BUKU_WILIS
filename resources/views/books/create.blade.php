@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Tambah Buku Baru</div>
            <div class="card-body">
                <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- PILIHAN TOKO -->
                    <div class="mb-4 p-3 bg-light rounded border border-secondary-subtle">
                        <label class="fw-bold mb-2 d-block text-dark">
                            <i class="fas fa-store me-1"></i> Tersedia di Toko Mana Saja?
                        </label>
                        <div class="row g-2">
                            @foreach($shops as $shop)
                            <div class="col-md-6">
                                <div class="form-check p-2 bg-white rounded border">
                                    <input class="form-check-input ms-1" type="checkbox" name="shops[]" value="{{ $shop->id }}" id="shop{{ $shop->id }}">
                                    <label class="form-check-label ms-2 w-100" for="shop{{ $shop->id }}">
                                        <strong>{{ $shop->name }}</strong> 
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold">Judul Buku</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Penulis</label>
                            <input type="text" name="author" class="form-control" required>
                        </div>
                        
                        <!-- INPUT HARGA DENGAN FORMAT RUPIAH -->
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Harga (Rp)</label>
                            <!-- type="text" agar bisa ada titiknya, kasih ID="inputHarga" -->
                            <input type="text" name="price" id="inputHarga" class="form-control" placeholder="Contoh: 100.000" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="fw-bold">Cover Buku</label>
                        <input type="file" name="image" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn btn-dark w-100 py-2 fw-bold">SIMPAN BUKU</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT FORMAT RUPIAH -->
<script>
    const inputHarga = document.getElementById('inputHarga');
    
    inputHarga.addEventListener('keyup', function(e) {
        // Hapus karakter selain angka
        let value = this.value.replace(/[^0-9]/g, '');
        
        // Format dengan titik
        let rupiah = new Intl.NumberFormat('id-ID').format(value);
        
        // Update nilai input
        this.value = rupiah;
    });
</script>
@endsection