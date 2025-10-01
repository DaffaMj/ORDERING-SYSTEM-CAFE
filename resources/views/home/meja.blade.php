@extends('home.templates.index')

@section('page-content')
<style>
    /* Base Styles - White Theme */
    body {
        background-color: #f8f9fa !important; /* Warna latar belakang sedikit abu-abu untuk kontras */
        color: #343a40;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .meja-section {
        padding: 40px 0; /* Padding disesuaikan dengan ftco-section */
        background-color: #f8f9fa;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    /* Page Header - Disesuaikan dengan Category Title */
    .page-header {
        text-align: left; /* Mengubah ke kiri seperti category-title */
        margin-bottom: 2.5rem;
        padding-left: 10px; /* Menyesuaikan dengan padding category-title */
    }

    .page-title {
        font-size: 1.6rem; /* Ukuran font disesuaikan */
        font-weight: 700;
        color: #343a40; /* Warna teks gelap */
        margin: 0; /* Menghilangkan margin bawaan */
        text-transform: uppercase;
        letter-spacing: 1px;
        position: relative;
        display: inline-block;
    }

    .page-title::after {
        content: '';
        position: absolute;
        bottom: -8px; /* Posisi underline disesuaikan */
        left: 0; /* Posisi underline disesuaikan */
        width: 50px; /* Lebar underline disesuaikan */
        height: 3px;
        background: #C19A6B; /* Warna aksen utama tetap coklat */
        border-radius: 3px;
    }

    /* Table Grid - Menyesuaikan dengan Product Grid */
    .table-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); /* Ukuran kartu diperbesar sedikit agar lebih proporsional dengan layout product */
        gap: 20px; /* Jarak antar kartu disesuaikan */
        margin-bottom: 40px; /* Margin bawah disesuaikan */
    }

    /* Table Card - Menyesuaikan dengan Product Card */
    .table-card {
        background: #fff; /* Latar belakang putih */
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06); /* Shadow lebih lembut */
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
        border: 1px solid #e9ecef; /* Border lebih terang */
    }

    .table-card:hover {
        transform: translateY(-7px); /* Efek hover disesuaikan */
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        border-color: #C19A6B; /* Warna border hover coklat */
    }

    .table-image {
        position: relative;
        padding-top: 70%; /* Pertahankan rasio aspek gambar */
        overflow: hidden;
    }

    .table-image img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .table-card:hover .table-image img {
        transform: scale(1.1); /* Efek zoom gambar disesuaikan */
    }

    .table-content {
        padding: 15px; /* Padding konten disesuaikan */
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .table-name {
        font-size: 1.1rem; /* Ukuran font nama meja disesuaikan */
        font-weight: 600;
        color: #343a40; /* Warna teks gelap */
        margin-bottom: 10px; /* Margin disesuaikan */
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .table-name i {
        color: #C19A6B; /* Warna ikon coklat */
        font-size: 1rem; /* Ukuran ikon disesuaikan */
    }

    .table-description {
        color: #6c757d; /* Warna teks deskripsi lebih gelap */
        font-size: 0.85rem; /* Ukuran font deskripsi disesuaikan */
        line-height: 1.5;
        margin-bottom: 15px; /* Margin disesuaikan */
        padding-left: 1.5rem;
        position: relative;
        flex-grow: 1; /* Agar mengambil ruang yang tersedia */
    }

    .table-description::before {
        content: '\f05a'; /* Icon info-circle */
        font-family: 'Font Awesome 5 Free';
        font-weight: 900;
        position: absolute;
        left: 0;
        color: #C19A6B; /* Warna ikon coklat */
        font-size: 1rem;
    }

    .table-price {
        display: flex;
        align-items: center;
        font-size: 1rem; /* Ukuran font harga disesuaikan */
        color: #C19A6B; /* Warna teks harga coklat */
        font-weight: 700; /* Bold seperti harga produk */
        margin-top: auto; /* Agar selalu di bagian bawah */
    }

    .table-price i {
        margin-right: 0.5rem;
        font-size: 0.9rem;
    }

    /* Responsive Adjustments */
    @media (max-width: 991px) {
        .table-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
        }
    }

    @media (max-width: 767px) {
        .table-grid {
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        }
        .page-title {
            font-size: 1.5rem;
        }
    }

    @media (max-width: 575px) {
        .table-grid {
            grid-template-columns: 1fr; /* Satu kolom untuk layar sangat kecil */
            gap: 12px;
        }
        .table-content {
            padding: 12px;
        }
        .table-name {
            font-size: 1rem;
        }
        .page-title {
            font-size: 1.4rem;
        }
    }
</style>

<section class="meja-section">
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Daftar Meja</h1>
        </div>
        
        <div class="table-grid">
            @foreach ($meja as $p)
            <div class="table-card">
                <div class="table-image">
                    <img src="{{ asset('foto/' . $p->fotomeja) }}" alt="{{ $p->nomeja }}">
                </div>
                <div class="table-content">
                    <h3 class="table-name">
                        <i class="fas fa-table"></i>
                        {{ $p->nomeja }}
                    </h3>
                    <p class="table-description">
                        {{ $p->deskripsi }}
                    </p>
                    <div class="table-price">
                        <i class="fas fa-tag"></i>
                        <span>{{ rupiah($p->hargameja) }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection