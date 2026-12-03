@extends('layouts.app')

@section('title', 'Absensi Siswa - Admin SIAP PKL')

@push('styles')
<style>
    .absensi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 1.5rem;
    }
    
    .absensi-card {
        background: linear-gradient(145deg, rgba(6, 78, 59, 0.56) 0%, rgba(2, 44, 34, 0.72) 100%);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border-radius: var(--radius-lg);
        border: 1px solid rgba(255, 255, 255, 0.24);
        color: #ffffff;
        box-shadow: var(--glass-shadow), var(--glass-highlight);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: all var(--transition);
    }

    .absensi-card:hover {
        transform: translateY(-3px);
        border-color: rgba(167, 243, 208, 0.44);
        box-shadow: var(--glass-shadow-hover), var(--glass-highlight);
    }
    
    .absensi-card-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px dashed rgba(255, 255, 255, 0.18);
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 0.75rem;
    }
    
    .student-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .student-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: linear-gradient(135deg, #10b981, #047857);
        border: 1px solid rgba(167, 243, 208, 0.4);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1rem;
        flex-shrink: 0;
    }
    
    .absensi-card-body {
        padding: 1.25rem 1.5rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    
    .time-boxes {
        display: flex;
        gap: 0.75rem;
    }
    
    .time-box {
        flex: 1;
        background: rgba(2, 44, 34, 0.36);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 10px;
        padding: 0.75rem;
        text-align: center;
    }
    
    .time-box span {
        display: block;
        font-size: 0.72rem;
        color: #a7f3d0;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 0.25rem;
        opacity: 1;
    }
    
    .time-box strong {
        font-size: 1.05rem;
        color: #ffffff;
    }
    
    .report-box {
        background: rgba(2, 44, 34, 0.32);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 12px;
        padding: 1rem;
    }
    
    .report-title {
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--mint-soft);
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.35rem;
    }
    
    .report-content {
        font-size: 0.9rem;
        color: var(--text-soft);
        line-height: 1.5;
        word-wrap: break-word;
        overflow-wrap: break-word;
        word-break: break-word;
    }
    
    .photo-grid {
        display: flex;
        gap: 0.75rem;
        margin-top: auto;
    }
    
    .photo-item {
        flex: 1;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.18);
        background: rgba(2, 44, 34, 0.34);
        text-align: center;
    }
    
    .photo-item img {
        width: 100%;
        height: 120px;
        object-fit: cover;
        display: block;
        cursor: pointer;
        transition: transform 0.2s;
    }
    
    .photo-item img:hover {
        transform: scale(1.05);
    }
    
    .photo-label {
        font-size: 0.72rem;
        font-weight: 600;
        color: var(--mint-soft);
        padding: 0.3rem 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.14);
        background: rgba(255, 255, 255, 0.08);
    }
    
    /* Image Modal */
    .img-modal {
        background: linear-gradient(145deg, rgba(8, 62, 48, 0.9), rgba(3, 35, 27, 0.95));
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.24);
        border-radius: 16px;
        padding: 0.65rem;
        max-width: 90vw;
        max-height: 90vh;
        position: relative;
        box-shadow: 0 24px 56px rgba(0, 0, 0, 0.5);
    }
    .img-modal img {
        max-width: 100%;
        max-height: calc(90vh - 1.5rem);
        border-radius: 10px;
        display: block;
    }
    .img-modal-close {
        position: absolute;
        top: 0.9rem;
        right: 0.9rem;
        background: rgba(2, 44, 34, 0.85);
        border: 1px solid rgba(255, 255, 255, 0.3);
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 1.15rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        color: #ffffff;
        transition: all var(--transition);
    }
    .img-modal-close:hover {
        background: #ef4444;
    }
    
    @media (max-width: 768px) {
        .absensi-grid {
            grid-template-columns: 1fr;
        }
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
                    <div class="student-eyebrow">Real-time</div>
                    <h1>Absensi Siswa</h1>
                </div>
            </div>
            <div class="student-date">
                <i class="ph ph-calendar-blank"></i>
                <span class="font-semibold">{{ \Carbon\Carbon::parse($tanggal)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</span>
            </div>
        </div>

        <div class="student-content">
            
            <div class="mb-4 d-flex justify-content-between align-items-center">
                <h2 class="section-title mb-0">
                    Data Kehadiran Hari Ini
                </h2>
                <span class="badge badge-info">{{ $absensi->count() }} Data</span>
            </div>

            @if($absensi->isEmpty())
                <div class="modern-card text-center py-5">
                    <i class="ph ph-clock-dashed mb-3" style="font-size: 3rem; color: #a7f3d0; opacity: 0.92;"></i>
                    <h3 style="font-size: 1.25rem; font-weight: 700; color: #ffffff;">Belum Ada Data</h3>
                    <p style="color: rgba(255, 255, 255, 0.88);">Belum ada siswa yang melakukan absensi hari ini.</p>
                </div>
            @else
                <div class="absensi-grid">
                    @foreach($absensi as $absen)
                    <div class="absensi-card">
                        <div class="absensi-card-header">
                            <div class="student-info">
                                <div class="student-avatar">
                                    {{ substr($absen->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="font-bold" style="font-size: 0.95rem; color: #ffffff;">{{ $absen->user->name }}</div>
                                    <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $absen->user->divisi ?? 'Belum ada divisi' }} &bull; {{ $absen->user->nis_nim }}</div>
                                </div>
                            </div>
                            <div>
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
                            </div>
                        </div>
                        
                        <div class="absensi-card-body">
                            @if(in_array($absen->status, ['hadir', 'terlambat']))
                            <div class="time-boxes">
                                <div class="time-box">
                                    <span>Jam Masuk</span>
                                    <strong>{{ $absen->jam_masuk ? date('H:i', strtotime($absen->jam_masuk)) : '--:--' }} WIB</strong>
                                </div>
                                <div class="time-box">
                                    <span>Jam Pulang</span>
                                    <strong>{{ $absen->jam_pulang ? date('H:i', strtotime($absen->jam_pulang)) : '--:--' }} WIB</strong>
                                </div>
                            </div>
                            @endif

                            <div class="report-box">
                                <div class="report-title">
                                    @if(in_array($absen->status, ['hadir', 'terlambat']))
                                        <i class="ph ph-notebook" style="color: #6ee7b7;"></i> Laporan Kegiatan
                                    @else
                                        <i class="ph ph-info" style="color: #fde68a;"></i> Keterangan
                                    @endif
                                </div>
                                <div class="report-content">
                                    @if($absen->keterangan)
                                        {{ $absen->keterangan }}
                                    @else
                                        <span style="font-style: italic; color: var(--text-muted);">Belum ada keterangan/laporan.</span>
                                    @endif
                                </div>
                            </div>
                            
                            @if($absen->foto_masuk || $absen->foto_pulang)
                            <div class="photo-grid">
                                @if($absen->foto_masuk)
                                <div class="photo-item">
                                    <div class="photo-label">Foto Masuk</div>
                                    @if(Storage::disk('public')->exists($absen->foto_masuk))
                                        <img src="{{ asset('storage/' . $absen->foto_masuk) }}" alt="Foto Masuk" onclick="openImgModal(this.src)">
                                    @else
                                        <div style="font-size: 0.74rem; color: rgba(255, 255, 255, 0.88); background: rgba(2, 44, 34, 0.45); padding: 12px 6px; border-radius: 6px; text-align: center; border: 1px dashed rgba(255,255,255,0.28);">
                                            <i class="ph ph-image-broken" style="font-size: 1.25rem; display: block; margin-bottom: 2px; color: #a7f3d0; opacity: 0.92;"></i>
                                            Foto telah dibersihkan otomatis<br><span style="font-size: 0.68rem;">(retensi > 7 hari)</span>
                                        </div>
                                    @endif
                                </div>
                                @endif
                                
                                @if($absen->foto_pulang)
                                <div class="photo-item">
                                    <div class="photo-label">Foto Pulang</div>
                                    @if(Storage::disk('public')->exists($absen->foto_pulang))
                                        <img src="{{ asset('storage/' . $absen->foto_pulang) }}" alt="Foto Pulang" onclick="openImgModal(this.src)">
                                    @else
                                        <div style="font-size: 0.74rem; color: rgba(255, 255, 255, 0.88); background: rgba(2, 44, 34, 0.45); padding: 12px 6px; border-radius: 6px; text-align: center; border: 1px dashed rgba(255,255,255,0.28);">
                                            <i class="ph ph-image-broken" style="font-size: 1.25rem; display: block; margin-bottom: 2px; color: #a7f3d0; opacity: 0.92;"></i>
                                            Foto telah dibersihkan otomatis<br><span style="font-size: 0.68rem;">(retensi > 7 hari)</span>
                                        </div>
                                    @endif
                                </div>
                                @endif
                            </div>
                            @endif
                            
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</div>

<!-- Image Modal -->
<div class="img-modal-overlay" id="imgModalOverlay" onclick="closeImgModal(event)">
    <div class="img-modal">
        <button class="img-modal-close" onclick="closeImgModal(event, true)"><i class="ph ph-x"></i></button>
        <img id="imgModalSrc" src="" alt="Full View">
    </div>
</div>

@push('scripts')
<script>
    function openImgModal(src) {
        document.getElementById('imgModalSrc').src = src;
        document.getElementById('imgModalOverlay').classList.add('active');
        document.body.style.overflow = 'hidden'; // Prevent scrolling
    }
    
    function closeImgModal(e, force = false) {
        // Only close if clicking the overlay (background) or the close button
        if (force || e.target === document.getElementById('imgModalOverlay')) {
            document.getElementById('imgModalOverlay').classList.remove('active');
            document.body.style.overflow = '';
        }
    }
</script>
@endpush
@endsection
