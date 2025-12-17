@extends('layout')

@section('content')

<!-- 1. HERO SECTION (Banner) -->
<section style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://i.ibb.co.com/XfBy9TJP/image-123.png?auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-position: center; padding: 120px 0;">
    <div class="container text-white">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Pasar Buku Wilis Surganya Buku Bekas dan Langka</h1>
                <p class="fs-5 mb-4 text-light">Temukan ribuan koleksi buku dari berbagai genre dengan harga terjangkau di pusat kota Malang.</p>
                <a href="#katalog" class="btn-wilis">Telusuri Koleksi Kami <i class="fas fa-arrow-right ms-2"></i></a>
            </div>
            <div class="col-lg-6 d-none d-lg-block text-end">
                <img src="https://m.media-amazon.com/images/I/71g2ednj0JL._AC_UF1000,1000_QL80_.jpg" 
                     style="width: 280px; transform: rotate(15deg); border: 5px solid white; border-radius: 10px; box-shadow: 0 20px 40px rgba(0,0,0,0.5);">
            </div>
        </div>
    </div>
</section>

<!-- 2. LOKASI (Hitam) -->
<section class="bg-dark text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0">
                <div class="ratio ratio-16x9 border border-secondary rounded overflow-hidden">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3951.213608779693!2d112.6175443147794!3d-7.976824994254924!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7882803b9b00b9%3A0xc3d1541483833d7!2sPasar%20Buku%20Wilis!5e0!3m2!1sen!2sid!4v1625633456789!5m2!1sen!2sid" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
            <div class="col-md-6 ps-md-5">
                <h2 class="fw-bold">Dimanasih Tempat Toko Buku Wilis Berada?</h2>
                <p class="text-secondary mt-3">Jl. Simpang Wilis Indah, Gading Kasri, Kec. Klojen, Kota Malang, Jawa Timur 65115</p>
                <a href="#" class="btn-wilis mt-3">Lihat lokasinya</a>
            </div>
        </div>
    </div>
</section>

<!-- 3. SEJARAH (Putih) -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 order-2 order-md-1">
                <h2 class="fw-bold mb-3">Sejarah Pasar Buku Wilis</h2>
                <p class="text-muted">
                    Kalian mau tau kan kalo Pasar Buku Wilis ini ternyata mereka itu dulunya adalah pindahan dari Pedagang Kaki Lima yang awalnya berasal dari sepanjang jalan Mojopahit.
                </p>
                <!-- [DIUBAH] Link ini sekarang mengarah ke halaman Sejarah -->
                <a href="{{ route('history') }}" class="text-primary fw-bold text-decoration-none">Baca Selengkapnya...</a>
            </div>
            <div class="col-md-6 order-1 order-md-2 text-center mb-4 mb-md-0">
                <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?q=80&w=800" class="img-fluid rounded shadow" alt="Sejarah">
            </div>
        </div>
    </div>
</section>

<!-- 4. KATALOG BUKU (Hitam - FILTER & DATABASE) -->
<section id="katalog" class="bg-black py-5">
    <!-- ... Isinya sama seperti sebelumnya, tidak perlu diubah ... -->
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="text-white fw-bold">Koleksi Buku Terbaru</h2>
            <form action="{{ route('home') }}#katalog" method="GET" class="d-inline-block shadow-lg mt-3">
                <div class="input-group">
                    <span class="input-group-text bg-dark text-white border-secondary"><i class="fas fa-filter"></i>&nbsp; Filter Toko:</span>
                    <select name="shop_id" class="form-select bg-black text-white border-secondary" style="width: 250px;" onchange="this.form.submit()">
                        <option value="">Semua Toko</option>
                        @foreach($shops as $shop)
                            <option value="{{ $shop->id }}" {{ request('shop_id') == $shop->id ? 'selected' : '' }}>{{ $shop->name }}</option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>
        <div class="row g-4">
            @forelse($books as $book)
            <div class="col-6 col-md-3">
                <a href="{{ route('books.show', $book->id) }}" class="text-decoration-none">
                    <div class="card h-100 bg-transparent border-0">
                        <div style="height: 350px; overflow: hidden; border-radius: 5px; position: relative;">
                             <img src="{{ asset('storage/' . $book->image) }}" class="w-100 h-100" style="object-fit: cover;">
                             <div class="position-absolute top-0 end-0 m-2 d-flex flex-column align-items-end gap-1">
                                 @forelse($book->shops as $shop)
                                    <span class="badge bg-success opacity-90 shadow-sm small border border-light"><i class="fas fa-store me-1"></i> {{ $shop->name }}</span>
                                 @empty
                                    <span class="badge bg-danger">Stok Kosong</span>
                                 @endforelse
                             </div>
                        </div>
                        <div class="card-body text-center px-0">
                            <h5 class="text-white fw-bold fs-6 mb-1 text-truncate">{{ $book->title }}</h5>
                            <p class="text-secondary small mb-2 text-truncate">{{ $book->author }}</p>
                            <span class="badge bg-white text-dark rounded-pill">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </a>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <p class="text-secondary">Tidak ada buku ditemukan.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- 5. VIRTUAL TOUR (Putih) -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-5">
                <h2 class="fw-bold mb-3">Yuk, Tour Virtual<br>Pasar Buku Wilis</h2>
                <p class="text-muted">Rasakan pengalaman berkeliling pasar buku legendaris tanpa harus keluar rumah!</p>
                <a href="https://www.youtube.com/embed/rbLShV5FlW4?si=1a3RrXkekAcrfyJO" target="_blank" class="btn-wilis-outline mt-3">
                    Tonton di YouTube <i class="fab fa-youtube ms-2"></i>
                </a>
            </div>
            <div class="col-md-7 mt-4 mt-md-0">
                <!-- [DIUBAH] VIDEO YOUTUBE EMBED -->
                <div class="ratio ratio-16x9 rounded shadow-lg overflow-hidden">
                    <!-- Ganti ID _5uA3F33oRk dengan ID video aslimu -->
                    <iframe src="https://www.youtube.com/embed/rbLShV5FlW4?si=1a3RrXkekAcrfyJO" 
                            title="YouTube video player" 
                            frameborder="0" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                            allowfullscreen>
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6. GALLERY PREVIEW (Hitam Bawah) -->
<section class="bg-black py-5 text-center text-white">
    <div class="container">
        <h3 class="fw-bold mb-4">Intip Keseruan Di Pasar Buku Wilis Yuk!</h3>
        
        <!-- [DIUBAH] FOTO DINAMIS DARI GALERI -->
        <div class="row g-3">
            @forelse($galleries as $gallery)
            <div class="col-md-3 col-6">
                <a href="{{ route('gallery.public') }}">
                    <img src="{{ asset('storage/' . $gallery->image) }}" 
                         class="w-100 rounded shadow-sm" 
                         style="height:200px; object-fit:cover;"
                         alt="{{ $gallery->caption }}">
                </a>
            </div>
            @empty
            <div class="col-12">
                <p class="text-secondary">Belum ada foto di galeri.</p>
            </div>
            @endforelse
        </div>

        <div class="mt-4">
            <!-- [DIUBAH] Link ini sekarang mengarah ke halaman Galeri -->
             <a href="{{ route('gallery.public') }}" class="btn-wilis">Lihat Galeri Lengkap &rarr;</a>
        </div>
    </div>
</section>

@endsection