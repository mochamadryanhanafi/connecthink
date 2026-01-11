<?php

namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSiswaRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'nama_siswa' => ['required', 'string', 'max:255'],
            'nis'        => ['required', 'string', 'unique:siswas,nis,'.$this->id],
            'kelas_id'   => ['required', 'exists:kelas,id'],
        ];
    }
}