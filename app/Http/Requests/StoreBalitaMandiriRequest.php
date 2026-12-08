<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBalitaMandiriRequest extends FormRequest
{
    // File validasi pendaftaran balita mandiri oleh orang tua (AuthController::registerBalita)
    /**
     * Tentukan apakah pengguna diizinkan melakukan request ini.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalisasi dan sanitasi input sebelum validasi agar ramah pengguna Indonesia.
     */
    protected function prepareForValidation(): void
    {
        $merge = [];
        if ($this->has('berat_badan_lahir') && $this->input('berat_badan_lahir') !== null && $this->input('berat_badan_lahir') !== '') {
            $bb = str_replace(',', '.', trim((string) $this->input('berat_badan_lahir')));
            if (is_numeric($bb) && (float) $bb > 100) {
                $bb = (string) round((float) $bb / 1000, 2);
            }
            $merge['berat_badan_lahir'] = $bb;
        }
        if ($this->has('panjang_badan_lahir') && $this->input('panjang_badan_lahir') !== null && $this->input('panjang_badan_lahir') !== '') {
            $merge['panjang_badan_lahir'] = str_replace(',', '.', trim((string) $this->input('panjang_badan_lahir')));
        }
        if ($this->has('lingkar_kepala_lahir') && $this->input('lingkar_kepala_lahir') !== null && $this->input('lingkar_kepala_lahir') !== '') {
            $merge['lingkar_kepala_lahir'] = str_replace(',', '.', trim((string) $this->input('lingkar_kepala_lahir')));
        }
        if ($this->has('nik') && $this->input('nik') !== null) {
            $cleanNik = preg_replace('/[^0-9]/', '', (string) $this->input('nik'));
            $merge['nik'] = $cleanNik !== '' ? substr($cleanNik, 0, 16) : null;
        }
        if (!$this->filled('posyandu_id')) {
            $merge['posyandu_id'] = \App\Models\Posyandu::first()?->id ?? 1;
        }
        if (!$this->filled('hubungan')) {
            $merge['hubungan'] = 'ibu_kandung';
        }
        if (!$this->filled('tempat_lahir')) {
            $merge['tempat_lahir'] = 'Kota Bandung';
        }
        if (!$this->filled('anak_ke')) {
            $merge['anak_ke'] = 1;
        }
        if (!empty($merge)) {
            $this->merge($merge);
        }
    }

    /**
     * Aturan validasi pendaftaran balita mandiri oleh orang tua.
     */
    public function rules(): array
    {
        return [
            'posyandu_id' => ['required', 'exists:posyandu,id'],
            'nama_lengkap' => ['required', 'string', 'max:120'],
            'nama_panggilan' => ['nullable', 'string', 'max:50'],
            'foto_profil' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif,svg', 'max:10240'],
            'nik' => ['nullable', 'string', 'max:16'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
            'anak_ke' => ['nullable', 'integer', 'min:1', 'max:50'],
            'berat_badan_lahir' => ['required', 'numeric', 'min:0.1', 'max:30.0'],
            'panjang_badan_lahir' => ['required', 'numeric', 'min:10.0', 'max:120.0'],
            'lingkar_kepala_lahir' => ['nullable', 'numeric', 'min:10.0', 'max:80.0'],
            'golongan_darah' => ['nullable', 'in:A,B,AB,O,Tidak Tahu'],
            'memiliki_buku_kia' => ['nullable', 'boolean'],
            'hubungan' => ['nullable', 'in:ibu_kandung,ayah_kandung,wali'],
            'catatan_khusus' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Pesan kustom validasi dalam Bahasa Indonesia yang ramah pengguna.
     */
    public function messages(): array
    {
        return [
            'posyandu_id.required' => 'Silakan pilih Posyandu terdekat di domisili Anda.',
            'posyandu_id.exists' => 'Posyandu yang dipilih tidak valid atau belum terdaftar.',
            'nama_lengkap.required' => 'Nama lengkap buah hati wajib diisi.',
            'nama_lengkap.max' => 'Nama lengkap buah hati maksimal 120 karakter.',
            'nik.max' => 'NIK balita maksimal 16 digit.',
            'jenis_kelamin.required' => 'Jenis kelamin anak wajib dipilih.',
            'tempat_lahir.required' => 'Tempat lahir buah hati wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir buah hati wajib diisi.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh di masa mendatang.',
            'anak_ke.integer' => 'Urutan anak ke harus berupa angka.',
            'anak_ke.min' => 'Urutan anak ke minimal 1.',
            'berat_badan_lahir.required' => 'Berat badan saat lahir (kg) wajib diisi.',
            'berat_badan_lahir.numeric' => 'Berat badan lahir harus berupa angka desimal (contoh: 3.25).',
            'berat_badan_lahir.min' => 'Berat badan lahir minimal 0.1 kg.',
            'panjang_badan_lahir.required' => 'Panjang badan saat lahir (cm) wajib diisi.',
            'panjang_badan_lahir.numeric' => 'Panjang badan lahir harus berupa angka desimal (contoh: 49.5).',
            'panjang_badan_lahir.min' => 'Panjang badan lahir minimal 10.0 cm.',
            'lingkar_kepala_lahir.numeric' => 'Lingkar kepala lahir harus berupa angka desimal (contoh: 33.5).',
            'lingkar_kepala_lahir.min' => 'Lingkar kepala lahir minimal 10.0 cm (standar bayi baru lahir berkisar 30 - 38 cm).',
            'lingkar_kepala_lahir.max' => 'Lingkar kepala lahir maksimal 80.0 cm.',
            'foto_profil.image' => 'Berkas foto anak harus berupa gambar valid (JPG, PNG, atau WEBP).',
            'foto_profil.max' => 'Ukuran foto anak maksimal 10 MB.',
        ];
    }
}
