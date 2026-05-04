<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSetoranRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'jukir_id'        => 'required|exists:jukirs,id',
            'lokasi_id'       => 'required|exists:lokasi_parkirs,id',
            'jumlah'          => 'required|numeric|min:0',
            'tanggal_setoran' => 'required|date',
            'periode'         => 'required|in:harian,mingguan,bulanan',
            'catatan'         => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'jukir_id.required'  => 'Jukir harus dipilih.',
            'lokasi_id.required' => 'Lokasi harus dipilih.',
            'jumlah.min'         => 'Jumlah setoran tidak boleh negatif.',
        ];
    }
}
