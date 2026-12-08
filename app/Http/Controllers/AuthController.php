<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterOrangTuaRequest;
use App\Http\Requests\StoreBalitaMandiriRequest;
use App\Models\Balita;
use App\Models\OrangTua;
use App\Models\Posyandu;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Proses autentikasi pengguna.
     */
    public function login(Request $request): RedirectResponse
    {
        // Validasi format email dan kata sandi wajib diisi
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        // Pemetaan alias mundur jika pengguna login menggunakan email posyandu lawas
        $legacyEmailAliases = [
            'kader@lenteracilik.id' => 'siti.nurhaliza@lenteracilik.id',
            'kader.melati@lenteracilik.id' => 'rahmawati@lenteracilik.id',
            'kader.flamboyan@lenteracilik.id' => 'sri.wahyuni@lenteracilik.id',
            'kader.mawar@lenteracilik.id' => 'dewi.lestari@lenteracilik.id',
            'kader.dahlia@lenteracilik.id' => 'lisa.manoban@lenteracilik.id',
            'kader.cempaka@lenteracilik.id' => 'anisa.putri@lenteracilik.id',
            'kader.kenanga@lenteracilik.id' => 'nurul.hidayah@lenteracilik.id',
        ];

        $targetEmail = $credentials['email'];
        if (isset($legacyEmailAliases[$targetEmail])) {
            $credentials['email'] = $legacyEmailAliases[$targetEmail];
        }

        $remember = $request->boolean('remember');

        // Cocokkan email & password ke tabel users di database
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            // Tolak login jika akun berstatus nonaktif (is_active = false)
            if (!$user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Akun Anda dinonaktifkan. Silakan hubungi admin posyandu.',
                ]);
            }

            ActivityLogger::log('login', 'auth', "Pengguna {$user->name} ({$user->role}) berhasil masuk ke sistem.");

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan tidak sesuai.',
        ])->onlyInput('email');
    }

    /**
     * Tampilkan form registrasi akun orang tua (publik).
     */
    public function showRegisterForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.register');
    }

    /**
     * Proses pendaftaran mandiri akun orang tua.
     */
    public function register(RegisterOrangTuaRequest $request): RedirectResponse
    {
        // Validasi input registrasi orang tua (aturan di app/Http/Requests/RegisterOrangTuaRequest.php)
        $validated = $request->validated();

        // Transaksi database: simpan ke tabel users dan orang_tua secara bersamaan agar tidak pincang jika gagal
        $user = DB::transaction(function () use ($validated) {
            // Role dikunci secara mutlak ke 'orang_tua'
            $newUser = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'orang_tua',
                'no_hp' => $validated['no_hp'],
                'is_active' => true,
            ]);

            OrangTua::create([
                'user_id' => $newUser->id,
                'no_kartu_keluarga' => $validated['no_kartu_keluarga'] ?? null,
                'nama_ibu' => $validated['nama_ibu'],
                'nik_ibu' => $validated['nik_ibu'] ?? null,
                'pekerjaan_ibu' => $validated['pekerjaan_ibu'] ?? null,
                'nama_ayah' => $validated['nama_ayah'] ?? null,
                'nik_ayah' => $validated['nik_ayah'] ?? null,
                'pekerjaan_ayah' => $validated['pekerjaan_ayah'] ?? null,
                'no_hp' => $validated['no_hp'],
                'alamat_domisili' => $validated['alamat_domisili'],
                'rt' => $validated['rt'] ?? null,
                'rw' => $validated['rw'] ?? null,
            ]);

            return $newUser;
        });

        Auth::login($user);
        $request->session()->regenerate();

        ActivityLogger::log('register', 'auth', "Pendaftaran mandiri akun orang tua: {$user->name} ({$user->email}).");

        return redirect()->route('register.balita')->with('success', 'Akun orang tua berhasil didaftarkan! Silakan lengkapi langkah ke-2: daftarkan data buah hati (balita) Anda.');
    }

    /**
     * Tampilkan form registrasi balita (Langkah 2 Onboarding Orang Tua).
     */
    public function showRegisterBalitaForm(): View|RedirectResponse
    {
        // Jika sesi belum aktif, hubungkan otomatis ke akun orang tua terakhir
        if (!Auth::check()) {
            $latestOrangTua = User::where('role', 'orang_tua')->latest()->first();
            if ($latestOrangTua) {
                Auth::login($latestOrangTua);
            } else {
                return redirect()->route('register');
            }
        }

        $user = Auth::user();

        if (!$user->isOrangTua()) {
            return redirect()->route('balita.create');
        }

        $orangTua = $user->orangTua;
        if (!$orangTua) {
            $orangTua = OrangTua::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'nama_ibu' => $user->name,
                    'no_hp' => $user->no_hp ?? '081234567890',
                    'alamat_domisili' => 'Wilayah Domisili Posyandu',
                ]
            );
        }

        $posyanduList = Posyandu::orderBy('nama_posyandu', 'asc')->get();

        return view('auth.register_balita', compact('orangTua', 'posyanduList'));
    }

    /**
     * Proses pendaftaran balita mandiri oleh Orang Tua.
     */
    public function registerBalita(StoreBalitaMandiriRequest $request): RedirectResponse
    {
        // Pastikan pengguna memiliki sesi aktif
        if (!Auth::check()) {
            $latestOrangTua = User::where('role', 'orang_tua')->latest()->first();
            if ($latestOrangTua) {
                Auth::login($latestOrangTua);
            }
        }

        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->withErrors('Silakan masuk terlebih dahulu untuk mendaftarkan buah hati.');
        }

        $orangTua = $user->orangTua;
        if (!$orangTua) {
            $orangTua = OrangTua::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'nama_ibu' => $user->name,
                    'no_hp' => $user->no_hp ?? '081234567890',
                    'alamat_domisili' => 'Wilayah Domisili Posyandu',
                ]
            );
        }

        $validated = $request->validated();

        $fotoName = null;
        if ($request->hasFile('foto_profil')) {
            $file = $request->file('foto_profil');
            $fotoName = 'balita_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/balita'), $fotoName);
        }

        // Query transaksi: simpan/perbarui data ke tabel balita dan hubungkan ke tabel pivot balita_orang_tua
        $balita = DB::transaction(function () use ($validated, $orangTua, $request, $fotoName) {
            $nik = !empty($validated['nik']) ? substr(preg_replace('/[^0-9]/', '', (string)$validated['nik']), 0, 16) : null;
            $posyanduId = $validated['posyandu_id'] ?? (Posyandu::first()?->id ?? 1);

            // Periksa jika balita dengan NIK ini sudah ada di database untuk mencegah error 1062 Duplicate entry
            $existingBalita = $nik ? Balita::where('nik', $nik)->first() : null;

            if ($existingBalita) {
                $existingBalita->update([
                    'posyandu_id' => $posyanduId,
                    'nama_lengkap' => $validated['nama_lengkap'],
                    'nama_panggilan' => $validated['nama_panggilan'] ?? $existingBalita->nama_panggilan,
                    'jenis_kelamin' => $validated['jenis_kelamin'],
                    'tempat_lahir' => $validated['tempat_lahir'],
                    'tanggal_lahir' => $validated['tanggal_lahir'],
                    'anak_ke' => $validated['anak_ke'] ?? $existingBalita->anak_ke ?? 1,
                    'berat_badan_lahir' => $validated['berat_badan_lahir'],
                    'panjang_badan_lahir' => $validated['panjang_badan_lahir'],
                    'lingkar_kepala_lahir' => $validated['lingkar_kepala_lahir'] ?? $existingBalita->lingkar_kepala_lahir,
                    'golongan_darah' => $validated['golongan_darah'] ?? $existingBalita->golongan_darah ?? 'Tidak Tahu',
                    'memiliki_buku_kia' => $request->boolean('memiliki_buku_kia', true),
                    'status_aktif' => true,
                    'catatan_khusus' => $validated['catatan_khusus'] ?? $existingBalita->catatan_khusus,
                ]);

                if ($fotoName) {
                    $existingBalita->foto_profil = $fotoName;
                    $existingBalita->save();
                }

                if ($orangTua && !$existingBalita->orangTua()->where('orang_tua_id', $orangTua->id)->exists()) {
                    $existingBalita->orangTua()->attach($orangTua->id, [
                        'hubungan' => $validated['hubungan'] ?? 'ibu_kandung',
                        'is_primary_contact' => true,
                    ]);
                }

                return $existingBalita;
            }

            // Buat record balita baru
            $newBalita = Balita::create([
                'posyandu_id' => $posyanduId,
                'nama_lengkap' => $validated['nama_lengkap'],
                'nama_panggilan' => $validated['nama_panggilan'] ?? null,
                'foto_profil' => $fotoName,
                'nik' => $nik,
                'no_kartu_keluarga' => $orangTua ? ($orangTua->no_kartu_keluarga ?? null) : null,
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tempat_lahir' => $validated['tempat_lahir'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'anak_ke' => $validated['anak_ke'] ?? 1,
                'berat_badan_lahir' => $validated['berat_badan_lahir'],
                'panjang_badan_lahir' => $validated['panjang_badan_lahir'],
                'lingkar_kepala_lahir' => $validated['lingkar_kepala_lahir'] ?? null,
                'golongan_darah' => $validated['golongan_darah'] ?? 'Tidak Tahu',
                'memiliki_buku_kia' => $request->boolean('memiliki_buku_kia', true),
                'status_aktif' => true,
                'catatan_khusus' => $validated['catatan_khusus'] ?? null,
            ]);

            if ($orangTua) {
                $newBalita->orangTua()->attach($orangTua->id, [
                    'hubungan' => $validated['hubungan'] ?? 'ibu_kandung',
                    'is_primary_contact' => true,
                ]);
            }

            return $newBalita;
        });

        ActivityLogger::log('create', 'balita', "Pendaftaran data balita berhasil masuk ke basis data: {$balita->nama_lengkap} (ID: {$balita->id})");

        return redirect()->route('balita.show', $balita)->with('success', "Alhamdulillah! Data buah hati {$balita->nama_lengkap} berhasil masuk dan tersimpan aman di database. Buku KMS & jadwal posyandu sudah aktif.");
    }

    /**
     * Logout pengguna.
     */
    public function logout(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            ActivityLogger::log('logout', 'auth', 'Pengguna keluar dari sistem.');
            Auth::logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar dari sistem.');
    }
}
