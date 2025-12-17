@extends('layout')
@section('content')
<div class="container py-5">
    <div class="card col-md-8 mx-auto shadow-sm">
        <div class="card-header bg-white fw-bold">Tambah Toko Baru</div>
        <div class="card-body">
            <form action="{{ route('shops.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3"><label>Nama Toko</label><input type="text" name="name" class="form-control" required></div>
                <div class="mb-3"><label>Lokasi (Misal: Lt. 2 Blok A)</label><input type="text" name="location" class="form-control" required></div>
                <div class="mb-3"><label>Jam Buka (Misal: 09:00 - 21:00)</label><input type="text" name="open_hours" class="form-control" required></div>
                <div class="mb-3"><label>Rating (1-5)</label><input type="number" step="0.1" name="rating" class="form-control" required></div>
                <div class="mb-3"><label>Foto Toko</label><input type="file" name="image" class="form-control" required></div>
                <button type="submit" class="btn btn-dark w-100">Simpan Toko</button>
            </form>
        </div>
    </div>
</div>
@endsection