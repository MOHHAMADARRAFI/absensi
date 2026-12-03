@extends('layouts.app')

@section('title', 'Riwayat Presensi')

@push('styles')
<style>
    .timeline-page {
        margin-top: 0.75rem;
    }
    .timeline-page-item {
        position: relative;
        margin-bottom: 2rem;
        display: flex;
        align-items: flex-start;
    }
    .timeline-page-item:last-child {
        margin-bottom: 0;
    }
    
    .timeline-page-date {
        width: 5.75rem;
        flex-shrink: 0;
        text-align: right;
        padding-right: 1.25rem;
        padding-top: 0.25rem;
    }
    .timeline-page-date .day {
        font-size: 1.75rem;
        font-weight: 800;
        color: #ffffff;
        line-height: 1;
    }
    .timeline-page-date .month {
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--mint);
        text-transform: uppercase;
        margin-top: 0.25rem;
    }

    .timeline-page-divider {
        position: relative;
        width: 32px;
        flex-shrink: 0;
        display: flex;
        justify-content: center;
        margin-top: 0.25rem;
    }
    .timeline-page-marker {
        position: relative;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        color: #ffffff;
        z-index: 2;
    }
    
    .timeline-page-item:not(:last-child) .timeline-page-divider::after {
        content: '';
        position: absolute;
        top: 30px;
        bottom: -2rem;
        width: 2px;
        background: rgba(255, 255, 255, 0.22);
        border-radius: 3px;
        left: 50%;
        transform: translateX(-50%);
    }

    .timeline-page-marker.hadir { background: #10b981; border: 2px solid rgba(255,255,255,0.85); box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.28); }
    .timeline-page-marker.terlambat { background: #f59e0b; border: 2px solid rgba(255,255,255,0.85); box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.28); }
    .timeline-page-marker.izin { background: #38bdf8; border: 2px solid rgba(255,255,255,0.85); box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.28); }
    .timeline-page-marker.sakit { background: #ef4444; border: 2px solid rgba(255,255,255,0.85); box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.28); }
    .timeline-page-marker.alpa,
    .timeline-page-marker.tidak_hadir { background: rgba(255,255,255,0.22); border: 2px solid rgba(255,255,255,0.5); box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.12); }

    .timeline-page-content-wrapper {
        flex-grow: 1;
        padding-left: 1.25rem;
        min-width: 0;
    }

    .timeline-page-card {
        background: linear-gradient(145deg, rgba(255, 255, 255, 0.15) 0%, rgba(255, 255, 255, 0.07) 100%);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border: 1px solid var(--glass-border);
        border-radius: var(--radius-lg);
        padding: 1.5rem;
        box-shadow: var(--glass-shadow), var(--glass-highlight);
        transition: all var(--transition);
    }
    .timeline-page-card:hover {
        box-shadow: var(--glass-shadow-hover), var(--glass-highlight);
        border-color: rgba(167, 243, 208, 0.36);
        transform: translateY(-2px);
    }

    .tp-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1.15rem;
        padding-bottom: 1.15rem;
        border-bottom: 1px dashed rgba(255, 255, 255, 0.18);
    }
    .tp-title {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 1.1rem;
        font-weight: 700;
        color: #ffffff;
    }
    
    .tp-times {
        display: flex;
        gap: 0.75rem;
        margin-top: 0.75rem;
        flex-wrap: wrap;
    }
    .tp-time-box {
        display: flex;
        flex-direction: column;
        background: rgba(2, 44, 34, 0.36);
        padding: 0.55rem 0.85rem;
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.16);
        flex: 1;
        min-width: 110px;
    }
    .tp-time-box span { font-size: 0.7rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; margin-bottom: 2px; }
    .tp-time-box strong { font-size: 1rem; color: #ffffff; }

    .tp-content-box {
        background: rgba(2, 44, 34, 0.32);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 12px;
        padding: 1.15rem;
    }
    .tp-content-title {
        font-weight: 700;
        color: var(--mint-soft);
        font-size: 0.88rem;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .tp-content-text {
        color: var(--text-soft);
        font-size: 0.93rem;
        line-height: 1.6;
        word-wrap: break-word;
        overflow-wrap: break-word;
        word-break: break-word;
    }
    
    .tp-footer {
        margin-top: 1.15rem;
        padding-top: 1rem;
        border-top: 1px solid rgba(255, 255, 255, 0.14);
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    /* Responsive Styles */
    @media (max-width: 768px) {
        .timeline-page-item {
            flex-direction: column;
            align-items: stretch;
            margin-bottom: 1.5rem;
        }
        .timeline-page-date {
            width: auto;
            text-align: left;
            padding-right: 0;
            padding-top: 0;
            margin-bottom: 0.65rem;
            display: flex;
            align-items: baseline;
            gap: 0.5rem;
        }
        .timeline-page-date .day {
            font-size: 1.25rem;
        }
        .timeline-page-date .month {
            margin-top: 0;
            font-size: 0.85rem;
        }
        .timeline-page-divider {
            display: none;
        }
        .timeline-page-content-wrapper {
            padding-left: 0;
        }
        .timeline-page-card {
            padding: 1.25rem;
            position: relative;
        }
        .tp-header {
            flex-direction: column;
            gap: 0.85rem;
            align-items: flex-start;
        }
        .tp-title {
            font-size: 1rem;
        }
        .tp-header > div:last-child {
            position: absolute;
            top: 1.25rem;
            right: 1.25rem;
        }
    }
</style>
@endpush

@section('content')
<div class="student-dashboard">
    <!-- Sidebar -->
    @include('peserta.partials.sidebar')

    <!-- Main Content -->
    <div class="student-main">
        <div class="student-topbar">
            <div style="display: flex; align-items: center;">
                <button class="mobile-menu-toggle" onclick="toggleSidebar()">
                    <i class="ph ph-list"></i>
                </button>
                <div>
                    <div class="student-eyebrow">Data Log</div>
                    <h1>Riwayat Presensi & Aktivitas</h1>
                </div>
            </div>
            <div class="student-date">
                <i class="ph ph-calendar-blank"></i>
                <span class="font-semibold">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</span>
            </div>
        </div>

        <div class="student-content">
            
            @if($riwayat->count() == 0)
                <div class="modern-card text-center py-5">
                    <i class="ph ph-clock-dashed mb-3" style="font-size: 3rem; color: var(--mint); opacity: 0.75;"></i>
                    <h3 style="font-size: 1.25rem; font-weight: 700; color: #ffffff;">Belum Ada Riwayat</h3>
                    <p style="color: var(--text-muted);">Aktivitas presensi Anda akan muncul di sini.</p>
                </div>
            @else
                <div class="timeline-page">
                    @foreach($riwayat as $r)
                        @php
                            $icon = 'ph-check';
                            if($r->status == 'izin') $icon = 'ph-envelope-simple';
                            if($r->status == 'sakit') $icon = 'ph-first-aid';
                            if($r->status == 'alpa') $icon = 'ph-x';
                        @endphp
                        <div class="timeline-page-item">
                            
                            <!-- Date on the left -->
                            <div class="timeline-page-date">
                                <div class="day">{{ date('d', strtotime($r->tanggal)) }}</div>
                                <div class="month">{{ \Carbon\Carbon::parse($r->tanggal)->locale('id')->isoFormat('MMM YYYY') }}</div>
                            </div>
                            
                            <!-- Marker and Line -->
                            <div class="timeline-page-divider">
                                <div class="timeline-page-marker {{ $r->status }}">
                                    <i class="ph {{ $icon }}"></i>
                                </div>
                            </div>

                            <!-- Card -->
                            <div class="timeline-page-content-wrapper">
                                <div class="timeline-page-card">
                                <div class="tp-header">
                                    <div>
                                        <div class="tp-title">
                                            @if($r->status == 'hadir')
                                                <span style="color: #6ee7b7;">Hadir & Mengikuti PKL</span>
                                            @else
                                                <span style="color: #fde68a; text-transform: capitalize;">{{ $r->status }}</span>
                                            @endif
                                        </div>
                                        @if($r->status == 'hadir' || $r->status == 'terlambat')
                                        <div class="tp-times">
                                            <div class="tp-time-box">
                                                <span>Jam Masuk</span>
                                                <strong>{{ $r->jam_masuk ? date('H:i', strtotime($r->jam_masuk)) : '--:--' }} WIB</strong>
                                            </div>
                                            <div class="tp-time-box">
                                                <span>Jam Pulang</span>
                                                <strong>{{ $r->jam_pulang ? date('H:i', strtotime($r->jam_pulang)) : '--:--' }} WIB</strong>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                    <div>
                                        @if($r->status == 'hadir')
                                            <span class="badge badge-success">Hadir</span>
                                        @elseif($r->status == 'izin' || $r->status == 'sakit')
                                            <span class="badge badge-warning" style="text-transform: capitalize;">{{ $r->status }}</span>
                                        @else
                                            <span class="badge badge-danger" style="text-transform: capitalize;">{{ $r->status }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="tp-content-box">
                                    @if($r->status == 'hadir' || $r->status == 'terlambat')
                                        <div class="tp-content-title" style="display: flex; justify-content: space-between;">
                                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                                <i class="ph ph-notebook" style="font-size: 1.2rem; color: #6ee7b7;"></i> Laporan Kegiatan:
                                            </div>
                                            <button type="button" class="btn btn-outline btn-glass-sm" onclick="openEditModal({{ $r->id }}, `{{ htmlspecialchars($r->keterangan ?? '') }}`)">
                                                <i class="ph ph-pencil-simple"></i> Edit
                                            </button>
                                        </div>
                                        <div class="tp-content-text">
                                            @if($r->keterangan)
                                                {{ $r->keterangan }}
                                            @else
                                                <span style="color: var(--text-muted); font-style: italic;">Belum ada laporan kegiatan hari ini (diisi saat absen pulang).</span>
                                            @endif
                                        </div>
                                    @else
                                        <div class="tp-content-title"><i class="ph ph-info" style="font-size: 1.2rem; color: #fde68a;"></i> Keterangan {{ ucfirst($r->status) }}:</div>
                                        <div class="tp-content-text">
                                            {{ $r->keterangan ?? 'Tidak ada keterangan tambahan.' }}
                                        </div>
                                    @endif
                                </div>

                                @if($r->foto_masuk || $r->foto_pulang)
                                <div class="tp-footer">
                                    @if($r->foto_masuk)
                                        @if(Storage::disk('public')->exists($r->foto_masuk))
                                            <a href="{{ asset('storage/' . $r->foto_masuk) }}" target="_blank" class="btn btn-outline btn-glass-sm">
                                                <i class="ph ph-image"></i> Foto Masuk
                                            </a>
                                        @else
                                            <span style="font-size: 0.75rem; color: rgba(255, 255, 255, 0.88); padding: 0.35rem 0.65rem; background: rgba(2, 44, 34, 0.45); border-radius: 8px; display: inline-flex; align-items: center; gap: 4px; border: 1px dashed rgba(255,255,255,0.28);">
                                                <i class="ph ph-image-broken" style="color: #a7f3d0;"></i> Foto Masuk: Foto telah dibersihkan otomatis
                                            </span>
                                        @endif
                                    @endif
                                    @if($r->foto_pulang)
                                        @if(Storage::disk('public')->exists($r->foto_pulang))
                                            <a href="{{ asset('storage/' . $r->foto_pulang) }}" target="_blank" class="btn btn-outline btn-glass-sm">
                                                <i class="ph ph-image"></i> Foto Pulang
                                            </a>
                                        @else
                                            <span style="font-size: 0.75rem; color: rgba(255, 255, 255, 0.88); padding: 0.35rem 0.65rem; background: rgba(2, 44, 34, 0.45); border-radius: 8px; display: inline-flex; align-items: center; gap: 4px; border: 1px dashed rgba(255,255,255,0.28);">
                                                <i class="ph ph-image-broken" style="color: #a7f3d0;"></i> Foto Pulang: Foto telah dibersihkan otomatis
                                            </span>
                                        @endif
                                    @endif
                                </div>
                                @endif
                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>
                
                <div class="mt-4">
                    {{ $riwayat->links('pagination::bootstrap-5') }}
                </div>
            @endif

        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="custom-modal-overlay" id="editModalOverlay">
    <div class="custom-modal">
        <div class="custom-modal-header">
            <div class="custom-modal-title">Edit Laporan Kegiatan</div>
            <button class="custom-modal-close" onclick="closeEditModal()"><i class="ph ph-x"></i></button>
        </div>
        <form id="editLaporanForm" method="POST" action="">
            @csrf
            <div class="custom-modal-body">
                <label class="form-label mb-2" style="font-size: 0.85rem; font-weight: 600;">Laporan Kegiatan (Wajib)</label>
                <textarea name="keterangan" id="editKeteranganText" required placeholder="Tuliskan apa saja yang Anda kerjakan atau pelajari hari ini..."></textarea>
            </div>
            <div class="custom-modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeEditModal()">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(id, text) {
        document.getElementById('editLaporanForm').action = `/riwayat/update-laporan/${id}`;
        
        // Decode HTML entities if any
        let txt = document.createElement("textarea");
        txt.innerHTML = text;
        document.getElementById('editKeteranganText').value = txt.value;
        
        document.getElementById('editModalOverlay').classList.add('active');
    }

    function closeEditModal() {
        document.getElementById('editModalOverlay').classList.remove('active');
    }
</script>
@endsection
