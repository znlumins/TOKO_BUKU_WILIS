@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Edit Buku</div>
            <div class="card-body">
                <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    
                    <div class="text-center mb-3"><img src="{{ asset('storage/' . $book->image) }}" width="100" class="rounded"></div>

                    <!-- PILIHAN TOKO -->
                    <div class="mb-4 p-3 bg-light rounded border">
                        <label class="fw-bold mb-2">Update Ketersediaan Toko:</label>
                        <div class="row g-2">
                            @foreach($shops as $shop)
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="shops[]" value="{{ $shop->id }}" id="shop{{ $shop->id }}"
                                    {{ in_array($shop->id, $book->shops->pluck('id')->toArray()) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="shop{{ $shop->id }}">
                                        {{ $shop->name }}
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-3"><label>Judul</label><input type="text" name="title" value="{{ $book->title }}" class="form-control" required></div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Penulis</label>
                            <input type="text" name="author" value="{{ $book->author }}" class="form-control" required>
                        </div>
                        
                        <!-- INPUT HARGA RUPIAH DI EDIT -->
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Harga (Rp)</label>
                            <!-- Value di-format dulu pakai number_format biar ada titiknya dari awal -->
                            <input type="text" name="price" id="inputHarga" 
                                   value="{{ number_format($book->price, 0, ',', '.') }}" 
                                   class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3"><label>Deskripsi</label><textarea name="description" class="form-control" rows="3">{{ $book->description }}</textarea></div>
                    <div class="mb-3"><label>Ganti Cover</label><input type="file" name="image" class="form-control"></div>
                    
                    <button type="submit" class="btn btn-dark w-100">Update Buku</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT FORMAT RUPIAH -->
<script>
    const inputHarga = document.getElementById('inputHarga');
    
    inputHarga.addEventListener('keyup', function(e) {
        let value = this.value.replace(/[^0-9]/g, '');
        this.value = new Intl.NumberFormat('id-ID').format(value);
    });
</script>
@endsection