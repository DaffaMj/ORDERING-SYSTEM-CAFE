@extends('admin.templates.index')
@section('page-content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-utensils text-primary mr-2"></i>ORDER MANAGEMENT
        </h1>
    </div>
    
    <div class="row">
        <div class="col-md-12 mb-4">
            <div class="card shadow mb-4" style="border-radius: 12px; border: none; background-color: white;">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between" style="background: #4f46e5;">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-list-alt mr-2"></i>Data Order
                    </h6>
                    <div class="dropdown no-arrow">
                        <a class="text-white" href="#" role="button" data-toggle="dropdown">
                            <i class="fas fa-ellipsis-v fa-sm fa-fw"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in">
                            <a class="dropdown-item" href="#"><i class="fas fa-sync-alt mr-2"></i>Refresh</a>
                            <a class="dropdown-item" href="#"><i class="fas fa-filter mr-2"></i>Filter</a>
                        </div>
                    </div>
                </div>
                
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0" id="dataTable" style="background-color: white;">
                            <thead style="background: #4f46e5;">
                                <tr class="text-white">
                                    <th width="5%">No</th>
                                    <th width="15%">Pelanggan</th>
                                    <th width="10%">Kontak</th>
                                    <th width="25%">Menu</th> <!-- Changed from Pesanan to Menu -->
                                    <th width="10%">Metode</th>
                                    <th width="10%">Total</th>
                                    <th width="10%">Status</th>
                                    <th width="10%">Pembayaran</th>
                                    <th width="10%">Tanggal</th>
                                    <th width="10%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pembelian as $p)
                                <tr style="border-bottom: 1px solid #f1f3f9;">
                                    <td class="align-middle font-weight-bold text-center">{{ $loop->iteration }}</td>
                                    <td class="align-middle">
                                        <div class="font-weight-bold">{{ $p->nama }}</div>
                                        <small class="text-muted">ID: {{ $p->idpembelian }}</small>
                                    </td>
                                    <td class="align-middle">{{ $p->nohp }}</td>
                                    <td class="align-middle">
                                        <div class="d-flex flex-column">
                                            @php
                                                $produk = !empty($dataproduk[$p->idpembelian]);
                                            @endphp
                                            
                                            @if ($produk)
                                                <div class="mb-2">
                                                    <span class="badge badge-info">
                                                        <i class="fas fa-utensils mr-1"></i> Menu <!-- Changed from Makanan to Menu -->
                                                    </span>
                                                    <div class="mt-1 ml-3">
                                                        @foreach ($dataproduk[$p->idpembelian] as $dp)
                                                        <div class="d-flex align-items-center py-1">
                                                            <span class="bullet">•</span>
                                                            <span class="ml-2">{{ $dp->namaproduk }}</span>
                                                            <span class="ml-auto text-muted">(x{{ $dp->jumlah }})</span>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="align-middle">
                                        <span class="badge badge-primary">
                                            {{ $p->metodepembayaran }}
                                        </span>
                                    </td>
                                    <td class="align-middle font-weight-bold text-primary">
                                        Rp{{ number_format($p->totalbeli, 0, ',', '.') }}
                                    </td>
                                    <td class="align-middle">
                                        @if($p->statusbeli == 'Belum di Konfirmasi')
                                            <span class="badge badge-warning">
                                                <i class="fas fa-clock mr-1"></i> Pending
                                            </span>
                                        @elseif($p->statusbeli == 'Return of Kontrrmas')
                                            <span class="badge badge-danger">
                                                <i class="fas fa-undo mr-1"></i> Return
                                            </span>
                                        @else
                                            <span class="badge badge-success">
                                                <i class="fas fa-check mr-1"></i> Selesai
                                            </span>
                                        @endif
                                    </td>
                                    <td class="align-middle">
                                        @if($p->statusbayar == 'Belum Bayar')
                                            <span class="badge badge-secondary">
                                                <i class="fas fa-times-circle mr-1"></i> Belum
                                            </span>
                                        @elseif($p->statusbayar == 'Return Buyer')
                                            <span class="badge badge-danger">
                                                <i class="fas fa-exchange-alt mr-1"></i> Dikembalikan
                                            </span>
                                        @else
                                            <span class="badge badge-success">
                                                <i class="fas fa-check-circle mr-1"></i> Lunas
                                            </span>
                                        @endif
                                    </td>
                                    <td class="align-middle">
                                        {{ tanggal(date('Y-m-d', strtotime($p->tanggalbeli))) }}
                                    </td>
                                    <td class="align-middle text-center">
                                        <div class="btn-group">
                                            <a href="{{ url('admin/pembayaran/' . $p->idpembelian) }}" 
                                               class="btn btn-sm btn-primary mr-1" 
                                               data-toggle="tooltip" 
                                               title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ url('admin/pembelianhapus/' . $p->idpembelian) }}"
                                               class="btn btn-sm btn-danger"
                                               data-toggle="tooltip"
                                               title="Hapus"
                                               onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
<style>
    .card {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    }
    
    .table thead th {
        vertical-align: middle;
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
        padding: 12px 15px;
    }
    
    .table tbody td {
        vertical-align: middle;
        padding: 12px 15px;
        background-color: white;
    }
    
    .badge {
        font-weight: 500;
        padding: 5px 10px;
        font-size: 0.75rem;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
    }
    
    .badge-info {
        background-color: #e0f2fe;
        color: #0369a1;
    }
    
    .badge-success {
        background-color: #d1fae5;
        color: #059669;
    }
    
    .badge-warning {
        background-color: #fef3c7;
        color: #d97706;
    }
    
    .badge-danger {
        background-color: #fee2e2;
        color: #dc2626;
    }
    
    .badge-secondary {
        background-color: #f1f5f9;
        color: #64748b;
    }
    
    .badge-primary {
        background-color: #e0e7ff;
        color: #4f46e5;
    }
    
    .btn-group .btn {
        border-radius: 6px;
        padding: 6px 10px;
    }
    
    .bullet {
        color: #4f46e5;
        font-weight: bold;
    }
    
    .d-flex.py-1 {
        line-height: 1.5;
    }
    
    .ml-3 {
        margin-left: 1rem;
    }
    
    .mt-1 {
        margin-top: 0.25rem;
    }
    
    .mb-2 {
        margin-bottom: 0.5rem;
    }
</style>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Indonesian.json"
            },
            "responsive": true,
            "columnDefs": [
                { "responsivePriority": 1, "targets": 0 },
                { "responsivePriority": 2, "targets": -1 },
                { "orderable": false, "targets": -1 }
            ]
        });
        
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>
@endsection