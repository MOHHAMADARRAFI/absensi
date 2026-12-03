@extends('layouts.app')

@section('title', 'Lupa Password - SIAP PKL')

@section('content')
<div class="auth-container">
    <!-- Main Content Flow (Unified Header + Form Card + Footer) -->
    <div class="auth-content">
        
        <!-- Header Branding (Unified above card) -->
        <header class="auth-header text-center">
            <h1 class="visually-hidden">Lupa Password - SIAP PKL</h1>
            <div class="brand-logo-wrap">
                <img src="{{ asset('img/logo-SIAP.png') }}" alt="SIAP PKL - Sistem Informasi Absensi & Penilaian PKL" class="header-logo-siap">
            </div>
        </header>

        <!-- Forgot Password Card -->
        <div class="login-card-wrapper">
            <div class="login-card">
                <!-- Top Badge Icon with Logo Karawang -->
                <div class="card-badge-wrap">
                    <div class="card-badge">
                        <img src="{{ asset('img/logo-karawang.png') }}" alt="Logo Kabupaten Karawang" class="badge-logo">
                    </div>
                </div>

                <!-- Card Heading -->
                <div class="card-header-text text-center">
                    <h2 class="welcome-title">Reset Password <span class="wave-hand">🔐</span></h2>
                    <p class="welcome-desc">Masukkan data untuk mengatur ulang password akunmu</p>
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

                <!-- Reset Form -->
                <form method="POST" action="{{ route('forgot-password.process') }}" class="login-form">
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

                    <!-- Input Password Baru -->
                    <div class="form-group mb-3">
                        <label for="password" class="form-label-custom">
                            <i class="ph ph-lock label-icon"></i>
                            <span>Password Baru</span>
                        </label>
                        <div class="input-field-wrapper">
                            <i class="ph ph-lock input-left-icon"></i>
                            <input type="password" id="password" name="password" 
                                placeholder="Masukkan Password Baru (min. 8 karakter)" 
                                required 
                                class="form-control-custom form-control-pwd @error('password') is-invalid @enderror">
                            <button type="button" id="togglePassword" class="btn-toggle-pwd" aria-label="Tampilkan atau sembunyikan password baru">
                                <i class="ph ph-eye-slash" id="toggleIcon"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="field-error">
                                <i class="ph ph-warning-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Input Konfirmasi Password Baru -->
                    <div class="form-group mb-3">
                        <label for="password_confirmation" class="form-label-custom">
                            <i class="ph ph-lock-key label-icon"></i>
                            <span>Konfirmasi Password Baru</span>
                        </label>
                        <div class="input-field-wrapper">
                            <i class="ph ph-lock-key input-left-icon"></i>
                            <input type="password" id="password_confirmation" name="password_confirmation" 
                                placeholder="Ulangi Password Baru" 
                                required 
                                class="form-control-custom form-control-pwd">
                            <button type="button" id="togglePasswordConf" class="btn-toggle-pwd" aria-label="Tampilkan atau sembunyikan konfirmasi password baru">
                                <i class="ph ph-eye-slash" id="toggleIconConf"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-submit-primary">
                        <i class="ph ph-check-circle"></i>
                        <span>Simpan Password Baru</span>
                    </button>

                    <!-- Back to Login Link -->
                    <div class="register-section text-center">
                        <p class="register-text">Ingat password Anda?</p>
                        <a href="{{ route('login') }}" class="btn-register-outline">
                            <i class="ph ph-arrow-left"></i>
                            <span>Kembali ke Login</span>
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
        // Toggle Password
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

        <!-- Toggle Password Confirmation -->
        const toggleBtnConf = document.getElementById('togglePasswordConf');
        const passwordInputConf = document.getElementById('password_confirmation');
        const toggleIconConf = document.getElementById('toggleIconConf');
        
        if (toggleBtnConf && passwordInputConf && toggleIconConf) {
            toggleBtnConf.addEventListener('click', function (e) {
                e.preventDefault();
                if (passwordInputConf.type === 'password') {
                    passwordInputConf.type = 'text';
                    toggleIconConf.classList.remove('ph-eye-slash');
                    toggleIconConf.classList.add('ph-eye');
                } else {
                    passwordInputConf.type = 'password';
                    toggleIconConf.classList.remove('ph-eye');
                    toggleIconConf.classList.add('ph-eye-slash');
                }
            });
        }
    });
</script>
@endsection
