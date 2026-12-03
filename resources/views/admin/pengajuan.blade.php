@extends('layouts.app')

@section('title', 'Pengajuan Izin/Sakit - Admin SIAP PKL')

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
                    <div class="student-eyebrow">Manajemen</div>
                    <h1>Pengajuan Izin / Sakit</h1>
                </div>
            </div>
            <div class="student-date">
                <i class="ph ph-calendar-blank"></i>
                <span class="font-semibold">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
            </div>
        </div>

        <div class="student-content">

            @if(session('success'))
            <div class="alert alert-success mb-4">
                <i class="ph ph-check-circle"></i>
                {{ session('success') }}
            </div>
            @endif

            <div class="modern-card p-0" style="overflow: hidden;">
                <div class="glass-card-header">
                    <h3 class="font-bold">Daftar Pengajuan</h3>
                    @php
                        $menunggu = $pengajuan->where('status', 'menunggu')->count();
                    @endphp
                    @if($menunggu > 0)
                    <span class="badge badge-warning">{{ $menunggu }} menunggu persetujuan</span>
                    @else
                    <span class="badge badge-success">Semua sudah diproses</span>
                    @endif
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Peserta</th>
                                <th>Jenis</th>
                                <th>Periode</th>
                                <th>Alasan</th>
                                <th>Dokumen</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pengajuan as $p)
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 0.65rem;">
                                        <div class="user-avatar-chip">
                                            {{ substr($p->user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="font-semibold" style="font-size: 0.875rem; color: #ffffff;">{{ $p->user->name }}</div>
                                            <div class="text-secondary" style="font-size: 0.72rem;">{{ $p->user->nis_nim }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($p->jenis == 'izin')
                                        <span class="badge badge-warning">Izin</span>
                                    @else
                                        <span class="badge badge-danger">Sakit</span>
                                    @endif
                                </td>
                                <td style="font-size: 0.82rem;">
                                    @if($p->tanggal_mulai == $p->tanggal_selesai)
                                        {{ \Carbon\Carbon::parse($p->tanggal_mulai)->locale('id')->isoFormat('DD MMM YYYY') }}
                                    @else
                                        {{ \Carbon\Carbon::parse($p->tanggal_mulai)->locale('id')->isoFormat('DD MMM YYYY') }}<br>
                                        <span class="text-secondary">s/d {{ \Carbon\Carbon::parse($p->tanggal_selesai)->locale('id')->isoFormat('DD MMM YYYY') }}</span>
                                    @endif
                                </td>
                                <td style="font-size: 0.82rem; max-width: 200px;">
                                    <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 180px; color: #ffffff;"
                                        title="{{ $p->alasan }}">
                                        {{ $p->alasan }}
                                    </div>
                                    @if($p->keterangan)
                                    <div class="text-secondary" style="font-size: 0.72rem; margin-top: 2px;">{{ Str::limit($p->keterangan, 50) }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if($p->bukti_dokumen)
                                        <a href="{{ asset('storage/' . $p->bukti_dokumen) }}" target="_blank"
                                            style="color: var(--mint); font-size: 0.82rem; font-weight: 600; display: inline-flex; align-items: center; gap: 0.25rem;">
                                            <i class="ph ph-file"></i> Lihat
                                        </a>
                                    @else
                                        <span class="text-secondary" style="font-size: 0.8rem;">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($p->status == 'menunggu')
                                        <span class="badge badge-pending">Menunggu</span>
                                    @elseif($p->status == 'disetujui')
                                        <span class="badge badge-approved">Disetujui</span>
                                    @else
                                        <span class="badge badge-rejected">Ditolak</span>
                                    @endif
                                </td>
                                <td>
                                    @if($p->status == 'menunggu')
                                    <div style="display: flex; gap: 0.45rem;">
                                        <form action="{{ route('admin.pengajuan.update', $p->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="disetujui">
                                            <button type="submit" class="btn btn-success btn-glass-sm"
                                                onclick="return confirm('Setujui pengajuan {{ $p->jenis }} dari {{ $p->user->name }}?')">
                                                <i class="ph ph-check"></i> Setujui
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.pengajuan.update', $p->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="ditolak">
                                            <button type="submit" class="btn btn-danger btn-glass-sm"
                                                onclick="return confirm('Tolak pengajuan {{ $p->jenis }} dari {{ $p->user->name }}?')">
                                                <i class="ph ph-x"></i> Tolak
                                            </button>
                                        </form>
                                    </div>
                                    @else
                                        <span class="text-secondary" style="font-size: 0.8rem;">Sudah diproses</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-secondary" style="padding: 2.5rem;">
                                    <i class="ph ph-envelope-open" style="font-size: 2rem; display: block; margin-bottom: 0.5rem; color: #a7f3d0; opacity: 0.9;"></i>
                                    Belum ada pengajuan masuk.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
