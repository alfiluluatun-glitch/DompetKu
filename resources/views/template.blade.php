<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'DompetKu') | Catatan Keuangan</title>

    <link href="{{ asset('template/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('template/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('template/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">

    <style>
        :root { --hutan: #0f3d3e; --mint: #2fbf8f; --mint-tua: #137a5b; --latar: #f3f6f5; --teks: #1f2d2c; --garis: #e2eae8; }

        body, h1, h2, h3, h4, h5, h6, .btn, .form-control { font-family: 'Plus Jakarta Sans', sans-serif; }
        body, #content-wrapper { background: var(--latar); color: var(--teks); }

        /* Sidebar */
        #accordionSidebar.sidebar { background: var(--hutan); }
        .sidebar .sidebar-brand { text-transform: none; font-size: 1.15rem; letter-spacing: 0; }
        .brand-logo { width: 38px; height: 38px; border-radius: 12px; background: var(--mint); color: var(--hutan); display: flex; align-items: center; justify-content: center; }
        .sidebar .nav-item .nav-link { margin: 2px .6rem; width: auto; border-radius: 10px; padding: .8rem .9rem; font-weight: 500; }
        .sidebar .nav-item .nav-link:hover { background: rgba(255,255,255,.08); }
        .sidebar .nav-item.active .nav-link { background: var(--mint); color: var(--hutan); font-weight: 700; }
        .sidebar .nav-item.active .nav-link i,
        .sidebar .nav-item.active .nav-link::after { color: var(--hutan); }
        .sidebar .collapse-inner .collapse-item.active { color: var(--mint-tua); background: #e3f6ef; }

        /* Topbar dan footer */
        .topbar.shadow { box-shadow: none !important; border-bottom: 1px solid var(--garis); }
        footer.sticky-footer { background: transparent !important; border-top: 1px solid var(--garis); padding: 1.25rem 0; }

        /* Komponen di halaman konten */
        .card { border: 1px solid var(--garis); border-radius: 16px; box-shadow: 0 4px 18px rgba(15,61,62,.05) !important; }
        .card-header { background: #fff; border-bottom: 1px solid var(--garis); }
        .card-header:first-child { border-radius: 16px 16px 0 0; }
        .btn { border-radius: 10px; font-weight: 600; }
        .btn-primary { background: var(--mint-tua); border-color: var(--mint-tua); }
        .btn-primary:hover, .btn-primary:focus, .btn-primary:active { background: var(--hutan) !important; border-color: var(--hutan) !important; }
        .text-primary { color: var(--mint-tua) !important; }
        .form-control { border-radius: 10px; border-color: var(--garis); }
        .form-control:focus { border-color: var(--mint); box-shadow: 0 0 0 .2rem rgba(47,191,143,.2); }
        .table thead th { background: #eef5f3; border-bottom: 0; color: var(--hutan); }
        .page-item.active .page-link { background: var(--mint-tua); border-color: var(--mint-tua); }
        .page-link, a { color: var(--mint-tua); }
        .modal-content { border: 0; border-radius: 16px; }
        .scroll-to-top { background: var(--hutan); border-radius: 10px !important; }
    </style>
    @yield('style')
</head>

<body id="page-top">
    <div id="wrapper">

        {{-- Sidebar --}}
        <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">

            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ url('/') }}">
                <div class="brand-logo"><i class="fas fa-wallet"></i></div>
                <div class="sidebar-brand-text ml-2">DompetKu</div>
            </a>

            <hr class="sidebar-divider">
            <div class="sidebar-heading">Menu</div>

            <li class="nav-item {{ request()->is('/') ? 'active' : '' }}">
                <a class="nav-link" href="{{ url('/') }}">
                    <i class="fas fa-fw fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item {{ request()->is('jenis*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ url('/jenis') }}">
                    <i class="fas fa-fw fa-tags"></i>
                    <span>Jenis Transaksi</span>
                </a>
            </li>

            @php($transaksi = request()->is('pemasukan*', 'pengeluaran*'))
            <li class="nav-item {{ $transaksi ? 'active' : '' }}">
                <a class="nav-link {{ $transaksi ? '' : 'collapsed' }}" href="#"
                   data-toggle="collapse" data-target="#collapseTransaksi"
                   aria-expanded="{{ $transaksi ? 'true' : 'false' }}" aria-controls="collapseTransaksi">
                    <i class="fas fa-fw fa-exchange-alt"></i>
                    <span>Transaksi</span>
                </a>
                <div id="collapseTransaksi" class="collapse {{ $transaksi ? 'show' : '' }}" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item {{ request()->is('pemasukan*') ? 'active' : '' }}" href="{{ url('/pemasukan') }}">
                            <i class="fas fa-arrow-down fa-fw text-success mr-1"></i> Pemasukan
                        </a>
                        <a class="collapse-item {{ request()->is('pengeluaran*') ? 'active' : '' }}" href="{{ url('/pengeluaran') }}">
                            <i class="fas fa-arrow-up fa-fw text-danger mr-1"></i> Pengeluaran
                        </a>
                    </div>
                </div>
            </li>

            <li class="nav-item {{ request()->is('wishlist*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ url('/wishlist') }}">
                    <i class="fas fa-fw fa-heart"></i>
                    <span>Wishlist</span>
                </a>
            </li>
        </ul>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">

                {{-- Topbar --}}
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3" aria-label="Buka menu">
                        <i class="fa fa-bars"></i>
                    </button>

                    <span class="d-none d-sm-inline text-gray-600 ml-md-2">
                        {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                    </span>

                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Admin</span>
                                <img class="img-profile rounded-circle" src="{{ asset('template/img/undraw_profile.svg') }}" alt="Profil">
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#"><i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i> Profil</a>
                                <a class="dropdown-item" href="#"><i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i> Pengaturan</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Keluar
                                </a>
                            </div>
                        </li>
                    </ul>
                </nav>

                <div class="container-fluid">
                    @yield('content')
                </div>
            </div>

            <footer class="sticky-footer">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>&copy; {{ date('Y') }} DompetKu</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>

    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="logoutModalLabel">Keluar dari akun?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">Pilih "Keluar" untuk mengakhiri sesi Anda.</div>
                <div class="modal-footer">
                    <button class="btn btn-light" type="button" data-dismiss="modal">Batal</button>
                    <a class="btn btn-primary" href="#">Keluar</a>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('template/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('template/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('template/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('template/js/sb-admin-2.min.js') }}"></script>
    @yield('script')
</body>
</html>