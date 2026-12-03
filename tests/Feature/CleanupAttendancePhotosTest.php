<?php

namespace Tests\Feature;

use App\Console\Commands\CleanupAttendancePhotos;
use App\Models\Absensi;
use App\Models\User;
use App\Support\SchedulerMonitor;
use Carbon\Carbon;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CleanupAttendancePhotosTest extends TestCase
{
    use RefreshDatabase;

    private string $statusFilePath;
    private ?string $originalStatusContent = null;
    private ?string $originalMetaContent = null;
    private bool $hadLockFile = false;

    protected function setUp(): void
    {
        parent::setUp();

        $this->statusFilePath = storage_path('app/attendance_cleanup_status.json');
        if (file_exists($this->statusFilePath)) {
            $this->originalStatusContent = (string) file_get_contents($this->statusFilePath);
        }

        if (file_exists(SchedulerMonitor::metaPath())) {
            $this->originalMetaContent = (string) file_get_contents(SchedulerMonitor::metaPath());
        }

        $this->hadLockFile = file_exists(SchedulerMonitor::lockPath());
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        SchedulerMonitor::releaseWorkerLock();

        if ($this->originalStatusContent !== null) {
            file_put_contents($this->statusFilePath, $this->originalStatusContent);
        } elseif (file_exists($this->statusFilePath)) {
            @unlink($this->statusFilePath);
        }

        if ($this->originalMetaContent !== null) {
            file_put_contents(SchedulerMonitor::metaPath(), $this->originalMetaContent);
        } elseif (file_exists(SchedulerMonitor::metaPath())) {
            @unlink(SchedulerMonitor::metaPath());
        }

        if (!$this->hadLockFile && file_exists(SchedulerMonitor::lockPath()) && !SchedulerMonitor::isScheduleWorkerRunning()) {
            @unlink(SchedulerMonitor::lockPath());
        }

        parent::tearDown();
    }

    private function makePeserta(string $suffix): User
    {
        return User::create([
            'name' => 'Peserta Test ' . $suffix,
            'email' => "cleanup_test_{$suffix}@example.test",
            'password' => Hash::make('password123'),
            'nis_nim' => 'NIS' . $suffix,
            'role' => 'peserta',
            'foto_profil' => "profil/peserta_{$suffix}.jpg",
        ]);
    }

    public function test_weekly_friday_noon_wib_schedule_is_registered(): void
    {
        $schedule = $this->app->make(Schedule::class);
        $events = collect($schedule->events())->filter(function ($event) {
            return str_contains((string) $event->command, 'attendance:cleanup-photos');
        });

        $this->assertCount(1, $events, 'Command attendance:cleanup-photos harus terdaftar tepat 1 kali di scheduler.');

        $event = $events->first();
        $this->assertSame('0 12 * * 5', $event->expression);
        $this->assertSame('Asia/Jakarta', $event->timezone);
        $this->assertTrue($event->withoutOverlapping);

        // Simulasi waktu terkontrol: hanya due pada hari Jumat pukul 12:00 WIB
        Carbon::setTestNow(Carbon::create(2026, 12, 4, 12, 0, 0, 'Asia/Jakarta'));
        $this->assertTrue($event->isDue($this->app), 'Schedule harus due tepat pada Jumat 12:00 WIB.');

        Carbon::setTestNow(Carbon::create(2026, 12, 4, 12, 1, 0, 'Asia/Jakarta'));
        $this->assertFalse($event->isDue($this->app), 'Schedule tidak boleh due pada Jumat 12:01 WIB.');

        Carbon::setTestNow(Carbon::create(2026, 12, 3, 12, 0, 0, 'Asia/Jakarta'));
        $this->assertFalse($event->isDue($this->app), 'Schedule tidak boleh due pada hari Kamis 12:00 WIB.');

        Carbon::setTestNow();

        // Pastikan command lama tidak ikut terjadwal (mencegah penghapusan ganda)
        $legacyEvents = collect($schedule->events())->filter(function ($event) {
            return str_contains((string) $event->command, 'attendance:clean-old-photos');
        });
        $this->assertCount(0, $legacyEvents, 'Command lama attendance:clean-old-photos tidak boleh aktif di scheduler.');
    }

    public function test_cleanup_respects_retention_boundary_preserves_db_and_ignores_non_attendance_files(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 4, 12, 0, 0, 'Asia/Jakarta'));
        Storage::fake('public');

        $peserta = $this->makePeserta('001');
        $disk = Storage::disk('public');

        // File non-absensi yang HARUS tetap aman
        $disk->put($peserta->foto_profil, 'profile-bytes');
        $disk->put('pengajuan/surat_izin_1.pdf', 'surat-bytes');
        $disk->put('sertifikat/sertifikat_1.pdf', 'cert-bytes');

        // 1. Foto usia 3 hari -> TIDAK boleh terhapus
        $path3Masuk = "absen/{$peserta->id}_masuk_3d.jpeg";
        $path3Pulang = "absen/{$peserta->id}_pulang_3d.jpeg";
        $disk->put($path3Masuk, str_repeat('a', 1200));
        $disk->put($path3Pulang, str_repeat('b', 1300));
        Absensi::create([
            'user_id' => $peserta->id,
            'tanggal' => Carbon::now('Asia/Jakarta')->subDays(3)->toDateString(),
            'jam_masuk' => '07:55:00',
            'jam_pulang' => '16:00:00',
            'status' => 'hadir',
            'keterangan' => 'Laporan 3 hari',
            'foto_masuk' => $path3Masuk,
            'foto_pulang' => $path3Pulang,
        ]);

        // 2. Foto usia tepat 7 hari -> TIDAK boleh terhapus
        $path7Masuk = "absen/{$peserta->id}_masuk_7d.jpeg";
        $disk->put($path7Masuk, str_repeat('c', 1500));
        Absensi::create([
            'user_id' => $peserta->id,
            'tanggal' => Carbon::now('Asia/Jakarta')->subDays(7)->toDateString(),
            'jam_masuk' => '08:00:00',
            'status' => 'hadir',
            'keterangan' => 'Laporan 7 hari',
            'foto_masuk' => $path7Masuk,
        ]);

        // 3. Foto usia > 7 hari (8 hari & 15 hari) -> HARUS terhapus fisiknya saja
        $path8Masuk = "absen/{$peserta->id}_masuk_8d.jpeg";
        $path8Pulang = "absen/{$peserta->id}_pulang_8d.jpeg";
        $disk->put($path8Masuk, str_repeat('d', 2048));
        $disk->put($path8Pulang, str_repeat('e', 3072));
        $oldAbsensi = Absensi::create([
            'user_id' => $peserta->id,
            'tanggal' => Carbon::now('Asia/Jakarta')->subDays(8)->toDateString(),
            'jam_masuk' => '08:10:00',
            'jam_pulang' => '16:05:00',
            'status' => 'hadir',
            'keterangan' => 'Kegiatan tetap tersimpan',
            'foto_masuk' => $path8Masuk,
            'foto_pulang' => $path8Pulang,
        ]);

        // 4. Record lama dengan file sudah tidak ada + path non-absen tak aman -> tidak boleh menggagalkan proses
        Absensi::create([
            'user_id' => $peserta->id,
            'tanggal' => Carbon::now('Asia/Jakarta')->subDays(15)->toDateString(),
            'jam_masuk' => '08:00:00',
            'status' => 'hadir',
            'foto_masuk' => "absen/{$peserta->id}_masuk_missing.jpeg",
            'foto_pulang' => 'pengajuan/surat_izin_1.pdf',
        ]);

        // Jalankan DRY-RUN dulu: semua file fisik tetap ada dan status JSON nyata tidak berubah
        if (file_exists($this->statusFilePath)) {
            @unlink($this->statusFilePath);
        }
        $dryExit = Artisan::call('attendance:cleanup-photos', ['--dry-run' => true]);
        $this->assertSame(0, $dryExit);
        $this->assertTrue($disk->exists($path8Masuk));
        $this->assertTrue($disk->exists($path8Pulang));
        $this->assertFileDoesNotExist($this->statusFilePath);

        // Jalankan cleanup sebenarnya
        $exit = Artisan::call('attendance:cleanup-photos');
        $this->assertSame(0, $exit);

        // Usia 3 hari & 7 hari masih ada
        $this->assertTrue($disk->exists($path3Masuk));
        $this->assertTrue($disk->exists($path3Pulang));
        $this->assertTrue($disk->exists($path7Masuk));

        // Usia > 7 hari terhapus fisiknya
        $this->assertFalse($disk->exists($path8Masuk));
        $this->assertFalse($disk->exists($path8Pulang));

        // File profil, pengajuan, dan sertifikat tetap aman
        $this->assertTrue($disk->exists($peserta->foto_profil));
        $this->assertTrue($disk->exists('pengajuan/surat_izin_1.pdf'));
        $this->assertTrue($disk->exists('sertifikat/sertifikat_1.pdf'));

        // Data database absensi tetap utuh 100%
        $oldAbsensi->refresh();
        $this->assertSame('08:10:00', $oldAbsensi->jam_masuk);
        $this->assertSame('16:05:00', $oldAbsensi->jam_pulang);
        $this->assertSame('hadir', $oldAbsensi->status);
        $this->assertSame('Kegiatan tetap tersimpan', $oldAbsensi->keterangan);
        $this->assertSame($path8Masuk, $oldAbsensi->foto_masuk);
        $this->assertSame($path8Pulang, $oldAbsensi->foto_pulang);

        // Jalankan ulang (idempoten): tetap sukses tanpa error
        $reRunExit = Artisan::call('attendance:cleanup-photos');
        $this->assertSame(0, $reRunExit);

        // Status monitoring JSON tercatat
        $this->assertFileExists($this->statusFilePath);
        $status = json_decode((string) file_get_contents($this->statusFilePath), true);
        $this->assertSame('Aktif', $status['status']);
        $this->assertSame(7, $status['retention_days']);
    }

    public function test_path_validator_blocks_unsafe_and_non_attendance_paths(): void
    {
        $command = new CleanupAttendancePhotos();

        $this->assertTrue($command->isSafeAttendancePhotoPath('absen/8_masuk_1796185174.jpeg'));
        $this->assertTrue($command->isSafeAttendancePhotoPath('absen/12_pulang_1796185999.png'));

        $this->assertFalse($command->isSafeAttendancePhotoPath('profil/user_1.jpg'));
        $this->assertFalse($command->isSafeAttendancePhotoPath('pengajuan/doc_1.pdf'));
        $this->assertFalse($command->isSafeAttendancePhotoPath('sertifikat/cert_1.pdf'));
        $this->assertFalse($command->isSafeAttendancePhotoPath('absen/../img/logo-SIAP.png'));
        $this->assertFalse($command->isSafeAttendancePhotoPath('absen/sub/nested.jpg'));
        $this->assertFalse($command->isSafeAttendancePhotoPath('absen/.gitignore'));
        $this->assertFalse($command->isSafeAttendancePhotoPath(''));
    }

    public function test_cleaned_photo_placeholder_renders_in_views(): void
    {
        Storage::fake('public');

        $peserta = $this->makePeserta('002');
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin_cleanup_test@example.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $absen = Absensi::create([
            'user_id' => $peserta->id,
            'tanggal' => Carbon::now('Asia/Jakarta')->toDateString(),
            'jam_masuk' => '08:00:00',
            'jam_pulang' => '16:00:00',
            'status' => 'hadir',
            'foto_masuk' => "absen/{$peserta->id}_masuk_deleted.jpeg",
            'foto_pulang' => "absen/{$peserta->id}_pulang_deleted.jpeg",
        ]);

        $this->actingAs($admin)
            ->get(route('admin.absensi-siswa', ['tanggal' => $absen->tanggal]))
            ->assertOk()
            ->assertSee('Foto telah dibersihkan otomatis');

        $this->actingAs($peserta)
            ->get(route('peserta.riwayat'))
            ->assertOk()
            ->assertSee('Foto telah dibersihkan otomatis');
    }

    public function test_admin_dashboard_reflects_actual_schedule_work_process_status(): void
    {
        $admin = User::create([
            'name' => 'Admin Monitor Test',
            'email' => 'admin_monitor_test@example.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Pastikan lock tidak aktif terlebih dahulu
        SchedulerMonitor::releaseWorkerLock();
        $this->assertFalse(SchedulerMonitor::isScheduleWorkerRunning());

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Pembersihan Foto Otomatis')
            ->assertSee('Jumat, pukul 12:00 WIB')
            ->assertSee('7 Hari')
            ->assertSee('Scheduler Tidak Aktif')
            ->assertSee('Tidak Aktif (schedule:work belum berjalan)')
            ->assertSee('php artisan schedule:work')
            ->assertDontSee('Scheduler Aktif');

        // Simulasikan proses schedule:work sedang aktif memegang lock
        $this->assertTrue(SchedulerMonitor::acquireWorkerLock());
        $this->assertTrue(SchedulerMonitor::isScheduleWorkerRunning());

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Scheduler Aktif')
            ->assertSee('Aktif (schedule:work berjalan)')
            ->assertDontSee('Scheduler Tidak Aktif');

        SchedulerMonitor::releaseWorkerLock();
        $this->assertFalse(SchedulerMonitor::isScheduleWorkerRunning());
    }
}
