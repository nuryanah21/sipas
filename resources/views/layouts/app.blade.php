<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SIPAS') | SIPAS</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <style>
        :root {
            --primary: #166534;
            --primary-dark: #14532d;
            --primary-light: #dcfce7;
            --bg: #f5f7f6;
            --sidebar-width: 260px;
        }

        body {
            background: var(--bg);
            font-family: Arial, Helvetica, sans-serif;
            color: #1f2937;
        }

        .sidebar {
    width: var(--sidebar-width);
    height: 100vh;
    background: var(--primary-dark);
    color: white;
    position: fixed;
    top: 0;
    left: 0;
    padding: 20px 15px;
    z-index: 1000;

    overflow-y: auto;
    overflow-x: hidden;
}

.sidebar::-webkit-scrollbar {
    width: 6px;
}

.sidebar::-webkit-scrollbar-thumb {
    background: rgba(255,255,255,.3);
    border-radius: 10px;
}

.sidebar::-webkit-scrollbar-track {
    background: transparent;
}

        .brand {
            padding: 10px 12px 25px;
            border-bottom: 1px solid rgba(255,255,255,.15);
            margin-bottom: 20px;
        }

        .brand-icon {
            width: 45px;
            height: 45px;
            background: #22c55e;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 22px;
        }

        .brand-title {
            font-size: 22px;
            font-weight: bold;
            margin: 0;
        }

        .brand-subtitle {
            font-size: 11px;
            color: #bbf7d0;
        }

        .menu-label {
            font-size: 11px;
            text-transform: uppercase;
            color: #a7f3d0;
            letter-spacing: 1px;
            margin: 20px 10px 10px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li {
            margin-bottom: 5px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #d1fae5;
            text-decoration: none;
            padding: 11px 13px;
            border-radius: 8px;
            font-size: 14px;
            transition: .2s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: #166534;
            color: white;
        }

        .sidebar-menu i {
            font-size: 17px;
            width: 20px;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 25px;
        }

        .topbar {
            background: white;
            border-radius: 12px;
            padding: 15px 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,.03);
            margin-bottom: 25px;
        }

        .stat-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
            height: 100%;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .icon-green {
            background: #dcfce7;
            color: #166534;
        }

        .icon-blue {
            background: #dbeafe;
            color: #2563eb;
        }

        .icon-orange {
            background: #ffedd5;
            color: #ea580c;
        }

        .icon-purple {
            background: #ede9fe;
            color: #7c3aed;
        }

        .card-custom {
            border: none;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .footer {
            color: #6b7280;
            font-size: 12px;
            padding: 20px 0;
            text-align: center;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 15px 8px;
            }

            .brand-title,
            .brand-subtitle,
            .menu-label,
            .menu-text {
                display: none;
            }

            .brand {
                padding: 10px 5px;
            }

            .sidebar-menu a {
                justify-content: center;
                padding: 12px 5px;
            }

            .sidebar-menu a i {
                margin: 0;
            }

            .main-content {
                margin-left: 70px;
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <div class="d-flex align-items-center gap-3">
                <div class="brand-icon">
                    <i class="bi bi-recycle"></i>
                </div>

                <div>
                    <p class="brand-title">SIPAS</p>
                    <p class="brand-subtitle mb-0">Waste Data Analytics</p>
                </div>
            </div>
        </div>

        <p class="menu-label">Menu Utama</p>

        <ul class="sidebar-menu">

    {{-- MENU ADMIN --}}
    @if(auth()->user()->role === 'admin')

        <li>
            <a href="{{ url('/dashboard') }}">
                <i class="bi bi-grid"></i>
                <span class="menu-text">Dashboard</span>
            </a>
        </li>

        <li>
    <!-- <a href="{{ route('wilayah.index') }}">
        <i class="bi bi-geo-alt"></i>
        <span class="menu-text">Data Wilayah</span>
    </a> -->
</li>

<li>
    <!-- <a href="{{ route('jenis_sampah.index') }}">
        <i class="bi bi-recycle"></i>
        <span class="menu-text">Jenis Sampah</span>
    </a> -->
</li>

        <li>
            <a href="{{ route('laporan_sampah.index') }}">
                <i class="bi bi-file-earmark-text"></i>
                <span class="menu-text">Laporan Sampah</span>
            </a>
        </li>

       <li>
    <a href="{{ route('peta_persebaran.index') }}"
       class="{{ request()->routeIs('peta_persebaran.index') ? 'active' : '' }}">
        <i class="bi bi-map"></i>
        <span class="menu-text">Peta Persebaran</span>
    </a>
</li>

        <p class="menu-label">DATA & ANALISIS</p>

        <li>
            <a href="{{ route('dataset.index') }}">
                <i class="bi bi-database"></i>
                <span class="menu-text">Dataset</span>
            </a>
        </li>

        <li>
            <a href="{{ route('analisis_kmeans.index') }}">
                <i class="bi bi-bar-chart"></i>
                <span class="menu-text">Analisis K-Means</span>
            </a>
        </li>

        <li>
            <a href="{{ route('analisis_kmeans.hasil') }}">
                <i class="bi bi-diagram-3"></i>
                <span class="menu-text">Hasil Analisis</span>
            </a>
        </li>

        <!-- <li>
            <a href="#">
                <i class="bi bi-file-pdf"></i>
                <span class="menu-text">Laporan Analisis</span>
            </a>
        </li> -->

        <!-- <p class="menu-label">ADMINISTRASI</p>

        <li>
            <a href="#">
                <i class="bi bi-people"></i>
                <span class="menu-text">Pengguna</span>
            </a>
        </li> -->

    {{-- MENU PETUGAS --}}
    @elseif(auth()->user()->role === 'petugas')

        <li>
            <a href="{{ url('/dashboard') }}">
                <i class="bi bi-grid"></i>
                <span class="menu-text">Dashboard</span>
            </a>
        </li>

        <li>
            <a href="{{ route('petugas.laporan_masuk') }}">
                <i class="bi bi-file-earmark-text"></i>
                <span class="menu-text">Laporan Masuk</span>
            </a>
        </li>

        <!-- <li>
            <a href="#">
                <i class="bi bi-clipboard-check"></i>
                <span class="menu-text">Verifikasi Laporan</span>
            </a>
        </li> -->

        <li>
            <a href="{{ route('petugas.penanganan') }}">
                <i class="bi bi-tools"></i>
                <span class="menu-text">Penanganan Laporan</span>
            </a>
        </li>

        <li>
            <a href="{{ route('petugas.riwayat_selesai') }}">
                <i class="bi bi-clock-history"></i>
                <span class="menu-text">Riwayat Laporan</span>
            </a>
        </li>

        <li>
            <a href="{{ route('petugas.peta_persebaran') }}">
                <i class="bi bi-map"></i>
                <span class="menu-text">Peta Persebaran</span>
            </a>
        </li>

    {{-- MENU MASYARAKAT --}}
    @elseif(auth()->user()->role === 'masyarakat')

        <li>
            <a href="{{ url('/dashboard') }}">
                <i class="bi bi-grid"></i>
                <span class="menu-text">Dashboard</span>
            </a>
        </li>

        <li>
            <a href="{{ route('laporan_sampah.create') }}">
                <i class="bi bi-plus-circle"></i>
                <span class="menu-text">Buat Laporan</span>
            </a>
        </li>

        <li>
            <a href="{{ route('laporan_sampah.saya') }}">
                <i class="bi bi-file-earmark-text"></i>
                <span class="menu-text">Laporan Saya</span>
            </a>
        </li>


    @endif

    <!-- {{-- LOGOUT --}}
    <li>
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit"
                    class="w-100 border-0 text-start"
                    style="background:transparent;">

                <span class="d-flex align-items-center gap-3 text-white p-2">

                    <i class="bi bi-box-arrow-right"></i>
                    <span class="menu-text">Logout</span>

                </span>

            </button>

        </form>
    </li> -->

</ul>

        <!-- <p class="menu-label">Data & Analisis</p>

        <ul class="sidebar-menu">

            <li>
                <a href="{{ url('/dataset') }}">
                    <i class="bi bi-database"></i>
                    <span class="menu-text">Dataset</span>
                </a>
            </li>

            <li>
                <a href="{{ url('/analisis') }}">
                    <i class="bi bi-bar-chart"></i>
                    <span class="menu-text">Analisis K-Means</span>
                </a>
            </li>

            <li>
                <a href="{{ url('/hasil-analisis') }}">
                    <i class="bi bi-diagram-3"></i>
                    <span class="menu-text">Hasil Analisis</span>
                </a>
            </li>

            <li>
                <a href="{{ url('/laporan') }}">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span class="menu-text">Laporan</span>
                </a>
            </li>

        </ul> -->
        @if(auth()->user()->role === 'admin')

<p class="menu-label">Master Data</p>

<ul class="sidebar-menu">

    <li>
        <a href="{{ route('wilayah.index') }}">
            <i class="bi bi-geo-alt"></i>
            <span class="menu-text">Data Wilayah</span>
        </a>
    </li>

    <li>
        <a href="{{ route('lokasi_sampah.index') }}">
            <i class="bi bi-geo"></i>
            <span class="menu-text">Lokasi Sampah</span>
        </a>
    </li>

    <li>
        <a href="{{ route('jenis_sampah.index') }}">
            <i class="bi bi-recycle"></i>
            <span class="menu-text">Jenis Sampah</span>
        </a>
    </li>

</ul>

@endif

        <p class="menu-label">Administrasi</p>

<ul class="sidebar-menu">

@if(auth()->user()->role === 'admin')
    <li>
        <a href="{{ route('pengguna.index') }}">
            <i class="bi bi-people"></i>
            <span class="menu-text">Pengguna</span>
        </a>
    </li>
@endif

    <li>
        <a href="{{ url('/profil') }}">
            <i class="bi bi-person-circle"></i>
            <span class="menu-text">Profil</span>
        </a>
    </li>

    <li>
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit"
                    class="w-100 border-0 text-start"
                    style="background:transparent;">

                <span class="d-flex align-items-center gap-3
                             text-white p-2">

                    <i class="bi bi-box-arrow-right"></i>
                    <span class="menu-text">Logout</span>

                </span>
            </button>

        </form>
    </li>

</ul>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- HEADER -->
        <div class="topbar d-flex justify-content-between align-items-center">

            <div>
                <h5 class="mb-1">@yield('page_heading', 'Dashboard')</h5>
                <small class="text-secondary">
                    Sistem Informasi Analisis Penyebaran Sampah
                </small>
            </div>

            <div class="d-flex align-items-center gap-3">

                <div class="text-end">
    <small class="text-secondary d-block">
        {{ ucfirst(auth()->user()->role ?? 'Pengguna') }}
    </small>

    <strong>
        {{ auth()->user()->name ?? 'Pengguna SIPAS' }}
    </strong>
</div>

                <div class="rounded-circle bg-success text-white
                            d-flex align-items-center justify-content-center"
                     style="width:40px;height:40px;">
                    <i class="bi bi-person"></i>
                </div>

            </div>

        </div>

        <!-- CONTENT -->
        @yield('content')

        <!-- FOOTER -->
        <div class="footer">
            © {{ date('Y') }} SIPAS - Sistem Informasi Analisis Penyebaran Sampah
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @yield('scripts')

</body>
</html>