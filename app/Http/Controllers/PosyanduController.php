<?php

namespace App\Http\Controllers;

use App\Models\Posyandu;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class PosyanduController extends Controller
{
    /**
     * Daftar posyandu terdaftar.
     */
    public function index(): View
    {
        // Query semua posyandu beserta kader dan jumlah balita & jadwal (tabel posyandu)
        $posyandus = Posyandu::with(['kader'])
            ->withCount(['balita', 'jadwalPosyandu'])
            ->orderBy('nama_posyandu', 'asc')
            ->get();

        // Query semua akun user dengan role kader untuk pilihan penugasan
        $allKaders = User::where('role', 'kader')
            ->with('posyandu')
            ->orderBy('name', 'asc')
            ->get();

        return view('posyandu.index', compact('posyandus', 'allKaders'));
    }

    /**
     * Tambah data posyandu baru beserta penugasan kader opsional (Admin).
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_posyandu' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string'],
            'rt' => ['nullable', 'string', 'max:5'],
            'rw' => ['nullable', 'string', 'max:5'],
            'kelurahan_desa' => ['required', 'string', 'max:100'],
            'kecamatan' => ['required', 'string', 'max:100'],
            'kota_kabupaten' => ['required', 'string', 'max:100'],
            'nama_penanggung_jawab' => ['nullable', 'string', 'max:100'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'kader_ids' => ['nullable', 'array'],
            'kader_ids.*' => ['exists:users,id'],
        ]);

        $posyanduData = collect($validated)->except('kader_ids')->toArray();
        $posyandu = Posyandu::create($posyanduData);

        // Tugaskan kader yang dipilih jika ada
        if (!empty($validated['kader_ids'])) {
            User::whereIn('id', $validated['kader_ids'])->update(['posyandu_id' => $posyandu->id]);
        }

        ActivityLogger::log('create', 'posyandu', "Mendaftarkan Posyandu baru: {$posyandu->nama_posyandu}");

        return back()->with('success', "Posyandu {$posyandu->nama_posyandu} berhasil didaftarkan beserta kader yang ditugaskan.");
    }

    /**
     * Update data posyandu (Admin).
     */
    public function update(Request $request, Posyandu $posyandu): RedirectResponse
    {
        $validated = $request->validate([
            'nama_posyandu' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string'],
            'rt' => ['nullable', 'string', 'max:5'],
            'rw' => ['nullable', 'string', 'max:5'],
            'kelurahan_desa' => ['required', 'string', 'max:100'],
            'kecamatan' => ['required', 'string', 'max:100'],
            'kota_kabupaten' => ['required', 'string', 'max:100'],
            'nama_penanggung_jawab' => ['nullable', 'string', 'max:100'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
        ]);

        $posyandu->update($validated);

        ActivityLogger::log('update', 'posyandu', "Memperbarui informasi Posyandu: {$posyandu->nama_posyandu}");

        return back()->with('success', "Posyandu {$posyandu->nama_posyandu} berhasil diperbarui.");
    }

    /**
     * Kelola / Perbarui penugasan kader di posyandu tertentu (Admin).
     */
    public function assignKader(Request $request, Posyandu $posyandu): RedirectResponse
    {
        $validated = $request->validate([
            'kader_ids' => ['nullable', 'array'],
            'kader_ids.*' => ['exists:users,id'],
        ]);

        $selectedIds = $validated['kader_ids'] ?? [];

        // Lepas kader yang sebelumnya bertugas di posyandu ini tapi tidak dicentang lagi
        User::where('posyandu_id', $posyandu->id)
            ->whereNotIn('id', $selectedIds)
            ->update(['posyandu_id' => null]);

        // Tetapkan kader yang dipilih ke posyandu ini
        if (!empty($selectedIds)) {
            User::whereIn('id', $selectedIds)->update(['posyandu_id' => $posyandu->id]);
        }

        ActivityLogger::log('update', 'posyandu', "Admin memperbarui penugasan kader di posyandu {$posyandu->nama_posyandu}.");

        return back()->with('success', "Penugasan kader untuk {$posyandu->nama_posyandu} berhasil disimpan.");
    }

    /**
     * Buat akun kader baru langsung dari halaman posyandu dan langsung ditugaskan (Admin).
     */
    public function quickCreateKader(Request $request, Posyandu $posyandu): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'no_hp' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'name.required' => 'Nama kader wajib diisi.',
            'email.required' => 'Alamat email kader wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar di sistem.',
            'no_hp.required' => 'Nomor HP/WA wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        $kader = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'],
            'password' => Hash::make($validated['password']),
            'role' => 'kader',
            'posyandu_id' => $posyandu->id,
            'is_active' => true,
        ]);

        ActivityLogger::log('create', 'user', "Admin membuat akun kader baru: {$kader->name} ({$kader->email}) untuk {$posyandu->nama_posyandu}.");

        return back()->with('success', "Akun kader '{$kader->name}' berhasil dibuat dan langsung ditugaskan di {$posyandu->nama_posyandu}!");
    }

    /**
     * Hapus posyandu (Admin).
     */
    public function destroy(Posyandu $posyandu): RedirectResponse
    {
        $balitaCount = $posyandu->balita()->count();
        if ($balitaCount > 0) {
            return back()->with('error', "Posyandu '{$posyandu->nama_posyandu}' tidak dapat dihapus karena masih menaungi {$balitaCount} balita. Pindahkan data balita ke posyandu lain terlebih dahulu.");
        }

        $nama = $posyandu->nama_posyandu;

        // Unlink kaders assigned to this posyandu
        $posyandu->kader()->update(['posyandu_id' => null]);

        // Delete any past schedule
        $posyandu->jadwalPosyandu()->delete();

        $posyandu->delete();

        ActivityLogger::log('delete', 'posyandu', "Menghapus unit Posyandu: {$nama}");

        return back()->with('success', "Unit Posyandu '{$nama}' berhasil dihapus.");
    }
}
