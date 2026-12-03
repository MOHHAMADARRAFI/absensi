@extends('layouts.app')

@section('title', 'Data Peserta - Admin SIAP PKL')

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
                    <h1>Data Peserta PKL</h1>
                </div>
            </div>
            <div class="student-date">
                <i class="ph ph-calendar-blank"></i>
                <span class="font-semibold">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
            </div>
        </div>

        <div class="student-content">
            <div class="stat-pill-chip">
                <i class="ph ph-users" style="color: var(--mint); font-size: 1.1rem;"></i>
                <strong>Statistik Peserta:</strong> 
                <span>Total {{ $peserta->count() }} orang</span>
            </div>

            @if(session('success'))
            <div class="alert-success mb-4">
                <i class="ph ph-check-circle" style="font-size: 1.25rem;"></i>
                {{ session('success') }}
            </div>
            @endif

            <div class="modern-card p-0" style="overflow: hidden;">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Peserta</th>
                                <th>Instansi / Jurusan</th>
                                <th>Divisi</th>
                                <th>Periode PKL</th>

                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($peserta as $p)
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 0.65rem;">
                                        <div class="user-avatar-chip" style="width: 36px; height: 36px; font-size: 0.9rem;">
                                            {{ substr($p->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="font-semibold" style="font-size: 0.9rem; color: #ffffff;">{{ $p->name }}</div>
                                            <div class="text-secondary" style="font-size: 0.75rem;">{{ $p->nis_nim }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-size: 0.875rem; color: #ffffff;">{{ $p->sekolah_universitas }}</div>
                                    <div class="text-secondary" style="font-size: 0.75rem;">{{ $p->jurusan }}</div>
                                </td>
                                <td style="font-size: 0.875rem;">{{ $p->divisi ?? '-' }}</td>
                                <td>
                                    @if($p->tgl_mulai && $p->tgl_selesai)
                                    <div style="font-size: 0.8rem; color: #ffffff;">{{ \Carbon\Carbon::parse($p->tgl_mulai)->locale('id')->isoFormat('DD MMM YYYY') }}</div>
                                    <div style="font-size: 0.78rem; color: var(--text-muted);">s/d {{ \Carbon\Carbon::parse($p->tgl_selesai)->locale('id')->isoFormat('DD MMM YYYY') }}</div>
                                    @else
                                    <span class="text-secondary" style="font-size: 0.8rem;">-</span>
                                    @endif
                                </td>

                                <td>
                                    @if($p->status_aktif == 'aktif')
                                        <span class="badge badge-success">Aktif</span>
                                    @else
                                        <span class="badge badge-danger">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display: flex; gap: 0.45rem; flex-wrap: wrap;">

                                        <a href="{{ route('admin.peserta.edit', $p->id) }}"
                                            class="btn btn-outline btn-glass-sm">
                                            <i class="ph ph-pencil-simple"></i>
                                            Edit
                                        </a>
                                        
                                        <form action="{{ route('admin.peserta.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus peserta {{ addslashes($p->name) }}?');" style="display: inline-block; margin: 0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-glass-sm">
                                                <i class="ph ph-trash"></i>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-secondary" style="padding: 2.5rem;">
                                    <i class="ph ph-users" style="font-size: 2rem; display: block; margin-bottom: 0.5rem; color: #a7f3d0; opacity: 0.9;"></i>
                                    Belum ada data peserta PKL.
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
