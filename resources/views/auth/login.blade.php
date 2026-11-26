@extends('layouts.app')

@section('title', 'Login - SIAP PKL')

@section('content')
<div class="auth-container">
    <!-- Main Content Flow (Unified Header + Form Card + Footer) -->
    <div class="auth-content">
        
        <!-- Header Branding (Unified above card) -->
        <header class="auth-header text-center">
            <div class="brand-title">
                <i class="ph ph-graduation-cap brand-icon"></i>
                <span>SIAP PKL</span>
            </div>
            <p class="brand-subtitle">Sistem Informasi Absensi & Penilaian PKL</p>
            <div class="header-line"></div>
        </header>

        <!-- Login Card -->
        <div class="login-card-wrapper">
            <div class="login-card">
                <!-- Top Badge Icon -->
                <div class="card-badge-wrap">
                    <div class="card-badge">
                        <img src="{{ asset('img/logo-karawang.png') }}" alt="Logo Kabupaten Karawang" class="badge-logo">
                    </div>
                </div>

                <!-- Card Heading -->
                <div class="card-header-text text-center">
                    <h1 class="welcome-title">Selamat Datang! <span class="wave-hand">👋</span></h1>
                    <p class="welcome-desc">Masuk untuk melanjutkan aktivitas PKL - mu</p>
                    <div class="green-divider"></div>
                </div>

                <!-- Flash Alerts -->
                @if(session('success'))
                    <div class="alert-box alert-box-success">
                        <i class="ph ph-check-circle"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert-box alert-box-error">
                        <i class="ph ph-warning-circle"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}" class="login-form">
                    @csrf
                    
                    <!-- Input Email/NIS/NIM -->
                    <div class="form-group mb-3">
                        <label for="login" class="form-label-custom">
                            <i class="ph ph-envelope-simple label-icon"></i>
                            <span>Email atau NIS/NIM</span>
                        </label>
                        <div class="input-field-wrapper">
                            <i class="ph ph-envelope-simple input-left-icon"></i>
                            <input type="text" id="login" name="login" 
                                placeholder="Masukkan Email atau NIS/NIM" 
                                required autofocus value="{{ old('login') }}" 
                                class="form-control-custom @error('login') is-invalid @enderror">
                        </div>
                        @error('login')
                            <div class="field-error">
                                <i class="ph ph-warning-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Input Password -->
                    <div class="form-group mb-2">
                        <label for="password" class="form-label-custom">
                            <i class="ph ph-lock-key label-icon"></i>
                            <span>Password</span>
                        </label>
                        <div class="input-field-wrapper">
                            <i class="ph ph-lock-key input-left-icon"></i>
                            <input type="password" id="password" name="password" 
                                placeholder="Masukkan Password" 
                                required 
                                class="form-control-custom form-control-pwd @error('password') is-invalid @enderror">
                            <button type="button" id="togglePassword" class="btn-toggle-pwd" aria-label="Tampilkan atau sembunyikan password">
                                <i class="ph ph-eye-slash" id="toggleIcon"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="field-error">
                                <i class="ph ph-warning-circle"></i> {{ $message }}
                            </div>
                        @enderror
                        <div class="forgot-wrapper text-right">
                            <a href="{{ route('forgot-password') }}" class="forgot-link">Lupa password?</a>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-submit-primary">
                        <i class="ph ph-sign-in"></i>
                        <span>Masuk Sekarang</span>
                    </button>

                    <!-- Register Link -->
                    <div class="register-section text-center">
                        <p class="register-text">Belum punya akun PKL?</p>
                        <a href="{{ route('register') }}" class="btn-register-outline">
                            <i class="ph ph-user-plus"></i>
                            <span>Daftar sekarang</span>
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Footer -->
        <footer class="auth-footer text-center">
            &copy; 2026 Kecamatan Cikampek. Dibuat untuk Pelajar PKL.
        </footer>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');
        
        if (toggleBtn && passwordInput && toggleIcon) {
            toggleBtn.addEventListener('click', function (e) {
                e.preventDefault();
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    toggleIcon.classList.remove('ph-eye-slash');
                    toggleIcon.classList.add('ph-eye');
                } else {
                    passwordInput.type = 'password';
                    toggleIcon.classList.remove('ph-eye');
                    toggleIcon.classList.add('ph-eye-slash');
                }
            });
        }
    });
</script>

<style>
    /* Full Page Auth Container with latar-bg-new.png */
    .auth-container {
        position: relative;
        min-height: 100vh;
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background-color: #032A1C;
        background-image: url('{{ asset('img/latar-bg-new.png') }}');
        background-position: center center;
        background-repeat: no-repeat;
        background-size: cover;
        background-attachment: fixed;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        padding: 2.5rem 1rem;
        box-sizing: border-box;
    }

    /* Content Wrapper: Unites Header and Form Card together */
    .auth-content {
        position: relative;
        z-index: 10;
        width: 100%;
        max-width: 440px;
        display: flex;
        flex-direction: column;
        align-items: center;
        margin: auto;
    }

    /* Header Section */
    .auth-header {
        margin-bottom: 0.85rem;
        text-align: center;
        width: 100%;
    }
    .brand-title {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.65rem;
        color: #FFFFFF;
        font-size: 2.15rem;
        font-weight: 800;
        letter-spacing: -0.5px;
        line-height: 1.2;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }
    .brand-icon {
        font-size: 2.4rem;
        color: #FFFFFF;
        filter: drop-shadow(0 2px 8px rgba(0, 0, 0, 0.2));
    }
    .brand-subtitle {
        color: rgba(255, 255, 255, 0.95);
        font-size: 0.95rem;
        font-weight: 500;
        margin-top: 0.35rem;
        margin-bottom: 0;
        letter-spacing: 0.1px;
        text-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
    }
    .header-line {
        width: 72px;
        height: 3.5px;
        background: #10B981;
        border-radius: 9999px;
        margin: 0.75rem auto 1.25rem auto;
        box-shadow: 0 0 12px rgba(16, 185, 129, 0.5);
    }

    /* Card */
    .login-card-wrapper {
        width: 100%;
    }
    .login-card {
        background: #FFFFFF;
        border-radius: 26px;
        padding: 2.25rem 2.25rem;
        box-shadow: 0 25px 55px -12px rgba(2, 44, 34, 0.45), 0 0 35px rgba(16, 185, 129, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(8px);
    }

    /* Top Badge Icon */
    .card-badge-wrap {
        display: flex;
        justify-content: center;
        margin-bottom: 1rem;
    }
    .card-badge {
        width: 58px;
        height: 58px;
        border-radius: 18px;
        background: #FFFFFF;
        border: 1.5px solid #A7F3D0;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.15);
        padding: 7px;
        box-sizing: border-box;
    }
    .badge-logo {
        width: 38px;
        height: 38px;
        object-fit: contain;
        display: block;
    }

    /* Card Header Text */
    .card-header-text {
        text-align: center;
    }
    .welcome-title {
        color: #0F172A;
        font-size: 1.45rem;
        font-weight: 800;
        letter-spacing: -0.3px;
        margin-bottom: 0.25rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
    }
    .welcome-desc {
        color: #64748B;
        font-size: 0.875rem;
        margin-bottom: 0.65rem;
        font-weight: 400;
    }
    .green-divider {
        width: 44px;
        height: 3px;
        background: #10B981;
        border-radius: 9999px;
        margin: 0 auto 1.5rem auto;
    }

    /* Alerts */
    .alert-box {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.75rem 1rem;
        border-radius: 12px;
        font-size: 0.85rem;
        margin-bottom: 1.25rem;
        line-height: 1.4;
    }
    .alert-box i {
        font-size: 1.25rem;
        flex-shrink: 0;
    }
    .alert-box-success {
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #065F46;
    }
    .alert-box-error {
        background: #FEF2F2;
        border: 1px solid #FECACA;
        color: #991B1B;
    }

    /* Form Elements */
    .form-label-custom {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        font-size: 0.875rem;
        font-weight: 700;
        color: #1E293B;
        margin-bottom: 0.5rem;
    }
    .label-icon {
        color: #059669;
        font-size: 1.15rem;
    }
    .input-field-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }
    .input-left-icon {
        position: absolute;
        left: 1.1rem;
        color: #059669;
        font-size: 1.25rem;
        pointer-events: none;
        z-index: 2;
    }
    .form-control-custom {
        width: 100%;
        padding: 0.875rem 1.1rem 0.875rem 3.1rem;
        border-radius: 14px;
        border: 1.5px solid #E2E8F0;
        background: #F8FAFC;
        color: #0F172A;
        font-size: 0.925rem;
        font-family: inherit;
        outline: none;
        transition: all 0.25s ease;
        box-sizing: border-box;
        line-height: 1.4;
    }
    .form-control-custom::placeholder {
        color: #94A3B8;
        font-size: 0.9rem;
    }
    .form-control-custom:focus {
        background: #FFFFFF;
        border-color: #10B981;
        box-shadow: 0 0 0 3.5px rgba(16, 185, 129, 0.16);
    }
    .form-control-custom.is-invalid {
        border-color: #EF4444;
        background: #FFFBFB;
    }
    .form-control-pwd {
        padding-right: 3.2rem;
    }
    .btn-toggle-pwd {
        position: absolute;
        right: 0.85rem;
        top: 50%;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        padding: 0.35rem;
        color: #94A3B8;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        border-radius: 8px;
        transition: color 0.2s;
        z-index: 3;
    }
    .btn-toggle-pwd:hover {
        color: #059669;
    }
    .field-error {
        color: #DC2626;
        font-size: 0.8rem;
        margin-top: 0.35rem;
        display: flex;
        align-items: center;
        gap: 0.35rem;
        font-weight: 500;
    }
    .forgot-wrapper {
        text-align: right;
        margin-top: 0.5rem;
        margin-bottom: 0.5rem;
    }
    .forgot-link {
        color: #059669;
        font-size: 0.825rem;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.2s;
    }
    .forgot-link:hover {
        color: #047857;
        text-decoration: underline;
    }

    /* Primary Submit Button */
    .btn-submit-primary {
        width: 100%;
        background: linear-gradient(135deg, #10B981 0%, #059669 100%);
        color: #FFFFFF;
        padding: 0.95rem 1.5rem;
        border-radius: 9999px;
        font-size: 1rem;
        font-weight: 700;
        border: none;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 0.6rem;
        cursor: pointer;
        box-shadow: 0 10px 22px rgba(16, 185, 129, 0.38);
        transition: all 0.25s ease;
        margin-top: 1.25rem;
        letter-spacing: 0.2px;
    }
    .btn-submit-primary i {
        font-size: 1.3rem;
    }
    .btn-submit-primary:hover {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        transform: translateY(-2px);
        box-shadow: 0 14px 26px rgba(16, 185, 129, 0.45);
    }
    .btn-submit-primary:active {
        transform: translateY(0);
        box-shadow: 0 6px 14px rgba(16, 185, 129, 0.3);
    }

    /* Register Section */
    .register-section {
        margin-top: 1.5rem;
        padding-top: 0.5rem;
    }
    .register-text {
        color: #64748B;
        font-size: 0.875rem;
        margin-bottom: 0.75rem;
        font-weight: 500;
    }
    .btn-register-outline {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        width: auto;
        min-width: 180px;
        padding: 0.65rem 1.5rem;
        border-radius: 9999px;
        border: 1.5px solid #10B981;
        background: #FFFFFF;
        color: #059669;
        font-size: 0.9rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.25s ease;
    }
    .btn-register-outline i {
        font-size: 1.15rem;
    }
    .btn-register-outline:hover {
        background: #ECFDF5;
        border-color: #059669;
        color: #047857;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15);
    }

    /* Footer */
    .auth-footer {
        margin-top: 1.75rem;
        color: rgba(255, 255, 255, 0.85);
        font-size: 0.825rem;
        letter-spacing: 0.2px;
        text-align: center;
        font-weight: 400;
        text-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
    }

    /* Responsive Adjustments */
    @media (max-width: 576px) {
        .auth-container {
            padding: 1.5rem 1rem 2rem 1rem;
            justify-content: flex-start;
        }
        .brand-title {
            font-size: 1.75rem;
        }
        .brand-icon {
            font-size: 2rem;
        }
        .brand-subtitle {
            font-size: 0.85rem;
        }
        .header-line {
            margin-bottom: 1rem;
        }
        .login-card {
            padding: 1.75rem 1.25rem;
            border-radius: 22px;
        }
        .welcome-title {
            font-size: 1.3rem;
        }
        .form-control-custom {
            padding-top: 0.8rem;
            padding-bottom: 0.8rem;
            font-size: 0.875rem;
        }
        .btn-submit-primary {
            padding: 0.875rem 1.25rem;
            font-size: 0.95rem;
        }
        .btn-register-outline {
            width: 100%;
            box-sizing: border-box;
        }
        .auth-footer {
            margin-top: 1.5rem;
            font-size: 0.775rem;
        }
    }
</style>
@endsection
