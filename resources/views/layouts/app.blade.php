
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Dashboard') - PERMATA Finance</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        :root {
            --teal: #42909B;
            --orange: #FF8D20;
        }

        body {
            background: #f5f7f8;
            color: #263238;
            font-size: 14px;
        }

        .sidebar {
            width: 245px;
            min-height: 100vh;
            background: #fff;
            border-right: 1px solid #e7ecee;
            position: fixed;
            left: 0;
            top: 0;
            padding: 24px 16px;
        }

        .brand {
            font-weight: 800;
            color: var(--teal);
            font-size: 20px;
        }

        .nav-link {
            color: #647479;
            border-radius: 9px;
            padding: 11px 13px;
            margin: 3px 0;
        }

        .nav-link.active,
        .nav-link:hover {
            background: #eaf4f5;
            color: #26727d;
        }

        .main {
            margin-left: 245px;
            padding: 28px 34px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 26px;
        }

        .card {
            border: 1px solid #e9eef0;
            border-radius: 13px;
            box-shadow: 0 2px 10px #25343b08;
        }

        .metric {
            font-size: 24px;
            font-weight: 750;
        }

        .muted {
            color: #839196;
        }

        .btn-primary {
            background: var(--teal);
            border-color: var(--teal);
        }

        .btn-primary:hover {
            background: #347985;
            border-color: #347985;
        }

        .table thead th {
            color: #68777c;
            font-size: 12px;
            text-transform: uppercase;
            background: #f8fafb;
        }

        .badge-soft {
            background: #e9f4f5;
            color: #27737e;
        }

        .content-title {
            font-weight: 750;
        }

        .form-control,
        .form-select {
            font-size: 14px;
            padding: 9px 11px;
        }

        @media (max-width: 800px) {
            .sidebar {
                position: static;
                width: 100%;
                min-height: auto;
            }

            .main {
                margin: 0;
                padding: 18px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="brand mb-1">
            ◈ PERMATA Finance
        </div>

        <div class="muted small mb-4">
            Sistem Informasi Keuangan
        </div>

        <div class="small text-uppercase muted fw-bold px-2 mb-2">
            Menu utama
        </div>

        <nav class="nav flex-column">
            @foreach ([
                ['finance.dashboard', 'Dashboard', '▦'],
                ['finance.budgets', 'Anggaran', '◫'],
                ['finance.rkas', 'RKAS', '▤'],
                ['finance.accountability', 'FPA & LKH', '✓'],
                ['finance.income', 'Pendapatan', '↗'],
                ['finance.assets', 'Manajemen Aset', '▣'],
                ['finance.reports', 'Laporan', '▥'],
            ] as [$route, $label, $icon])

                <a
                    class="nav-link {{ request()->routeIs($route) ? 'active' : '' }}"
                    href="{{ route($route) }}"
                >
                    {{ $icon }} &nbsp; {{ $label }}
                </a>

            @endforeach
        </nav>

        <div class="mt-5 px-2 small muted">
            TA 2026 · SIT Permata
        </div>
    </aside>

    <main class="main">

        <div class="topbar">
            <div>
                <div class="muted small">
                    SIT Permata Mojokerto
                </div>

                <h4 class="content-title mb-0">
                    @yield('heading')
                </h4>
            </div>

            <div class="text-end">
                <span class="badge badge-soft">
                    Administrator
                </span>

                <div class="small muted mt-1">
                    {{ now()->translatedFormat('d F Y') }}
                </div>
            </div>
        </div>

        {{-- Notifikasi berhasil --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Notifikasi error --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Konten halaman --}}
        @yield('content')

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
