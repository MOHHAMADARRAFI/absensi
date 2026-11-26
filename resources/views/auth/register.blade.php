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

    /* Content Wrapper */
    .auth-content {
        position: relative;
        z-index: 10;
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        margin: auto;
    }
    .auth-content-register {
        max-width: 660px;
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
    .register-card-wrapper {
        width: 100%;
    }
    .register-card {
        background: #FFFFFF;
        border-radius: 26px;
        padding: 2.5rem 2.25rem;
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

    /* Form Grid */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.15rem 1.25rem;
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
        font-size: 0.85rem;
        font-weight: 700;
        color: #1E293B;
        margin-bottom: 0.45rem;
    }
    .label-icon {
        color: #059669;
        font-size: 1.1rem;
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
        font-size: 1.2rem;
        pointer-events: none;
        z-index: 2;
    }
    .form-control-custom {
        width: 100%;
        padding: 0.8rem 1rem 0.8rem 3rem;
        border-radius: 14px;
        border: 1.5px solid #E2E8F0;
        background: #F8FAFC;
        color: #0F172A;
        font-size: 0.9rem;
        font-family: inherit;
        outline: none;
        transition: all 0.25s ease;
        box-sizing: border-box;
        line-height: 1.4;
    }
    .form-control-custom::placeholder {
        color: #94A3B8;
        font-size: 0.875rem;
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
    .form-select-custom {
        appearance: none;
        cursor: pointer;
        padding-right: 2.5rem;
    }
    .select-caret-icon {
        position: absolute;
        right: 1.1rem;
        color: #059669;
        font-size: 1.1rem;
        pointer-events: none;
    }
    .form-control-pwd {
        padding-right: 3rem;
    }
    .btn-toggle-pwd {
        position: absolute;
        right: 0.75rem;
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
        font-size: 1.25rem;
        border-radius: 8px;
        transition: color 0.2s;
        z-index: 3;
    }
    .btn-toggle-pwd:hover {
        color: #059669;
    }
    .field-error {
        color: #DC2626;
        font-size: 0.775rem;
        margin-top: 0.3rem;
        display: flex;
        align-items: center;
        gap: 0.3rem;
        font-weight: 500;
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
        margin-top: 1.75rem;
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

    /* Login Link Section */
    .login-section {
        margin-top: 1.5rem;
        padding-top: 0.5rem;
    }
    .login-text {
        color: #64748B;
        font-size: 0.875rem;
        margin-bottom: 0.75rem;
        font-weight: 500;
    }
    .btn-login-outline {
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
    .btn-login-outline i {
        font-size: 1.15rem;
    }
    .btn-login-outline:hover {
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
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        .register-card {
            padding: 2rem 1.5rem;
        }
    }

    @media (max-width: 576px) {
        .auth-container {
            padding: 1.5rem 0.875rem 2rem 0.875rem;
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
        .register-card {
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
        .btn-login-outline {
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
