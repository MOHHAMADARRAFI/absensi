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
@endsection
