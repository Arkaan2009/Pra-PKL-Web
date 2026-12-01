<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Informasi UKS')</title>

    <!-- Google Font: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --uks-primary: #0d9488;
            --uks-primary-hover: #0f766e;
            --uks-soft: #ccfbf1;
            --uks-sidebar: #0f172a;
            --uks-bg: #f1f5f9;
            --uks-text: #1e293b;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--uks-bg);
            color: var(--uks-text);
            overflow-x: hidden;
        }

        .app-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            background: var(--uks-sidebar);
            color: #cbd5e1;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            padding: 1.5rem 1rem;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0 0.75rem 1.5rem;
            margin-bottom: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            text-decoration: none;
            color: #ffffff;
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, #14b8a6, #0d9488);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: #fff;
            box-shadow: 0 4px 12px rgba(13, 148, 136, 0.4);
        }

        .nav-section-title {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            padding: 0.5rem 0.75rem;
            font-weight: 700;
        }

        .sidebar .nav-link {
            color: #94a3b8;
            font-weight: 500;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            margin-bottom: 0.3rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.2s ease;
        }

        .sidebar .nav-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.06);
        }

        .sidebar .nav-link.active {
            background: var(--uks-primary);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(13, 148, 136, 0.35);
        }

        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .topbar {
            background: #ffffff;
            padding: 1rem 2rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .content-body {
            padding: 2rem;
            flex: 1;
        }

        .card {
            border: 1px solid #e2e8f0 !important;
            border-radius: 16px !important;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03) !important;
        }

        .card-header {
            border-bottom: 1px solid #f1f5f9;
            padding: 1rem 1.25rem;
            border-radius: 16px 16px 0 0 !important;
        }

        .btn {
            border-radius: 10px;
            font-weight: 600;
            padding: 0.5rem 1rem;
            transition: all 0.15s ease;
        }

        .btn-sm {
            border-radius: 8px;
            padding: 0.3rem 0.7rem;
        }

        .btn-primary {
            background-color: var(--uks-primary);
            border-color: var(--uks-primary);
        }

        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--uks-primary-hover);
            border-color: var(--uks-primary-hover);
            transform: translateY(-1px);
        }

        .text-primary {
            color: var(--uks-primary) !important;
        }

        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            padding: 0.6rem 0.9rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--uks-primary);
            box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.15);
        }

        .table {
            --bs-table-striped-bg: #f8fafc;
            border-color: #e2e8f0;
        }

        .table thead th {
            background-color: #f8fafc !important;
            color: #475569;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 700;
            padding: 0.85rem 1rem;
            border-bottom: 2px solid #e2e8f0;
        }

        .table tbody td {
            padding: 0.85rem 1rem;
            vertical-align: middle;
        }

        .alert {
            border: none;
            border-radius: 12px;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                display: none;
            }
            .content-body {
                padding: 1.25rem;
            }
            .topbar {
                padding: 0.85rem 1.25rem;
            }
        }
    </style>
</head>
<body>
    @php($currentUser = auth()->user())

    <div class="app-wrapper">
        <!-- Sidebar Desktop -->
        <aside class="sidebar">
            <a href="{{ $currentUser?->role === 'admin' ? route('dashboard') : route('kunjungan.index') }}" class="sidebar-brand">
                <div class="brand-icon">
                    <i class="bi bi-heart-pulse-fill"></i>
                </div>
                <div>
                    <div class="fw-bold lh-1">UKS Care</div>
                    <small class="text-secondary" style="font-size: 0.75rem;">Sistem Kesehatan Sekolah</small>
                </div>
            </a>

            <div class="nav-section-title">Menu Utama</div>
            <nav class="nav flex-column">
                @if ($currentUser?->role === 'admin')
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-grid-1x2-fill"></i> Dashboard
                    </a>
                @endif
                <a class="nav-link {{ request()->routeIs('kunjungan.*') ? 'active' : '' }}" href="{{ route('kunjungan.index') }}">
                    <i class="bi bi-clipboard2-pulse-fill"></i> Kunjungan UKS
                </a>
            </nav>

            <div class="nav-section-title mt-3">Master Data</div>
            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('siswa.*') ? 'active' : '' }}" href="{{ route('siswa.index') }}">
                    <i class="bi bi-people-fill"></i> Data Siswa
                </a>
                <a class="nav-link {{ request()->routeIs('obat.*') ? 'active' : '' }}" href="{{ route('obat.index') }}">
                    <i class="bi bi-capsule"></i> Data Obat & P3K
                </a>
            </nav>

            <div class="mt-auto pt-3 border-top border-secondary border-opacity-25 px-2">
                <small class="text-secondary d-block">Unit Kesehatan Sekolah</small>
                <small class="text-secondary opacity-75">Laravel 12 &bull; MySQL</small>
            </div>
        </aside>

        <!-- Konten Utama -->
        <div class="main-content">
            <!-- Topbar -->
            <header class="topbar">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <span class="fw-semibold text-secondary small d-none d-sm-inline">
                        <i class="bi bi-calendar3 me-1"></i> {{ now()->translatedFormat('l, d F Y') }}
                    </span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge rounded-pill px-3 py-2" style="background: var(--uks-soft); color: var(--uks-primary-hover);">
                        <i class="bi bi-person-badge-fill me-1"></i>
                        {{ $currentUser?->name ?? 'Petugas UKS' }}
                        ({{ strtoupper($currentUser?->role ?? 'USER') }})
                    </span>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#logoutModal">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </div>
            </header>

            <!-- Isi Halaman -->
            <main class="content-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger shadow-sm">
                        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle-fill me-2"></i>Periksa kembali inputan kamu:</div>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Offcanvas Sidebar untuk Layar HP -->
    <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="mobileSidebar" style="background: var(--uks-sidebar) !important; width: 260px;">
        <div class="offcanvas-header border-bottom border-secondary border-opacity-25">
            <h5 class="offcanvas-title fw-bold"><i class="bi bi-heart-pulse-fill text-info me-2"></i>UKS Care</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <nav class="nav flex-column gap-1">
                @if ($currentUser?->role === 'admin')
                    <a class="nav-link text-white {{ request()->routeIs('dashboard') ? 'bg-success rounded' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                @endif
                <a class="nav-link text-white {{ request()->routeIs('kunjungan.*') ? 'bg-success rounded' : '' }}" href="{{ route('kunjungan.index') }}">Kunjungan UKS</a>
                <a class="nav-link text-white {{ request()->routeIs('siswa.*') ? 'bg-success rounded' : '' }}" href="{{ route('siswa.index') }}">Data Siswa</a>
                <a class="nav-link text-white {{ request()->routeIs('obat.*') ? 'bg-success rounded' : '' }}" href="{{ route('obat.index') }}">Data Obat & P3K</a>
            </nav>
        </div>
    </div>

    <!-- Modal Konfirmasi Logout -->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 16px;">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="logoutModalLabel">Konfirmasi Logout</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    Apakah kamu yakin ingin keluar dari akun ini?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger" onclick="document.getElementById('logout-form').submit();">
                        Ya, Logout
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 16px;">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-danger" id="deleteModalLabel">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> Konfirmasi Hapus Data
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-1">Apakah kamu yakin ingin menghapus data berikut?</p>
                    <div class="fw-bold text-dark mt-2" id="deleteItemName">-</div>
                    <small class="text-muted d-block mt-2" id="deleteExtraNote"></small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form id="deleteConfirmForm" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash-fill me-1"></i> Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const deleteModalEl = document.getElementById('deleteModal');
        if (deleteModalEl) {
            deleteModalEl.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const action = button.getAttribute('data-action');
                const itemName = button.getAttribute('data-name') || 'Data ini';
                const extraNote = button.getAttribute('data-note') || 'Tindakan ini tidak dapat dibatalkan.';

                document.getElementById('deleteConfirmForm').setAttribute('action', action);
                document.getElementById('deleteItemName').textContent = itemName;
                document.getElementById('deleteExtraNote').textContent = extraNote;
            });
        }
    </script>
</body>
</html>