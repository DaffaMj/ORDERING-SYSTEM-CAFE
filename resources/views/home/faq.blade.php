@extends('home.templates.index')

@section('page-content')
    <section class="hero-wrap hero-wrap-2" style="background-image: url('{{ asset('foto/bghome.jpg') }}');"
        data-stellar-background-ratio="0.5">
        <div class="overlay"></div>
        <div class="container">
            <div class="row no-gutters slider-text align-items-end justify-content-center">
                <div class="col-md-9 ftco-animate mb-5 text-center">
                    <p class="breadcrumbs mb-0"><span class="mr-2"><a>Home <i class="fa fa-chevron-right"></i></a></span>
                        <span>FAQ <i class="fa fa-chevron-right"></i></span>
                    </p>
                    <h2 class="mb-0 bread">FAQ</h2>
                </div>
            </div>
        </div>
    </section>

    <section class="ftco-section">
        <div class="container">
            <div class="accordion">
                <div class="card">
                    <div class="card-header" id="headingOne">
                        <h5 class="mb-0">
                            <button class="tombol" style="width:100%;text-align:left">
                                Pertanyaan 1
                            </button>
                        </h5>
                    </div>
                    <div class="card-body" style="display: none;">
                        <p class="text-justify">
                            Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum
                            has been the industry's standard dummy text ever since the 1500s, when an unknown
                            printer took a galley of type and scrambled it to make a type specimen book.
                        </p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header" id="headingTwo">
                        <h5 class="mb-0">
                            <button class="tombol" style="width:100%;text-align:left">
                                Pertanyaan 2
                            </button>
                        </h5>
                    </div>
                    <div class="card-body" style="display: none;">
                        <p class="text-justify">
                            Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum
                            has been the industry's standard dummy text ever since the 1500s, when an unknown
                            printer took a galley of type and scrambled it to make a type specimen book.
                        </p>
                    </div>
                </div>
            </div>

            <script>
                $(document).ready(function() {
                    $('.card-header').click(function() {
                        $(this).next('.card-body').slideToggle();
                        $('.card-body').not($(this).next()).slideUp();
                    });
                });
            </script>
    </section>
@endsection
