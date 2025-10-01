@extends('home.templates.index')

@section('page-content')
    <section class="ftco-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-5 ftco-animate">
                    <a href="{{ asset('foto/' . $meja->fotomeja) }}" class="image-popup"><img
                            src="{{ asset('foto/' . $meja->fotomeja) }}" class="img-fluid" alt=""></a>
                </div>
                <div class="col-lg-6 product-details pl-md-5 ftco-animate">
                    <h3>{{ $meja->nomeja }}</h3>
                    <p class="price"><span>{{ rupiah($meja->hargameja) }}</span></p>
                    <p>
                        {!! $meja->deskripsi !!}
                    </p>

                    <form action="{{ url('home/pesanmeja') }}" method="post">
                        @csrf
                        <input type="hidden" name="idmeja" value="{{ $meja->idmeja }}">
                        <div class="form-group mt-3 mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" id="tanggal" class="form-control" required>
                        </div>
                        <div class="form-group mt-3 mb-3">
                            <label>Jam</label>
                            <div id="jam" class="d-flex flex-wrap" required>
                                <option value="">Pilih Jam</option>
                            </div>
                        </div>
                        <button class="btn btn-info py-3 px-5" type="submit">Pesan</button>
                    </form>
                </div>
            </div>
        </div>
        </div>
    </section>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const tanggalInput = document.getElementById("tanggal");

            // Get tomorrow's date
            const tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);

            // Format the date in "YYYY-MM-DD" format
            const tomorrowFormatted = tomorrow.toISOString().split("T")[0];

            // Set the min attribute of the input field to tomorrow's date
            tanggalInput.setAttribute("min", tomorrowFormatted);

            $('#tanggal').change(function() {
                var idmeja = {{ $meja->idmeja }};
                var tanggal = $(this).val();
                var url = '{{ url('home/cekmeja') }}';

                $.ajax({
                    url: url,
                    type: "POST",
                    data: {
                        _token: '{{ csrf_token() }}',
                        tanggal: tanggal,
                        idmeja: idmeja
                    },
                    success: function(response) {
                        $('#jam').html(response);
                    }
                });
            });
        });
    </script>
@endsection
