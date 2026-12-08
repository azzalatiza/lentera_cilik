<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreJadwalPosyanduRequest extends FormRequest
{
    // File validasi form pembuatan jadwal posyandu (JadwalController::store)
    public function authorize(): bool
    {
        return $this->user() && ($this->user()->isAdmin() || $this->user()->isKader());
    }

    /**
     * Pastikan kader otomatis membuat jadwal untuk posyandunya sendiri.
     */
    protected function prepareForValidation(): void
    {
        if ($this->user() && $this->user()->isKader() && $this->user()->posyandu_id) {
            $this->merge([
                'posyandu_id' => $this->user()->posyandu_id,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'posyandu_id' => ['required', 'exists:posyandu,id'],
            'tanggal_pelaksanaan' => ['required', 'date'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'tema_kegiatan' => ['required', 'string', 'max:150'],
            'lokasi' => ['nullable', 'string', 'max:200'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'posyandu_id.required' => 'Pilih unit posyandu.',
            'tanggal_pelaksanaan.required' => 'Tanggal pelaksanaan kegiatan wajib diisi.',
            'jam_selesai.after' => 'Jam selesai kegiatan harus setelah jam mulai.',
            'tema_kegiatan.required' => 'Tema atau agenda kegiatan wajib diisi.',
        ];
    }
}
