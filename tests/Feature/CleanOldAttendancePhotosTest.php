<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CleanOldAttendancePhotosTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Gunakan Fake Disk 'public' agar tidak menyentuh foto asli milik siswa
        Storage::fake('public');

        // Tetapkan waktu pengujian tetap
        Carbon::setTestNow(Carbon::create(2026, 11, 10, 12, 0, 0, 'Asia/Jakarta'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    /**
     * Skenario 1: Foto berusia 2 hari (<= 7 hari) harus tetap tersimpan (tidak dihapus).
     */
    public function test_foto_berusia_2_hari_tidak_dihapus(): void
    {
        $time = Carbon::now('Asia/Jakarta')->subDays(2)->timestamp;
        $path = "absen/1_masuk_{$time}.jpeg";

        Storage::disk('public')->put($path, 'dummy photo 2 days');
        touch(Storage::disk('public')->path($path), $time);

        $this->artisan('attendance:clean-old-photos')
            ->assertExitCode(0);

        Storage::disk('public')->assertExists($path);
    }

    /**
     * Skenario 2: Foto berusia 6 hari (<= 7 hari) harus tetap tersimpan (tidak dihapus).
     */
    public function test_foto_berusia_6_hari_tidak_dihapus(): void
    {
        $time = Carbon::now('Asia/Jakarta')->subDays(6)->timestamp;
        $path = "absen/2_pulang_{$time}.jpeg";

        Storage::disk('public')->put($path, 'dummy photo 6 days');
        touch(Storage::disk('public')->path($path), $time);

        $this->artisan('attendance:clean-old-photos')
            ->assertExitCode(0);

        Storage::disk('public')->assertExists($path);
    }

    /**
     * Skenario 3: Foto berusia tepat 7 hari (<= 7 hari) harus tetap tersimpan (tidak dihapus).
     */
    public function test_foto_berusia_tepat_7_hari_tidak_dihapus(): void
    {
        $time = Carbon::now('Asia/Jakarta')->subDays(7)->timestamp;
        $path = "absen/3_masuk_{$time}.jpeg";

        Storage::disk('public')->put($path, 'dummy photo exact 7 days');
        touch(Storage::disk('public')->path($path), $time);

        $this->artisan('attendance:clean-old-photos')
            ->assertExitCode(0);

        Storage::disk('public')->assertExists($path);
    }

    /**
     * Skenario 4: Foto berusia 8 hari (> 7 hari) harus dihapus.
     */
    public function test_foto_berusia_8_hari_dihapus(): void
    {
        $time = Carbon::now('Asia/Jakarta')->subDays(8)->timestamp;
        $path = "absen/4_masuk_{$time}.jpeg";

        Storage::disk('public')->put($path, 'dummy photo 8 days');
        touch(Storage::disk('public')->path($path), $time);

        $this->artisan('attendance:clean-old-photos')
            ->assertExitCode(0);

        Storage::disk('public')->assertMissing($path);
    }

    /**
     * Skenario 5: Foto absensi masuk lama (> 7 hari) harus dihapus.
     */
    public function test_foto_absensi_masuk_lama_dihapus(): void
    {
        $user = User::factory()->create();
        $date = Carbon::now('Asia/Jakarta')->subDays(10);
        $time = $date->timestamp;
        $path = "absen/{$user->id}_masuk_{$time}.jpeg";

        Storage::disk('public')->put($path, 'foto masuk lama');
        touch(Storage::disk('public')->path($path), $time);

        Absensi::create([
            'user_id' => $user->id,
            'tanggal' => $date->format('Y-m-d'),
            'jam_masuk' => '07:30:00',
            'status' => 'hadir',
            'foto_masuk' => $path,
            'source' => 'peserta',
        ]);

        $this->artisan('attendance:clean-old-photos')
            ->assertExitCode(0);

        Storage::disk('public')->assertMissing($path);
    }

    /**
     * Skenario 6: Foto absensi pulang lama (> 7 hari) harus dihapus.
     */
    public function test_foto_absensi_pulang_lama_dihapus(): void
    {
        $user = User::factory()->create();
        $date = Carbon::now('Asia/Jakarta')->subDays(12);
        $time = $date->timestamp;
        $path = "absen/{$user->id}_pulang_{$time}.jpeg";

        Storage::disk('public')->put($path, 'foto pulang lama');
        touch(Storage::disk('public')->path($path), $time);

        Absensi::create([
            'user_id' => $user->id,
            'tanggal' => $date->format('Y-m-d'),
            'jam_masuk' => '07:30:00',
            'jam_pulang' => '16:00:00',
            'status' => 'hadir',
            'foto_pulang' => $path,
            'source' => 'peserta',
        ]);

        $this->artisan('attendance:clean-old-photos')
            ->assertExitCode(0);

        Storage::disk('public')->assertMissing($path);
    }

    /**
     * Skenario 7: File selain foto absensi harus tetap aman dan tidak terhapus.
     */
    public function test_file_selain_foto_absensi_tetap_aman(): void
    {
        $oldTime = Carbon::now('Asia/Jakarta')->subDays(30)->timestamp;

        // 1. File teks di folder absen
        $textPath = 'absen/catatan_guru.txt';
        Storage::disk('public')->put($textPath, 'Catatan penting');
        touch(Storage::disk('public')->path($textPath), $oldTime);

        // 2. File PDF di luar folder absen (sertifikat)
        $certPath = 'sertifikat/sertifikat_kelulusan.pdf';
        Storage::disk('public')->put($certPath, 'PDF dummy');
        touch(Storage::disk('public')->path($certPath), $oldTime);

        // 3. File konfigurasi / .gitignore
        $gitIgnorePath = '.gitignore';
        Storage::disk('public')->put($gitIgnorePath, "*\n!.gitignore\n");
        touch(Storage::disk('public')->path($gitIgnorePath), $oldTime);

        // 4. File foto tapi polanya bukan format absensi
        $otherPhotoPath = 'absen/foto_kegiatan_kantor.jpeg';
        Storage::disk('public')->put($otherPhotoPath, 'Kegiatan foto dummy');
        touch(Storage::disk('public')->path($otherPhotoPath), $oldTime);

        $this->artisan('attendance:clean-old-photos')
            ->assertExitCode(0);

        // Semua berkas selain foto absensi WAJIB tetap ada!
        Storage::disk('public')->assertExists($textPath);
        Storage::disk('public')->assertExists($certPath);
        Storage::disk('public')->assertExists($gitIgnorePath);
        Storage::disk('public')->assertExists($otherPhotoPath);
    }

    /**
     * Skenario 8: Data absensi di database tetap utuh dan tidak dimodifikasi.
     */
    public function test_data_absensi_di_database_tetap_utuh(): void
    {
        $user = User::factory()->create();
        $date = Carbon::now('Asia/Jakarta')->subDays(14);
        $time = $date->timestamp;
        $pathMasuk = "absen/{$user->id}_masuk_{$time}.jpeg";
        $pathPulang = "absen/{$user->id}_pulang_{$time}.jpeg";

        Storage::disk('public')->put($pathMasuk, 'foto masuk');
        Storage::disk('public')->put($pathPulang, 'foto pulang');
        touch(Storage::disk('public')->path($pathMasuk), $time);
        touch(Storage::disk('public')->path($pathPulang), $time);

        $absensi = Absensi::create([
            'user_id' => $user->id,
            'tanggal' => $date->format('Y-m-d'),
            'jam_masuk' => '07:45:00',
            'jam_pulang' => '16:05:00',
            'status' => 'hadir',
            'keterangan' => 'Absensi masuk tepat waktu.',
            'foto_masuk' => $pathMasuk,
            'foto_pulang' => $pathPulang,
            'lat_masuk' => -6.4025,
            'long_masuk' => 107.4567,
            'jarak_masuk' => 12.5,
            'source' => 'peserta',
        ]);

        $this->artisan('attendance:clean-old-photos')
            ->assertExitCode(0);

        // File foto terhapus
        Storage::disk('public')->assertMissing($pathMasuk);
        Storage::disk('public')->assertMissing($pathPulang);

        // Database record HARUS tetap ada dan lengkap!
        $this->assertDatabaseHas('absensis', [
            'id' => $absensi->id,
            'user_id' => $user->id,
            'tanggal' => $date->format('Y-m-d'),
            'jam_masuk' => '07:45:00',
            'jam_pulang' => '16:05:00',
            'status' => 'hadir',
            'keterangan' => 'Absensi masuk tepat waktu.',
            'foto_masuk' => $pathMasuk,
            'foto_pulang' => $pathPulang,
            'source' => 'peserta',
        ]);
    }

    /**
     * Skenario 9: Foto yang sudah tidak ditemukan di storage tidak menyebabkan error.
     */
    public function test_foto_yang_sudah_tidak_ditemukan_tidak_menyebabkan_error(): void
    {
        $user = User::factory()->create();
        $date = Carbon::now('Asia/Jakarta')->subDays(20);
        $time = $date->timestamp;
        $missingPath = "absen/{$user->id}_masuk_{$time}.jpeg";

        // Record ada di database, tetapi filenya TIDAK PERNAH dibuat di storage
        Absensi::create([
            'user_id' => $user->id,
            'tanggal' => $date->format('Y-m-d'),
            'jam_masuk' => '08:00:00',
            'status' => 'hadir',
            'foto_masuk' => $missingPath,
            'source' => 'peserta',
        ]);

        $this->artisan('attendance:clean-old-photos')
            ->assertExitCode(0);
    }

    /**
     * Skenario 10: Command dijalankan dua kali berturut-turut tetap aman (idempotent).
     */
    public function test_command_dijalankan_dua_kali_tetap_aman(): void
    {
        $timeOld = Carbon::now('Asia/Jakarta')->subDays(9)->timestamp;
        $timeNew = Carbon::now('Asia/Jakarta')->subDays(3)->timestamp;

        $pathOld = "absen/5_masuk_{$timeOld}.jpeg";
        $pathNew = "absen/5_masuk_{$timeNew}.jpeg";

        Storage::disk('public')->put($pathOld, 'old photo');
        Storage::disk('public')->put($pathNew, 'new photo');
        touch(Storage::disk('public')->path($pathOld), $timeOld);
        touch(Storage::disk('public')->path($pathNew), $timeNew);

        // Eksekusi pertama
        $this->artisan('attendance:clean-old-photos')
            ->assertExitCode(0);

        Storage::disk('public')->assertMissing($pathOld);
        Storage::disk('public')->assertExists($pathNew);

        // Eksekusi kedua
        $this->artisan('attendance:clean-old-photos')
            ->assertExitCode(0);

        Storage::disk('public')->assertMissing($pathOld);
        Storage::disk('public')->assertExists($pathNew);
    }

    /**
     * Skenario Tambahan: Mode simulasi (--dry-run) tidak menghapus file apapun.
     */
    public function test_dry_run_tidak_menghapus_file(): void
    {
        $timeOld = Carbon::now('Asia/Jakarta')->subDays(15)->timestamp;
        $pathOld = "absen/6_masuk_{$timeOld}.jpeg";

        Storage::disk('public')->put($pathOld, 'photo to simulate');
        touch(Storage::disk('public')->path($pathOld), $timeOld);

        $this->artisan('attendance:clean-old-photos --dry-run')
            ->assertExitCode(0);

        // Pada dry-run, file lama tetap ada
        Storage::disk('public')->assertExists($pathOld);
    }
}

