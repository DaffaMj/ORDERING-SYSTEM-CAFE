@if (!session('admin'))
    <script>
        alert('Anda Harus Login');
        location = '{{ url('home/login') }}';
    </script>
@endif
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Kaikana - Admin</title>
    <link href="{{ asset('assets/admin/css/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="{{ asset('assets/admin/css/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
    <link rel="stylesheet" href="{{ asset('assets/admin/assets/DataTables/DataTables-1.10.18/css/dataTables.bootstrap4.min.css') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('foto/icon1000.png') }}">
    <style>
        /* Mengurangi margin body dan html jika ada margin default yang menyebabkan scroll */
        html, body {
            overflow-x: hidden; /* Pastikan tidak ada scroll horizontal di root */
            height: 100%; /* Pastikan body mengambil seluruh tinggi viewport */
            margin: 0;
            padding: 0;
        }

        #wrapper {
            display: flex; /* Menggunakan flexbox untuk layout utama */
            height: 100%; /* Wrapper mengambil seluruh tinggi */
        }

        .card {
            background-color: #ADB7B8;
        }

        label {
            color: white !important;
        }

        .sidebar {
            background: linear-gradient(to bottom, #4F46E5, #4F46E5);
            /* height: 100vh; */ /* Ganti dengan height: 100% untuk mengikuti #wrapper */
            height: 100%; 
            position: fixed; /* Tetap fixed agar tidak scroll bersama konten */
            top: 0;
            left: 0;
            width: 220px;
            overflow-y: auto; /* Izinkan scroll vertikal hanya jika konten melebihi */
            overflow-x: hidden; /* Sembunyikan scroll horizontal pada sidebar */
            padding-top: 1rem; /* Mengurangi padding atas */
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 1rem; /* Tambahkan padding bawah jika ada konten di bawah */
        }

        .sidebar .nav-item {
            margin: 0.25rem 0; /* Mengurangi margin vertikal antar item */
        }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            padding: 0.6rem 1rem; /* Mengurangi padding vertikal */
            color: #ffffff;
            transition: all 0.2s ease-in-out;
            border-radius: 0.5rem;
            font-size: 0.95rem; /* Sedikit perkecil ukuran font link */
        }

        .sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }

        .sidebar .nav-link i {
            margin-right: 8px; /* Mengurangi margin kanan ikon */
            font-size: 1rem; /* Sedikit perkecil ukuran ikon */
        }

        .sidebar-brand {
            font-size: 1.4rem; /* Sedikit perkecil ukuran font brand */
            font-weight: bold;
            margin-bottom: 1.5rem; /* Mengurangi margin bawah brand */
            color: #fff;
            padding: 0.5rem 0; /* Padding vertikal untuk brand */
        }

        .sidebar-divider {
            margin: 0.5rem 0 !important; /* Mengurangi margin vertikal divider */
            border-top: 1px solid rgba(255, 255, 255, 0.1); /* Sesuaikan warna dan ketebalan */
        }

        #content-wrapper {
            margin-left: 220px; /* Tetap sama dengan lebar sidebar */
            flex-grow: 1; /* Konten utama mengambil sisa ruang */
            background-color: #f8f9fc;
            overflow-y: auto; /* Izinkan scroll vertikal pada konten utama jika diperlukan */
            padding-top: 1rem; /* Tambahkan padding di atas konten utama */
        }

        .container-fluid {
            padding: 1rem; /* Menyesuaikan padding container-fluid */
        }

        /* Responsive adjustments for smaller screens, if sidebar hides or changes */
        @media (max-width: 768px) {
            .sidebar {
                width: 0; /* Sembunyikan sidebar di layar kecil jika menggunakan toggle */
                /* Jika sidebar akan tetap terlihat, pertimbangkan untuk mengubahnya menjadi overlay atau mengurangi lebar */
            }
            #content-wrapper {
                margin-left: 0; /* Tidak ada margin kiri jika sidebar disembunyikan */
            }
        }
    </style>
</head>

<body id="page-top">

    <div id="wrapper">
        <ul class="navbar-nav sidebar" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center text-white" href="{{ url('admin') }}">
                <div class="sidebar-brand-text mx-3">KAIKANA</div>
            </a>
            <hr class="sidebar-divider">
            <li class="nav-item">
                <a class="nav-link" href="{{ url('admin') }}">
                    <i class="fas fa-fw fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <hr class="sidebar-divider">
            <li class="nav-item">
                <a class="nav-link" href="{{ url('admin/kategori') }}">
                    <i class="fas fa-fw fa-laptop"></i>
                    <span>Kategori</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('admin/subkategoridaftar') }}">
                    <i class="fas fa-fw fa-laptop"></i>
                    <span>Sub Kategori</span>
                </a>
            </li>
            <hr class="sidebar-divider">
            <li class="nav-item">
                <a class="nav-link" href="{{ url('admin/mejadaftar') }}">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Meja</span>
                </a>
            </li>
            <hr class="sidebar-divider">
            <li class="nav-item">
                <a class="nav-link" href="{{ url('admin/produk') }}">
                    <i class="fas fa-fw fa-list"></i>
                    <span>Produk</span>
                </a>
            </li>
            <hr class="sidebar-divider">
            <li class="nav-item">
                <a class="nav-link" href="{{ url('admin/pembelian') }}">
                    <i class="fas fa-fw fa-book"></i>
                    <span>Order</span>
                </a>
            </li>
            <hr class="sidebar-divider">
            <li class="nav-item">
                <a class="nav-link" href="{{ url('admin/financial') }}">
                    <i class="fas fa-fw fa-chart-line"></i>
                    <span>Financial Report</span>
                </a>
            </li>
            <hr class="sidebar-divider">
            <li class="nav-item">
                <a class="nav-link" href="{{ url('home/login') }}" onclick="return confirm('Apakah Anda Yakin Ingin Keluar ?');">
                    <i class="fas fa-fw fa-power-off"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container-fluid mt-5">
                    <div id="page-inner">
                        @if (Session::has('alert'))
                            <div class="alert alert-primary">
                                {{ Session::get('alert') }}
                            </div>
                        @endif
                        @yield('page-content')
                    </div>
                </div>
            </div>
            </body>

</html>