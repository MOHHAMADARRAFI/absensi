@extends('layouts.app')

@section('title', 'Pengaturan - Peserta SIAP PKL')

@section('content')
<div class="student-dashboard">
    {{-- Sidebar --}}
    @include('peserta.partials.sidebar')

    {{-- Main Content --}}
    <div class="student-main">
        <div class="student-topbar">
            <div style="display: flex; align-items: center;">
                <button class="mobile-menu-toggle" onclick="toggleSidebar()">
                    <i class="ph ph-list"></i>
                </button>
                <div>
                    <div class="student-eyebrow">Pengaturan</div>
                    <h1>Pengaturan Akun</h1>
                </div>
            </div>
        </div>

        <div class="student-content" style="max-width: 600px;">
            
            @if(session('success'))
                <div class="alert-success mb-4">
                    <i class="ph ph-check-circle" style="font-size: 1.25rem;"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
            <div class="alert-danger mb-4">
                <ul style="margin: 0; padding-left: 1.5rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Ganti Password -->
            <div class="modern-card">
                <div style="margin-bottom: 1.5rem; border-bottom: 1px solid rgba(255, 255, 255, 0.16); padding-bottom: 1rem;">
                    <h3 style="font-size: 1.1rem; font-weight: 700; color: var(--mint); margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="ph ph-lock-key"></i> Ubah Password
                    </h3>
                    <p style="font-size: 0.875rem; color: var(--text-muted); margin: 0.25rem 0 0 0;">Pastikan akun Anda menggunakan password yang kuat.</p>
                </div>

                <form action="{{ route('peserta.update_password') }}" method="POST">
                    @csrf

                    <div class="form-group mb-4">
                        <label class="form-label">Password Saat Ini</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>

                    <div class="form-group mb-4">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="new_password" class="form-control" required>
                    </div>

                    <div class="form-group mb-4">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" name="new_password_confirmation" class="form-control" required>
                    </div>

                    <div class="d-flex justify-end pt-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="ph ph-key"></i> Ubah Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
