@extends('home.templates.index')

@section('page-content')
<style>
    /* Base Styles - White Theme */
    body {
        background-color: #f8f9fa !important; /* Warna latar belakang sedikit abu-abu untuk kontras */
        color: #343a40;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .ftco-section {
        padding: 40px 0;
        background-color: #f8f9fa;
    }

    /* === STYLE BARU UNTUK FOOTER (DARK THEME) === */
    .ftco-footer {
        background-color: #000000; /* Latar belakang footer HITAM */
        color: rgba(255, 255, 255, 0.7); /* Warna teks putih transparan */
        padding: 60px 0;
    }
    .ftco-footer .ftco-heading-2 {
        font-size: 1rem;
        font-weight: 700;
        color: #ffffff; /* Judul footer putih solid */
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 25px;
    }
    .ftco-footer p {
        color: rgba(255, 255, 255, 0.7);
    }
    .ftco-footer a {
        color: rgba(255, 255, 255, 0.7);
        transition: color 0.3s;
    }
    .ftco-footer a:hover {
        color: #ffffff; /* Link menjadi putih solid saat di-hover */
    }
    .ftco-footer .list-unstyled li {
        margin-bottom: 10px;
    }
    .ftco-footer .ftco-footer-social li a {
        height: 40px;
        width: 40px;
        display: block;
        background: rgba(255, 255, 255, 0.05); /* Latar ikon sosial sedikit transparan */
        border-radius: 50%;
        position: relative;
    }
    .ftco-footer .ftco-footer-social li a span {
        position: absolute;
        font-size: 1rem;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: #fff;
    }
    .ftco-footer .ftco-footer-social li a:hover {
        background: #C19A6B; /* Warna aksen utama saat hover */
        color: #fff;
    }
    /* === AKHIR STYLE FOOTER BARU === */

    /* Category Title */
    .category-title {
        font-size: 1.6rem;
        font-weight: 700;
        color: #343a40;
        margin: 40px 0 20px;
        text-align: left;
        padding-left: 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
        position: relative;
        display: inline-block;
    }

    .category-title::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 10px;
        width: 50px;
        height: 3px;
        background: #C19A6B; /* Warna aksen utama tetap coklat */
        border-radius: 3px;
    }

    /* Product Grid */
    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }

    /* Product Card */
    .product-card {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
        border: 1px solid #e9ecef;
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        border-color: #C19A6B;
    }

    .product-image {
        position: relative;
        padding-top: 100%;
        overflow: hidden;
    }

    .product-image img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .product-card:hover .product-image img {
        transform: scale(1.1);
    }

    .product-content {
        padding: 15px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .product-category {
        font-size: 0.7rem;
        color: #6c757d;
        margin-bottom: 6px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .product-name {
        font-size: 0.9rem;
        font-weight: 600;
        color: #343a40;
        margin-bottom: 10px;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        height: 2.5em;
    }

    .product-status {
        display: inline-flex;
        align-items: center;
        font-size: 0.7rem;
        padding: 4px 10px;
        border-radius: 20px;
        margin-bottom: 10px;
        font-weight: 500;
    }

    .status-available {
        background-color: rgba(40, 167, 69, 0.15);
        color: #28a745;
        border: 1px solid rgba(40, 167, 69, 0.3);
    }

    .status-soldout {
        background-color: rgba(220, 53, 69, 0.15);
        color: #dc3545;
        border: 1px solid rgba(220, 53, 69, 0.3);
    }

    .status-icon {
        margin-right: 5px;
        font-size: 0.75rem;
    }

    .product-price {
        font-size: 1rem;
        color: #C19A6B;
        font-weight: 700;
        margin-top: auto;
        margin-bottom: 10px;
    }

    .product-price i {
        margin-right: 5px;
        font-size: 0.8rem;
    }

    .product-button {
        width: 100%;
        font-size: 0.85rem;
        padding: 8px;
        border-radius: 8px;
        margin-top: auto;
        transition: all 0.3s;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .product-button i {
        margin-right: 6px;
    }

    /* Modern Modal Styles - White Theme */
    .modal-content {
        background-color: #fff;
        color: #333;
        border: none;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .modal-header {
        border-bottom: 1px solid #eee;
        padding: 18px 25px;
        background-color: #f8f9fa;
        position: relative;
    }

    .modal-title {
        font-size: 1.3rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        color: #333;
    }

    .modal-title i {
        margin-right: 10px;
        color: #C19A6B;
    }

    .close {
        color: #000;
        opacity: 0.7;
        font-size: 1.5rem;
        transition: all 0.2s;
    }

    .close:hover {
        opacity: 1;
        transform: rotate(90deg);
    }

    .modal-body {
        padding: 25px;
    }

    .modal-footer {
        border-top: 1px solid #eee;
        padding: 18px 25px;
        justify-content: space-between;
        background-color: #f8f9fa;
    }

    .product-image-modal {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 12px;
        margin-bottom: 20px;
        border: 1px solid #eee;
    }

    .product-title-modal {
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 20px;
        color: #333;
        display: flex;
        align-items: center;
    }

    .product-title-modal i {
        margin-right: 10px;
        color: #C19A6B;
    }

    /* Variant Selection */
    .variant-options {
        margin-bottom: 20px;
    }

    .variant-label {
        display: block;
        margin-bottom: 12px;
        font-weight: 600;
        color: #555;
        display: flex;
        align-items: center;
    }

    .variant-label i {
        margin-right: 8px;
        color: #C19A6B;
    }

    .variant-list {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .variant-item {
        position: relative;
    }

    .variant-checkbox {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
    }

    .variant-label-item {
        display: block;
        padding: 10px 15px;
        background-color: #f1f1f1;
        border: 2px solid #ddd;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 0.9rem;
        color: #555;
    }

    .variant-checkbox:checked + .variant-label-item {
        background-color: rgba(193, 154, 107, 0.2);
        border-color: #C19A6B;
        color: #C19A6B;
        font-weight: 600;
    }

    .variant-checkbox:focus + .variant-label-item {
        box-shadow: 0 0 0 3px rgba(193, 154, 107, 0.4);
    }

    .variant-price {
        margin-top: 15px;
        font-size: 1.2rem;
        font-weight: 700;
        color: #C19A6B;
        display: flex;
        align-items: center;
    }

    .variant-price i {
        margin-right: 8px;
    }

    /* Quantity Selector */
    .quantity-selector {
        margin-top: 25px;
    }

    .quantity-label {
        display: block;
        margin-bottom: 12px;
        font-weight: 600;
        color: #555;
        display: flex;
        align-items: center;
    }

    .quantity-label i {
        margin-right: 8px;
        color: #C19A6B;
    }

    .quantity-control {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .quantity-btn {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background-color: #e9ecef;
        color: #333;
        border: none;
        font-size: 1.2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
    }

    .quantity-btn:hover {
        background-color: #C19A6B;
        color: #fff;
        transform: translateY(-2px);
    }

    .quantity-input {
        width: 70px;
        text-align: center;
        background-color: #fff;
        color: #333;
        border: 2px solid #ddd;
        border-radius: 10px;
        padding: 8px;
        font-size: 1rem;
        font-weight: 600;
    }

    .quantity-input:focus {
        border-color: #C19A6B;
        box-shadow: 0 0 0 3px rgba(193, 154, 107, 0.4);
        outline: none;
    }
    
    /* Divider */
    .divider {
        height: 1px;
        background: linear-gradient(90deg, transparent, #eee, transparent);
        margin: 25px 0;
        border: none;
    }

    /* Buttons */
    .btn {
        padding: 10px 25px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
        color: #fff;
    }

    .btn-secondary:hover {
        background-color: #5a6268;
        border-color: #545b62;
        color: #fff;
        transform: translateY(-2px);
    }

    .btn-primary {
        background-color: #C19A6B;
        border-color: #C19A6B;
        color: #fff;
    }

    .btn-primary:hover {
        background-color: #b58f60;
        border-color: #a98458;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(193, 154, 107, 0.4);
    }

    /* Responsive Adjustments */
    @media (max-width: 991px) {
        .product-grid {
            grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
            gap: 15px;
        }
    }

    @media (max-width: 767px) {
        .product-grid {
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        }
        .modal-dialog {
            margin: 10px;
        }
    }

    @media (max-width: 575px) {
        .product-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        .product-content {
            padding: 12px;
        }
        .product-name {
            font-size: 0.85rem;
        }
        .modal-body {
            padding: 20px;
        }
    }
</style>

<section class="ftco-section">
    <div class="container">
        @foreach ($kategori as $rowkategori)
            <?php
            $produk = DB::table('produk')
                ->Join('subkategori', 'produk.idsubkategori', '=', 'subkategori.idsubkategori')
                ->Join('kategori', 'subkategori.idkategori', '=', 'kategori.idkategori')
                ->Where('subkategori.idkategori', $rowkategori->idkategori)
                ->orderBy('subkategori.namasubkategori', 'asc')
                ->get();
            ?>
            <h2 class="category-title">{{ $rowkategori->namakategori }}</h2>
            <div class="product-grid">
                <?php $no = 1; ?>
                @foreach ($produk as $p)
                    <div class="product-card">
                        @if ($p->ketersediaanproduk == 'Tersedia')
                            <?php $produkjenis = DB::table('produkjenis')->where('idproduk', $p->idproduk)->get(); ?>
                            <a href="{{ url('home/produkdetail/' . $p->idproduk) }}">
                                <div class="product-image">
                                    <img src="{{ asset('foto/' . $p->fotoproduk) }}" alt="{{ $p->namaproduk }}">
                                </div>
                            </a>
                            <div class="product-content">
                                <div class="product-category">{{ $p->namasubkategori }}</div>
                                <h3 class="product-name">{{ $p->namaproduk }}</h3>
                                <span class="product-status status-available">
                                    <i class="fas fa-check-circle status-icon"></i> Tersedia
                                </span>
                                <div class="product-price">
                                    <i class="fas fa-tag"></i> {{ rupiah($p->hargaproduk) }}
                                </div>
                                <a href="#" data-toggle="modal" data-target="#detail{{ $rowkategori->idkategori }}_{{ $no }}" class="btn btn-primary product-button">
                                    <i class="fas fa-shopping-cart"></i> Beli
                                </a>
                            </div>
                        @else
                            <div class="product-image">
                                <img src="{{ asset('foto/' . $p->fotoproduk) }}" alt="{{ $p->namaproduk }}">
                            </div>
                            <div class="product-content">
                                <div class="product-category">{{ $p->namasubkategori }}</div>
                                <h3 class="product-name">{{ $p->namaproduk }}</h3>
                                <span class="product-status status-soldout">
                                    <i class="fas fa-times-circle status-icon"></i> Habis
                                </span>
                                <div class="product-price">
                                    <i class="fas fa-tag"></i> {{ rupiah($p->hargaproduk) }}
                                </div>
                                <button class="btn btn-secondary product-button" disabled>
                                    <i class="fas fa-ban"></i> Stok Habis
                                </button>
                            </div>
                        @endif
                    </div>
                    
                    <div class="modal fade" id="detail{{ $rowkategori->idkategori }}_{{ $no }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">
                                        <i class="fas fa-shopping-bag"></i> Pesan
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form method="post" action="{{ url('home/pesan') }}">
                                    @csrf
                                    <div class="modal-body">
                                        <img src="{{ asset('foto/' . $p->fotoproduk) }}" class="product-image-modal" alt="{{ $p->namaproduk }}">
                                        <h3 class="product-title-modal">
                                            <i class="fas fa-utensils"></i> {{ $p->namaproduk }}
                                        </h3>
                                        
                                        @if(isset($produkjenis) && count($produkjenis) > 0)
                                            <div class="variant-options">
                                                <span class="variant-label">
                                                    <i class="fas fa-list-ul"></i> Pilih Variasi
                                                </span>
                                                <div class="variant-list">
                                                    @foreach($produkjenis as $index => $jenis)
                                                        <div class="variant-item">
                                                            <input type="radio" 
                                                                   id="variant-{{ $rowkategori->idkategori }}-{{ $no }}-{{ $index }}" 
                                                                   name="idprodukjenis" 
                                                                   value="{{ $jenis->idprodukjenis }}" 
                                                                   class="variant-checkbox" 
                                                                   {{ $index === 0 ? 'checked' : '' }}
                                                                   data-harga="{{ $jenis->hargaproduk }}"
                                                                   data-hargaid="harga-produk-{{ $rowkategori->idkategori }}_{{ $no }}">
                                                            <label for="variant-{{ $rowkategori->idkategori }}-{{ $no }}-{{ $index }}" class="variant-label-item">
                                                                {{ $jenis->namaprodukjenis }}
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <div class="variant-price">
                                                    <i class="fas fa-tag"></i> Rp <span id="harga-produk-{{ $rowkategori->idkategori }}_{{ $no }}">{{ number_format($produkjenis[0]->hargaproduk, 0, ',', '.') }}</span>
                                                </div>
                                            </div>
                                        @else
                                            <div class="variant-price">
                                                <i class="fas fa-tag"></i> Rp {{ number_format($p->hargaproduk, 0, ',', '.') }}
                                            </div>
                                        @endif
                                        
                                        <hr class="divider">
                                        
                                        <div class="quantity-selector">
                                            <span class="quantity-label">
                                                <i class="fas fa-calculator"></i> Jumlah Pesanan
                                            </span>
                                            <div class="quantity-control">
                                                <button type="button" class="quantity-btn minus-btn">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                                <input type="number" class="quantity-input" name="jumlah" value="1" min="1">
                                                <button type="button" class="quantity-btn plus-btn">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <input type="hidden" name="idproduk" value="{{ $p->idproduk }}">
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                            <i class="fas fa-times"></i> Batal
                                        </button>
                                        <button type="submit" class="btn btn-primary" name="beli">
                                            <i class="fas fa-cart-plus"></i> Beli
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php $no++; ?>
                @endforeach
            </div>
        @endforeach
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Variant selection handler
            document.querySelectorAll('.variant-checkbox').forEach(function(radio) {
                radio.addEventListener('change', function() {
                    if(this.checked) {
                        var harga = this.getAttribute('data-harga');
                        var hargaId = this.getAttribute('data-hargaid');
                        if(hargaId && document.getElementById(hargaId)) {
                            document.getElementById(hargaId).textContent = new Intl.NumberFormat('id-ID').format(harga);
                        }
                    }
                });
            });
            
            // Quantity control handlers
            document.querySelectorAll('.quantity-control').forEach(function(control) {
                const input = control.querySelector('.quantity-input');
                const minusBtn = control.querySelector('.minus-btn');
                const plusBtn = control.querySelector('.plus-btn');
                
                minusBtn.addEventListener('click', function() {
                    let value = parseInt(input.value);
                    if(value > 1) {
                        input.value = value - 1;
                    }
                });
                
                plusBtn.addEventListener('click', function() {
                    let value = parseInt(input.value);
                    input.value = value + 1;
                });
            });
        });
    </script>
</section>
@endsection