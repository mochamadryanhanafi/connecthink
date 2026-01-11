<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_siswa' => ['required', 'string', 'max:255'],
            'nis'        => ['required', 'string', 'unique:siswas,nis'],
            'kelas_id'   => ['required', 'exists:kelas,id'],
        ];
    }
}