@extends('home.templates.index')

@section('page-content')
    <style>
        /* Checkout Page Styles - Light Theme */
        .checkout-container {
            background-color: #f8f9fa; /* Light background */
            color: #333; /* Darker text */
            padding: 30px 0;
            min-height: 100vh;
        }
        
        .checkout-header {
            font-size: 2rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 30px;
            position: relative;
            display: inline-block;
        }
        
        .checkout-header::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 50px;
            height: 3px;
            background: #C19A6B; /* Main color */
            border-radius: 3px;
        }
        
        .checkout-section {
            margin-bottom: 40px;
        }
        
        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
            display: flex;
            align-items: center;
        }
        
        .section-title i {
            margin-right: 10px;
            color: #C19A6B; /* Main color */
        }
        
        .checkout-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            margin-bottom: 20px;
            border: 1px solid #eee;
            transition: all 0.3s ease;
        }
        
        .checkout-card:hover {
            border-color: #C19A6B; /* Main color */
        }
        
        .checkout-item {
            display: flex;
            padding: 20px;
        }
        
        .checkout-item-image {
            width: 100px;
            height: 100px;
            border-radius: 12px;
            overflow: hidden;
            flex-shrink: 0;
            margin-right: 20px;
        }
        
        .checkout-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .checkout-item-details {
            flex-grow: 1;
        }
        
        .checkout-item-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        
        .checkout-item-variant {
            display: inline-block;
            background-color: rgba(193, 154, 107, 0.1);
            color: #C19A6B; /* Main color */
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            margin-bottom: 10px;
            border: 1px solid rgba(193, 154, 107, 0.2);
        }
        
        .checkout-item-price {
            font-size: 1rem;
            color: #555;
            font-weight: 600;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        
        .checkout-item-price i {
            margin-right: 6px;
            color: #C19A6B; /* Main color */
        }
        
        /* Table Reservation */
        .reservation-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background-color: #fff;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #eee;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        }
        
        .reservation-table thead {
            background-color: #f8f9fa;
        }
        
        .reservation-table th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #555;
            border-bottom: 1px solid #ddd;
        }
        
        .reservation-table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            color: #333;
        }
        
        .reservation-table tr:last-child td {
            border-bottom: none;
        }
        
        /* Summary Card */
        .summary-card {
            background: #fff;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            border: 1px solid #eee;
            margin-bottom: 30px;
        }
        
        .summary-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        
        .summary-title i {
            margin-right: 10px;
            color: #C19A6B; /* Main color */
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid #eee;
        }
        
        .summary-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .summary-label {
            color: #6c757d;
            font-weight: 500;
        }
        
        .summary-value {
            color: #333;
            font-weight: 600;
        }
        
        .summary-total {
            font-size: 1.2rem;
            color: #C19A6B; /* Main color */
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        
        .form-control, .form-select {
            width: 100%;
            padding: 12px 15px;
            background-color: #e9ecef; /* Latar belakang abu-abu muda */
            border: 1px solid #ced4da;
            border-radius: 8px;
            /* PERUBAHAN DI SINI: Ditambahkan !important untuk memastikan warna font menjadi hitam */
            color: #212529 !important; 
            font-size: 1rem;
            transition: all 0.3s;
        }

        /* Menghilangkan warna background abu-abu khusus untuk select/pilih meja */
        .form-select {
             background-color: #fff;
        }
        
        .form-control:focus, .form-select:focus {
            outline: none;
            border-color: #C19A6B;
            box-shadow: 0 0 0 3px rgba(193, 154, 107, 0.25);
        }
        
        .form-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23333333' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px 12px;
        }
        
        /* Payment Method Cards */
        .payment-method-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            border: 1px solid #eee;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .payment-method-card:hover {
            border-color: #C19A6B;
        }
        
        .payment-method-card.active {
            border-color: #C19A6B;
            background-color: rgba(193, 154, 107, 0.05);
        }
        
        .payment-method-header {
            display: flex;
            align-items: center;
        }
        
        .payment-method-icon {
            font-size: 1.5rem;
            margin-right: 15px;
            color: #C19A6B; /* Main color */
            width: 30px;
            text-align: center;
        }
        
        .payment-method-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
        }
        
        .payment-method-description {
            color: #6c757d;
            font-size: 0.9rem;
            margin-top: 2px;
        }
        
        /* Submit Button */
        .submit-btn {
            width: 100%;
            padding: 14px;
            border-radius: 12px;
            background: #C19A6B; /* Main color */
            border: none;
            color: #fff;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .submit-btn:hover {
            background: #a98458; /* Darker shade of main color */
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(193, 154, 107, 0.3);
        }
        
        .submit-btn i {
            margin-right: 10px;
        }

        .payment-method-card .fa-check-circle{
            color: #C19A6B;
        }
        
        /* Responsive */
        @media (max-width: 767px) {
            .checkout-item {
                flex-direction: column;
            }
            
            .checkout-item-image {
                width: 100%;
                height: 150px;
                margin-right: 0;
                margin-bottom: 15px;
            }
            
            .reservation-table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>

    <div class="checkout-container">
        <div class="container">
            <h1 class="checkout-header">Checkout</h1>
            
            <div class="row">
                <div class="col-lg-8">
                    @if (!empty($keranjang['makanan']))
                        <div class="checkout-section">
                            <h3 class="section-title"><i class="fas fa-utensils"></i> Food Items</h3>
                            
                            @foreach ($keranjang['makanan'] as $key => $item)
                                @if(is_array($item))
                                    @php
                                        $produk = DB::table('produk')->where('idproduk', $item['idproduk'])->first();
                                        $namaProduk = $produk->namaproduk ?? '';
                                        $namaVarian = $item['namaprodukjenis'] ?? '';
                                        $harga = $item['hargaproduk'];
                                        $jumlah = $item['jumlah'];
                                        $totalharga = $harga * $jumlah;
                                    @endphp
                                    
                                    <div class="checkout-card">
                                        <div class="checkout-item">
                                            <div class="checkout-item-image">
                                                <img src="{{ asset('foto/' . $produk->fotoproduk) }}" alt="{{ $namaProduk }}">
                                            </div>
                                            <div class="checkout-item-details">
                                                <h4 class="checkout-item-title">{{ $namaProduk }}</h4>
                                                @if($namaVarian)
                                                    <span class="checkout-item-variant">{{ $namaVarian }}</span>
                                                @endif
                                                <div class="checkout-item-price">
                                                    <i class="fas fa-tag"></i> {{ rupiah($harga) }} × {{ $jumlah }} = {{ rupiah($totalharga) }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    @if (!empty($keranjang['meja']))
                        <div class="checkout-section">
                            <h3 class="section-title"><i class="fas fa-chair"></i> Table Reservation</h3>
                            
                            <table class="reservation-table">
                                <thead>
                                    <tr>
                                        <th>Table</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($keranjang['meja'] as $detail)
                                        @php
                                            $meja = DB::table('meja')
                                                ->where('idmeja', $detail['idmeja'])
                                                ->first();
                                            $totalhargameja = $meja->hargameja;
                                        @endphp
                                        <tr>
                                            <td>{{ $meja->nomeja }}</td>
                                            <td>{{ tanggal($detail['tanggal']) }}</td>
                                            <td>{{ $detail['jam'] }}</td>
                                            <td>{{ rupiah($meja->hargameja) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
                
                <div class="col-lg-4">
                    <div class="summary-card">
                        <h3 class="summary-title"><i class="fas fa-receipt"></i> Order Summary</h3>
                        
                        @php
                            $totalmakanan = 0;
                            $totalmeja = 0;
                            
                            if (!empty($keranjang['makanan'])) {
                                foreach ($keranjang['makanan'] as $item) {
                                    if(is_array($item)) {
                                        $totalmakanan += $item['hargaproduk'] * $item['jumlah'];
                                    }
                                }
                            }
                            
                            if (!empty($keranjang['meja'])) {
                                foreach ($keranjang['meja'] as $detail) {
                                    $meja = DB::table('meja')->where('idmeja', $detail['idmeja'])->first();
                                    if ($meja) {
                                        $totalmeja += $meja->hargameja;
                                    }
                                }
                            }
                            
                            $grandtotal = $totalmakanan + $totalmeja;
                        @endphp
                        
                        @if (!empty($keranjang['makanan']))
                        <div class="summary-row">
                            <span class="summary-label">Food Items</span>
                            <span class="summary-value">{{ rupiah($totalmakanan) }}</span>
                        </div>
                        @endif
                        
                        @if (!empty($keranjang['meja']))
                        <div class="summary-row">
                            <span class="summary-label">Table Reservation</span>
                            <span class="summary-value">{{ rupiah($totalmeja) }}</span>
                        </div>
                        @endif
                        
                        <div class="summary-row">
                            <span class="summary-label"><strong>Total</strong></span>
                            <span class="summary-value summary-total"><strong>{{ rupiah($grandtotal) }}</strong></span>
                        </div>
                    </div>
                    
                    <form method="post" action="{{ url('home/docheckout') }}">
                        @csrf
                        <div class="summary-card">
                            <h3 class="summary-title"><i class="fas fa-user"></i> Customer Information</h3>
                            
                            <input type="hidden" name="grandtotal" value="{{ $grandtotal }}" required>
                            
                            <div class="form-group">
                                <label class="form-label">Table Number</label>
                                @if(session('idmeja_qr'))
                                    @php
                                        $meja = DB::table('meja')->where('idmeja', session('idmeja_qr'))->first();
                                    @endphp
                                    <input type="hidden" name="idmeja" value="{{ $meja->idmeja }}">
                                    <input type="text" class="form-control" value="Meja {{ $meja->nomeja }}" readonly>
                                @else
                                    <select name="idmeja" class="form-select" required>
                                        <option value="">Select Table</option>
                                        @foreach ($listmeja as $meja)
                                            <option value="{{ $meja->idmeja }}">Table {{ $meja->nomeja }}</option>
                                        @endforeach
                                    </select>
                                @endif
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Customer Name</label>
                                <input type="text" name="nama" class="form-control" placeholder="Name" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="nohp" value="{{ session('nohp') }}" class="form-control" placeholder="Phone Number" required>
                            </div>

                        </div>
                        
                        <div class="summary-card">
                            <h3 class="summary-title"><i class="fas fa-credit-card"></i> Payment Method</h3>
                            
                            <div class="payment-method-card" onclick="selectPaymentMethod('qris')">
                                <div class="payment-method-header">
                                    <i class="fas fa-qrcode payment-method-icon"></i>
                                    <div>
                                        <div class="payment-method-title">QRIS / Virtual Account</div>
                                        <div class="payment-method-description">Pay with QRIS or Virtual Account</div>
                                    </div>
                                    <div class="ms-auto">
                                        <input type="radio" name="metodepembayaran" id="qrisRadio" value="QRIS / Transfer Virtual Account" checked style="display: none;">
                                        <i class="fas fa-check-circle" id="qrisCheck" style="font-size: 1.2rem;"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="payment-method-card" onclick="selectPaymentMethod('cashier')">
                                <div class="payment-method-header">
                                    <i class="fas fa-cash-register payment-method-icon"></i>
                                    <div>
                                        <div class="payment-method-title">Cashier</div>
                                        <div class="payment-method-description">Pay at the cashier</div>
                                    </div>
                                    <div class="ms-auto">
                                        <input type="radio" name="metodepembayaran" id="cashierRadio" value="Kasir" style="display: none;">
                                        <i class="far fa-circle text-muted" id="cashierCheck" style="font-size: 1.2rem;"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" class="submit-btn mt-4" name="checkout">
                                <i class="fas fa-paper-plane"></i> Complete Order
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function selectPaymentMethod(method) {
            if (method === 'qris') {
                document.getElementById('qrisRadio').checked = true;
                document.getElementById('qrisCheck').className = 'fas fa-check-circle';
                document.getElementById('cashierCheck').className = 'far fa-circle text-muted';
                document.querySelectorAll('.payment-method-card')[0].classList.add('active');
                document.querySelectorAll('.payment-method-card')[1].classList.remove('active');
            } else {
                document.getElementById('cashierRadio').checked = true;
                document.getElementById('cashierCheck').className = 'fas fa-check-circle';
                document.getElementById('qrisCheck').className = 'far fa-circle text-muted';
                document.querySelectorAll('.payment-method-card')[1].classList.add('active');
                document.querySelectorAll('.payment-method-card')[0].classList.remove('active');
            }
        }
        
        // Initialize the first payment method as active
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.payment-method-card')[0].classList.add('active');
        });
    </script>
@endsection