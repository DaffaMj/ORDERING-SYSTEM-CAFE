@extends('home.templates.index')

@section('page-content')

<style>
    /* Light Theme Transaction Detail Styles */
    .transaction-detail-container {
        background-color: #f8f9fa; /* Latar belakang terang */
        color: #333; /* Teks gelap */
        padding: 30px 0;
        min-height: 100vh;
    }
    
    .transaction-detail-header {
        font-size: 2rem;
        font-weight: 700;
        color: #333; /* Teks gelap */
        margin-bottom: 30px;
        position: relative;
        display: inline-block;
    }
    
    .transaction-detail-header::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 0;
        width: 50px;
        height: 3px;
        background: #C19A6B; /* Warna utama konsisten */
        border-radius: 3px;
    }
    
    .transaction-detail-card {
        background: #ffffff; /* Latar belakang kartu putih */
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(0,0,0,0.08); /* Bayangan halus */
        margin-bottom: 20px;
        border: 1px solid #eee; /* Border terang */
    }
    
    .transaction-detail-card-header {
        padding: 15px 20px;
        background: #fdfdfd;
        border-bottom: 1px solid #eee;
    }
    
    .transaction-id {
        font-weight: 600;
        color: #C19A6B; /* Warna utama */
        margin-bottom: 5px;
        font-size: 1.1rem;
    }
    
    .transaction-date {
        color: #6c757d; /* Teks sekunder */
        font-size: 0.9rem;
    }
    
    .transaction-detail-body {
        padding: 20px;
    }
    
    .detail-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid #eee; /* Separator terang */
    }
    
    .detail-row:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    
    .detail-label {
        color: #6c757d;
        font-weight: 500;
    }
    
    .detail-value {
        font-weight: 600;
        color: #333; /* Teks gelap */
        text-align: right;
    }
    
    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }
    
    .status-pending {
        background-color: rgba(255, 193, 7, 0.15);
        color: #ffc107;
        border: 1px solid rgba(255, 193, 7, 0.3);
    }
    
    .status-success, .status-sudah-dibayar {
        background-color: rgba(40, 167, 69, 0.15);
        color: #28a745;
        border: 1px solid rgba(40, 167, 69, 0.3);
    }
    
    .status-failed {
        background-color: rgba(220, 53, 69, 0.15);
        color: #dc3545;
        border: 1px solid rgba(220, 53, 69, 0.3);
    }
    
    .items-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    
    .items-table thead {
        background-color: #f8f9fa; /* Latar header tabel terang */
    }
    
    .items-table th {
        padding: 12px 15px;
        text-align: left;
        color: #333;
        font-weight: 600;
        border-bottom: 1px solid #ddd;
    }
    
    .items-table td {
        padding: 12px 15px;
        border-bottom: 1px solid #eee;
        color: #555;
    }
    
    .items-table tr:last-child td {
        border-bottom: none;
    }
    
    .price-cell {
        text-align: right;
    }
    
    .quantity-cell {
        text-align: center;
    }
    
    .total-row {
        font-weight: 600;
        color: #C19A6B; /* Warna utama */
    }
    .total-row td{
        color: #C19A6B;
    }
    
    .action-btn {
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 500;
        font-size: 1rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        text-decoration: none;
        border: none;
        cursor: pointer;
        margin-top: 20px;
    }
    
    .action-btn i {
        margin-right: 8px;
    }
    
    .btn-nota {
        background-color: #C19A6B;
        color: white;
        border: 1px solid #C19A6B;
        width: 100%;
    }
    
    .btn-nota:hover {
        background-color: #a98458;
    }
    
    /* Mobile Card View */
    .mobile-item-card {
        background: #ffffff;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        border: 1px solid #eee;
    }
    
    .mobile-item-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
    }
    
    .mobile-item-name {
        font-weight: 600;
        color: #333;
    }
    
    .mobile-item-price {
        color: #C19A6B;
        font-weight: 600;
    }
    
    .mobile-item-detail {
        display: flex;
        justify-content: space-between;
        color: #6c757d;
        font-size: 0.9rem;
    }
    
    /* Responsive */
    @media (max-width: 767px) {
        .transaction-detail-header {
            font-size: 1.8rem;
        }
        
        .items-table {
            display: none;
        }
        
        .mobile-item-view {
            display: block;
        }
    }
    
    @media (min-width: 768px) {
        .mobile-item-view {
            display: none;
        }
    }
</style>

<div class="transaction-detail-container">
    <div class="container">
        <h1 class="transaction-detail-header">Detail Transaksi</h1>
        
        <div class="transaction-detail-card">
            <div class="transaction-detail-card-header">
                <div class="transaction-id">Order #{{ $datapembelian->notransaksi }}</div>
                <div class="transaction-date">{{ tanggal(date('Y-m-d', strtotime($datapembelian->tanggalbeli))) }}</div>
            </div>
            
            <div class="transaction-detail-body">
                <div class="detail-row">
                    <span class="detail-label">Nama Pelanggan</span>
                    <span class="detail-value">{{ $datapembelian->nama }}</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">No. HP</span>
                    <span class="detail-value">{{ $datapembelian->nohp }}</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">No. Meja</span>
                    {{-- PERBAIKAN DI SINI: Akses langsung properti dari objek $meja --}}
                    <span class="detail-value">{{ $meja->nomeja ?? '-' }}</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Status Pesanan</span>
                    <span class="detail-value">
                        <span class="status-badge status-{{ strtolower(str_replace(' ', '-', $datapembelian->statusbeli)) }}">
                            {{ $datapembelian->statusbeli }}
                        </span>
                    </span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Status Pembayaran</span>
                    <span class="detail-value">
                        <span class="status-badge status-{{ strtolower(str_replace(' ', '-', $datapembelian->statusbayar)) }}">
                            {{ $datapembelian->statusbayar }}
                        </span>
                    </span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Total Pembelian</span>
                    <span class="detail-value" style="color: #C19A6B;">{{ rupiah($datapembelian->totalbeli) }}</span>
                </div>
            </div>
        </div>
        
        <div class="transaction-detail-card">
            <div class="transaction-detail-card-header">
                <div class="transaction-id">Detail Pesanan</div>
            </div>
            
            <div class="transaction-detail-body">
                {{-- Cek jika ada produk yang dipesan --}}
                @if (!empty($dataproduk) && $dataproduk->isNotEmpty()) 
                    <table class="items-table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th class="price-cell">Harga</th>
                                <th class="quantity-cell">Jumlah</th>
                                <th class="price-cell">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dataproduk as $dp)
                                <tr>
                                    <td>{{ $dp->nama }}</td>
                                    <td class="price-cell">{{ rupiah($dp->harga) }}</td>
                                    <td class="quantity-cell">{{ $dp->jumlah }}</td>
                                    <td class="price-cell">{{ rupiah($dp->subharga) }}</td>
                                </tr>
                            @endforeach
                            <tr class="total-row">
                                <td colspan="3"><b>Total</b></td>
                                <td class="price-cell"><b>{{ rupiah($datapembelian->totalbeli) }}</b></td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <div class="mobile-item-view">
                        @foreach ($dataproduk as $dp)
                            <div class="mobile-item-card">
                                <div class="mobile-item-header">
                                    <span class="mobile-item-name">{{ $dp->nama }}</span>
                                    <span class="mobile-item-price">{{ rupiah($dp->subharga) }}</span>
                                </div>
                                <div class="mobile-item-detail">
                                    <span>{{ rupiah($dp->harga) }} × {{ $dp->jumlah }}</span>
                                </div>
                            </div>
                        @endforeach
                        <div class="mobile-item-card" style="background-color: #f8f9fa;">
                            <div class="mobile-item-header">
                                <span class="mobile-item-name">Total Pembelian</span>
                                <span class="mobile-item-price">{{ rupiah($datapembelian->totalbeli) }}</span>
                            </div>
                        </div>
                    </div>
                @else
                    <p>Tidak ada item pesanan makanan.</p>
                @endif

                {{-- Bagian untuk detail reservasi meja per jam (jika ada) --}}
                @if (!empty($datameja) && $datameja->isNotEmpty())
                    <h5 style="margin-top: 25px;">Reservasi Meja Per Jam:</h5>
                    <table class="items-table">
                        <thead>
                            <tr>
                                <th>Meja</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th class="price-cell">Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($datameja as $dm_detail)
                                <tr>
                                    <td>{{ $dm_detail->nomeja }}</td>
                                    <td>{{ tanggal($dm_detail->tanggal) }}</td>
                                    <td>{{ $dm_detail->jam }}</td>
                                    <td class="price-cell">{{ rupiah($dm_detail->harga) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mobile-item-view">
                        <h5 style="margin-top: 25px;">Reservasi Meja Per Jam:</h5>
                        @foreach ($datameja as $dm_detail)
                            <div class="mobile-item-card">
                                <div class="mobile-item-header">
                                    <span class="mobile-item-name">{{ $dm_detail->nomeja }}</span>
                                    <span class="mobile-item-price">{{ rupiah($dm_detail->harga) }}</span>
                                </div>
                                <div class="mobile-item-detail">
                                    <span>{{ tanggal($dm_detail->tanggal) }} - {{ $dm_detail->jam }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Tombol Cetak Nota --}}
                <a href="{{ url('home/notacetak/' . $id) }}" class="action-btn btn-nota" target="_blank">
                    <i class="fas fa-receipt"></i> Cetak Nota
                </a>
            </div>
        </div>
    </div>
</div>

@endsection