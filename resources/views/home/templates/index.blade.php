<!DOCTYPE html>
<html lang="en">

<head>
    <title>Kaikana Coffe & Kitchen</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" href="">
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Josefin+Sans:400,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Great+Vibes" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('depan/css/open-iconic-bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('depan/css/animate.css') }}">

    <link rel="stylesheet" href="{{ asset('depan/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('depan/css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('depan/css/magnific-popup.css') }}">

    <link rel="stylesheet" href="{{ asset('depan/css/aos.css') }}">

    <link rel="stylesheet" href="{{ asset('depan/css/ionicons.min.css') }}">

    <link rel="stylesheet" href="{{ asset('depan/css/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('depan/css/jquery.timepicker.css') }}">


    <link rel="stylesheet" href="{{ asset('depan/css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('depan/css/icomoon.css') }}">
    <link rel="stylesheet" href="{{ asset('depan/css/style.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">

    <style>
        .bintang {
            float: left;
            height: 46px;
            padding: 0 10px;
        }

        .bintang:not(:checked)>input {
            position: absolute;
            top: -9999px;
        }

        .bintang:not(:checked)>label {
            float: right;
            width: 1em;
            overflow: hidden;
            white-space: nowrap;
            cursor: pointer;
            font-size: 30px;
            color: #ccc;
        }

        .bintang:not(:checked)>label:before {
            content: '★ ';
        }

        .bintang>input:checked~label {
            color: #ffc700;
        }

        .bintang:not(:checked)>label:hover,
        .bintang:not(:checked)>label:hover~label {
            color: #deb217;
        }

        .bintang>input:checked+label:hover,
        .bintang>input:checked+label:hover~label,
        .bintang>input:checked~label:hover,
        .bintang>input:checked~label:hover~label,
        .bintang>label:hover~input:checked~label {
            color: #c59b08;
        }
    </style>
</head>
@if (session('alert'))
    <script>
        alert("{{ session('alert') }}");
    </script>
@endif

<body>
    <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
        <div class="container">
            <a class="navbar-brand" href="{{ url('home') }}">Kaikana<small>Coffee & Kitchen</small></a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav"
                aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="oi oi-menu"></span> Menu
            </button>
            <div class="collapse navbar-collapse" id="ftco-nav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"><a href="{{ url('home') }}" class="nav-link">Home</a></li>
                    <li class="nav-item"><a href="{{ url('home/produk') }}" class="nav-link">Menu</a></li>
                    <li class="nav-item"><a href="{{ url('home/meja') }}" class="nav-link">Meja</a></li>
                    @if (session('nohp'))
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="{{ url('home/akun') }}" id="dropdown04"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Akun</a>
                            <div class="dropdown-menu" aria-labelledby="dropdown04">
                                {{-- <a class="dropdown-item" href="{{ url('home/akun') }}">Akun</a> --}}
                                <a class="dropdown-item" href="{{ url('home/keranjang') }}">Keranjang</a>
                                <a class="dropdown-item" href="{{ url('home/riwayat') }}">Riwayat</a>
                                {{-- <a class="dropdown-item" href="{{ url('home/logout') }}">Logout</a> --}}
                            </div>
                        </li>
                    {{-- @else --}}
                        {{-- <li class="nav-item"><a href="{{ url('home/daftar') }}" class="nav-link">Daftar</a></li>
                        <li class="nav-item"><a href="{{ url('home/login') }}" class="nav-link">Login</a></li> --}}
                    @endif
                </ul>
            </div>
        </div>
    </nav>
    @yield('page-content')
    <footer class="ftco-footer ftco-section img">
        <div class="overlay"></div>
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-3 col-md-6 mb-5 mb-md-5">
                    <div class="ftco-footer-widget mb-4">
                        <h2 class="ftco-heading-2 text-center text-warning">Kaikana</h2>
                        <div class="block-23 mb-3">
                            <ul>
                                <li><span class="icon icon-map-marker text-warning"></span><span class="text"> Jl. Raya Ciapus No.189, Kota Batu, Kec. Ciomas, Kabupaten Bogor, Jawa Barat 16610</span></li>
                                <li><a href="tel:085894570046"><span class="icon icon-phone text-warning"></span><span
                                            class="text">+62 85894 570046</span></a></li>
                                <li><a href="mailto:daffaszy@gmail.com"><span class="icon icon-envelope text-warning"></span><span
                                            class="text">kaikana@gmail.com</span></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 text-center">

                    <p>
                        2024&copy;
                        . All Rights Reserved.
                    </p>
                </div>
            </div>
        </div>
    </footer>
    <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px">
            <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4"
                stroke="#eeeeee" />
            <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4"
                stroke-miterlimit="10" stroke="#F96D00" />
        </svg></div>

    <script src="{{ asset('depan/js/jquery.min.js') }}"></script>
    <script src="{{ asset('depan/js/jquery-migrate-3.0.1.min.js') }}"></script>
    <script src="{{ asset('depan/js/popper.min.js') }}"></script>
    <script src="{{ asset('depan/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('depan/js/jquery.easing.1.3.js') }}"></script>
    <script src="{{ asset('depan/js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('depan/js/jquery.stellar.min.js') }}"></script>
    <script src="{{ asset('depan/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('depan/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('depan/js/aos.js') }}"></script>
    <script src="{{ asset('depan/js/jquery.animateNumber.min.js') }}"></script>
    <script src="{{ asset('depan/js/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('depan/js/jquery.timepicker.min.js') }}"></script>
    <script src="{{ asset('depan/js/scrollax.min.js') }}"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
    <script src="{{ asset('depan/js/google-map.js') }}"></script>
    <script src="{{ asset('depan/js/main.js') }}"></script>

    <script src="https://cdn.datatables.net/2.0.7/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.0.7/js/dataTables.bootstrap5.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.2/js/dataTables.responsive.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.2/js/responsive.bootstrap5.js"></script>
    <script>
        $(document).ready(function() {
            $('#tabel').DataTable({
                responsive: {
                    details: {
                        type: 'column',
                        target: 'tr'
                    }
                },
                columnDefs: [{
                        responsivePriority: 1,
                        targets: 0
                    },
                    {
                        responsivePriority: 2,
                        targets: -1
                    }
                ]
            });
        });
    </script>

    @if(!session('nohp'))
    <script>
        $(document).ready(function() {
            $('#modalNoHp').modal('show');
        });
    </script>
    @endif

    @stack('scripts')
</body>

</html>
