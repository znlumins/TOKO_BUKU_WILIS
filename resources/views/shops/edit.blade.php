@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Edit Toko</div> <!-- Judul diganti -->
            <div class="card-body">
                
                <!-- PERHATIKAN BARIS INI: -->
                <!-- Harus pakai 'shops.update' dan variabelnya '$shop' (bukan $book) -->
                <form action="{{ route('shops.update', $shop->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf 
                    @method('PUT')
                    
                    <div class="mb-3 text-center">
                        <img src="{{ asset('storage/' . $shop->image) }}" width="150" class="rounded border">
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold">Nama Toko</label>
                        <input type="text" name="name" value="{{ $shop->name }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold">Lokasi</label>
                        <input type="text" name="location" value="{{ $shop->location }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold">Jam Buka</label>
                        <input type="text" name="open_hours" value="{{ $shop->open_hours }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold">Rating (1-5)</label>
                        <input type="number" step="0.1" name="rating" value="{{ $shop->rating }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold">Ganti Foto Toko (Opsional)</label>
                        <input type="file" name="image" class="form-control">
                    </div>
                    
                    <button type="submit" class="btn btn-dark w-100">Update Data Toko</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection