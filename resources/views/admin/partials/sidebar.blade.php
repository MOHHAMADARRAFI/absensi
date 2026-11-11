<div class="student-sidebar">
    <div class="student-brand" style="display: flex; justify-content: space-between; align-items: center;">
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <div class="student-brand-mark" style="background: transparent; padding: 0; box-shadow: none;">
                <img src="{{ asset('img/logo-karawang.png') }}" alt="Logo Karawang" style="width: 36px; height: auto;">
            </div>
            <div>
                <strong>SIAP PKL</strong>
                <span>Admin</span>
            </div>
        </div>
        <button class="mobile-menu-toggle d-lg-none" onclick="toggleSidebar()" style="color: white; background: none; border: none; font-size: 1.25rem; cursor: pointer;">
            <i class="ph ph-x"></i>
        </button>
    </div>

    @php
        $pendingPengajuan = \App\Models\Pengajuan::where('status', 'menunggu')->count();
    @endphp

    <nav class="student-nav">
        {{-- Kategori: Menu Utama --}}
        <div class="student-nav-group">
            <div class="student-nav-caption">Menu Utama</div>
            <a href="{{ route('admin.dashboard') }}" class="student-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="ph ph-squares-four"></i>
                <span>Dashboard</span>
            </a>
        </div>

        {{-- Kategori: Absensi & Kehadiran --}}
        <div class="student-nav-group">
            <div class="student-nav-caption">Absensi & Kehadiran</div>
            <a href="{{ route('admin.absensi-siswa') }}" class="student-nav-item {{ request()->routeIs('admin.absensi-siswa*') ? 'active' : '' }}">
                <i class="ph ph-identification-badge"></i>
                <span>Absensi Siswa</span>
            </a>
            <a href="{{ route('admin.kehadiran') }}" class="student-nav-item {{ request()->routeIs('admin.kehadiran*') ? 'active' : '' }}">
                <i class="ph ph-clock-counter-clockwise"></i>
                <span>Manajemen Kehadiran</span>
            </a>
            <a href="{{ route('admin.pengajuan') }}" class="student-nav-item {{ request()->routeIs('admin.pengajuan*') ? 'active' : '' }}">
                <i class="ph ph-envelope-open"></i>
                <span style="flex: 1;">Pengajuan Izin</span>
                @if($pendingPengajuan > 0)
                    <span class="student-nav-badge" title="{{ $pendingPengajuan }} pengajuan menunggu persetujuan">{{ $pendingPengajuan }}</span>
                @endif
            </a>
        </div>

        {{-- Kategori: Manajemen PKL --}}
        <div class="student-nav-group">
            <div class="student-nav-caption">Manajemen PKL</div>
            <a href="{{ route('admin.peserta') }}" class="student-nav-item {{ request()->routeIs('admin.peserta*') ? 'active' : '' }}">
                <i class="ph ph-users"></i>
                <span>Data Peserta</span>
            </a>
            <a href="{{ route('admin.laporan') }}" class="student-nav-item {{ request()->routeIs('admin.laporan*') ? 'active' : '' }}">
                <i class="ph ph-file-text"></i>
                <span>Laporan</span>
            </a>
            <a href="{{ route('admin.sertifikat.index') }}" class="student-nav-item {{ request()->routeIs('admin.sertifikat.*') ? 'active' : '' }}">
                <i class="ph ph-certificate"></i>
                <span>Sertifikat PKL</span>
            </a>
        </div>

        {{-- Kategori: Sistem --}}
        <div class="student-nav-group">
            <div class="student-nav-caption">Sistem</div>
            <a href="{{ route('admin.pengaturan') }}" class="student-nav-item {{ request()->routeIs('admin.pengaturan*') ? 'active' : '' }}">
                <i class="ph ph-gear"></i>
                <span>Pengaturan</span>
            </a>
        </div>
    </nav>

    <div class="student-sidebar-footer">
        <div class="student-mini-profile">
            <div class="avatar" style="background: white; color: #0F766E;">A</div>
            <div>
                <strong>Admin</strong>
                <span>Kec. Cikampek</span>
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
