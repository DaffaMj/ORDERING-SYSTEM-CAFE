@extends('admin.templates.index')

@section('page-content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-chair text-indigo-600 mr-2"></i>Manajemen Meja
        </h1>
        <a href="{{ url('admin/mejatambah') }}" class="btn btn-indigo shadow-sm">
            <i class="fas fa-plus mr-2"></i>Tambah Meja
        </a>
    </div>

    <div class="row">
        <div class="col-md-12 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Data Meja</h6>
                    <div class="dropdown no-arrow">
                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" 
                           data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in">
                            <a class="dropdown-item" href="#"><i class="fas fa-sync-alt mr-2 text-indigo-600"></i>Refresh</a>
                            <a class="dropdown-item" href="#"><i class="fas fa-file-export mr-2 text-indigo-600"></i>Export</a>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0" id="mejaTable">
                            <thead style="background: linear-gradient(135deg, #4F46E5);">
                                <tr class="text-white">
                                    <th width="5%">No</th>
                                    <th width="15%">No. Meja</th>
                                    <th width="20%">Harga</th>
                                    <th width="20%">Foto</th>
                                    <th width="20%">QR Code</th>
                                    <th width="20%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($meja as $row)
                                <tr style="border-bottom: 1px solid #f1f5f9; background-color: #ffffff;">
                                    <td class="align-middle text-gray-800">{{ $loop->iteration }}</td>
                                    <td class="align-middle font-weight-bold text-gray-900">
                                        {{ $row->nomeja }}
                                    </td>
                                    <td class="align-middle text-gray-800">
                                        {{ rupiah($row->hargameja) }}
                                    </td>
                                    <td class="align-middle">
                                        <img src="{{ asset('foto/' . $row->fotomeja) }}" width="80px" class="rounded border">
                                    </td>
                                    <td class="align-middle">
                                        {!! QrCode::size(80)->generate(url('home/setmeja?idmeja=' . $row->idmeja)) !!}
                                    </td>
                                    <td class="align-middle text-center">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ url('admin/mejaedit/' . $row->idmeja) }}" 
                                               class="btn btn-sm text-white mr-1" 
                                               style="background-color: #f59e0b;"
                                               data-toggle="tooltip"
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ url('admin/mejahapus/' . $row->idmeja) }}"
                                               class="btn btn-sm text-white"
                                               style="background-color: #ef4444;"
                                               data-toggle="tooltip"
                                               title="Hapus"
                                               onclick="return confirm('Apakah Anda yakin ingin menghapus meja ini?')">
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
    body {
        background-color: #f8fafc;
    }
    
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
    }
    
    .table tbody td {
        vertical-align: middle;
        padding: 12px 15px;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(99, 102, 241, 0.05) !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.08);
    }
    
    .btn-group .btn {
        border-radius: 8px;
        padding: 6px 10px;
        transition: all 0.2s;
    }
    
    .btn-group .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    
    .text-indigo-600 {
        color: #4F46E5;
    }
    
    .btn-indigo {
        background-color: #4f46e5;
        color: white;
    }
    
    .btn-indigo:hover {
        background-color: #4338ca;
        color: white;
    }
</style>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#mejaTable').DataTable({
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