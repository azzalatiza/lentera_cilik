<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BalitaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ImunisasiController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PemeriksaanController;
use App\Http\Controllers\PosyanduController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Lentera Cilik
|--------------------------------------------------------------------------
*/

// Halaman Utama / Beranda Publik Lentera Cilik
// Query statistik beranda langsung mengambil hitungan & jadwal dari database (Model Posyandu, Balita, JenisImunisasi, Pemeriksaan, JadwalPosyandu)
Route::get('/', function () {
    // Query hitung total data untuk kartu ringkasan di landing page
    $totalPosyandu = \App\Models\Posyandu::count();
    $totalBalita = \App\Models\Balita::count();
    $totalImunisasi = \App\Models\JenisImunisasi::count();
    $totalPemeriksaan = \App\Models\Pemeriksaan::count();

    // Query jadwal posyandu terdekat (prioritaskan tanggal hari ini/mendatang, jika kosong ambil jadwal terbaru)
    $jadwalTerdekat = \App\Models\JadwalPosyandu::with('posyandu')
        ->where('tanggal_pelaksanaan', '>=', \Carbon\Carbon::today())
        ->orderBy('tanggal_pelaksanaan', 'asc')
        ->limit(3)
        ->get();

    if ($jadwalTerdekat->isEmpty()) {
        $jadwalTerdekat = \App\Models\JadwalPosyandu::with('posyandu')
            ->orderBy('tanggal_pelaksanaan', 'desc')
            ->limit(3)
            ->get();
    }

    // Query daftar posyandu & jenis imunisasi untuk ditampilkan di beranda
    $daftarPosyandu = \App\Models\Posyandu::orderBy('nama_posyandu')->limit(8)->get();
    $daftarImunisasi = \App\Models\JenisImunisasi::orderBy('usia_wajib_bulan')->get();

    return view('welcome', compact(
        'totalPosyandu',
        'totalBalita',
        'totalImunisasi',
        'totalPemeriksaan',
        'jadwalTerdekat',
        'daftarPosyandu',
        'daftarImunisasi'
    ));
})->name('home');

// Guest Routes (Autentikasi & Registrasi Mandiri Orang Tua)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Pendaftaran akun khusus orang tua (kader/admin tidak bisa daftar dari publik)
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Rute Refresh CSRF Token & Session Keep-Alive (Mencegah Sesi Expire saat Pengisian Form Panjang)
Route::get('/refresh-csrf', function () {
    return response()->json([
        'token' => csrf_token(),
        'status' => 'active',
    ]);
})->name('csrf.refresh');

// Rute Keluar (Logout - Mendukung POST & GET, bebas CSRF expire)
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated Routes (Semua Pengguna Terdaftar)
Route::middleware('auth')->group(function () {
    // Dashboard cerdas per role
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Alur Registrasi Buah Hati Mandiri oleh Orang Tua (Langkah 2 Onboarding & Tambah Balita)
    Route::get('/register-balita', [AuthController::class, 'showRegisterBalitaForm'])->name('register.balita');
    Route::post('/register-balita', [AuthController::class, 'registerBalita'])->name('register.balita.store');

    // Akses data balita (orang tua dibatasi hanya melihat anaknya)
    Route::get('/balita', [BalitaController::class, 'index'])->name('balita.index');
    Route::get('/balita/{balita}', [BalitaController::class, 'show'])->name('balita.show');
    Route::post('/balita/{balita}/update-foto', [BalitaController::class, 'updateFoto'])->name('balita.update_foto');

    // Akses jadwal posyandu (daftar agenda publik bagi pengguna login)
    Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');

    // Akses master imunisasi
    Route::get('/imunisasi', [ImunisasiController::class, 'index'])->name('imunisasi.index');

    // Rute Tindakan Operasional Posyandu (Admin & Kader Posyandu)
    Route::middleware('role:admin,kader')->group(function () {
        // Meja Presensi & Sesi Posyandu (Hanya Petugas/Kader)
        Route::get('/jadwal/{jadwal}', [JadwalController::class, 'show'])->name('jadwal.show');
        Route::post('/jadwal/{jadwal}/kehadiran', [JadwalController::class, 'catatKehadiran'])->name('jadwal.kehadiran');
        Route::post('/jadwal/{jadwal}/dokumentasi', [JadwalController::class, 'uploadDokumentasi'])->name('jadwal.dokumentasi');

        // Catat Pemeriksaan Antropometri (Meja 2 & 3 - Kader / Admin)
        Route::get('/pemeriksaan/catat', [PemeriksaanController::class, 'create'])->name('pemeriksaan.create');
        Route::post('/pemeriksaan', [PemeriksaanController::class, 'store'])->name('pemeriksaan.store');

        // Catat Penyuntikan Imunisasi
        Route::post('/imunisasi/riwayat', [ImunisasiController::class, 'storeRiwayat'])->name('imunisasi.storeRiwayat');

        // Laporan Rekapitulasi Bulanan Posyandu (Format Cetak PDF Resmi SKDN & Stunting)
        Route::get('/pemeriksaan/laporan-bulanan', [PemeriksaanController::class, 'laporanBulanan'])->name('pemeriksaan.laporan_bulanan');

        // Ekspor Laporan Rekap Pemeriksaan CSV
        Route::get('/pemeriksaan/export/csv', [PemeriksaanController::class, 'exportCsv'])->name('pemeriksaan.export');

        // Registrasi & Input Data Balita Baru
        Route::get('/balita-create', [BalitaController::class, 'create'])->name('balita.create');
        Route::post('/balita', [BalitaController::class, 'store'])->name('balita.store');

        // Kelola Agenda Jadwal Posyandu
        Route::get('/jadwal-create', [JadwalController::class, 'create'])->name('jadwal.create');
        Route::post('/jadwal', [JadwalController::class, 'store'])->name('jadwal.store');
    });

    // Rute Khusus Administrator (Pengelola Sistem, Akun, Master Data & Audit)
    Route::middleware('role:admin')->group(function () {
        // Manajemen Akun Pengguna (Kader & Orang Tua)
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users/kader', [UserController::class, 'storeKader'])->name('users.store_kader');
        Route::post('/users/orang-tua', [UserController::class, 'storeOrangTua'])->name('users.store_orang_tua');
        Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle_status');
        Route::patch('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset_password');
        Route::patch('/users/{user}/assign-posyandu', [UserController::class, 'assignPosyandu'])->name('users.assign_posyandu');

        // Hapus Data Balita
        Route::delete('/balita/{balita}', [BalitaController::class, 'destroy'])->name('balita.destroy');

        // Master Posyandu
        Route::get('/posyandu', [PosyanduController::class, 'index'])->name('posyandu.index');
        Route::post('/posyandu', [PosyanduController::class, 'store'])->name('posyandu.store');
        Route::put('/posyandu/{posyandu}', [PosyanduController::class, 'update'])->name('posyandu.update');
        Route::delete('/posyandu/{posyandu}', [PosyanduController::class, 'destroy'])->name('posyandu.destroy');
        Route::post('/posyandu/{posyandu}/kader', [PosyanduController::class, 'assignKader'])->name('posyandu.assign_kader');
        Route::post('/posyandu/{posyandu}/quick-kader', [PosyanduController::class, 'quickCreateKader'])->name('posyandu.quick_create_kader');

        // Audit Trail Activity Logs
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity_logs.index');
    });
});
