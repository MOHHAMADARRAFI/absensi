@extends('layouts.app')

@section('title', 'Dashboard Admin - SIAP PKL')

@push('styles')
<style>
    .keterangan-cell {
        font-size: 0.82rem;
        color: var(--text-soft);
        max-width: 220px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        cursor: pointer;
        transition: color 0.2s;
    }
    .keterangan-cell:hover {
        color: var(--mint);
        text-decoration: underline;
    }
</style>
@endpush

@section('content')
<div class="student-dashboard">
    {{-- Sidebar --}}
    @include('admin.partials.sidebar')

    {{-- Main Content --}}
    <div class="student-main">
        <div class="student-topbar">
            <div style="display: flex; align-items: center;">
                <button class="mobile-menu-toggle" onclick="toggleSidebar()">
                    <i class="ph ph-list"></i>
                </button>
                <div>
                    <div class="student-eyebrow">Ringkasan</div>
                    <h1>Dashboard Admin</h1>
                </div>
            </div>
            <div class="student-date">
                <i class="ph ph-calendar-blank"></i>
                <span class="font-semibold">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
            </div>
        </div>

        <div class="student-content">

            {{-- Stat Cards --}}
            <div class="stat-grid">
                <div class="modern-card d-flex align-center gap-4">
                    <div class="stat-icon-orb blue">
                        <i class="ph ph-users"></i>
                    </div>
                    <div>
                        <p class="stat-label-text">Total Peserta PKL</p>
                        <h3 class="stat-value">{{ $totalPeserta }}</h3>
                    </div>
                </div>

                <div class="modern-card d-flex align-center gap-4">
                    <div class="stat-icon-orb green">
                        <i class="ph ph-check-circle"></i>
                    </div>
                    <div>
                        <p class="stat-label-text">Hadir Hari Ini</p>
                        <h3 class="stat-value">{{ $hadirHariIni }}</h3>
                    </div>
                </div>

                <div class="modern-card d-flex align-center gap-4">
                    <div class="stat-icon-orb amber">
                        <i class="ph ph-envelope-simple"></i>
                    </div>
                    <div>
                        <p class="stat-label-text">Izin Hari Ini</p>
                        <h3 class="stat-value">{{ $izinHariIni }}</h3>
                    </div>
                </div>

                <div class="modern-card d-flex align-center gap-4">
                    <div class="stat-icon-orb red">
                        <i class="ph ph-first-aid"></i>
                    </div>
                    <div>
                        <p class="stat-label-text">Sakit Hari Ini</p>
                        <h3 class="stat-value">{{ $sakitHariIni }}</h3>
                    </div>
                </div>
            </div>



            {{-- Tabel Absensi Hari Ini --}}
            <div class="modern-card p-0" style="overflow: hidden;">
                <div class="glass-card-header">
                    <h3 class="font-bold">Presensi Hari Ini</h3>
                    <span class="badge badge-info" style="font-size: 0.75rem;">
                        {{ $absensiHariIni->count() }} peserta
                    </span>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Peserta</th>
                                <th>Divisi</th>
                                <th>Masuk</th>
                                <th>Pulang</th>
                                <th>Status</th>
                                <th>Keterangan/Laporan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($absensiHariIni as $absen)
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 0.65rem;">
                                        <div class="user-avatar-chip">
                                            {{ substr($absen->user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="font-semibold" style="font-size: 0.875rem; color: #ffffff;">{{ $absen->user->name }}</div>
                                            <div class="text-secondary" style="font-size: 0.72rem;">{{ $absen->user->nis_nim }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="font-size: 0.875rem;">{{ $absen->user->divisi ?? '-' }}</td>
                                <td style="font-weight: 600; font-size: 0.875rem; color: #ffffff;">
                                    {{ $absen->jam_masuk ? date('H:i', strtotime($absen->jam_masuk)) : '-' }}
                                </td>
                                <td style="font-size: 0.875rem;">
                                    {{ $absen->jam_pulang ? date('H:i', strtotime($absen->jam_pulang)) : '-' }}
                                </td>
                                <td>
                                    @if($absen->status == 'hadir')
                                        <span class="badge badge-success">Hadir</span>
                                    @elseif($absen->status == 'terlambat')
                                        <span class="badge badge-warning">Terlambat</span>
                                    @elseif($absen->status == 'izin')
                                        <span class="badge badge-info">Izin</span>
                                    @elseif($absen->status == 'sakit')
                                        <span class="badge badge-danger">Sakit</span>
                                    @elseif($absen->status == 'tidak_hadir' || $absen->status == 'alpa')
                                        <span class="badge badge-danger">Tidak Hadir</span>
                                    @else
                                        <span class="badge badge-gray">{{ ucfirst($absen->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($absen->keterangan)
                                        <div class="keterangan-cell" title="Klik untuk melihat detail" onclick="openDetailModal(`{{ htmlspecialchars($absen->keterangan) }}`)">
                                            {{ $absen->keterangan }}
                                        </div>
                                    @else
                                        <div style="font-size: 0.8rem; color: var(--text-muted);">-</div>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-secondary" style="padding: 2.5rem;">
                                    <i class="ph ph-calendar-blank" style="font-size: 2rem; display: block; margin-bottom: 0.5rem; color: #a7f3d0; opacity: 0.9;"></i>
                                    Belum ada data presensi hari ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Monitoring Pembersihan Foto Otomatis --}}
            @php
                $monitor = $cleanupMonitoring ?? [
                    'scheduler_running' => false,
                    'scheduler_mode' => 'Laravel Scheduler (schedule:work)',
                    'schedule_label' => 'Jumat, pukul 12:00 WIB',
                    'retention_days' => 7,
                    'status' => 'Tidak Aktif',
                    'status_detail' => 'Tidak Aktif (schedule:work belum berjalan)',
                    'deleted_count' => 0,
                    'formatted_size' => '0 B',
                    'last_run_label' => 'Belum pernah dijalankan',
                    'next_run_label' => 'Jumat pukul 12:00 WIB',
                    'last_tick_label' => null,
                ];
                $isSchedulerRunning = !empty($monitor['scheduler_running']);
            @endphp
            <div class="modern-card mt-4">
                <div class="d-flex justify-between align-center mb-3" style="flex-wrap: wrap; gap: 0.75rem; border-bottom: 1px solid rgba(255, 255, 255, 0.16); padding-bottom: 1rem;">
                    <div class="d-flex align-center gap-2">
                        <div class="stat-icon-orb green" style="width: 42px; height: 42px; border-radius: 12px; font-size: 1.3rem;">
                            <i class="ph ph-broom"></i>
                        </div>
                        <div>
                            <h3 class="font-bold" style="font-size: 1.02rem; margin: 0; color: #ffffff;">Pembersihan Foto Otomatis</h3>
                            <p style="font-size: 0.8rem; margin: 0.1rem 0 0; color: #d1fae5;">Dokumentasi foto Presensi Masuk &amp; Pulang (data absensi tetap tersimpan)</p>
                        </div>
                    </div>
                    @if($isSchedulerRunning)
                        <span class="badge badge-success">
                            <i class="ph ph-check-circle"></i> Scheduler Aktif
                        </span>
                    @else
                        <span class="badge badge-warning">
                            <i class="ph ph-warning-circle"></i> Scheduler Tidak Aktif
                        </span>
                    @endif
                </div>

                <div class="cleanup-monitor-grid">
                    <div class="cleanup-monitor-item">
                        <span>Jadwal Laravel Scheduler</span>
                        <strong>{{ $monitor['schedule_label'] }}</strong>
                    </div>
                    <div class="cleanup-monitor-item">
                        <span>Masa Penyimpanan</span>
                        <strong>{{ $monitor['retention_days'] }} Hari</strong>
                    </div>
                    <div class="cleanup-monitor-item">
                        <span>Status Laravel Scheduler</span>
                        <strong style="color: {{ $isSchedulerRunning ? '#a7f3d0' : '#fde68a' }};">{{ $monitor['status_detail'] }}</strong>
                    </div>
                    <div class="cleanup-monitor-item">
                        <span>Foto Berhasil Dihapus</span>
                        <strong>{{ $monitor['deleted_count'] }} file <span style="display: inline; font-size: 0.76rem; color: #a7f3d0; font-weight: 600;">({{ $monitor['formatted_size'] }})</span></strong>
                    </div>
                    <div class="cleanup-monitor-item">
                        <span>Waktu Terakhir Pembersihan</span>
                        <strong>{{ $monitor['last_run_label'] }}</strong>
                    </div>
                    <div class="cleanup-monitor-item">
                        <span>Jadwal Pembersihan Berikutnya</span>
                        <strong>{{ $monitor['next_run_label'] }}</strong>
                    </div>
                </div>

                <div style="margin-top: 0.85rem; padding: 0.75rem 1rem; border-radius: 10px; background: rgba(2, 44, 34, 0.36); border: 1px solid rgba(167, 243, 208, 0.18); font-size: 0.8rem; color: #d1fae5; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;">
                    <span>
                        <i class="ph ph-terminal-window" style="vertical-align: middle; margin-right: 0.3rem; color: #a7f3d0;"></i>
                        Laravel Scheduler membutuhkan proses <code style="background: rgba(255, 255, 255, 0.12); padding: 0.12rem 0.4rem; border-radius: 6px; color: #ffffff;">php artisan schedule:work</code> yang sedang berjalan.
                    </span>
                    @if($isSchedulerRunning && !empty($monitor['last_tick_label']))
                        <span style="font-size: 0.76rem; color: #a7f3d0;">Pemeriksaan terakhir: {{ $monitor['last_tick_label'] }}</span>
                    @elseif(!$isSchedulerRunning)
                        <span style="font-size: 0.76rem; color: #fde68a;">Jalankan perintah tersebut di terminal agar pembersihan otomatis aktif.</span>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Detail Modal -->
<div class="custom-modal-overlay" id="detailModalOverlay">
    <div class="custom-modal">
        <div class="custom-modal-header">
            <div class="custom-modal-title">Detail Keterangan/Laporan</div>
            <button class="custom-modal-close" onclick="closeDetailModal()"><i class="ph ph-x"></i></button>
        </div>
        <div class="custom-modal-body">
            <div id="detailKeteranganText" style="font-size: 0.95rem; line-height: 1.6; color: var(--text-soft); word-wrap: break-word; overflow-wrap: break-word; word-break: break-word;"></div>
        </div>
        <div class="custom-modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeDetailModal()">Tutup</button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openDetailModal(text) {
        // Decode HTML entities
        let txt = document.createElement("textarea");
        txt.innerHTML = text;
        document.getElementById('detailKeteranganText').innerText = txt.value;
        document.getElementById('detailModalOverlay').classList.add('active');
    }

    function closeDetailModal() {
        document.getElementById('detailModalOverlay').classList.remove('active');
    }
</script>
@endpush
@endsection
