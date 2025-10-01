@extends('admin.templates.index')

@section('page-content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-dark">
                    <i class="fas fa-plus-circle text-primary me-2"></i>TAMBAH PRODUK BARU
                </h1>
                <a href="{{ url('admin/produk') }}" class="btn btn-light border">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <p class="text-secondary mb-4">Isi formulir berikut untuk menambahkan produk baru</p>

            <!-- Form Section -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="post" enctype="multipart/form-data" action="{{ url('admin/simpanproduk') }}">
                        @csrf
                        
                        <div class="row g-4">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <!-- Product Name -->
                                <div class="form-group">
                                    <label class="form-label fw-bold text-dark">NAMA PRODUK</label>
                                    <input type="text" class="form-control" name="nama" required 
                                           placeholder="Contoh: Nasi Bakar Goreng">
                                </div>
                                
                                <!-- Category -->
                                <div class="form-group">
                                    <label class="form-label fw-bold text-dark mt-3">SUB KATEGORI</label>
                                    <select class="form-select" name="idsubkategori" required>
                                        <option value="">Pilih Sub Kategori</option>
                                        @foreach ($subkategori as $k)
                                            <option value="{{ $k->idsubkategori }}">{{ $k->namasubkategori }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <!-- Price -->
                                <div class="form-group">
                                    <label class="form-label fw-bold text-dark mt-3">HARGA (RP)</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white">Rp</span>
                                        <input type="number" class="form-control" name="harga" required 
                                               placeholder="24,000">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Right Column -->
                            <div class="col-md-6">
                                <!-- Improved Photo Upload Section -->
                                <div class="form-group">
                                    <label class="form-label fw-bold text-dark mb-3">FOTO PRODUK</label>
                                    <div class="border rounded p-4 bg-white">
                                        <!-- File Input -->
                                        <div class="file-input-wrapper mb-3">
                                            <div class="input-group">
                                                <label for="productPhoto" class="btn btn-primary px-4 rounded-end-0">
                                                    <i class="fas fa-folder-open me-2"></i>Pilih File
                                                </label>
                                                <span id="fileName" class="form-control rounded-start-0 bg-light">
                                                    No file chosen
                                                </span>
                                                <input type="file" class="d-none" name="foto" id="productPhoto" 
                                                       accept=".jpg,.jpeg,.png" required onchange="previewImage(this)">
                                            </div>
                                        </div>
                                        
                                        <!-- File Requirements -->
                                        <div class="text-center text-muted mb-4">
                                            Format: JPG, PNG (Maks. 2MB)
                                        </div>
                                        
                                        <!-- Image Preview -->
                                        <div class="image-preview-container border rounded bg-light p-3 text-center">
                                            <img id="imagePreview" src="" class="img-fluid rounded" 
                                                 style="max-height: 200px; display: none;">
                                            <div id="noPreview" class="py-4">
                                                <i class="fas fa-image fa-3x text-secondary mb-3"></i>
                                                <p class="text-muted mb-0">Preview gambar akan muncul disini</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Product Availability Section -->
                                <div class="form-group">
                                    <label class="form-label fw-bold text-dark mb-2">KETERSEDIAAN PRODUK</label>
                                    <div class="availability-container border rounded p-3 bg-light">
                                        <div class="availability-options">
                                            <div class="availability-item">
                                                <input type="radio" name="ketersediaanproduk" id="tersedia" 
                                                       value="Tersedia" checked class="availability-input">
                                                <label for="tersedia" class="availability-label">
                                                    <span class="availability-status available"></span>
                                                    <span class="availability-text">Tersedia</span>
                                                </label>
                                            </div>
                                            <div class="availability-item">
                                                <input type="radio" name="ketersediaanproduk" id="tidak-tersedia" 
                                                       value="Tidak Tersedia" class="availability-input">
                                                <label for="tidak-tersedia" class="availability-label">
                                                    <span class="availability-status not-available"></span>
                                                    <span class="availability-text">Tidak Tersedia</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Full Width Description -->
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="form-label fw-bold text-dark">DESKRIPSI PRODUK</label>
                                    <textarea class="form-control" name="deskripsi" id="deskripsi" rows="5" required></textarea>
                                    <script>
                                        CKEDITOR.replace('deskripsi', {
                                            toolbar: [
                                                { name: 'basicstyles', items: ['Bold', 'Italic'] },
                                                { name: 'paragraph', items: ['NumberedList', 'BulletedList'] }
                                            ],
                                            height: 150,
                                            removePlugins: 'elementspath',
                                            resize_enabled: false
                                        });
                                    </script>
                                </div>
                            </div>
                            
                            <!-- Submit Button -->
                            <div class="col-12 mt-3">
                                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold" name="save">
                                    <i class="fas fa-save me-2"></i> SIMPAN PRODUK
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom Styles -->
<style>
    /* Base Styles */
    body {
        background-color: #f8f9fa;
        font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    }
    
    /* Card Styles */
    .card {
        border-radius: 10px;
        border: 1px solid #e0e0e0;
        background-color: #ffffff;
    }
    
    /* Form Elements */
    .form-control, .form-select {
        border-radius: 6px;
        padding: 10px 15px;
        border: 1px solid #ced4da;
        background-color: #ffffff;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
    
    .form-label {
        color: #212529;
        font-weight: 600;
        margin-bottom: 8px;
    }
    
    /* File Upload Section */
    .file-input-wrapper .btn-primary {
        background-color: #0d6efd;
        border-color: #0d6efd;
    }
    
    .file-input-wrapper .form-control {
        border: 1px solid #ced4da;
        color: #495057;
        padding: 10px 15px;
    }
    
    .image-preview-container {
        min-height: 220px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f8f9fa;
        border-radius: 6px;
    }
    
    #noPreview i {
        color: #dee2e6;
    }
    
    /* Availability Section */
    .availability-container {
        border-radius: 8px;
    }
    
    .availability-options {
        display: flex;
        gap: 20px;
    }
    
    .availability-item {
        flex: 1;
    }
    
    .availability-input {
        position: absolute;
        opacity: 0;
    }
    
    .availability-label {
        display: flex;
        align-items: center;
        padding: 10px 15px;
        border-radius: 6px;
        background-color: white;
        border: 1px solid #e0e0e0;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .availability-input:checked + .availability-label {
        border-color: #0d6efd;
        background-color: rgba(13, 110, 253, 0.05);
    }
    
    .availability-status {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        margin-right: 10px;
        position: relative;
    }
    
    .availability-status::after {
        content: '';
        position: absolute;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        top: 4px;
        left: 4px;
        background-color: white;
        opacity: 0;
        transition: opacity 0.2s;
    }
    
    .availability-input:checked + .availability-label .availability-status::after {
        opacity: 1;
    }
    
    .available {
        background-color: #28a745;
        border: 2px solid #28a745;
    }
    
    .not-available {
        background-color: #dc3545;
        border: 2px solid #dc3545;
    }
    
    .availability-text {
        font-weight: 500;
        color: #212529;
    }
    
    /* Button Styles */
    .btn-primary {
        background-color: #0d6efd;
        border: none;
        font-size: 1rem;
        transition: all 0.2s;
    }
    
    .btn-primary:hover {
        background-color: #0b5ed7;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    
    /* Text Styles */
    .text-secondary {
        color: #6c757d !important;
    }
    
    .text-muted {
        color: #6c757d !important;
        font-size: 0.9rem;
    }
</style>

<!-- Scripts -->
<script>
    // Enhanced Image Preview Function
    function previewImage(input) {
        const preview = document.getElementById('imagePreview');
        const noPreview = document.getElementById('noPreview');
        const fileName = document.getElementById('fileName');
        const file = input.files[0];
        
        if (file) {
            // Validate file type
            const validTypes = ['image/jpeg', 'image/png'];
            if (!validTypes.includes(file.type)) {
                alert('Format file harus JPG atau PNG');
                input.value = '';
                fileName.textContent = 'No file chosen';
                return;
            }
            
            // Validate file size (2MB max)
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran file maksimal 2MB');
                input.value = '';
                fileName.textContent = 'No file chosen';
                return;
            }
            
            // Update file info
            fileName.textContent = file.name.length > 25 ? 
                file.name.substring(0, 22) + '...' : file.name;
            
            // Preview image
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                noPreview.style.display = 'none';
            }
            reader.readAsDataURL(file);
        } else {
            fileName.textContent = 'No file chosen';
            preview.style.display = 'none';
            noPreview.style.display = 'block';
        }
    }

    // Initialize form validation
    document.addEventListener('DOMContentLoaded', function() {
        // Add any additional initialization here
    });
</script>
@endsection