@extends('admin.templates.index')
@section('page-content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Tambah Pembelian</h6>
            </div>
            <div class="card-body">
                <form action="{{ url('admin/pembeliantambah') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" required>
                    </div>
                    <div class="form-group">
                        <label for="nohp">No. HP</label>
                        <input type="text" class="form-control" id="nohp" name="nohp" required>
                    </div>
                    <div class="form-group">
                        <label for="metodepembayaran">Metode Pembayaran</label>
                        <select class="form-control" id="metodepembayaran" name="metodepembayaran" required>
                            <option value="">-- Pilih Metode --</option>
                            <option value="Cash">Cash</option>
                            <option value="Transfer">Transfer</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="tanggalbeli">Tanggal</label>
                        <input type="date" class="form-control" id="tanggalbeli" name="tanggalbeli" required>
                    </div>
                    <div class="form-group">
                        <label for="totalbeli">Total</label>
                        <input type="number" class="form-control" id="totalbeli" name="totalbeli" required>
                    </div>
                    <div class="form-group">
                        <label for="idmeja">Pilih Meja</label>
                        <select class="form-control" id="idmeja" name="idmeja" required>
                            @foreach($meja as $mj)
                                <option value="{{ $mj->idmeja }}">{{ $mj->nomeja }}</option>
                            @endforeach
                        </select>
                        {{-- <small class="form-text text-muted">Tekan Ctrl (atau Cmd di Mac) untuk memilih lebih dari satu meja.</small> --}}
                    </div>
                    <div class="form-group">
                        <label>Pilih Produk & Jumlah</label>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($produk as $pr)
                                <?php $jenis = DB::table('produkjenis')->where('idproduk', $pr->idproduk)->get(); ?>
                                <tr>
                                    <td>{{ $pr->namaproduk }}
                                        <div>
                                            <select name="produkjenis[{{ $pr->idproduk }}]" class="form-control form-control-sm mt-2 pilih-varian" data-id="{{ $pr->idproduk }}">
                                                <option value="">Pilih Varian</option>
                                                @foreach($jenis as $j)
                                                    <option value="{{ $j->idprodukjenis }}" data-harga="{{ $j->hargaproduk }}">{{ $j->namaprodukjenis }} - {{ $j->hargaproduk }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="harga-produk" data-id="{{ $pr->idproduk }}">{{ $pr->hargaproduk }}</span>
                                        <input type="hidden" name="harga[{{ $pr->idproduk }}]" value="{{ $pr->hargaproduk }}">
                                    </td>
                                    <td>
                                        <input type="number" min="0" value="0" class="form-control jumlah-produk" name="produk[{{ $pr->idproduk }}]" data-id="{{ $pr->idproduk }}">
                                    </td>
                                    <td>
                                        <span class="subtotal-produk" id="subtotal-{{ $pr->idproduk }}">0</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ url('admin/pembelian') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const jumlahInputs = document.querySelectorAll('.jumlah-produk');
    const varianSelects = document.querySelectorAll('.pilih-varian');
    jumlahInputs.forEach(function(input) {
        input.addEventListener('input', hitungTotal);
    });
    varianSelects.forEach(function(select) {
        select.addEventListener('change', function() {
            const id = this.getAttribute('data-id');
            const selected = this.options[this.selectedIndex];
            const harga = selected.getAttribute('data-harga') || document.querySelector('.harga-produk[data-id="'+id+'"]').textContent;
            document.querySelector('.harga-produk[data-id="'+id+'"]')?.textContent = harga;
            document.querySelector('input[name="harga['+id+']"]')?.setAttribute('value', harga);
            // Update subtotal langsung saat varian dipilih
            const jumlahInput = document.querySelector('input.jumlah-produk[data-id="'+id+'"]');
            const jumlah = parseInt(jumlahInput?.value) || 0;
            const subtotal = harga * jumlah;
            document.getElementById('subtotal-'+id).textContent = subtotal;
            hitungTotal();
        });
    });
    function hitungTotal() {
        let total = 0;
        jumlahInputs.forEach(function(input) {
            const id = input.getAttribute('data-id');
            const harga = parseInt(document.querySelector('.harga-produk[data-id="'+id+'"]')?.textContent || 0);
            const jumlah = parseInt(input.value) || 0;
            const subtotal = harga * jumlah;
            document.getElementById('subtotal-'+id).textContent = subtotal;
            total += subtotal;
        });
        document.getElementById('totalbeli').value = total;
    }
});
</script>
@endsection
