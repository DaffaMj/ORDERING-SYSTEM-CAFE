@extends('admin.templates.index')

@section('page-content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-boxes text-indigo-600 mr-2"></i>Manajemen Produk
        </h1>
        <a href="{{ url('admin/tambahproduk') }}" class="btn btn-indigo shadow-sm">
            <i class="fas fa-plus mr-2"></i>Tambah Produk
        </a>
    </div>

    <div class="row">
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0" id="produkTable">
                            <thead style="background: linear-gradient(135deg, #4F46E5);">
                                <tr class="text-white">
                                    <th width="5%" class="text-center">No</th>
                                    <th width="20%">Nama Produk</th>
                                    <th width="10%">Kategori</th>
                                    <th width="15%" class="text-right">Harga</th>
                                    <th width="20%" class="text-center">Foto</th>
                                    <th width="10%" class="text-center">Status</th>
                                    <th width="15%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($produk as $p)
                                <tr>
                                    <td class="align-middle text-center">{{ $loop->iteration }}</td>
                                    <td class="align-middle">
                                        <div class="d-flex align-items-center">
                                            @if(strtolower($p->namakategori) == 'makanan')
                                                <i class="fas fa-utensils mr-2 text-amber-700"></i>
                                            @elseif(strtolower($p->namakategori) == 'minuman')
                                                <i class="fas fa-glass-whiskey mr-2 text-blue-600"></i>
                                            @else
                                                <i class="fas fa-box-open mr-2 text-indigo-600"></i>
                                            @endif
                                            <span class="font-weight-bold">{{ $p->namaproduk }}</span>
                                        </div>
                                    </td>
                                    <td class="align-middle">
                                        @if(strtolower($p->namakategori) == 'makanan')
                                            <span class="badge" style="background-color: #ffedd5; color: #9a3412;">
                                                <i class="fas fa-utensils mr-1"></i> {{ $p->namakategori }}
                                            </span>
                                        @elseif(strtolower($p->namakategori) == 'minuman')
                                            <span class="badge" style="background-color: #dbeafe; color: #1e40af;">
                                                <i class="fas fa-glass-whiskey mr-1"></i> {{ $p->namakategori }}
                                            </span>
                                        @else
                                            <span class="badge" style="background-color: #e0e7ff; color: #4f46e5;">
                                                <i class="fas fa-tag mr-1"></i> {{ $p->namakategori }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="align-middle text-right font-weight-bold text-indigo-600">
                                        {{ rupiah($p->hargaproduk) }}
                                    </td>
                                    <td class="align-middle text-center">
                                        <div class="d-flex justify-content-center">
                                            <div style="width: 100px; height: 100px; overflow: hidden; border-radius: 8px; border: 1px solid #e5e7eb; background: #f9fafb;">
                                                <img src="{{ asset('foto/' . $p->fotoproduk) }}" 
                                                     class="img-fluid h-100 w-100 object-fit-cover"
                                                     alt="{{ $p->namaproduk }}"
                                                     style="object-position: center;">
                                            </div>
                                        </div>
                                    </td>
                                    <td class="align-middle text-center">
                                        @if($p->ketersediaanproduk == 'Tersedia')
                                            <span class="badge" style="background-color: #dcfce7; color: #166534;">
                                                <i class="fas fa-check-circle mr-1"></i> Tersedia
                                            </span>
                                        @else
                                            <span class="badge" style="background-color: #fee2e2; color: #991b1b;">
                                                <i class="fas fa-times-circle mr-1"></i> Habis
                                            </span>
                                        @endif
                                    </td>
                                    <td class="align-middle text-center">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ url('admin/ubahproduk/' . $p->idproduk) }}"
                                               class="btn text-white mr-1" 
                                               style="background-color: #f59e0b;"
                                               data-toggle="tooltip"
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ url('admin/hapusproduk/' . $p->idproduk) }}"
                                               class="btn text-white"
                                               style="background-color: #ef4444;"
                                               data-toggle="tooltip"
                                               title="Hapus"
                                               onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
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
        box-shadow: 0 4px 6px rgba(79, 70, 229, 0.1);
        border: none;
    }
    
    .table thead th {
        vertical-align: middle;
        font-weight: 600;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
        padding: 12px 15px;
        border-bottom: 2px solid #e5e7eb;
    }
    
    .table tbody td {
        vertical-align: middle;
        padding: 12px 15px;
        border-top: 1px solid #f3f4f6;
    }
    
    .table tbody tr:hover {
        background-color: rgba(239, 246, 255, 0.5) !important;
    }
    
    .badge {
        font-weight: 500;
        padding: 8px 12px;
        font-size: 0.85rem;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        white-space: nowrap;
    }
    
    .btn-group .btn {
        border-radius: 8px;
        padding: 8px 12px;
        transition: all 0.2s;
    }
    
    .text-indigo-600 {
        color: #4F46E5;
    }
    
    .text-amber-700 {
        color: #b45309;
    }
    
    .text-blue-600 {
        color: #2563eb;
    }
    
    .btn-indigo {
        background-color: #4f46e5;
        color: white;
    }
    
    .object-fit-cover {
        object-fit: cover;
    }
</style>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#produkTable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Indonesian.json"
            },
            "responsive": true,
            "columnDefs": [
                { "responsivePriority": 1, "targets": 0 },
                { "responsivePriority": 2, "targets": -1 },
                { "orderable": false, "targets": -1 }
            ],
            "dom": '<"top"f>rt<"bottom"lip><"clear">',
            "initComplete": function() {
                $('.dataTables_filter input').addClass('form-control form-control-sm');
            }
        });
        
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>
@endsection