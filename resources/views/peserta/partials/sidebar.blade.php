<div class="student-sidebar">
    <div class="student-brand" style="display: flex; justify-content: space-between; align-items: center;">
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <div class="student-brand-mark" style="background: transparent; padding: 0; box-shadow: none;">
                <img src="{{ asset('img/logo-karawang.png') }}" alt="Logo Karawang" style="width: 36px; height: auto;">
            </div>
            <div>
                <strong>SIAP PKL</strong>
                <span>Kec. Cikampek</span>
            </div>
        </div>
        <button class="mobile-menu-toggle d-lg-none" onclick="toggleSidebar()" style="color: white; background: none; border: none; font-size: 1.25rem; cursor: pointer;">
            <i class="ph ph-x"></i>
        </button>
    </div>

    <nav class="student-nav">
        {{-- Kategori: Menu Utama --}}
        <div class="student-nav-group">
            <div class="student-nav-caption">Menu Utama</div>
            <a href="{{ route('peserta.dashboard') }}" class="student-nav-item {{ request()->routeIs('peserta.dashboard') ? 'active' : '' }}">
                <i class="ph ph-squares-four"></i>
                <span>Dashboard</span>
            </a>
        </div>

        {{-- Kategori: Presensi & Aktivitas --}}
        <div class="student-nav-group">
            <div class="student-nav-caption">Presensi & Aktivitas</div>
            <a href="{{ route('peserta.riwayat') }}" class="student-nav-item {{ request()->routeIs('peserta.riwayat*') ? 'active' : '' }}">
                <i class="ph ph-clock-counter-clockwise"></i>
                <span>Riwayat Presensi</span>
            </a>
            <a href="{{ route('peserta.laporan') }}" class="student-nav-item {{ request()->routeIs('peserta.laporan*') ? 'active' : '' }}">
                <i class="ph ph-file-text"></i>
                <span>Laporan</span>
            </a>
        </div>

        {{-- Kategori: Sistem --}}
        <div class="student-nav-group">
            <div class="student-nav-caption">Sistem</div>
            <a href="{{ route('peserta.pengaturan') }}" class="student-nav-item {{ request()->routeIs('peserta.pengaturan*') ? 'active' : '' }}">
                <i class="ph ph-gear"></i>
                <span>Pengaturan</span>
            </a>
        </div>
    </nav>

    <div class="student-sidebar-footer">
        <div class="student-mini-profile">
            @if(auth()->user()->foto_profil)
                <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}" class="avatar" alt="Foto">
            @else
                <div class="avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
            @endif
            <div>
                <strong>{{ auth()->user()->name }}</strong>
                <span>Peserta PKL</span>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="student-logout" title="Keluar">
                <i class="ph ph-sign-out"></i>
            </button>
        </form>
    </div>
</div>
