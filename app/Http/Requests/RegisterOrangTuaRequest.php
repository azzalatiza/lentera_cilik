<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterOrangTuaRequest extends FormRequest
{
    // File validasi form pendaftaran akun orang tua (AuthController::register)
    public function authorize(): bool
    {
        return true; // Pendaftaran publik terbuka untuk orang tua
    }

    /**
     * Sanitasi dan normalisasi input pendaftaran akun orang tua.
     */
    protected function prepareForValidation(): void
    {
        $merge = [];
        if (!$this->filled('nama_ibu') && $this->filled('name')) {
            $merge['nama_ibu'] = $this->input('name');
        }
        foreach (['nik_ibu', 'nik_ayah', 'no_kartu_keluarga', 'no_hp'] as $field) {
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
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'no_hp' => ['required', 'string', 'max:20'],
            'nama_ibu' => ['required', 'string', 'max:100'],
            'nik_ibu' => ['nullable', 'string', 'max:16'],
            'pekerjaan_ibu' => ['nullable', 'string', 'max:100'],
            'nama_ayah' => ['nullable', 'string', 'max:100'],
            'nik_ayah' => ['nullable', 'string', 'max:16'],
            'pekerjaan_ayah' => ['nullable', 'string', 'max:100'],
            'no_kartu_keluarga' => ['nullable', 'string', 'max:16'],
            'alamat_domisili' => ['required', 'string', 'max:500'],
            'rt' => ['nullable', 'string', 'max:5'],
            'rw' => ['nullable', 'string', 'max:5'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama akun wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar di sistem Lentera Cilik. Silakan masuk dengan akun tersebut.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'alamat_domisili.required' => 'Alamat domisili lengkap wajib diisi.',
        ];
    }
}
