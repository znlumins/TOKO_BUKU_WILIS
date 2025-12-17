@extends('layout')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <!-- JUDUL BESAR -->
            <div class="text-center mb-5">
                <h1 class="fw-bold display-4" style="color: #333; text-shadow: 2px 2px 4px rgba(0,0,0,0.1);">
                    Sejarah Toko Buku Wilis
                </h1>
                <div style="width: 60px; height: 4px; background-color: #000; margin: 20px auto;"></div>
            </div>

            <!-- GAMBAR -->
            <div class="mb-5 text-center">
                <!-- Ganti src dengan gambar aslimu nanti. Ini pakai placeholder mirip toko buku -->
                <img src="https://i.ibb.co.com/k6MqjC6F/image-128.png" 
                     class="img-fluid rounded shadow-lg" 
                     alt="Sejarah Toko Buku Wilis"
                     style="width: 100%; max-height: 500px; object-fit: cover;">
            </div>

            <!-- TEKS SEJARAH (Sesuai Gambar) -->
            <div class="content-text fs-5 text-dark" style="line-height: 1.8; text-align: justify;">
                <p>
                    Kalian tahu nggak, kalau Pasar Buku Wilis yang sekarang jadi surganya para pencinta literasi di Kota Malang ternyata punya sejarah panjang yang menarik banget? Awalnya, para pedagang buku di sini bukan menempati bangunan permanen seperti sekarang, melainkan berasal dari para Pedagang Kaki Lima (PKL) yang dulu berjualan di sepanjang Jalan Mojopahit, tepatnya di sekitar Alun-Alun Kota Malang.
                </p>
                
                <p>
                    Pada era 1990-an, kawasan Mojopahit waktu itu dikenal sebagai Blok M-nya Malang, karena dipenuhi oleh deretan kios sederhana yang menjual buku-buku bekas, majalah, dan komik lawas. Para mahasiswa, pelajar, hingga kolektor buku jadul sering berburu di sana karena harganya terjangkau dan koleksinya langka. Namun, seiring dengan perkembangan kota dan penataan kawasan pusat kota, para pedagang buku kemudian dipindahkan ke lokasi baru di kawasan Jalan Wilis.
                </p>

                <p>
                    Dari situlah nama Pasar Buku Wilis mulai dikenal. Tempat ini bukan hanya sekadar pasar, tetapi sudah menjadi ruang budaya dan literasi di mana berbagai kalangan bisa bertemu, berbagi cerita, dan bertukar pengetahuan. Banyak mahasiswa Universitas Brawijaya, UM, hingga UBAYA yang menghabiskan waktu mencari buku referensi kuliah atau sekadar menikmati aroma khas buku lama di setiap kiosnya.
                </p>

                <p>
                    Kini, Pasar Buku Wilis tetap bertahan di tengah maraknya toko buku modern dan era digital. Ia menjadi simbol keberlanjutan tradisi membaca dan berburu ilmu secara langsung, sekaligus menjadi bagian penting dari sejarah literasi Kota Malang yang tak tergantikan.
                </p>
            </div>

        </div>
    </div>
</div>
@endsection