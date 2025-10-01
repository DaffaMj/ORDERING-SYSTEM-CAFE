@extends('home.templates.index')
@section('page-content')

<style>
    /* Light Theme Transaction History Styles */
    .transaction-container {
        background-color: #f8f9fa; /* Latar belakang terang */
        color: #333; /* Teks gelap */
        padding: 30px 0;
        min-height: 100vh;
    }
    
    .transaction-header {
        font-size: 2rem;
        font-weight: 700;
        color: #333; /* Teks gelap */
        margin-bottom: 30px;
        position: relative;
        display: inline-block;
    }
    
    .transaction-header::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 0;
        width: 50px;
        height: 3px;
        background: #C19A6B; /* Warna utama (seperti checkout) */
        border-radius: 3px;
    }
    
    .transaction-card {
        background: #ffffff; /* Latar belakang kartu putih */
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(0,0,0,0.08); /* Bayangan halus */
        margin-bottom: 20px;
        border: 1px solid #eee; /* Border terang */
        transition: all 0.3s ease;
    }
    
    .transaction-card:hover {
        border-color: #C19A6B; /* Warna utama saat hover */
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    
    .transaction-card-header {
        padding: 15px 20px;
        background: #fdfdfd;
        border-bottom: 1px solid #eee; /* Separator terang */
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .transaction-id {
        font-weight: 600;
        color: #C19A6B; /* Warna utama */
    }
    
    .transaction-date {
        color: #6c757d; /* Teks sekunder */
        font-size: 0.9rem;
    }
    
    .transaction-card-body {
        padding: 20px;
    }
    
    .transaction-items {
        margin-bottom: 15px;
    }
    
    .item-category {
        font-weight: 600;
        color: #333; /* Teks gelap */
        margin-bottom: 10px;
        display: flex;
        align-items: center;
    }
    
    .item-category i {
        margin-right: 8px;
        color: #C19A6B; /* Warna utama */
    }
    
    .item-list {
        padding-left: 20px;
        margin-bottom: 15px;
    }
    
    .item-list li {
        margin-bottom: 5px;
        color: #555; /* Teks item */
    }
    
    .transaction-summary {
        border-top: 1px solid #eee; /* Separator terang */
        padding-top: 15px;
        margin-top: 15px;
    }
    
    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
    }
    
    .summary-label {
        color: #6c757d; /* Teks sekunder */
    }
    
    .summary-value {
        font-weight: 600;
        color: #333; /* Teks gelap */
    }
    
    .transaction-total {
        font-size: 1.1rem;
        color: #C19A6B; /* Warna utama */
    }
    
    .transaction-status {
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
    
    .transaction-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 15px;
    }
    
    .action-btn {
        padding: 8px 15px;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        transition: all 0.2s;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }
    
    .action-btn i {
        margin-right: 6px;
    }
    
    .btn-detail {
        background-color: rgba(13, 110, 253, 0.15);
        color: #0d6efd;
        border: 1px solid rgba(13, 110, 253, 0.3);
    }
    
    .btn-detail:hover {
        background-color: rgba(13, 110, 253, 0.25);
    }
    
    .btn-nota {
        background-color: rgba(108, 117, 125, 0.15);
        color: #6c757d;
        border: 1px solid rgba(108, 117, 125, 0.3);
    }
    
    .btn-nota:hover {
        background-color: rgba(108, 117, 125, 0.25);
    }
    
    .btn-pay {
        background-color: #C19A6B; /* Warna utama */
        color: #ffffff;
        border: 1px solid #C19A6B;
    }
    
    .btn-pay:hover {
        background-color: #a98458; /* Warna utama lebih gelap */
    }
    
    /* Empty State */
    .empty-transaction {
        text-align: center;
        padding: 50px 0;
    }
    
    .empty-icon {
        font-size: 3rem;
        color: #ced4da; /* Ikon abu-abu terang */
        margin-bottom: 20px;
    }
    
    .empty-title {
        font-size: 1.5rem;
        color: #333; /* Teks gelap */
        margin-bottom: 15px;
    }
    
    .empty-text {
        color: #6c757d; /* Teks sekunder */
        margin-bottom: 30px;
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .btn-pesan-sekarang {
        background-color: #C19A6B;
        color: white;
        padding: 12px 30px;
        border-radius: 8px;
        text-decoration: none;
        transition: background-color 0.3s;
    }
    .btn-pesan-sekarang:hover {
        background-color: #a98458;
        color: white;
    }
    
    /* Modal Light Theme (default bootstrap is light, so no extra classes needed if you use standard bootstrap) */
    .modal-header {
        border-bottom: 1px solid #dee2e6;
    }
    
    .modal-footer {
        border-top: 1px solid #dee2e6;
    }
    
</style>

<div class="transaction-container">
    <div class="container">
        <h1 class="transaction-header">Riwayat Transaksi</h1>
        
        @if(count($databeli) > 0)
            <div class="row">
                <div class="col-12">
                    @foreach ($databeli as $index => $db)
                        <div class="transaction-card">
                            <div class="transaction-card-header">
                                <span class="transaction-id">Order #{{ $db->idpembelianreal }}</span>
                                <span class="transaction-date">
                                    {!! tanggal($db->tanggalbeli) . ' • ' . date('H:i', strtotime($db->waktu)) !!}
                                </span>
                            </div>
                            
                            <div class="transaction-card-body">
                                <div class="transaction-items">
                                    @php
                                        $produkExists = !empty($dataproduk[$db->idpembelianreal]) && $dataproduk[$db->idpembelianreal]->isNotEmpty();
                                        $mejaReservasiExists = !empty($datameja[$db->idpembelianreal]) && $datameja[$db->idpembelianreal]->isNotEmpty();
                                        $mejaUtamaExists = !empty($datamejabiasa[$db->idpembelianreal]) && $datamejabiasa[$db->idpembelianreal]->nomeja !== null; // Check for actual nomeja
                                    @endphp
                                    
                                    @if ($produkExists)
                                        <div class="item-category">
                                            <i class="fas fa-utensils"></i> Makanan
                                        </div>
                                        <ul class="item-list">
                                            @foreach ($dataproduk[$db->idpembelianreal] as $dp)
                                                <li>{{ $dp->nama ?? 'Produk Tidak Ditemukan' }} × {{ $dp->jumlah }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                    
                                    @if ($mejaReservasiExists || $mejaUtamaExists)
                                        <div class="item-category">
                                            <i class="fas fa-chair"></i> Meja
                                        </div>
                                        <ul class="item-list">
                                            {{-- **PERBAIKAN DIMULAI DI SINI** --}}
                                            @if ($mejaUtamaExists)
                                                {{-- Akses langsung properti karena $datamejabiasa menyimpan objek tunggal --}}
                                                <li>{{ $datamejabiasa[$db->idpembelianreal]->nomeja }} (Meja Utama)</li>
                                            @endif
                                            
                                            @if ($mejaReservasiExists)
                                                @foreach ($datameja[$db->idpembelianreal] as $dm)
                                                    <li>{{ $dm->nomeja }} ({{ tanggal($dm->tanggal) }} - {{ $dm->jam }})</li>
                                                @endforeach
                                            @endif
                                            {{-- **PERBAIKAN SELESAI DI SINI** --}}
                                        </ul>
                                    @endif
                                </div>
                                
                                <div class="transaction-summary">
                                    <div class="summary-row">
                                        <span class="summary-label">Metode Pembayaran</span>
                                        <span class="summary-value">{{ $db->metodepembayaran }}</span>
                                    </div>
                                    
                                    <div class="summary-row">
                                        <span class="summary-label">Status Pesanan</span>
                                        <span class="transaction-status status-{{ strtolower(str_replace(' ', '-', $db->statusbeli)) }}">
                                            {{ $db->statusbeli }}
                                        </span>
                                    </div>
                                    
                                    <div class="summary-row">
                                        <span class="summary-label">Status Pembayaran</span>
                                        <span class="transaction-status status-{{ strtolower(str_replace(' ', '-', $db->statusbayar)) }}">
                                            {{ $db->statusbayar }}
                                        </span>
                                    </div>
                                    
                                    <div class="summary-row">
                                        <span class="summary-label">Total</span>
                                        <span class="summary-value transaction-total">{{ rupiah($db->totalbeli) }}</span>
                                    </div>
                                </div>
                                
                                <div class="transaction-actions">
                                    <a href="{{ url('home/transaksidetail/' . $db->idpembelianreal) }}" 
                                       class="action-btn btn-detail">
                                        <i class="fas fa-info-circle"></i> Detail
                                    </a>
                                
                                    <a href="{{ url('home/notacetak/' . $db->idpembelianreal) }}" 
                                       class="action-btn btn-nota" target="_blank">
                                        <i class="fas fa-receipt"></i> Nota
                                    </a>
                                    
                                    @if($db->metodepembayaran == 'QRIS / Transfer Virtual Account' && $db->statusbayar != 'Sudah Bayar') {{-- Perbaikan: Sesuaikan string status --}}
                                        <button class="action-btn btn-pay" onclick="bayar('{{ $db->snaptoken }}')">
                                            <i class="fas fa-credit-card"></i> Bayar
                                        </button>
                                    @endif

                                    {{-- Tombol Konfirmasi Selesai --}}
                                    @if ($db->statusbeli == 'Sudah Diantar' && $db->statusbayar == 'Sudah Bayar')
                                        <button class="action-btn btn-success" data-toggle="modal" data-target="#selesai{{ $index + 1 }}">
                                            <i class="fas fa-check-circle"></i> Konfirmasi Selesai
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="empty-transaction">
                <div class="empty-icon">
                    <i class="fas fa-history"></i>
                </div>
                <h3 class="empty-title">Belum Ada Transaksi</h3>
                <p class="empty-text">Riwayat transaksi Anda akan muncul di sini setelah melakukan pemesanan.</p>
                <a href="{{ url('home/produk') }}" class="btn-pesan-sekarang">
                    <i class="fas fa-utensils"></i> Pesan Sekarang
                </a>
            </div>
        @endif
    </div>
</div>

{{-- MODAL KONFIRMASI SELESAI --}}
@foreach ($databeli as $index => $data)
    <div class="modal fade" id="selesai{{ $index + 1 }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Konfirmasi Pesanan Selesai</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="post" action="{{ url('home/selesai') }}">
                    @csrf
                    <div class="modal-body">
                        <p>Apakah Anda yakin ingin mengkonfirmasi pesanan telah selesai?</p>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" name="idpembelian" value="{{ $data->idpembelianreal }}"> {{-- Perbaikan: Pastikan idpembelianreal --}}
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <button type="submit" name="selesai" value="selesai" class="btn btn-success">Konfirmasi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.clientKey') }}"></script>
<script type="text/javascript">
    function bayar(snapToken) {
        snap.pay(snapToken, {
            onSuccess: function(result){
                /* You may want to send an AJAX request to your server to update the payment status */
                console.log(result);
                window.location.href = "{{ url('home/ubahstatusmidtransinternal') }}/" + result.order_id + "/" + result.transaction_status;
            },
            onPending: function(result){
                console.log(result);
                window.location.href = "{{ url('home/ubahstatusmidtransinternal') }}/" + result.order_id + "/" + result.transaction_status;
            },
            onError: function(result){
                console.log(result);
                window.location.href = "{{ url('home/ubahstatusmidtransinternal') }}/" + result.order_id + "/" + result.transaction_status;
            },
            onClose: function(){
                /* You can add a notification or action when the user closes the pop-up without completing payment */
                alert('Anda menutup pop-up pembayaran tanpa menyelesaikan transaksi.');
            }
        });
    }
</script>

@endsection