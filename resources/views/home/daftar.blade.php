@extends('home.templates.index')

@section('page-content')
    <section class="ftco-section">
        <div class="container">
            <div class="card" style="background-color:#343A40">
                <div class="card-body">
                    <h6 class="text-white mb-5">Register</h6>
                    <div class="row justify-content-center">
                        <div class="col-md-10">
                            @if (session('alert'))
                                <div class="alert alert-primary">{{ session('alert') }}</div>
                            @endif
                            <form method="post" class="form-horizontal" action="{{ url('home/dodaftar') }}">
                                @csrf
                                <div class="form-group">
                                    <label class="control-label">Nama</label>
                                    <input type="text" name="nama" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label">Email</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label">Password</label>
                                    <input type="text" name="password" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label">Alamat</label>
                                    <textarea class="form-control " name="alamat" required></textarea>
                                </div>
                                <div class="form-group">
                                    <label class="control-label">No. HP</label>
                                    <input type="text" name="nohp" class="form-control">
                                </div>
                                <div class="form-group ">
                                    <br>
                                    <button class="btn btn-warning btn-block" name="daftar">Daftar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
    </section>
@endsection
