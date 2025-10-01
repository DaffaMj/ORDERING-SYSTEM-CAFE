@extends('admin.templates.index')
@section('page-content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-dark">
                    <i class="fas fa-edit text-primary me-2"></i>EDIT MEJA
                </h1>
                <a href="{{ url('admin/mejadaftar') }}" class="btn btn-light border">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <p class="text-secondary mb-4">Edit data meja berikut</p>

            <!-- Form Section -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="post" action="{{ url('admin/mejaeditsimpan/' . $row->idmeja) }}" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row g-4">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <!-- No. Meja -->
                                <div class="form-group">
                                    <label class="form-label fw-bold text-dark">NO. MEJA</label>
                                    <input type="text" class="form-control" name="nomeja" value="{{ $row->nomeja }}" required>
                                </div>
                                
                                <!-- Harga Meja -->
                                <div class="form-group">
                                    <label class="form-label fw-bold text-dark mt-3">HARGA MEJA (RP)</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white">Rp</span>
                                        <input type="number" class="form-control" name="hargameja" value="{{ $row->hargameja }}" required>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Right Column -->
                            <div class="col-md-6">
                                <!-- Foto Meja -->
                                <div class="form-group">
                                    <label class="form-label fw-bold text-dark mb-3">FOTO MEJA</label>
                                    <div class="border rounded p-4 bg-white">
                                        <!-- File Input -->
                                        <div class="file-input-wrapper mb-3">
                                            <div class="input-group">
                                                <label for="mejaPhoto" class="btn btn-primary px-4 rounded-end-0">
                                                    <i class="fas fa-folder-open me-2"></i>Pilih File
                                                </label>
                                                <span id="fileName" class="form-control rounded-start-0 bg-light">
                                                    No file chosen
                                                </span>
                                                <input type="file" class="d-none" name="foto" id="mejaPhoto" 
                                                       accept=".jpg,.jpeg,.png" onchange="previewImage(this)">
                                            </div>
                                        </div>
                                        
                                        <!-- File Requirements -->
                                        <div class="text-center text-muted mb-4">
                                            Format: JPG, PNG (Maks. 2MB)
                                        </div>
                                        
                                        <!-- Image Preview -->
                                        <div class="image-preview-container border rounded bg-light p-3 text-center">
                                            @if($row->fotomeja)
                                                <img id="imagePreview" src="{{ asset('foto/' . $row->fotomeja) }}" class="img-fluid rounded" style="max-height: 200px;">
                                            @else
                                                <img id="imagePreview" src="" class="img-fluid rounded" style="max-height: 200px; display: none;">
                                                <div id="noPreview" class="py-4">
                                                    <i class="fas fa-image fa-3x text-secondary mb-3"></i>
                                                    <p class="text-muted mb-0">Preview gambar akan muncul disini</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Full Width Description -->
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="form-label fw-bold text-dark">DESKRIPSI MEJA</label>
                                    <textarea class="form-control" name="deskripsi" id="deskripsi" rows="5">{{ $row->deskripsi }}</textarea>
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
                                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold" name="simpan">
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
                if(noPreview) noPreview.style.display = 'none';
            }
            reader.readAsDataURL(file);
        } else {
            fileName.textContent = 'No file chosen';
            if(!preview.src.includes('foto/')) {
                preview.style.display = 'none';
                if(noPreview) noPreview.style.display = 'block';
            }
        }
    }
</script>
@endsection