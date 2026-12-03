@extends('layouts.app')

@section('title', 'Sertifikat PKL - Admin SIAP PKL')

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
                    <div class="student-eyebrow">Sertifikat PKL</div>
                    <h1>Daftar Sertifikat</h1>
                </div>
            </div>
            
            <a href="{{ route('admin.sertifikat.create') }}" class="btn btn-primary btn-glass-sm" style="padding: 0.65rem 1.2rem; font-size: 0.875rem;">
                <i class="ph ph-plus"></i> Buat Sertifikat
            </a>
        </div>

        <div class="student-content">
            @if(session('success'))
                <div class="alert-success mb-4">
                    <i class="ph ph-check-circle" style="font-size: 1.25rem;"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="alert-danger mb-4">
                    <i class="ph ph-warning-circle" style="font-size: 1.25rem;"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <div class="modern-card p-0" style="overflow: hidden;">
                <div class="table-responsive" style="white-space: nowrap;">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Peserta</th>
                                <th>Sekolah / Jurusan</th>
                                <th>Nomor Sertifikat</th>
                                <th>Periode PKL</th>
                                <th>Hasil</th>
                                <th>Rata-rata</th>
                                <th>Tanggal</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sertifikats as $index => $sertifikat)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <div style="font-weight: 600; color: #ffffff;">{{ $sertifikat->user->name ?? 'User Terhapus' }}</div>
                                </td>
                                <td>
                                    <div style="color: #ffffff;">{{ $sertifikat->user->sekolah_universitas ?? '-' }}</div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $sertifikat->user->jurusan ?? '-' }}</div>
                                </td>
                                <td>{{ $sertifikat->nomor_sertifikat }}</td>
                                <td>
                                    @if($sertifikat->user && $sertifikat->user->tgl_mulai)
                                        {{ \Carbon\Carbon::parse($sertifikat->user->tgl_mulai)->format('d M Y') }} - 
                                        {{ \Carbon\Carbon::parse($sertifikat->user->tgl_selesai)->format('d M Y') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-success">
                                        {{ $sertifikat->hasil_pkl }}
                                    </span>
                                </td>
                                <td><strong style="color: var(--mint);">{{ number_format($sertifikat->nilai_rata_rata, 2) }}</strong></td>
                                <td>{{ \Carbon\Carbon::parse($sertifikat->tanggal_sertifikat)->format('d M Y') }}</td>
                                <td>
                                    <div class="action-buttons justify-end" style="display: flex; align-items: center; justify-content: flex-end; gap: 0.4rem;">
                                        <a href="{{ route('admin.sertifikat.show-pdf', $sertifikat->id) }}" target="_blank" class="btn-icon-glass" title="Lihat PDF">
                                            <i class="ph ph-eye" style="font-size: 1rem;"></i>
                                        </a>
                                        <a href="{{ route('admin.sertifikat.pdf', $sertifikat->id) }}" class="btn-icon-glass emerald" title="Download PDF">
                                            <i class="ph ph-download-simple" style="font-size: 1rem;"></i>
                                        </a>
                                        <form action="{{ route('admin.sertifikat.destroy', $sertifikat->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus sertifikat untuk {{ addslashes($sertifikat->user->name ?? 'peserta ini') }}?');" style="display: inline-block; margin: 0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon-glass danger" title="Hapus Sertifikat">
                                                <i class="ph ph-trash" style="font-size: 1rem;"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center" style="padding: 3rem 1rem;">
                                    <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; color: rgba(255, 255, 255, 0.88);">
                                        <i class="ph ph-certificate" style="font-size: 3rem; margin-bottom: 1rem; color: #a7f3d0; opacity: 0.9;"></i>
                                        <p style="font-weight: 500; margin: 0; color: rgba(255, 255, 255, 0.92);">Belum ada sertifikat yang dibuat</p>
                                    </div>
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
