<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePemeriksaanRequest extends FormRequest
{
    // File validasi form input pemeriksaan balita (dipanggil otomatis oleh PemeriksaanController::store)
    public function authorize(): bool
    {
        // Hanya kader lapangan yang berwenang mencatat pemeriksaan antropometri fisik
        return $this->user() && $this->user()->isKader();
    }

    /**
     * Normalisasi input sebelum validasi (mengubah koma jadi titik desimal dan string kosong jadi null).
     */
    protected function prepareForValidation(): void
    {
        $bb = $this->input('berat_badan');
        $tb = $this->input('tinggi_badan');
        $lk = $this->input('lingkar_kepala');
        $lila = $this->input('lingkar_lengan_atas');

        $this->merge([
            'berat_badan' => ($bb !== null && $bb !== '') ? (float) str_replace(',', '.', (string) $bb) : null,
            'tinggi_badan' => ($tb !== null && $tb !== '') ? (float) str_replace(',', '.', (string) $tb) : null,
            'lingkar_kepala' => ($lk !== null && $lk !== '') ? (float) str_replace(',', '.', (string) $lk) : null,
            'lingkar_lengan_atas' => ($lila !== null && $lila !== '') ? (float) str_replace(',', '.', (string) $lila) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'balita_id' => ['required', 'exists:balita,id'],
            'kunjungan_posyandu_id' => ['nullable', 'exists:kunjungan_posyandu,id'],
            'tanggal_pemeriksaan' => ['required', 'date', 'before_or_equal:today'],
            'berat_badan' => ['required', 'numeric', 'min:1.5', 'max:45.0'],
            'tinggi_badan' => ['required', 'numeric', 'min:40.0', 'max:135.0'],
            'lingkar_kepala' => ['nullable', 'numeric', 'min:25.0', 'max:60.0'],
            'lingkar_lengan_atas' => ['nullable', 'numeric', 'min:8.0', 'max:30.0'],
            'tanggal_pemeriksaan' => ['required', 'date'],
            'berat_badan' => ['required', 'numeric', 'min:1.0', 'max:50.0'],
            'tinggi_badan' => ['required', 'numeric', 'min:35.0', 'max:150.0'],
            'lingkar_kepala' => ['nullable', 'numeric', 'min:20.0', 'max:65.0'],
            'lingkar_lengan_atas' => ['nullable', 'numeric', 'min:5.0', 'max:35.0'],
            'cara_pengukuran_tinggi' => ['required', 'in:terlentang,berdiri'],
            'pemberian_vitamin_a' => ['nullable', 'in:tidak,merah,biru'],
            'pemberian_obat_cacing' => ['nullable', 'boolean'],
            'pemberian_pmt' => ['nullable', 'boolean'],
            'asi_eksklusif' => ['nullable', 'boolean'],
            'catatan_kader' => ['nullable', 'string', 'max:500'],
            'foto_dokumentasi' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ];
    }

    public function messages(): array
    {
        return [
            'balita_id.required' => 'Pilih balita yang diperiksa.',
            'balita_id.required' => 'Wajib memilih nama balita yang diperiksa.',
            'balita_id.exists' => 'Data balita yang dipilih tidak ditemukan dalam sistem.',
            'tanggal_pemeriksaan.required' => 'Tanggal pemeriksaan wajib diisi.',
            'tanggal_pemeriksaan.before_or_equal' => 'Tanggal pemeriksaan tidak boleh di masa mendatang.',
            'tanggal_pemeriksaan.date' => 'Format tanggal pemeriksaan tidak valid.',
            'berat_badan.required' => 'Berat badan (kg) wajib diukur dan diisi.',
            'berat_badan.numeric' => 'Berat badan harus berupa angka (contoh: 10.25).',
            'berat_badan.min' => 'Berat badan minimal adalah 1.0 kg.',
            'berat_badan.max' => 'Berat badan maksimal adalah 50.0 kg.',
            'tinggi_badan.required' => 'Tinggi / panjang badan (cm) wajib diukur dan diisi.',
            'tinggi_badan.numeric' => 'Tinggi badan harus berupa angka (contoh: 82.5).',
            'tinggi_badan.min' => 'Tinggi badan minimal adalah 35.0 cm.',
            'tinggi_badan.max' => 'Tinggi badan maksimal adalah 150.0 cm.',
            'lingkar_kepala.numeric' => 'Lingkar kepala harus berupa angka.',
            'lingkar_kepala.min' => 'Lingkar kepala minimal adalah 20.0 cm.',
            'lingkar_kepala.max' => 'Lingkar kepala maksimal adalah 65.0 cm.',
            'lingkar_lengan_atas.numeric' => 'Lingkar lengan atas (LiLA) harus berupa angka.',
            'lingkar_lengan_atas.min' => 'LiLA minimal adalah 5.0 cm.',
            'lingkar_lengan_atas.max' => 'LiLA maksimal adalah 35.0 cm.',
            'cara_pengukuran_tinggi.required' => 'Pilih posisi pengukuran tinggi (terlentang / berdiri).',
            'cara_pengukuran_tinggi.in' => 'Posisi ukur tinggi harus terlentang atau berdiri.',
        ];
    }
}
