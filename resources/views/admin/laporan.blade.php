@extends('layouts.app')

@section('title', 'Laporan Presensi - Admin SIAP PKL')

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
                    <h1>Laporan Presensi</h1>
                </div>
            </div>
            <div class="student-date">
                <i class="ph ph-calendar-blank"></i>
                <span class="font-semibold">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
            </div>
        </div>

        <div class="student-content">

            {{-- Filter Laporan --}}
            <div class="modern-card mb-4" style="padding: 1.25rem 1.5rem;">
                <form method="GET" action="{{ route('admin.laporan') }}" onsubmit="updateActualValue()"
                    style="display: flex; align-items: flex-end; gap: 1rem; flex-wrap: wrap;">
                    
                    <div>
                        <label class="form-label">Peserta</label>
                        <select name="peserta_id" id="pesertaId" class="form-control" style="width: auto; min-width: 180px; padding: 0.55rem 0.9rem;">
                            <option value="semua" {{ $pesertaId == 'semua' ? 'selected' : '' }}>Semua Peserta</option>
                            @foreach($semuaPeserta as $p)
                                <option value="{{ $p->id }}" {{ $pesertaId == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Tipe Filter</label>
                        <select name="tipe_filter" id="tipeFilter" class="form-control" style="width: auto; min-width: 150px; padding: 0.55rem 0.9rem;" onchange="changeFilterInput()">
                            <option value="hari" {{ $tipeFilter == 'hari' ? 'selected' : '' }}>Per Hari</option>
                            <option value="minggu" {{ $tipeFilter == 'minggu' ? 'selected' : '' }}>Per Minggu</option>
                            <option value="bulan" {{ $tipeFilter == 'bulan' ? 'selected' : '' }}>Per Bulan</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Periode</label>
                        <input type="date" name="filter_value_hari" id="filterHari" onchange="updateActualValue()" value="{{ $tipeFilter == 'hari' ? $filterValue : now()->format('Y-m-d') }}" class="form-control" style="display: {{ $tipeFilter == 'hari' ? 'block' : 'none' }}; width: auto; min-width: 180px; padding: 0.55rem 0.9rem;">
                        <input type="week" name="filter_value_minggu" id="filterMinggu" onchange="updateActualValue()" value="{{ $tipeFilter == 'minggu' ? $filterValue : now()->format('Y-\WW') }}" class="form-control" style="display: {{ $tipeFilter == 'minggu' ? 'block' : 'none' }}; width: auto; min-width: 180px; padding: 0.55rem 0.9rem;">
                        <input type="month" name="filter_value_bulan" id="filterBulan" onchange="updateActualValue()" value="{{ $tipeFilter == 'bulan' ? $filterValue : now()->format('Y-m') }}" class="form-control" style="display: {{ $tipeFilter == 'bulan' ? 'block' : 'none' }}; width: auto; min-width: 180px; padding: 0.55rem 0.9rem;">
                        
                        <!-- Hidden input to hold the actual submitted value -->
                        <input type="hidden" name="filter_value" id="actualFilterValue" value="{{ $filterValue }}">
                    </div>

                    <div style="display: flex; gap: 0.55rem; flex-wrap: wrap;">
                        <button type="submit" class="btn btn-primary" style="padding: 0.58rem 1.25rem; font-size: 0.875rem;">
                            <i class="ph ph-funnel"></i> Tampilkan
                        </button>
                        <button type="button" onclick="cetakLaporan()" class="btn btn-outline" style="padding: 0.58rem 1.25rem; font-size: 0.875rem;">
                            <i class="ph ph-printer"></i> Cetak PDF
                        </button>
                        @if($pesertaId == 'semua')
                        <button type="button" onclick="cetakLaporan('semua_kegiatan')" class="btn btn-outline" style="padding: 0.58rem 1.25rem; font-size: 0.875rem; border-color: rgba(56, 189, 248, 0.45); color: #bae6fd;" title="Cetak laporan lengkap beserta kegiatan seluruh siswa">
                            <i class="ph ph-file-text"></i> Cetak Lengkap Semua
                        </button>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Tabel Rekap Laporan --}}
            <div class="modern-card p-0" style="overflow: hidden;">
                <div class="glass-card-header">
                    <h3 class="font-bold">
                        Rekap Kehadiran — 
                        @if($tipeFilter == 'hari')
                            {{ \Carbon\Carbon::parse($filterValue)->locale('id')->isoFormat('D MMMM YYYY') }}
                        @elseif($tipeFilter == 'minggu')
                            Minggu {{ substr($filterValue, -2) }}, Tahun {{ substr($filterValue, 0, 4) }}
                        @else
                            {{ \Carbon\Carbon::createFromFormat('Y-m', $filterValue)->locale('id')->isoFormat('MMMM YYYY') }}
                        @endif
                    </h3>
                    <span class="badge badge-info">{{ count($data) }} peserta</span>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Peserta</th>
                                <th>Divisi</th>
                                <th style="text-align: center; color: #6ee7b7 !important;">Hadir</th>
                                <th style="text-align: center; color: #fde68a !important;">Terlambat</th>
                                <th style="text-align: center; color: #7dd3fc !important;">Izin</th>
                                <th style="text-align: center; color: #fca5a5 !important;">Sakit</th>
                                <th style="text-align: center; color: #fda4af !important;">Alpa</th>
                                <th style="text-align: center;">% Kehadiran</th>
                                <th style="text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $i => $item)
                            @php
                                $jumlahHadir = $item['hadir'] + $item['terlambat'];
                                $persen = $item['total'] > 0
                                    ? round(($jumlahHadir / $item['total']) * 100)
                                    : 0;
                                $warnaBar = $persen >= 80 ? '#34d399' : ($persen >= 60 ? '#fbbf24' : '#f87171');
                            @endphp
                            <tr>
                                <td style="color: var(--text-muted); font-size: 0.8rem;">{{ $i + 1 }}</td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 0.65rem;">
                                        <div class="user-avatar-chip">
                                            {{ substr($item['peserta']->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="font-semibold" style="font-size: 0.875rem; color: #ffffff;">{{ $item['peserta']->name }}</div>
                                            <div class="text-secondary" style="font-size: 0.72rem;">{{ $item['peserta']->nis_nim }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="font-size: 0.82rem;">{{ $item['peserta']->divisi ?? '-' }}</td>
                                <td style="text-align: center;">
                                    <span style="font-weight: 700; color: #6ee7b7; font-size: 1rem;">{{ $item['hadir'] }}</span>
                                </td>
                                <td style="text-align: center;">
                                    <span style="font-weight: 700; color: #fde68a; font-size: 1rem;">{{ $item['terlambat'] }}</span>
                                </td>
                                <td style="text-align: center;">
                                    <span style="font-weight: 700; color: #7dd3fc; font-size: 1rem;">{{ $item['izin'] }}</span>
                                </td>
                                <td style="text-align: center;">
                                    <span style="font-weight: 700; color: #fca5a5; font-size: 1rem;">{{ $item['sakit'] }}</span>
                                </td>
                                <td style="text-align: center;">
                                    <span style="font-weight: 700; color: #fda4af; font-size: 1rem;">{{ $item['tidak_hadir'] + $item['alpa'] }}</span>
                                </td>
                                <td style="text-align: center;">
                                    <div style="display: flex; align-items: center; gap: 0.5rem; justify-content: center;">
                                        <div style="width: 60px; height: 6px; background: rgba(255,255,255,0.16); border-radius: 9999px; overflow: hidden;">
                                            <div style="height: 100%; width: {{ $persen }}%; background: {{ $warnaBar }}; border-radius: 9999px;"></div>
                                        </div>
                                        <span style="font-weight: 700; font-size: 0.82rem; color: {{ $warnaBar }};">{{ $persen }}%</span>
                                    </div>
                                </td>
                                <td style="text-align: center;">
                                    <a href="{{ route('admin.laporan.cetak', ['tipe_filter' => $tipeFilter, 'filter_value' => $filterValue, 'peserta_id' => $item['peserta']->id]) }}" 
                                       target="_blank" 
                                       class="btn btn-outline btn-glass-sm"
                                       title="Cetak Laporan Lengkap dengan Kegiatan">
                                        <i class="ph ph-printer"></i> Cetak Kegiatan
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center text-secondary" style="padding: 2.5rem;">
                                    <i class="ph ph-chart-bar" style="font-size: 2rem; display: block; margin-bottom: 0.5rem; color: #a7f3d0; opacity: 0.9;"></i>
                                    Tidak ada data peserta untuk ditampilkan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Detail Rincian Harian & Laporan Kegiatan Siswa jika filter per peserta --}}
            @if($pesertaId !== 'semua' && count($data) > 0)
            <div class="modern-card p-0 mt-4" style="overflow: hidden;">
                <div class="glass-card-header">
                    <div>
                        <h3 class="font-bold">
                            <i class="ph ph-notebook" style="color: var(--mint); font-size: 1.2rem;"></i> 
                            Rincian Kehadiran & Laporan Kegiatan: {{ $data[0]['peserta']->name }}
                        </h3>
                        <p>
                            Periode: 
                            @if($tipeFilter == 'hari')
                                {{ \Carbon\Carbon::parse($filterValue)->locale('id')->isoFormat('D MMMM YYYY') }}
                            @elseif($tipeFilter == 'minggu')
                                Minggu {{ substr($filterValue, -2) }}, Tahun {{ substr($filterValue, 0, 4) }}
                            @else
                                {{ \Carbon\Carbon::createFromFormat('Y-m', $filterValue)->locale('id')->isoFormat('MMMM YYYY') }}
                            @endif
                        </p>
                    </div>
                    <a href="{{ route('admin.laporan.cetak', ['tipe_filter' => $tipeFilter, 'filter_value' => $filterValue, 'peserta_id' => $data[0]['peserta']->id]) }}" 
                       target="_blank" 
                       class="btn btn-primary btn-glass-sm">
                        <i class="ph ph-printer"></i> Cetak Laporan Kegiatan
                    </a>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th style="width: 170px;">Hari, Tanggal</th>
                                <th style="width: 110px; text-align: center;">Status</th>
                                <th style="width: 110px; text-align: center;">Jam Masuk</th>
                                <th style="width: 110px; text-align: center;">Jam Pulang</th>
                                <th>Deskripsi Kegiatan / Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data[0]['detail_absensi'] as $idx => $r)
                            <tr>
                                <td style="color: var(--text-muted); font-size: 0.8rem;">{{ $idx + 1 }}</td>
                                <td style="font-weight: 600; font-size: 0.85rem; color: #ffffff;">
                                    {{ \Carbon\Carbon::parse($r->tanggal)->locale('id')->isoFormat('dddd, DD MMM Y') }}
                                </td>
                                <td style="text-align: center;">
                                    @if($r->status == 'hadir')
                                        <span class="badge badge-success">Hadir</span>
                                    @elseif($r->status == 'terlambat')
                                        <span class="badge badge-warning">Terlambat</span>
                                    @elseif($r->status == 'izin')
                                        <span class="badge badge-info">Izin</span>
                                    @elseif($r->status == 'sakit')
                                        <span class="badge badge-danger">Sakit</span>
                                    @elseif($r->status == 'alpa' || $r->status == 'tidak_hadir')
                                        <span class="badge badge-danger">Alpa</span>
                                    @else
                                        <span class="badge badge-gray">{{ ucfirst($r->status) }}</span>
                                    @endif
                                </td>
                                <td style="text-align: center; font-size: 0.85rem;">
                                    {{ $r->jam_masuk ? date('H:i', strtotime($r->jam_masuk)) . ' WIB' : '--:--' }}
                                </td>
                                <td style="text-align: center; font-size: 0.85rem;">
                                    {{ $r->jam_pulang ? date('H:i', strtotime($r->jam_pulang)) . ' WIB' : '--:--' }}
                                </td>
                                <td style="font-size: 0.85rem; line-height: 1.5; white-space: pre-wrap;">
                                    {{ $r->keterangan ?: '-' }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-secondary" style="padding: 2.5rem;">
                                    <i class="ph ph-calendar-blank" style="font-size: 2rem; display: block; margin-bottom: 0.5rem; color: #a7f3d0; opacity: 0.9;"></i>
                                    Tidak ada data kehadiran dan laporan kegiatan pada periode ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>

<script>
function changeFilterInput() {
    var type = document.getElementById('tipeFilter').value;
    document.getElementById('filterHari').style.display = type === 'hari' ? 'block' : 'none';
    document.getElementById('filterMinggu').style.display = type === 'minggu' ? 'block' : 'none';
    document.getElementById('filterBulan').style.display = type === 'bulan' ? 'block' : 'none';
    updateActualValue();
}

function updateActualValue() {
    var type = document.getElementById('tipeFilter').value;
    var actual = document.getElementById('actualFilterValue');
    if (type === 'hari') {
        actual.value = document.getElementById('filterHari').value;
    } else if (type === 'minggu') {
        actual.value = document.getElementById('filterMinggu').value;
    } else {
        actual.value = document.getElementById('filterBulan').value;
    }
}

function cetakLaporan(mode) {
    updateActualValue();
    var tipeFilter = document.getElementById('tipeFilter').value;
    var filterValue = document.getElementById('actualFilterValue').value;
    var pesertaId = document.getElementById('pesertaId').value;
    
    var url = "{{ route('admin.laporan.cetak') }}?tipe_filter=" + encodeURIComponent(tipeFilter) + "&filter_value=" + encodeURIComponent(filterValue) + "&peserta_id=" + encodeURIComponent(pesertaId);
    if (mode) {
        url += "&mode=" + encodeURIComponent(mode);
    }
    window.open(url, '_blank');
}
</script>
@endsection
