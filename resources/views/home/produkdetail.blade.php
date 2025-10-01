@extends('home.templates.index')

@section('page-content')
    <style>
        /* Dark Theme Variables */
        :root {
            --primary: #4F46E5;
            --primary-light: #818cf8;
            --primary-dark: #4338ca;
            --primary-extra-light: rgba(79, 70, 229, 0.1);
            --secondary: #64748b;
            --secondary-light: #f1f5f9;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --light: #f8fafc;
            --dark: #1e293b;
            --dark-light: #334155;
            --border: #2d3748;
            --radius: 12px;
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        /* Modal Styles */
        .modal-content {
            background-color: #1a1a1a;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            color: white;
        }

        .modal-header {
            border-bottom: 1px solid var(--border);
            padding: 1rem 1.5rem;
        }

        .modal-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--light);
            margin: 0;
        }

        .close {
            color: var(--light);
            opacity: 0.8;
            font-size: 1.5rem;
            line-height: 1;
        }

        .modal-body {
            padding: 1.5rem;
        }

        .modal-footer {
            border-top: 1px solid var(--border);
            padding: 1rem 1.5rem;
        }

        /* Product Detail Styles */
        .product-detail-container {
            display: flex;
            flex-direction: column;
        }

        .product-detail-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: var(--radius);
            margin-bottom: 1.5rem;
            background-color: var(--primary-extra-light);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-detail-image img {
            max-width: 100%;
            max-height: 100%;
            border-radius: var(--radius);
        }

        .product-detail-name {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--light);
            margin-bottom: 1rem;
        }

        .variant-group {
            margin-bottom: 1.5rem;
        }

        .variant-label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--secondary-light);
            font-size: 0.9rem;
        }

        .variant-select {
            width: 100%;
            padding: 0.75rem 1rem;
            background-color: #2d3748;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            color: var(--light);
            font-size: 1rem;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 1rem;
        }

        .variant-select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-extra-light);
        }

        .price-container {
            background-color: rgba(79, 70, 229, 0.1);
            padding: 1rem;
            border-radius: var(--radius);
            text-align: center;
            margin: 1.5rem 0;
        }

        .product-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-light);
            margin: 0;
        }

        .divider {
            height: 1px;
            background-color: var(--border);
            margin: 1.5rem 0;
            opacity: 0.5;
        }

        .quantity-group {
            margin-bottom: 1.5rem;
        }

        .quantity-label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--secondary-light);
            font-size: 0.9rem;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            background-color: #2d3748;
            border-radius: var(--radius);
            overflow: hidden;
        }

        .quantity-btn {
            width: 2.5rem;
            height: 2.5rem;
            background-color: var(--primary);
            color: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .quantity-btn:disabled {
            background-color: var(--secondary);
            cursor: not-allowed;
            opacity: 0.7;
        }

        .quantity-btn:hover:not(:disabled) {
            background-color: var(--primary-dark);
        }

        .quantity-input {
            flex: 1;
            text-align: center;
            padding: 0.5rem;
            border: none;
            background: transparent;
            color: white;
            font-size: 1rem;
            font-weight: 600;
        }

        .quantity-input:focus {
            outline: none;
        }

        .button-group {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .btn {
            flex: 1;
            padding: 0.75rem;
            border-radius: var(--radius);
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.2s;
            cursor: pointer;
        }

        .btn-cancel {
            background-color: transparent;
            color: var(--danger);
            border: 1px solid var(--danger);
        }

        .btn-cancel:hover {
            background-color: rgba(239, 68, 68, 0.1);
        }

        .btn-submit {
            background-color: var(--primary);
            color: white;
            border: 1px solid var(--primary);
        }

        .btn-submit:hover {
            background-color: var(--primary-dark);
        }

        .btn-icon {
            width: 1.25rem;
            height: 1.25rem;
        }
    </style>

    <!-- Modal Structure -->
    <div class="modal fade" id="detail{{ $rowkategori->idkategori }}_{{ $no }}" tabindex="-1" role="dialog" aria-labelledby="productModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Pesan</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="post" action="{{ url('home/pesan') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="product-detail-container">
                            <div class="product-detail-image">
                                @if($p->fotoproduk)
                                    <img src="{{ asset('foto/' . $p->fotoproduk) }}" alt="{{ $p->namaproduk }}">
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M18 8h1a4 4 0 0 1 0 8h-1"></path>
                                        <path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"></path>
                                        <line x1="6" y1="1" x2="6" y2="4"></line>
                                        <line x1="10" y1="1" x2="10" y2="4"></line>
                                        <line x1="14" y1="1" x2="14" y2="4"></line>
                                    </svg>
                                @endif
                            </div>

                            <h3 class="product-detail-name">{{ $p->namaproduk }}</h3>

                            <div class="variant-group">
                                <label class="variant-label">Pilih Variasi</label>
                                <select name="idprodukjenis" class="variant-select pilih-variasi" data-hargaid="harga-produk-{{ $rowkategori->idkategori }}_{{ $no }}" required>
                                    @if(count($produkjenis) > 0)
                                        @foreach($produkjenis as $jenis)
                                            <option value="{{ $jenis->idprodukjenis }}" data-harga="{{ $jenis->hargaproduk }}">
                                                {{ $jenis->namaprodukjenis }} - {{ rupiah($jenis->hargaproduk) }}
                                            </option>
                                        @endforeach
                                    @else
                                        <option value="{{ $p->idproduk }}" data-harga="{{ $p->hargaproduk }}">
                                            Reguler - {{ rupiah($p->hargaproduk) }}
                                        </option>
                                    @endif
                                </select>
                            </div>

                            <div class="price-container">
                                <p class="product-price" id="harga-produk-{{ $rowkategori->idkategori }}_{{ $no }}">
                                    @if(count($produkjenis) > 0)
                                        {{ rupiah($produkjenis[0]->hargaproduk) }}
                                    @else
                                        {{ rupiah($p->hargaproduk) }}
                                    @endif
                                </p>
                            </div>

                            <div class="divider"></div>

                            <div class="quantity-group">
                                <label class="quantity-label">Beli Produk</label>
                                <div class="quantity-control">
                                    <button type="button" class="quantity-btn minus" disabled>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="5" y1="12" x2="19" y2="12"></line>
                                        </svg>
                                    </button>
                                    <input type="number" class="quantity-input" name="jumlah" value="1" min="1">
                                    <button type="button" class="quantity-btn plus">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="12" y1="5" x2="12" y2="19"></line>
                                            <line x1="5" y1="12" x2="19" y2="12"></line>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <input type="hidden" name="idproduk" value="{{ $p->idproduk }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="button-group">
                            <button type="button" class="btn btn-cancel" data-dismiss="modal">
                                <svg class="btn-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                                Batal
                            </button>
                            <button type="submit" class="btn btn-submit" name="beli">
                                <svg class="btn-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 14.66V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h5.34"></path>
                                    <polygon points="18 2 22 6 12 16 8 16 8 12 18 2"></polygon>
                                </svg>
                                Pesan Sekarang
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize quantity controls for each modal
            document.querySelectorAll('.quantity-control').forEach(function(control) {
                const input = control.querySelector('.quantity-input');
                const minusBtn = control.querySelector('.minus');
                const plusBtn = control.querySelector('.plus');

                function updateQuantityButtons() {
                    minusBtn.disabled = parseInt(input.value) <= 1;
                }

                minusBtn.addEventListener('click', function() {
                    let value = parseInt(input.value);
                    if (value > 1) {
                        input.value = value - 1;
                        updateQuantityButtons();
                    }
                });

                plusBtn.addEventListener('click', function() {
                    let value = parseInt(input.value);
                    input.value = value + 1;
                    updateQuantityButtons();
                });

                input.addEventListener('change', function() {
                    if (this.value < 1 || isNaN(this.value)) {
                        this.value = 1;
                    }
                    updateQuantityButtons();
                });

                // Initialize
                updateQuantityButtons();
            });

            // Handle variant selection changes
            document.querySelectorAll('.pilih-variasi').forEach(function(select) {
                select.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    const price = selectedOption.getAttribute('data-harga');
                    const priceElement = document.getElementById(this.getAttribute('data-hargaid'));
                    
                    if (priceElement) {
                        // Format as Indonesian Rupiah
                        const formatter = new Intl.NumberFormat('id-ID', {
                            style: 'currency',
                            currency: 'IDR',
                            minimumFractionDigits: 0
                        });
                        priceElement.textContent = formatter.format(price).replace('Rp', 'Rp ');
                    }
                });
            });
        });
    </script>
@endsection