@extends('home.templates.index')
@section('page-content')
    <section class="ftco-section">
        <div class="container">
            <form method="post" enctype="multipart/form-data" action="{{ url('home/ubahakun/' . $pengguna->id) }}">
                @csrf
                <div class="container mt-4">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Nama</label>
                                <input value="{{ $pengguna->nama }}" type="text" value="" class="form-control"
                                    name="nama">
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input value="{{ $pengguna->email }}" type="email" class="form-control" name="email">
                            </div>
                            <div class="form-group">
                                <label>No. HP</label>
                                <input value="{{ $pengguna->nohp }}" type="number" class="form-control" name="nohp">
                            </div>
                            <div class="form-group">
                                <label>Alamat</label>
                                <textarea class="form-control" name="alamat" id="alamat" rows="5">{{ $pengguna->alamat }}</textarea>
                                <script>
                                    CKEDITOR.replace('alamat');
                                </script>
                            </div>
                            <div class="form-group">
                                <label>Password</label>
                                <input type="text" class="form-control" name="password">
                                <input type="hidden" class="form-control" name="passwordlama"
                                    value="{{ $pengguna->password }}">
                                <span class="text-primary">Kosongkan Password jika tidak ingin mengganti</span>
                            </div>
                            <button class="btn btn-warning float-right pull-right" name="ubah"><i
                                    class="glyphicon glyphicon-saved"></i>Simpan</a></button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection
