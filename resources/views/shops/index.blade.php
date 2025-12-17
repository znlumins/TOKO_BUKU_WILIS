@extends('layout')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between mb-4">
        <h3>Kelola Toko</h3>
        <a href="{{ route('shops.create') }}" class="btn btn-dark">+ Tambah Toko</a>
    </div>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Toko</th>
                        <th>Lokasi</th>
                        <th>Rating</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($shops as $key => $shop)
                    <tr>
                        <td>{{ $key+1 }}</td>
                        <td><img src="{{ asset('storage/'.$shop->image) }}" width="80" class="rounded"></td>
                        <td>{{ $shop->name }}</td>
                        <td>{{ $shop->location }}</td>
                        <td>{{ $shop->rating }} <i class="fas fa-star text-warning"></i></td>
                        <td>
                            <a href="{{ route('shops.edit', $shop->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('shops.destroy', $shop->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus toko?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection