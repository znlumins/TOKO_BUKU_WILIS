@extends('layout')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between mb-4">
        <h3>Kelola Galeri Foto</h3>
        <a href="{{ route('galleries.create') }}" class="btn btn-dark">+ Upload Foto</a>
    </div>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    <div class="row">
        @foreach($galleries as $gallery)
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <img src="{{ asset('storage/'.$gallery->image) }}" class="card-img-top" style="height: 150px; object-fit: cover;">
                <div class="card-body">
                    <p class="card-text small">{{ $gallery->caption }}</p>
                    <form action="{{ route('galleries.destroy', $gallery->id) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm w-100">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection