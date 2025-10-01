@extends('admin.templates.index')
@section('page-content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-chart-line text-primary mr-2"></i>FINANCIAL REPORT
        </h1>
    </div>

    {{-- Form Filter Tanggal/Bulan --}}
    <div class="row">
        <div class="col-md-12 mb-4">
            <div class="card shadow mb-4" style="border-radius: 12px; border: none; background-color: white;">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between" style="background: #4f46e5;">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-filter mr-2"></i>Filter Laporan
                    </h6>
                    <div class="dropdown no-arrow">
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in" aria-labelledby="dropdownMenuLink">
                            <a class="dropdown-item" href="{{ route('admin.financial') }}"><i class="fas fa-sync-alt mr-2"></i>Reset Filter</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.financial') }}" method="GET">
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="filter_date" class="font-weight-bold text-gray-800">Filter Harian:</label>
                                <input type="date" name="filter_date" id="filter_date" class="form-control" value="{{ request('filter_date') }}" style="border-radius: 8px;">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="filter_month" class="font-weight-bold text-gray-800">Filter Bulanan:</label>
                                <input type="month" name="filter_month" id="filter_month" class="form-control" value="{{ request('filter_month') }}" style="border-radius: 8px;">
                            </div>
                            <div class="form-group col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary mr-2" style="border-radius: 8px;"><i class="fas fa-search mr-1"></i> Terapkan Filter</button>
                                <a href="{{ route('admin.financial') }}" class="btn btn-secondary" style="border-radius: 8px;"><i class="fas fa-undo mr-1"></i> Reset Filter</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Ringkasan Umum --}}
    <div class="row">
        <div class="col-xl-6 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2" style="border-radius: 12px; border-left: 0.25rem solid #4f46e5!important; background-color: white;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Pendapatan
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp{{ number_format($totalRevenueOverall ?? 0, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-600"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2" style="border-radius: 12px; border-left: 0.25rem solid #1cc88a!important; background-color: white;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Pesanan
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($totalOrdersOverall ?? 0, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-600"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Laporan Harian --}}
        <div class="col-md-6 mb-4">
            <div class="card shadow mb-4" style="border-radius: 12px; border: none; background-color: white;">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between" style="background: #4f46e5;">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-calendar-day mr-2"></i>Laporan Harian
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0" style="background-color: white;">
                            <thead style="background: #4f46e5;">
                                <tr class="text-white">
                                    <th width="30%">Tanggal</th>
                                    <th width="20%">Pesanan</th>
                                    <th width="30%">Metode</th> {{-- Tambah kolom Metode --}}
                                    <th width="20%">Pendapatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($dailyReports as $report)
                                <tr style="border-bottom: 1px solid #f1f3f9;">
                                    <td class="align-middle">{{ \Carbon\Carbon::parse($report->date)->format('d M Y') }}</td>
                                    <td class="align-middle">{{ $report->total_orders_harian }}</td>
                                    <td class="align-middle">{{ $report->metode_pembayaran_harian }}</td> {{-- Tampilkan metode --}}
                                    <td class="align-middle font-weight-bold text-primary">Rp{{ number_format($report->total_revenue_harian, 0, ',', '.') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4">Tidak ada data laporan harian.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Laporan Bulanan --}}
        <div class="col-md-6 mb-4">
            <div class="card shadow mb-4" style="border-radius: 12px; border: none; background-color: white;">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between" style="background: #4f46e5;">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-calendar-alt mr-2"></i>Laporan Bulanan
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0" style="background-color: white;">
                            <thead style="background: #4f46e5;">
                                <tr class="text-white">
                                    <th width="30%">Bulan</th>
                                    <th width="20%">Pesanan</th>
                                    <th width="30%">Metode</th> {{-- Tambah kolom Metode --}}
                                    <th width="20%">Pendapatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($monthlyReports as $report)
                                <tr style="border-bottom: 1px solid #f1f3f9;">
                                    <td class="align-middle">{{ \Carbon\Carbon::parse($report->month . '-01')->format('M Y') }}</td>
                                    <td class="align-middle">{{ $report->total_orders_bulanan }}</td>
                                    <td class="align-middle">{{ $report->metode_pembayaran_bulanan }}</td> {{-- Tampilkan metode --}}
                                    <td class="align-middle font-weight-bold text-primary">Rp{{ number_format($report->total_revenue_bulanan, 0, ',', '.') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4">Tidak ada data laporan bulanan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Produk Terlaris --}}
    <div class="row">
        <div class="col-md-12 mb-4">
            <div class="card shadow mb-4" style="border-radius: 12px; border: none; background-color: white;">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between" style="background: #4f46e5;">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-trophy mr-2"></i>Produk Terlaris (Top 5)
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0" style="background-color: white;">
                            <thead style="background: #4f46e5;">
                                <tr class="text-white">
                                    <th width="5%">No</th>
                                    <th width="40%">Nama Produk</th>
                                    <th width="35%">Kategori</th> {{-- Kolom Kategori ditambahkan --}}
                                    <th width="20%">Total Kuantitas Terjual</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($topProducts as $index => $product)
                                <tr style="border-bottom: 1px solid #f1f3f9;">
                                    <td class="align-middle text-center font-weight-bold">{{ $index + 1 }}</td>
                                    <td class="align-middle">
                                        {{-- Nama Produk tanpa ikon --}}
                                        <span class="font-weight-bold">{{ $product->namaproduk }}</span>
                                    </td>
                                    <td class="align-middle">
                                        {{-- Badge Kategori --}}
                                        @if(isset($product->kategori))
                                            @if(strtolower($product->kategori) == 'makanan')
                                                <span class="badge" style="background-color: #ffedd5; color: #9a3412;">
                                                    <i class="fas fa-utensils mr-1"></i> {{ $product->kategori }}
                                                </span>
                                            @elseif(strtolower($product->kategori) == 'minuman')
                                                <span class="badge" style="background-color: #dbeafe; color: #1e40af;">
                                                    <i class="fas fa-glass-whiskey mr-1"></i> {{ $product->kategori }}
                                                </span>
                                            @else
                                                <span class="badge" style="background-color: #e0e7ff; color: #4f46e5;">
                                                    <i class="fas fa-tag mr-1"></i> {{ $product->kategori }}
                                                </span>
                                            @endif
                                        @else
                                            <span class="badge" style="background-color: #f1f5f9; color: #64748b;">
                                                N/A
                                            </span>
                                        @endif
                                    </td>
                                    <td class="align-middle">{{ $product->total_qty_sold }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4">Tidak ada data produk terlaris.</td>
                                </tr>
                                @endforelse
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
    /* Styling yang sudah ada */
    .card {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        background-color: white; /* Pastikan ini putih */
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
        white-space: nowrap; /* Tambahkan ini agar badge tidak pecah baris */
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

    /* Override untuk icon abu-abu */
    .card .col-auto .fas {
        color: #6c757d !important;
    }

    /* Menghapus definisi warna teks untuk ikon kategori yang tidak lagi digunakan di nama produk */
    /* .text-amber-700 {
        color: #b45309;
    }
    .text-blue-600 {
        color: #2563eb;
    }
    .text-indigo-600 {
        color: #4f46e5;
    } */
</style>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>
@endsection
