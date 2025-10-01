@extends('admin.templates.index')

@section('page-content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-receipt text-primary mr-2"></i>Detail Transaksi
        </h1>
        <a href="{{ url('home/notacetak/' . $id) }}" class="btn btn-primary shadow-sm" target="_blank">
            <i class="fas fa-print mr-2"></i>Cetak Nota
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4 border-0" style="border-radius: 12px; background-color: #ffffff;">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between" style="background-color: #ffffff; border-bottom: 1px solid #e3e6f0;">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-info-circle mr-2"></i>Informasi Transaksi
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <tbody>
                                <tr class="border-bottom">
                                    <td width="30%" class="font-weight-bold text-gray-700">No. Pembelian</td>
                                    <td class="text-dark">{{ $datapembelian->notransaksi }}</td>
                                </tr>
                                <tr class="border-bottom">
                                    <td class="font-weight-bold text-gray-700">Tanggal</td>
                                    <td>{{ tanggal(date('Y-m-d', strtotime($datapembelian->tanggalbeli))) }}</td>
                                </tr>
                                <tr class="border-bottom">
                                    <td class="font-weight-bold text-gray-700">Total Pembelian</td>
                                    <td class="font-weight-bold text-primary">{{ rupiah($datapembelian->totalbeli) }}</td>
                                </tr>
                                <tr class="border-bottom">
                                    <td class="font-weight-bold text-gray-700">Nama Pelanggan</td>
                                    <td>{{ $datapembelian->nama }}</td>
                                </tr>
                                <tr class="border-bottom">
                                    <td class="font-weight-bold text-gray-700">No. HP</td>
                                    <td>{{ $datapembelian->nohp }}</td>
                                </tr>
                                <tr class="border-bottom">
                                    <td class="font-weight-bold text-gray-700">No. Meja</td>
                                    <td>
                                        @if($datapembelian->nomeja)
                                            <span class="badge badge-pill" style="background-color: #e8f5e9; color: #388e3c;">
                                                <i class="fas fa-chair mr-1"></i>{{ $datapembelian->nomeja }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                <tr class="border-bottom">
                                    <td class="font-weight-bold text-gray-700">Status</td>
                                    <td>
                                        @if($datapembelian->statusbeli == 'Belum di Konfirmasi')
                                            <span class="badge badge-pill" style="background-color: #fff3e0; color: #fb8c00;">
                                                <i class="fas fa-clock mr-1"></i> Belum di Konfirmasi
                                            </span>
                                        @elseif($datapembelian->statusbeli == 'Pesanan Sedang Di Proses')
                                            <span class="badge badge-pill" style="background-color: #e3f2fd; color: #1976d2;">
                                                <i class="fas fa-spinner mr-1"></i> Sedang Diproses
                                            </span>
                                        @elseif($datapembelian->statusbeli == 'Pesanan Sudah Di Hidangkan')
                                            <span class="badge badge-pill" style="background-color: #e8f5e9; color: #43a047;">
                                                <i class="fas fa-check mr-1"></i> Sudah Dihidangkan
                                            </span>
                                        @else
                                            <span class="badge badge-pill" style="background-color: #e8f5e9; color: #43a047;">
                                                <i class="fas fa-check-circle mr-1"></i> Selesai
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="font-weight-bold text-gray-700">Pembayaran</td>
                                    <td>
                                        @if($datapembelian->statusbayar == 'Belum Bayar')
                                            <span class="badge badge-pill" style="background-color: #ffebee; color: #e53935;">
                                                <i class="fas fa-times-circle mr-1"></i> Belum Bayar
                                            </span>
                                        @else
                                            <span class="badge badge-pill" style="background-color: #e8f5e9; color: #43a047;">
                                                <i class="fas fa-check-circle mr-1"></i> Sudah Bayar
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4 border-0" style="border-radius: 12px; background-color: #ffffff;">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between" style="background-color: #ffffff; border-bottom: 1px solid #e3e6f0;">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-cog mr-2"></i>Konfirmasi Status
                    </h6>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ url('admin/simpanpembayaran/' . $datapembelian->idpembelian) }}">
                        @csrf
                        <div class="form-group">
                            <label class="font-weight-bold text-gray-700">Status Pesanan</label>
                            <select class="form-control selectpicker" name="statusbeli" data-style="btn-light" style="border: 1px solid #e3e6f0;">
                                <option <?php if ($datapembelian->statusbeli == 'Belum di Konfirmasi') { echo 'selected'; } ?> value="Belum di Konfirmasi">
                                    Belum di Konfirmasi
                                </option>
                                <option <?php if ($datapembelian->statusbeli == 'Selesai') { echo 'selected'; } ?> value="Selesai">
                                    Selesai
                                </option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold text-gray-700">Status Pembayaran</label>
                            <select class="form-control selectpicker" name="statusbayar" data-style="btn-light" style="border: 1px solid #e3e6f0;">
                                <option <?php if ($datapembelian->statusbayar == 'Belum Bayar') { echo 'selected'; } ?> value="Belum Bayar">
                                    Belum Bayar
                                </option>
                                <option <?php if ($datapembelian->statusbayar == 'Sudah Di Bayar') { echo 'selected'; } ?> value="Sudah Di Bayar">
                                    Sudah Bayar
                                </option>
                            </select>
                        </div>
                        <button class="btn btn-primary btn-block shadow-sm" name="proses">
                            <i class="fas fa-save mr-2"></i>Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if (!empty($dataproduk))
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow mb-4 border-0" style="border-radius: 12px; background-color: #ffffff;">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between" style="background-color: #ffffff; border-bottom: 1px solid #e3e6f0;">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-list-ul mr-2"></i>Detail Pesanan
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead class="text-white" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);">
                                <tr>
                                    <th>#</th>
                                    <th>Menu</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($dataproduk as $dp)
                                <tr style="border-bottom: 1px solid #f1f3f9;">
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="font-weight-bold">{{ $dp->nama }}</td>
                                    <td>Rp {{ number_format($dp->harga, 0, ',', '.') }}</td>
                                    <td>{{ $dp->jumlah }}</td>
                                    <td class="font-weight-bold text-primary">Rp {{ number_format($dp->subharga, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                                <tr style="background-color: #f8f9fa;">
                                    <td colspan="4" class="text-right font-weight-bold">Total</td>
                                    <td class="font-weight-bold text-primary">Rp {{ number_format($datapembelian->totalbeli, 0, ',', '.') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
@endsection

@section('styles')
<style>
    body {
        background-color: #f8f9fa;
    }
    .card {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(33, 40, 50, 0.05);
        border: none;
    }
    
    .table-borderless tbody tr:last-child {
        border-bottom: none;
    }
    
    .badge-pill {
        padding: 0.5em 1em;
        font-weight: 500;
        font-size: 0.85rem;
    }
    
    .selectpicker {
        border-radius: 0.35rem;
    }
    
    .btn-primary {
        background-color: #4f46e5;
        border-color: #4f46e5;
    }
    
    .btn-primary:hover {
        background-color: #4338ca;
        border-color: #4338ca;
    }
    
    .table thead th {
        border: none;
    }
    
    .table tbody tr {
        border-bottom: 1px solid #f1f3f9;
    }
    
    .text-gray-700 {
        color: #4a5568;
    }
    
    .text-dark {
        color: #2d3748;
    }
    
    .form-control {
        background-color: white;
    }
</style>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('.selectpicker').selectpicker();
    });
</script>
@endsection