@extends('layout')

@section('content')
<div class="container py-5">
    <div class="card col-md-6 mx-auto shadow-sm">
        <div class="card-header bg-white fw-bold">Upload Foto Baru</div>
        <div class="card-body">
            <form action="{{ route('galleries.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label>Keterangan Foto</label>
                    <input type="text" name="caption" class="form-control" placeholder="Contoh: Suasana sore hari..." required>
                </div>
                <div class="mb-3">
                    <label>File Foto</label>
                    <input type="file" name="image" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-dark w-100">Upload</button>
            </form>
        </div>
    </div>
</div>
@endsection