<?php

namespace App\Http\Controllers;

use App\Models\Kader;
use App\Models\OrangTua;
use App\Models\Posyandu;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Tampilkan daftar akun pengguna (Kader & Orang Tua).
     */
    public function index(Request $request): View
    {
        $roleFilter = $request->input('role', 'kader');
        if (!in_array($roleFilter, ['kader', 'orang_tua', 'all'], true)) {
            $roleFilter = 'kader';
        }

        // Query daftar akun kader & orang tua beserta relasi profil & posyandu (tabel users)
        $query = User::with(['orangTua.balita', 'posyandu']);
        $query = User::with(['orangTua.balita', 'posyandu', 'kader.posyandu']);

        if ($roleFilter !== 'all') {
            $query->where('role', $roleFilter);
        } else {
            $query->whereIn('role', ['kader', 'orang_tua']);
        }

        if ($request->filled('q')) {
            $search = '%' . $request->input('q') . '%';
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', $search)
                    ->orWhere('email', 'like', $search)
                    ->orWhere('no_hp', 'like', $search);
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();

        $totalKader = User::where('role', 'kader')->count();
        $totalKaderAktif = User::where('role', 'kader')->where('is_active', true)->count();
        $totalOrangTua = User::where('role', 'orang_tua')->count();
        $totalOrangTuaAktif = User::where('role', 'orang_tua')->where('is_active', true)->count();

        $posyanduList = Posyandu::orderBy('nama_posyandu', 'asc')->get();

        return view('users.index', compact(
            'users',
            'roleFilter',
            'totalKader',
            'totalKaderAktif',
            'totalOrangTua',
            'totalOrangTuaAktif',
            'posyanduList'
        ));
    }

    /**
     * Daftarkan akun Kader baru oleh Admin.
     */
    public function storeKader(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'no_hp' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8'],
            'posyandu_id' => ['nullable', 'exists:posyandu,id'],
        ], [
            'name.required' => 'Nama kader wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar di sistem.',
            'no_hp.required' => 'Nomor HP/WhatsApp wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        // Query INSERT akun login ke tabel users dan profil detail ke tabel kader
        $kader = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'],
            'password' => Hash::make($validated['password']),
            'role' => 'kader',
            'posyandu_id' => $validated['posyandu_id'] ?? null,
            'is_active' => true,
        ]);

        Kader::create([
            'user_id' => $kader->id,
            'posyandu_id' => $validated['posyandu_id'] ?? null,
            'nik' => $request->input('nik') ?? null,
            'nama_lengkap' => $validated['name'],
            'jabatan' => $request->input('jabatan') ?? 'Kader Posyandu',
            'no_sk_tugas' => $request->input('no_sk_tugas') ?? ('SK-POSYANDU/' . date('Y') . '/' . str_pad($kader->id, 3, '0', STR_PAD_LEFT)),
            'tanggal_mulai_tugas' => $request->input('tanggal_mulai_tugas') ?? date('Y-m-d'),
            'no_hp' => $validated['no_hp'],
            'alamat' => $kader->posyandu ? $kader->posyandu->alamat : null,
            'status_aktif' => true,
        ]);

        ActivityLogger::log('create', 'user', "Admin menambahkan akun kader baru: {$kader->name} ({$kader->email}).");

        return back()->with('success', "Akun kader untuk {$kader->name} berhasil dibuat!");
        return back()->with('success', "Akun dan profil kader untuk {$kader->name} berhasil dibuat!");
    }

    /**
     * Daftarkan akun & profil Orang Tua baru oleh Admin.
     */
    public function storeOrangTua(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'no_hp' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8'],
            'nama_ibu' => ['required', 'string', 'max:100'],
            'nik_ibu' => ['nullable', 'string', 'digits:16'],
            'pekerjaan_ibu' => ['nullable', 'string', 'max:100'],
            'nama_ayah' => ['nullable', 'string', 'max:100'],
            'nik_ayah' => ['nullable', 'string', 'digits:16'],
            'pekerjaan_ayah' => ['nullable', 'string', 'max:100'],
            'no_kartu_keluarga' => ['nullable', 'string', 'digits:16'],
            'alamat_domisili' => ['required', 'string', 'max:500'],
            'rt' => ['nullable', 'string', 'max:5'],
            'rw' => ['nullable', 'string', 'max:5'],
        ], [
            'name.required' => 'Nama pengguna/wali wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'nama_ibu.required' => 'Nama ibu kandung wajib diisi.',
            'alamat_domisili.required' => 'Alamat domisili lengkap wajib diisi.',
        ]);

        // Query INSERT akun login ke tabel users dan profil keluarga ke tabel orang_tua
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'],
            'password' => Hash::make($validated['password']),
            'role' => 'orang_tua',
            'is_active' => true,
        ]);

        OrangTua::create([
            'user_id' => $user->id,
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

        ActivityLogger::log('create', 'user', "Admin mendaftarkan akun orang tua baru: {$user->name} ({$user->email}).");

        return back()->with('success', "Akun dan profil orang tua untuk {$validated['nama_ibu']} berhasil dibuat!");
    }

    /**
     * Tetapkan unit Posyandu untuk kader.
     */
    public function assignPosyandu(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'posyandu_id' => ['nullable', 'exists:posyandu,id'],
        ]);

        $user->posyandu_id = $validated['posyandu_id'] ?? null;
        $user->save();

        if ($user->kader) {
            $user->kader->posyandu_id = $validated['posyandu_id'] ?? null;
            $user->kader->save();
        }

        $posName = $user->posyandu ? $user->posyandu->nama_posyandu : 'Belum Ditugaskan';
        ActivityLogger::log('update', 'user', "Admin mengubah penugasan posyandu untuk kader {$user->name} ke {$posName}.");

        return back()->with('success', "Penugasan Posyandu untuk {$user->name} berhasil diperbarui menjadi {$posName}.");
    }

    /**
     * Ubah status aktif/nonaktif akun pengguna.
     */
    public function toggleStatus(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun administrator Anda sendiri.');
        }

        $user->is_active = !$user->is_active;
        $user->save();

        if ($user->kader) {
            $user->kader->status_aktif = $user->is_active;
            $user->kader->save();
        }

        $statusText = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        ActivityLogger::log(
            'update',
            'user',
            "Admin mengubah status akun {$user->name} ({$user->role}) menjadi {$statusText}."
        );

        return back()->with('success', "Akun {$user->name} berhasil {$statusText}.");
    }

    /**
     * Reset kata sandi pengguna oleh Admin.
     */
    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'new_password' => ['required', 'string', 'min:8'],
        ], [
            'new_password.required' => 'Kata sandi baru wajib diisi.',
            'new_password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        $user->password = Hash::make($validated['new_password']);
        $user->save();

        ActivityLogger::log('update', 'user', "Admin mereset kata sandi pengguna: {$user->name} ({$user->email}).");

        return back()->with('success', "Kata sandi untuk {$user->name} berhasil diperbarui.");
    }
}
