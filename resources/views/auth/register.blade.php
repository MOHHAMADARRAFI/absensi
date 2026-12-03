@extends('layouts.app')

@section('title', 'Daftar - SIAP PKL')

@section('content')
<div class="auth-container">
    <!-- Main Content Flow (Unified Header + Form Card + Footer) -->
    <div class="auth-content auth-content-register">
        
        <!-- Header Branding (Unified above card) -->
        <header class="auth-header text-center">
            <div class="brand-title">
                <i class="ph ph-graduation-cap brand-icon"></i>
                <span>SIAP PKL</span>
            </div>
            <p class="brand-subtitle">Sistem Informasi Absensi & Penilaian PKL</p>
            <div class="header-line"></div>
        </header>

        <!-- Register Card -->
        <div class="register-card-wrapper">
            <div class="register-card">
                <!-- Top Badge Icon -->
                <div class="card-badge-wrap">
                    <div class="card-badge">
                        <img src="{{ asset('img/logo-karawang.png') }}" alt="Logo Kabupaten Karawang" class="badge-logo">
                    </div>
                </div>

                <!-- Card Heading -->
                <div class="card-header-text text-center">
                    <h1 class="welcome-title">Buat Akun PKL <span class="wave-sparkle">✨</span></h1>
                    <p class="welcome-desc">Daftarkan dirimu untuk mulai menggunakan SIAP PKL.</p>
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

                <!-- Register Form -->
                <form method="POST" action="{{ route('register') }}" class="register-form">
                    @csrf
                    
                    <div class="form-grid">
                        <!-- Input Nama Lengkap -->
                        <div class="form-group">
                            <label for="name" class="form-label-custom">
                                <i class="ph ph-user label-icon"></i>
                                <span>Nama Lengkap</span>
                            </label>
                            <div class="input-field-wrapper">
                                <i class="ph ph-user input-left-icon"></i>
                                <input type="text" id="name" name="name" 
                                    placeholder="Masukkan Nama Lengkap" 
                                    required autofocus value="{{ old('name') }}" 
                                    class="form-control-custom @error('name') is-invalid @enderror">
                            </div>
                            @error('name')
                                <div class="field-error">
                                    <i class="ph ph-warning-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Input NIS/NIM -->
                        <div class="form-group">
                            <label for="nis_nim" class="form-label-custom">
                                <i class="ph ph-identification-card label-icon"></i>
                                <span>NIS / NIM</span>
                            </label>
                            <div class="input-field-wrapper">
                                <i class="ph ph-identification-card input-left-icon"></i>
                                <input type="text" id="nis_nim" name="nis_nim" 
                                    placeholder="Nomor Induk Siswa / Mahasiswa" 
                                    required value="{{ old('nis_nim') }}" 
                                    class="form-control-custom @error('nis_nim') is-invalid @enderror">
                            </div>
                            @error('nis_nim')
                                <div class="field-error">
                                    <i class="ph ph-warning-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Input Email -->
                        <div class="form-group">
                            <label for="email" class="form-label-custom">
                                <i class="ph ph-envelope-simple label-icon"></i>
                                <span>Email Aktif</span>
                            </label>
                            <div class="input-field-wrapper">
                                <i class="ph ph-envelope-simple input-left-icon"></i>
                                <input type="email" id="email" name="email" 
                                    placeholder="contoh@sekolah.sch.id" 
                                    required value="{{ old('email') }}" 
                                    class="form-control-custom @error('email') is-invalid @enderror">
                            </div>
                            @error('email')
                                <div class="field-error">
                                    <i class="ph ph-warning-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Input Asal Sekolah / Kampus -->
                        <div class="form-group">
                            <label for="sekolah_universitas" class="form-label-custom">
                                <i class="ph ph-buildings label-icon"></i>
                                <span>Asal Sekolah / Kampus</span>
                            </label>
                            <div class="input-field-wrapper">
                                <i class="ph ph-buildings input-left-icon"></i>
                                <input type="text" id="sekolah_universitas" name="sekolah_universitas" 
                                    placeholder="Contoh: SMKN 1 Cikampek" 
                                    required value="{{ old('sekolah_universitas') }}" 
                                    class="form-control-custom @error('sekolah_universitas') is-invalid @enderror">
                            </div>
                            @error('sekolah_universitas')
                                <div class="field-error">
                                    <i class="ph ph-warning-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Input Jenis Kelamin -->
                        <div class="form-group">
                            <label for="jenis_kelamin" class="form-label-custom">
                                <i class="ph ph-gender-intersex label-icon"></i>
                                <span>Jenis Kelamin</span>
                            </label>
                            <div class="input-field-wrapper">
                                <i class="ph ph-gender-intersex input-left-icon"></i>
                                <select id="jenis_kelamin" name="jenis_kelamin" required 
                                    class="form-control-custom form-select-custom @error('jenis_kelamin') is-invalid @enderror">
                                    <option value="" disabled {{ old('jenis_kelamin') ? '' : 'selected' }}>Pilih Jenis Kelamin</option>
                                    <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                                <i class="ph ph-caret-down select-caret-icon"></i>
                            </div>
                            @error('jenis_kelamin')
                                <div class="field-error">
                                    <i class="ph ph-warning-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Input Tempat, Tgl Lahir -->
                        <div class="form-group">
                            <label for="tempat_tgl_lahir" class="form-label-custom">
                                <i class="ph ph-calendar-blank label-icon"></i>
                                <span>Tempat, Tgl Lahir</span>
                            </label>
                            <div class="input-field-wrapper">
                                <i class="ph ph-calendar-blank input-left-icon"></i>
                                <input type="text" id="tempat_tgl_lahir" name="tempat_tgl_lahir" 
                                    placeholder="Contoh: Karawang, 10 Mei 2005" 
                                    required value="{{ old('tempat_tgl_lahir') }}" 
                                    class="form-control-custom @error('tempat_tgl_lahir') is-invalid @enderror">
                            </div>
                            @error('tempat_tgl_lahir')
                                <div class="field-error">
                                    <i class="ph ph-warning-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Input Password -->
                        <div class="form-group">
                            <label for="password" class="form-label-custom">
                                <i class="ph ph-lock label-icon"></i>
                                <span>Password</span>
                            </label>
                            <div class="input-field-wrapper">
                                <i class="ph ph-lock input-left-icon"></i>
                                <input type="password" id="password" name="password" 
                                    placeholder="Minimal 8 karakter" 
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
                        </div>

                        <!-- Input Konfirmasi Password -->
                        <div class="form-group">
                            <label for="password_confirmation" class="form-label-custom">
                                <i class="ph ph-lock-key label-icon"></i>
                                <span>Konfirmasi Password</span>
                            </label>
                            <div class="input-field-wrapper">
                                <i class="ph ph-lock-key input-left-icon"></i>
                                <input type="password" id="password_confirmation" name="password_confirmation" 
                                    placeholder="Ulangi Password" 
                                    required 
                                    class="form-control-custom form-control-pwd">
                                <button type="button" id="togglePasswordConf" class="btn-toggle-pwd" aria-label="Tampilkan atau sembunyikan konfirmasi password">
                                    <i class="ph ph-eye-slash" id="toggleIconConf"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-submit-primary">
                        <i class="ph ph-user-plus"></i>
                        <span>Daftar Sekarang</span>
                    </button>

                    <!-- Login Link -->
                    <div class="login-section text-center">
                        <p class="login-text">Sudah punya akun PKL?</p>
                        <a href="{{ route('login') }}" class="btn-login-outline">
                            <i class="ph ph-sign-in"></i>
                            <span>Masuk sekarang</span>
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

        // Toggle Password Confirmation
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
