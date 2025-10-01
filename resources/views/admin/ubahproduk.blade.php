@extends('admin.templates.index')

@section('page-content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-dark">
                    <i class="fas fa-edit text-primary me-2"></i>EDIT PRODUK
                </h1>
                <a href="{{ url('admin/produk') }}" class="btn btn-light border">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <!-- Form Section -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="post" enctype="multipart/form-data" action="{{ url('admin/updateproduk/' . $produk->idproduk) }}">
                        @csrf
                        <div class="row g-4">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label fw-bold text-dark">NAMA PRODUK</label>
                                    <input type="text" class="form-control" name="nama" value="{{ $produk->namaproduk }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label fw-bold text-dark mt-3">SUB KATEGORI</label>
                                    <select class="form-select" name="idsubkategori" required>
                                        <option value="">Pilih Sub Kategori</option>
                                        @foreach ($subkategori as $k)
                                            <option value="{{ $k->idsubkategori }}" @if ($k->idsubkategori == $produk->idsubkategori) selected @endif>
                                                {{ $k->namasubkategori }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label fw-bold text-dark mt-3">HARGA (RP)</label>
                                    <input type="number" class="form-control" name="harga" value="{{ $produk->hargaproduk }}" required>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-6">
                                <!-- Foto Produk -->
                                <div class="form-group">
                                    <label class="form-label fw-bold text-dark mb-2">FOTO PRODUK</label>
                                    <div class="file-upload-container border rounded p-4 bg-light text-center">
                                        <input type="file" class="form-control d-none" name="foto" id="productPhoto">
                                        <label for="productPhoto" class="btn w-100 py-3 fw-bold d-flex justify-content-center align-items-center gap-2" id="fileButton">
                                            <i class="fas fa-folder-open"></i>
                                            <span id="fileLabel">Pilih File</span>
                                        </label>
                                        <div class="file-info mt-2">
                                            <small class="text-muted d-block mb-1" id="fileName">No file chosen</small>
                                            <small class="text-muted">Biarkan kosong jika tidak ingin mengubah foto</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- Ketersediaan Produk -->
                                <div class="form-group">
                                    <label class="form-label fw-bold text-dark mb-2">KETERSEDIAAN PRODUK</label>
                                    <div class="availability-container border rounded p-3 bg-light">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="ketersediaanproduk" id="tersedia" value="Tersedia" @if($produk->ketersediaanproduk == 'Tersedia') checked @endif>
                                            <label class="form-check-label text-dark fw-semibold" for="tersedia">Tersedia</label>
                                        </div>
                                        <div class="form-check mt-2">
                                            <input class="form-check-input" type="radio" name="ketersediaanproduk" id="tidak-tersedia" value="Tidak Tersedia" @if($produk->ketersediaanproduk == 'Tidak Tersedia') checked @endif>
                                            <label class="form-check-label text-dark fw-semibold" for="tidak-tersedia">Tidak Tersedia</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Variasi Produk -->
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="form-label fw-bold text-dark">VARIASI PRODUK</label>
                                    <div id="variasi-list" class="mb-3">
                                        @foreach($produkjenis as $i => $jenis)
                                            <div class="row mb-2 variasi-item">
                                                <div class="col-md-5 mb-2">
                                                    <input type="hidden" name="idprodukjenis[]" value="{{ $jenis->idprodukjenis }}">
                                                    <input type="text" name="namaprodukjenis[]" class="form-control" value="{{ $jenis->namaprodukjenis }}" placeholder="Nama Variasi" required>
                                                </div>
                                                <div class="col-md-5 mb-2">
                                                    <input type="number" name="hargaprodukjenis[]" class="form-control" value="{{ $jenis->hargaproduk }}" placeholder="Harga" required>
                                                </div>
                                                <div class="col-md-2 mb-2">
                                                    <button type="button" class="btn btn-danger w-100 remove-variasi">
                                                        <i class="fas fa-trash-alt me-1"></i> Hapus
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-primary" id="tambah-variasi">
                                        <i class="fas fa-plus me-1"></i> Tambah Variasi
                                    </button>
                                </div>
                            </div>

                            <!-- Deskripsi -->
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="form-label fw-bold text-dark">DESKRIPSI PRODUK</label>
                                    <textarea class="form-control" name="deskripsi" id="deskripsi" rows="10">{{ $produk->deskripsiproduk }}</textarea>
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

                            <!-- Submit -->
                            <div class="col-12 mt-3">
                                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold" name="save">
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

    .form-control, .form-select {
        border-radius: 6px;
        padding: 10px 15px;
        border: 1px solid #ced4da;
        background-color: #ffffff;
    }

    .form-label {
        color: #212529;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .file-upload-container {
        border-radius: 8px;
    }

    #fileButton {
        font-size: 1.1rem;
        background-color: #3b82f6;
        color: #fff;
        border-radius: 12px;
        border: none;
        transition: background-color 0.2s ease;
    }

    #fileButton:hover {
        background-color: #2563eb;
    }

    .file-info small {
        font-size: 0.875rem;
        color: #6c757d;
    }

    .availability-container {
        border-radius: 8px;
    }

    .form-check-input {
        width: 1.1em;
        height: 1.1em;
        margin-top: 0.2em;
    }

    .form-check-label {
        font-size: 1rem;
    }

    .variasi-item {
        background-color: #f8f9fa;
        padding: 10px;
        border-radius: 6px;
        border: 1px solid #e0e0e0;
    }

    .btn-primary {
        background-color: #0d6efd;
        border: none;
        font-size: 1rem;
        transition: all 0.2s;
        border-radius: 20px
    }

    .btn-primary:hover {
        background-color: #0b5ed7;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .btn-outline-primary {
        border-color: #0d6efd;
        color: #0d6efd;
    }

    .btn-outline-primary:hover {
        background-color: #0d6efd;
        color: white;
    }

    .btn-danger {
        background-color: #dc3545;
        border: none;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('productPhoto');
        const fileInfo = document.getElementById('fileName');
        const fileLabel = document.getElementById('fileLabel');

        input.addEventListener('change', function () {
            if (this.files.length > 0) {
                fileInfo.textContent = this.files[0].name;
                fileLabel.textContent = 'Ubah File';
            } else {
                fileInfo.textContent = 'No file chosen';
                fileLabel.textContent = 'Pilih File';
            }
        });

        document.getElementById('tambah-variasi').addEventListener('click', function () {
            let variasiList = document.getElementById('variasi-list');
            let div = document.createElement('div');
            div.className = 'row mb-2 variasi-item';
            div.innerHTML = `
                <div class="col-md-5 mb-2">
                    <input type="text" name="namaprodukjenis[]" class="form-control" placeholder="Nama Variasi" required>
                </div>
                <div class="col-md-5 mb-2">
                    <input type="number" name="hargaprodukjenis[]" class="form-control" placeholder="Harga" required>
                </div>
                <div class="col-md-2 mb-2">
                    <button type="button" class="btn btn-danger w-100 remove-variasi">
                        <i class="fas fa-trash-alt me-1"></i> Hapus
                    </button>
                </div>
            `;
            variasiList.appendChild(div);
        });

        document.getElementById('variasi-list').addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-variasi') || e.target.closest('.remove-variasi')) {
                e.target.closest('.variasi-item').remove();
            }
        });
    });
</script>
@endsection
