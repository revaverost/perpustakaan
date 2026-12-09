<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Petugas Perpustakaan - SIPERPUS</title>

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
            color: #111E36;
        }
        .login-card {
            border: 1px solid rgba(17, 30, 54, 0.08);
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(17, 30, 54, 0.08);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #111E36, #1F3E6E);
            border-bottom: none;
        }
        .form-label {
            color: #111E36;
            font-size: 0.9rem;
        }
        .form-control {
            min-height: 44px;
            border-color: #CBD5E1;
        }
        .form-control:focus {
            border-color: #1F3E6E;
            box-shadow: 0 0 0 0.2rem rgba(31, 62, 110, 0.18);
        }
        .form-check-input:checked {
            background-color: #1F3E6E;
            border-color: #1F3E6E;
        }
        .btn-siperpus {
            background-color: #1F3E6E;
            border-color: #1F3E6E;
            color: #FFFFFF;
            transition: background-color 0.2s ease;
        }
        .btn-siperpus:hover,
        .btn-siperpus:focus {
            background-color: #172F54;
            border-color: #172F54;
            color: #FFFFFF;
        }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card login-card">
                    <div class="card-header login-header text-white text-center py-4">
                        <div class="mb-2">
                            <i class="bi bi-book-half fs-2"></i>
                        </div>
                        <h4 class="mb-1 fw-bold tracking-wide">SIPERPUS</h4>
                        <p class="mb-0 small text-white-50">Sistem Informasi Perpustakaan Kampus</p>
                    </div>
                    <div class="card-body p-4 bg-white">

                        <form action="{{ route('login') }}" method="POST">
                            @csrf

                            {{-- Input Email --}}
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" id="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       placeholder="nama@gmail.com" 
                                       value="{{ old('email') }}" 
                                       required autofocus>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Input Password --}}
                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">Password</label>
                                <input type="password" name="password" id="password" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       placeholder="Masukkan password" 
                                       required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Remember Me --}}
                            <div class="mb-4 form-check">
                                <input type="checkbox" name="remember" id="remember" class="form-check-input">
                                <label class="form-check-label small" style="color: #5E6D82;" for="remember">Ingat Saya</label>
                            </div>

                            {{-- Tombol Submit --}}
                            <button type="submit" class="btn btn-siperpus w-100 py-2 fw-bold">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Aplikasi
                            </button>
                        </form>
                    </div>
                    <div class="card-footer bg-light text-center py-3 border-top">
                        <small style="color: #5E6D82;">Akses Khusus Admin &amp; Pustakawan</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    @if(session('success'))
    <script>
        Toastify({
            text: '✓  {{ addslashes(session('success')) }}',
            duration: 4500,
            close: true,
            gravity: 'top',
            position: 'right',
            style: { background: 'linear-gradient(135deg, #156B66, #0F524E)', borderRadius: '10px', boxShadow: '0 8px 24px rgba(17, 30, 54, 0.2)' }
        }).showToast();
    </script>
    @endif
    @if(session('error'))
    <script>
        Toastify({
            text: '!  {{ addslashes(session('error')) }}',
            duration: 4500,
            close: true,
            gravity: 'top',
            position: 'right',
            style: { background: 'linear-gradient(135deg, #9B1C1C, #7F1D1D)', borderRadius: '10px', boxShadow: '0 8px 24px rgba(17, 30, 54, 0.2)' }
        }).showToast();
    </script>
    @endif
</body>
</html>