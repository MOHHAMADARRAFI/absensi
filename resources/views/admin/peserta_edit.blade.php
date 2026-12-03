@extends('layouts.app')

@section('title', 'Edit Peserta - Admin SIAP PKL')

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
                    <h1>Edit Data Peserta</h1>
                </div>
            </div>
            <div class="student-date">
                <i class="ph ph-calendar-blank"></i>
                <span class="font-semibold">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
            </div>
        </div>

        <div class="student-content" style="max-width: 800px;">
            <div class="modern-card">
                @if ($errors->any())
                <div class="alert-danger mb-4">
                    <ul style="margin: 0; padding-left: 1.5rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('admin.peserta.update', $peserta->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-two-col">
                        <div class="form-group mb-0">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $peserta->name) }}" required>
                        </div>
                        <div class="form-group mb-0">
                            <label class="form-label">NIS / NIM</label>
                            <input type="text" name="nis_nim" class="form-control" value="{{ old('nis_nim', $peserta->nis_nim) }}">
                        </div>
                    </div>

                    <div class="form-two-col">
                        <div class="form-group mb-0">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-control">
                                <option value="" disabled>Pilih Jenis Kelamin</option>
                                <option value="Laki-laki" {{ old('jenis_kelamin', $peserta->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin', $peserta->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group mb-0">
                            <label class="form-label">Tempat, Tanggal Lahir</label>
                            <input type="text" name="tempat_tgl_lahir" class="form-control" value="{{ old('tempat_tgl_lahir', $peserta->tempat_tgl_lahir) }}" placeholder="Contoh: Jakarta, 01 Januari 2000">
                        </div>
                    </div>

                    <div class="form-two-col">
                        <div class="form-group mb-0">
                            <label class="form-label">Asal Instansi / Sekolah</label>
                            <input type="text" name="sekolah_universitas" class="form-control" value="{{ old('sekolah_universitas', $peserta->sekolah_universitas) }}">
                        </div>
                        <div class="form-group mb-0">
                            <label class="form-label">Jurusan</label>
                            <input type="text" name="jurusan" class="form-control" value="{{ old('jurusan', $peserta->jurusan) }}">
                        </div>
                    </div>

                    <div class="form-two-col">
                        <div class="form-group mb-0">
                            <label class="form-label">Penempatan Divisi</label>
                            <input type="text" name="divisi" class="form-control" value="{{ old('divisi', $peserta->divisi) }}" placeholder="Contoh: IT, Administrasi, dll">
                        </div>
                        <div class="form-group mb-0">
                            <label class="form-label">Pembimbing</label>
                            <input type="text" name="pembimbing" class="form-control" value="{{ old('pembimbing', $peserta->pembimbing) }}" placeholder="Nama Pembimbing">
                        </div>
                    </div>

                    <div class="form-two-col" style="margin-bottom: 2rem;">
                        <div class="form-group mb-0">
                            <label class="form-label">Tanggal Mulai PKL</label>
                            <input type="date" name="tgl_mulai" class="form-control" value="{{ old('tgl_mulai', $peserta->tgl_mulai) }}">
                        </div>
                        <div class="form-group mb-0">
                            <label class="form-label">Tanggal Selesai PKL</label>
                            <input type="date" name="tgl_selesai" class="form-control" value="{{ old('tgl_selesai', $peserta->tgl_selesai) }}">
                        </div>
                    </div>

                    <div class="d-flex align-center justify-between pt-4" style="border-top: 1px solid rgba(255, 255, 255, 0.16);">
                        <a href="{{ route('admin.peserta') }}" class="btn btn-outline">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="ph ph-floppy-disk"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
