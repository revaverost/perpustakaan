<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'SIPERPUS - Sistem Informasi Perpustakaan' }}</title>

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Toastify CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <!-- Tema Kustom SIPERPUS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    
    <style>
        body {
            background-color: #F8FAFC;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-siperpus {
            background-color: #111E36 !important;
        }
        .navbar-siperpus .nav-link {
            color: rgba(255, 255, 255, 0.85) !important;
        }
        .navbar-siperpus .nav-link:hover,
        .navbar-siperpus .nav-link.active {
            color: #FFFFFF !important;
            font-weight: 600;
        }
        main {
            flex: 1;
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .nav-link.active {
            font-weight: 600;
            color: #FFFFFF !important;
        }
        .form-label { margin-bottom: .4rem; }
        .form-control, .form-select { min-height: 42px; }
        .invalid-feedback { display: block; }
        .form-text { font-size: .8rem; }
        @media (max-width: 576px) {
            .card-body { padding: 1rem; }
            .form-actions { flex-direction: column-reverse; gap: .75rem; }
            .form-actions .btn { width: 100%; }
        }
        
        .pagination {
            --bs-pagination-color: #1F3E6E;
            --bs-pagination-hover-color: #111E36;
            --bs-pagination-hover-bg: rgba(31, 62, 110, 0.08);
            --bs-pagination-focus-color: #111E36;
            --bs-pagination-focus-box-shadow: 0 0 0 0.2rem rgba(31, 62, 110, 0.18);
            --bs-pagination-active-color: #FFFFFF;
            --bs-pagination-active-bg: #1F3E6E;
            --bs-pagination-active-border-color: #1F3E6E;
        }
    </style>
</head>
<body>

    <!-- NAVBAR UTAMA (Deep Navy #111E36) -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-siperpus shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
                <i class="bi bi-book-half fs-4"></i> SIPERPUS
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                @auth
                    <!-- MENU NAVIGASI UTAMA -->
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard
                            </a>
                        </li>

                        {{-- MASTER BUKU (KHUSUS PUSTAKAWAN) --}}
                        @if(Auth::user()->role === 'Pustakawan')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('buku.*') ? 'active' : '' }}" href="{{ route('buku.index') }}">
                                    <i class="bi bi-book me-1"></i> Buku
                                </a>
                            </li>
                        @endif

                        {{-- TRANSAKSI --}}
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}" href="{{ route('peminjaman.index') }}">
                                <i class="bi bi-journal-arrow-up me-1"></i> Peminjaman
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pengembalian.*') ? 'active' : '' }}" href="{{ route('pengembalian.index') }}">
                                <i class="bi bi-journal-arrow-down me-1"></i> Pengembalian
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('denda.*') ? 'active' : '' }}" href="{{ route('denda.index') }}">
                                <i class="bi bi-cash-coin me-1"></i> Denda &amp; Pelunasan
                            </a>
                        </li>

                        {{-- KELOLA ANGGOTA & PETUGAS (KHUSUS ADMIN) --}}
                        @if(Auth::user()->role === 'Admin')
                            <li class="nav-item border-start border-secondary ms-lg-2 ps-lg-2">
                                <a class="nav-link {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}" href="{{ route('mahasiswa.index') }}">
                                    <i class="bi bi-people me-1"></i> Mahasiswa
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('user.*') ? 'active' : '' }}" href="{{ route('user.index') }}">
                                    <i class="bi bi-person-gear me-1"></i> Kelola Petugas
                                </a>
                            </li>
                        @endif
                    </ul>

                    <!-- INFORMASI USER & LOGOUT -->
                    <div class="d-flex align-items-center gap-3">
                        <div class="text-white text-end d-none d-sm-block">
                            <div class="fw-bold small">{{ Auth::user()->nama }}</div>
                            <div class="text-white-50" style="font-size: 0.75rem;">
                                NIP: {{ Auth::user()->nip }} ({{ Auth::user()->role }})
                            </div>
                        </div>

                        <!-- TOMBOL PROFIL -->
                        <a href="{{ route('profile.edit') }}" class="btn btn-outline-light btn-sm d-flex align-items-center gap-1" title="Profil & Password">
                            <i class="bi bi-person-circle"></i> Profil
                        </a>

                        <!-- TOMBOL LOGOUT (Deep Crimson #9B1C1C) -->
                        <button type="button" class="btn btn-sm text-white d-flex align-items-center gap-1 fw-semibold" style="background-color: #9B1C1C; border-color: #9B1C1C;" data-bs-toggle="modal" data-bs-target="#logoutModal">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- CONTENT BODY CONTAINER -->
    <main class="py-4">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-top py-3 text-center small mt-auto" style="color: #5E6D82;">
        <div class="container">
            &copy; {{ date('Y') }} <strong style="color: #111E36;">SIPERPUS</strong> — Sistem Informasi Perpustakaan Kampus
        </div>
    </footer>

    <!-- MODAL KONFIRMASI LOGOUT -->
    @auth
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow overflow-hidden">
                <div class="modal-header text-white py-2" style="background-color: #9B1C1C;">
                    <h6 class="modal-title fw-bold" id="logoutModalLabel"><i class="bi bi-exclamation-circle me-1"></i> Konfirmasi Logout</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center py-3" style="color: #111E36;">
                    Apakah Anda yakin ingin keluar dari sistem?
                </div>
                <div class="modal-footer justify-content-center py-2 bg-light">
                    <button type="button" class="btn btn-sm text-white" style="background-color: #5E6D82;" data-bs-dismiss="modal">Batal</button>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm text-white px-3 fw-semibold" style="background-color: #9B1C1C;">Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endauth

    <!-- MODAL KONFIRMASI HAPUS -->
    <div class="modal fade" id="modalKonfirmasiHapus" tabindex="-1" aria-labelledby="modalKonfirmasiHapusLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow overflow-hidden">
                <div class="modal-header text-white py-2" style="background-color: #9B1C1C;">
                    <h6 class="modal-title fw-bold" id="modalKonfirmasiHapusLabel"><i class="bi bi-trash3 me-2"></i>Konfirmasi Hapus</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body text-center py-4" id="pesanKonfirmasiHapus" style="color: #111E36;">Data yang dipilih akan dihapus.</div>
                <div class="modal-footer justify-content-center py-2 bg-light">
                    <button type="button" class="btn btn-sm text-white" style="background-color: #5E6D82;" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-sm text-white px-3 fw-semibold" id="btnKonfirmasiHapus" style="background-color: #9B1C1C;"><i class="bi bi-trash3 me-1"></i>Hapus</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script>
        function showToast(message, type = 'info') {
            const styles = {
                success: { background: 'linear-gradient(135deg, #156B66, #0F524E)', icon: '✓' },
                error:   { background: 'linear-gradient(135deg, #9B1C1C, #7F1D1D)', icon: '!' },
                info:    { background: 'linear-gradient(135deg, #1F3E6E, #111E36)', icon: 'i' }
            };
            const style = styles[type] || styles.info;
            Toastify({
                text: `${style.icon}  ${message}`,
                duration: 4500,
                close: true,
                gravity: 'top',
                position: 'right',
                stopOnFocus: true,
                style: { background: style.background, borderRadius: '10px', boxShadow: '0 8px 24px rgba(17, 30, 54, 0.2)' }
            }).showToast();
        }
        @if(session('success')) showToast(@json(session('success')), 'success'); @endif
        @if(session('error')) showToast(@json(session('error')), 'error'); @endif
        @if(session('info')) showToast(@json(session('info')), 'info'); @endif

        document.querySelectorAll('.form-hapus, .form-konfirmasi').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                document.getElementById('pesanKonfirmasiHapus').textContent = form.dataset.pesan || 'Data yang dipilih akan dihapus.';
                document.getElementById('modalKonfirmasiHapusLabel').innerHTML = '<i class="bi bi-exclamation-circle me-2"></i>Konfirmasi ' + (form.dataset.aksi || 'Hapus');
                document.getElementById('btnKonfirmasiHapus').innerHTML = '<i class="bi bi-check-circle me-1"></i>' + (form.dataset.aksi || 'Hapus');
                const modalElement = document.getElementById('modalKonfirmasiHapus');
                const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
                document.getElementById('btnKonfirmasiHapus').onclick = function () {
                    modal.hide();
                    form.submit();
                };
                modal.show();
            });
        });
    </script>
    @stack('scripts')
</body>
</html>