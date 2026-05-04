<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateJukirRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_lengkap' => 'required|string|max:255',
            'nik'          => 'required|string|size:16|unique:jukirs,nik,' . $this->jukir->id,
            'no_hp'        => 'required|string|max:15',
            'alamat'       => 'required|string',
            'lokasi_id'    => 'required|exists:lokasi_parkirs,id',
            'staf_id'      => 'required|exists:users,id',
            'status'       => 'required|in:aktif,tidak_aktif,prospek_mitra,mitra_resmi',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'catatan'      => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'nik.size'   => 'NIK harus terdiri dari tepat 16 digit.',
            'nik.unique' => 'NIK ini sudah terdaftar di sistem.',
        ];
    }
}
