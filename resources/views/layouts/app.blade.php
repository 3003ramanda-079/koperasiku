<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - KoperasiKu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/css/adminlte.min.css">

    <style>
        :root {
            --kk-primary: #2563eb;
            --kk-primary-dark: #1d4ed8;
            --kk-sidebar: #111827;
            --kk-sidebar-hover: #1f2937;
            --kk-bg: #f3f4f6;
            --kk-border: #e5e7eb;
            --kk-text: #1f2937;
            --kk-muted: #6b7280;
            --kk-radius: 8px;
            --kk-radius-sm: 6px;
            --kk-shadow: 0 1px 3px rgba(17, 24, 39, .08), 0 1px 2px rgba(17, 24, 39, .04);
        }

        body, .main-sidebar, .content-wrapper, .main-header, .main-footer, .btn, .form-control {
            font-family: 'Inter', -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        }
        body { color: var(--kk-text); font-size: .925rem; }
        .content-wrapper { background: var(--kk-bg); }

        /* ---------- Navbar ---------- */
        .main-header.navbar {
            border-bottom: 1px solid var(--kk-border);
            box-shadow: var(--kk-shadow);
            min-height: 56px;
        }
        .main-header .nav-link { color: var(--kk-text); }

        /* ---------- Sidebar ---------- */
        .main-sidebar { background: var(--kk-sidebar) !important; }
        .brand-link {
            border-bottom: 1px solid #1f2937 !important;
            font-weight: 600;
            letter-spacing: .3px;
            padding: .9rem .5rem;
        }
        .brand-link .brand-text { font-weight: 600 !important; font-size: 1.15rem; }
        .user-panel { border-bottom: 1px solid #1f2937 !important; padding-bottom: 1rem !important; }
        .user-panel .info a { font-weight: 600; }
        .user-panel .info small { color: #9ca3af !important; }

        .nav-sidebar .nav-header {
            color: #6b7280;
            font-size: .68rem;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
            padding: 1.1rem 1rem .35rem;
        }
        .nav-sidebar > .nav-item { margin-bottom: 2px; }
        .nav-sidebar .nav-link {
            border-radius: var(--kk-radius-sm) !important;
            color: #d1d5db;
            padding: .55rem .85rem;
            transition: background .15s, color .15s;
        }
        .nav-sidebar .nav-link:hover { background: var(--kk-sidebar-hover); color: #fff; }
        .nav-sidebar .nav-link.active,
        .nav-sidebar > .nav-item.menu-open > .nav-link {
            background: var(--kk-primary) !important;
            color: #fff !important;
            box-shadow: 0 2px 6px rgba(37, 99, 235, .35);
        }
        .nav-sidebar .nav-treeview { padding: 4px 0 4px 6px; }
        .nav-sidebar .nav-treeview > .nav-item > .nav-link {
            font-size: .875rem;
            color: #9ca3af;
        }
        .nav-sidebar .nav-treeview > .nav-item > .nav-link.active {
            background: var(--kk-sidebar-hover) !important;
            color: #fff !important;
            box-shadow: none;
        }
        .nav-sidebar .nav-treeview .far.fa-circle { font-size: .55rem; }
        .nav-sidebar .nav-icon { width: 1.6rem; text-align: center; }

        /* ---------- Header halaman ---------- */
        .content-header { padding: 12px .5rem 0; }
        .breadcrumb { background: transparent; margin-bottom: 0; font-size: .85rem; }

        /* ---------- Kartu ---------- */
        .card {
            border: 1px solid var(--kk-border);
            border-radius: var(--kk-radius);
            box-shadow: var(--kk-shadow);
            overflow: hidden;
            margin-bottom: 1.25rem;
        }
        .card-header {
            background: #fff;
            border-bottom: 1px solid var(--kk-border);
            padding: .9rem 1.25rem;
        }
        .card-title { font-weight: 600; font-size: 1rem; margin: 0; }
        .card-body { padding: 1.25rem; }
        .card.card-outline, .card[class*="border-top"] { border-top-width: 3px; }

        /* ---------- Kotak ringkasan (small-box) ---------- */
        .small-box {
            border-radius: var(--kk-radius);
            box-shadow: var(--kk-shadow);
            overflow: hidden;
        }
        .small-box > .inner { padding: 1.1rem 1.25rem; }
        .small-box h3 { font-size: 1.6rem; font-weight: 700; margin-bottom: .25rem; }
        .small-box p { font-size: .875rem; opacity: .95; margin: 0; }
        .small-box .icon > i { font-size: 62px; top: 14px; opacity: .25; }

        /* ---------- Tabel ---------- */
        .table { margin-bottom: 0; }
        .table thead th {
            background: #f9fafb;
            color: var(--kk-muted);
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: .05em;
            text-transform: uppercase;
            border-bottom: 1px solid var(--kk-border);
            border-top: 0;
            vertical-align: middle;
            white-space: nowrap;
        }
        .table td { vertical-align: middle; border-color: var(--kk-border); }
        .table-bordered { border: 1px solid var(--kk-border); }
        .table-bordered td, .table-bordered th { border-color: var(--kk-border); }
        .table-hover tbody tr:hover { background: #f9fafb; }
        .table-responsive { border-radius: var(--kk-radius-sm); }

        /* ---------- Tombol & form ---------- */
        .btn {
            border-radius: var(--kk-radius-sm);
            font-weight: 500;
            box-shadow: none;
        }
        .btn-sm { padding: .3rem .65rem; font-size: .8rem; }
        .btn-primary { background: var(--kk-primary); border-color: var(--kk-primary); }
        .btn-primary:hover { background: var(--kk-primary-dark); border-color: var(--kk-primary-dark); }

        .form-control, .custom-select {
            border-radius: var(--kk-radius-sm);
            border-color: #d1d5db;
            height: calc(2.35rem + 2px);
        }
        .form-control:focus, .custom-select:focus {
            border-color: var(--kk-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .15);
        }
        label { font-weight: 500; font-size: .85rem; color: #374151; }

        /* ---------- Badge, alert, pagination ---------- */
        .badge { border-radius: 4px; font-weight: 600; padding: .35em .6em; }
        .alert { border: 0; border-radius: var(--kk-radius-sm); box-shadow: var(--kk-shadow); }
        .page-item:first-child .page-link { border-radius: var(--kk-radius-sm) 0 0 var(--kk-radius-sm); }
        .page-item:last-child .page-link { border-radius: 0 var(--kk-radius-sm) var(--kk-radius-sm) 0; }

        .main-footer { border-top: 1px solid var(--kk-border); color: var(--kk-muted); font-size: .85rem; }
    </style>
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini">

@php
    $user = auth()->user();
    $role = $user->role ?? '';
    $roleLabel = ['admin' => 'Admin', 'pengurus' => 'Petugas', 'user' => 'Anggota'][$role] ?? ucfirst($role);
    $isStaff = in_array($role, ['admin', 'pengurus'], true);
@endphp

<div class="wrapper">

    {{-- ================= NAVBAR ================= --}}
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto align-items-center">
            <li class="nav-item mr-3">
                <i class="fas fa-user-circle text-muted"></i>
                <span class="font-weight-medium">{{ $user->name }}</span>
                <span class="badge badge-primary ml-1">{{ $roleLabel }}</span>
            </li>
            <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </nav>

    {{-- ================= SIDEBAR ================= --}}
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ route('dashboard') }}" class="brand-link text-center">
            <i class="fas fa-university"></i>
            <span class="brand-text">KoperasiKu</span>
        </a>

        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <i class="fas fa-user-circle fa-2x text-white"></i>
                </div>
                <div class="info">
                    <a href="#" class="d-block">{{ $user->name }}</a>
                    <small>{{ $roleLabel }}</small>
                </div>
            </div>

            {{-- Sidebar Menu --}}
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column"
                    data-widget="treeview"
                    role="menu"
                    data-accordion="false">

                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}"
                           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    @if($isStaff)

                        <li class="nav-header">MANAJEMEN KOPERASI</li>

                        <li class="nav-item">
                            <a href="{{ route('anggotas.index') }}"
                               class="nav-link {{ request()->routeIs('anggotas.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-users"></i>
                                <p>Data Anggota</p>
                            </a>
                        </li>

                        <li class="nav-header">TRANSAKSI KOPERASI</li>

                        <li class="nav-item">
                            <a href="{{ route('simpanans.index') }}"
                               class="nav-link {{ request()->routeIs('simpanans.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-wallet"></i>
                                <p>Simpanan</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('pinjaman.index') }}"
                               class="nav-link {{ request()->routeIs('pinjaman.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-hand-holding-usd"></i>
                                <p>Manajemen Pinjaman</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('angsuran.index') }}"
                               class="nav-link {{ request()->routeIs('angsuran.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-money-check-alt"></i>
                                <p>Manajemen Angsuran</p>
                            </a>
                        </li>

                        <li class="nav-header">LAPORAN</li>

                        <li class="nav-item has-treeview {{ request()->routeIs('laporan.*') ? 'menu-open' : '' }}">
                            <a href="#"
                               class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-chart-bar"></i>
                                <p>
                                    Laporan
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('laporan.pinjaman') }}"
                                       class="nav-link {{ request()->routeIs('laporan.pinjaman*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Laporan Pinjaman</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('laporan.simpanan') }}"
                                       class="nav-link {{ request()->routeIs('laporan.simpanan*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Laporan Simpanan</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('laporan.angsuran') }}"
                                       class="nav-link {{ request()->routeIs('laporan.angsuran*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Laporan Angsuran</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-header">LAYANAN BOT</li>

                        <li class="nav-item">
                            <a href="{{ route('chatwa.index') }}"
                               class="nav-link {{ request()->routeIs('chatwa.*') ? 'active' : '' }}">
                                <i class="nav-icon fab fa-whatsapp"></i>
                                <p>WhatsApp Bot</p>
                            </a>
                        </li>

                    @endif

                    @if($role === 'admin')
                        <li class="nav-header">PENGATURAN SISTEM</li>

                        <li class="nav-item">
                            <a href="{{ route('users.index') }}"
                               class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-user-cog"></i>
                                <p>Manajemen User</p>
                            </a>
                        </li>
                    @endif

                    @if($role === 'user')
                        <li class="nav-header">AREA ANGGOTA</li>

                        <li class="nav-item">
                            <a href="{{ route('simpanans.index') }}"
                               class="nav-link {{ request()->routeIs('simpanans.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-wallet"></i>
                                <p>Simpanan Saya</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('pinjaman.index') }}"
                               class="nav-link {{ request()->routeIs('pinjaman.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-hand-holding-usd"></i>
                                <p>Pinjaman Saya</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('angsuran.index') }}"
                               class="nav-link {{ request()->routeIs('angsuran.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-money-check-alt"></i>
                                <p>Angsuran Saya</p>
                            </a>
                        </li>
                    @endif

                </ul>
            </nav>
        </div>
    </aside>

    {{-- ================= KONTEN ================= --}}
    <div class="content-wrapper">

        {{-- Judul halaman sudah ditampilkan oleh masing-masing view,
             jadi di sini hanya breadcrumb agar tidak dobel. --}}
        <section class="content-header">
            <div class="container-fluid">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">@yield('title', 'Dashboard')</li>
                </ol>
                <div class="clearfix"></div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0 pl-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')

            </div>
        </section>
    </div>

    <footer class="main-footer">
        <strong>&copy; {{ date('Y') }} KoperasiKu</strong>
        <span class="float-right d-none d-sm-inline">Sistem Informasi Koperasi</span>
    </footer>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/js/adminlte.min.js"></script>
@stack('scripts')
</body>
</html>