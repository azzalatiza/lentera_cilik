<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBalitaRequest extends FormRequest
{
    // File validasi form tambah data balita oleh admin/kader (BalitaController::store)
    public function authorize(): bool
    {
        // Hanya admin atau kader yang dapat mendaftarkan data balita
        return $this->user() && ($this->user()->isAdmin() || $this->user()->isKader());
    }

    /**
     * Pastikan kader otomatis menugaskan balita ke posyandunya sendiri
     * dan normalisasi input (koma ke titik, gram ke kg, NIK).
     */
    protected function prepareForValidation(): void
    {
        $merge = [];
        if ($this->user() && $this->user()->isKader() && $this->user()->posyandu_id) {
            $merge['posyandu_id'] = $this->user()->posyandu_id;
        }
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
        foreach (['nik', 'no_kartu_keluarga'] as $field) {
            if ($this->has($field) && $this->input($field) !== null) {
                $cleaned = preg_replace('/[^0-9]/', '', (string) $this->input($field));
                $merge[$field] = $cleaned !== '' ? substr($cleaned, 0, 16) : null;
            }
        }
        if (!empty($merge)) {
            $this->merge($merge);
        }
    }

    public function rules(): array
    {
        return [
            'posyandu_id' => ['required', 'exists:posyandu,id'],
            'nama_lengkap' => ['required', 'string', 'max:120'],
            'nama_panggilan' => ['nullable', 'string', 'max:50'],
            'foto_profil' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif,svg', 'max:10240'],
            'nik' => ['nullable', 'string', 'max:16'],
            'no_kartu_keluarga' => ['nullable', 'string', 'max:16'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
            'anak_ke' => ['nullable', 'integer', 'min:1', 'max:50'],
            'berat_badan_lahir' => ['required', 'numeric', 'min:0.1', 'max:30.0'],
            'panjang_badan_lahir' => ['required', 'numeric', 'min:10.0', 'max:120.0'],
            'lingkar_kepala_lahir' => ['nullable', 'numeric', 'min:0.0', 'max:80.0'],
            'golongan_darah' => ['nullable', 'in:A,B,AB,O,Tidak Tahu'],
            'memiliki_buku_kia' => ['nullable', 'boolean'],
            'status_aktif' => ['nullable', 'boolean'],
            'orang_tua_id' => ['nullable', 'exists:orang_tua,id'],
            'hubungan_orang_tua' => ['nullable', 'in:ibu_kandung,ayah_kandung,wali'],
            'catatan_khusus' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'posyandu_id.required' => 'Pilih posyandu binaan balita.',
            'nama_lengkap.required' => 'Nama lengkap anak wajib diisi.',
            'nik.max' => 'NIK balita maksimal 16 digit.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh di masa mendatang.',
            'berat_badan_lahir.required' => 'Berat badan lahir wajib diisi.',
            'berat_badan_lahir.min' => 'Berat lahir minimal 0.1 kg.',
            'panjang_badan_lahir.required' => 'Panjang badan lahir wajib diisi.',
            'panjang_badan_lahir.min' => 'Panjang badan lahir minimal 10.0 cm.',
            'lingkar_kepala_lahir.numeric' => 'Lingkar kepala lahir harus berupa angka.',
            'lingkar_kepala_lahir.min' => 'Lingkar kepala lahir minimal 5.0 cm.',
            'lingkar_kepala_lahir.max' => 'Lingkar kepala lahir maksimal 80.0 cm.',
        ];
    }
}
