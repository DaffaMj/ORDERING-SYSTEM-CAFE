@extends('admin.templates.index')
@section('page-content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-dark">
                    <i class="fas fa-edit text-primary me-2"></i>EDIT KATEGORI
                </h1>
                <a href="{{ url()->previous() }}" class="btn btn-light border">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <p class="text-secondary mb-4">Edit formulir berikut untuk memperbarui kategori</p>

            <!-- Form Section -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="post" action="{{ url('admin/updatekategori/' . $kategori->idkategori) }}">
                        @csrf
                        <div class="row g-3">
                            <!-- Form Input -->
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="form-label fw-bold text-dark">NAMA KATEGORI</label>
                                    <input type="text" class="form-control" name="kategori" 
                                           value="{{ $kategori->namakategori }}" required>
                                </div>
                            </div>
                            
                            <!-- Submit Button -->
                            <div class="col-12 mt-3">
                                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold" name="ubah">
                                    <i class="fas fa-save me-2"></i> SIMPAN PERUBAHAN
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
    
    .form-control {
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
        transform: translateY(-1px);
    }
    
    .btn-light {
        background-color: #f8f9fa;
        border-color: #dee2e6;
    }
    
    .btn-light:hover {
        background-color: #e9ecef;
    }
    
    .text-secondary {
        color: #6c757d !important;
    }
</style>
@endsection