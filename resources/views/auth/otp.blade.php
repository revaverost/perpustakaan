<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP - SIPERPUS</title>

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Tema Kustom SIPERPUS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <style>
        body {
            background-color: #F8FAFC;
            color: #111E36;
        }
        .otp-card {
            border: 1px solid rgba(17, 30, 54, 0.08);
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(17, 30, 54, 0.08);
            overflow: hidden;
        }
        .otp-header {
            background: linear-gradient(135deg, #111E36, #1F3E6E);
            border-bottom: none;
        }
        .otp-input {
            font-size: 1.5rem;
            letter-spacing: .5rem;
            text-align: center;
            font-weight: 700;
            color: #111E36;
            min-height: 52px;
            border-color: #CBD5E1;
        }
        .otp-input:focus {
            border-color: #1F3E6E;
            box-shadow: 0 0 0 0.2rem rgba(31, 62, 110, 0.18);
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
        .alert-siperpus-info {
            background-color: rgba(31, 62, 110, 0.08);
            border-color: rgba(31, 62, 110, 0.2);
            color: #111E36;
        }
        .alert-siperpus-success {
            background-color: rgba(21, 107, 102, 0.1);
            border-color: rgba(21, 107, 102, 0.25);
            color: #0F524E;
        }
        .link-siperpus {
            color: #1F3E6E;
            font-weight: 600;
        }
        .link-siperpus:hover:not(:disabled) {
            color: #111E36;
        }
        .link-siperpus:disabled {
            color: #5E6D82;
        }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card otp-card">
                    <div class="card-header otp-header text-white text-center py-4">
                        <div class="mb-2">
                            <i class="bi bi-shield-lock fs-2"></i>
                        </div>
                        <h4 class="mb-1 fw-bold">Verifikasi OTP</h4>
                        <p class="mb-0 small text-white-50">SIPERPUS - Sistem Informasi Perpustakaan</p>
                    </div>
                    <div class="card-body p-4 bg-white">

                        @if(session('info'))
                            <div class="alert alert-siperpus-info py-2 small">
                                <i class="bi bi-info-circle me-1"></i> {{ session('info') }}
                            </div>
                        @endif

                        @if(session('success'))
                            <div class="alert alert-siperpus-success py-2 small">
                                <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                            </div>
                        @endif

                        <p class="small mb-3" style="color: #5E6D82;">
                            Kode <strong style="color: #111E36;">{{ (int) config('otp.length', 6) }} digit</strong> telah dikirim ke
                            <strong style="color: #111E36;">{{ $email }}</strong>. Periksa inbox atau folder spam email Anda.
                        </p>

                        @if($expiresAt)
                            <p class="small mb-3" style="color: #5E6D82;">
                                Kode berlaku sampai
                                <strong style="color: #9B1C1C;">{{ \Illuminate\Support\Carbon::parse($expiresAt)->timezone(config('app.timezone'))->format('H:i') }}</strong>.
                            </p>
                        @endif

                        <form action="{{ route('login.otp.verify') }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label for="code" class="form-label fw-semibold" style="color: #111E36;">Kode OTP</label>
                                <input type="text" name="code" id="code"
                                       class="form-control otp-input @error('code') is-invalid @enderror"
                                       placeholder="000000"
                                       maxlength="{{ (int) config('otp.length', 6) }}"
                                       inputmode="numeric" autocomplete="one-time-code" required autofocus>
                                @error('code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-siperpus w-100 py-2 fw-bold">
                                <i class="bi bi-shield-check me-1"></i> Verifikasi &amp; Masuk
                            </button>
                        </form>

                        <div class="text-center mt-3">
                            <form action="{{ route('login.otp.resend') }}" method="POST" id="resendForm" class="d-inline">
                                @csrf
                                <button type="submit" id="resendButton" class="btn btn-link btn-sm text-decoration-none link-siperpus p-0"
                                        @if($secondsUntilResend > 0) disabled @endif>
                                    Kirim ulang kode
                                </button>
                            </form>
                            <span id="resendCountdown" class="small" style="color: #5E6D82;"></span>
                        </div>
                    </div>
                    <div class="card-footer bg-light text-center py-3 border-top">
                        <a href="{{ route('login') }}" class="small text-decoration-none" style="color: #5E6D82;">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke halaman login
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            var seconds = {{ (int) $secondsUntilResend }};
            var button = document.getElementById('resendButton');
            var label = document.getElementById('resendCountdown');

            function tick() {
                if (seconds <= 0) {
                    button.disabled = false;
                    label.textContent = '';
                    return;
                }
                button.disabled = true;
                label.textContent = '(' + seconds + ' detik)';
                seconds--;
                setTimeout(tick, 1000);
            }

            tick();
        })();
    </script>
</body>
</html>