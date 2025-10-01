@extends('admin.templates.index')
@section('page-content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-dark">
                    <i class="fas fa-layer-group text-primary me-2"></i>TAMBAH SUB KATEGORI
                </h1>
                <a href="{{ url('admin/subkategoridaftar') }}" class="btn btn-light border">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <p class="text-secondary mb-4">Isi formulir berikut untuk menambahkan sub kategori baru</p>

            <!-- Form Section -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="post" action="{{ url('admin/subkategoritambahsimpan') }}">
                        @csrf
                        <div class="row g-3">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label fw-bold text-dark">NAMA SUB KATEGORI</label>
                                    <input type="text" class="form-control" name="namasubkategori" required>
                                </div>
                            </div>
                            
                            <!-- Right Column -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label fw-bold text-dark">KATEGORI</label>
                                    <select class="form-select" name="idkategori" required>
                                        <option value="">Pilih Kategori</option>
                                        @foreach ($kategori as $k)
                                            <option value="{{ $k->idkategori }}">{{ $k->namakategori }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            
                            <!-- Submit Button -->
                            <div class="col-12 mt-3">
                                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold" name="simpan">
                                    <i class="fas fa-save me-2"></i> SIMPAN
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body {
        background-color: #f8f9fa;
        font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    }
    
    .card {
        border-radius: 10px;
        border: 1px solid #e0e0e0;
        background-color: #ffffff;
    }
    
    .form-control, .form-select {
        border-radius: 6px;
        padding: 10px 15px;
        border: 1px solid #ced4da;
    }
    
    .form-label {
        color: #212529;
        font-weight: 600;
        margin-bottom: 8px;
    }
    
    .btn-primary {
        background-color: #0d6efd;
        border: none;
        transition: all 0.2s;
    }
    
    .btn-primary:hover {
        background-color: #0b5ed7;
    }
    
    .text-secondary {
        color: #6c757d !important;
    }
</style>
@endsection