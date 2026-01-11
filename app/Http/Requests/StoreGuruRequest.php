<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGuruRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_guru' => ['required', 'string', 'max:255'],
            'nip'       => ['required', 'string', 'unique:gurus,nip'],
            'kelas_id'  => ['nullable', 'exists:kelas,id'],
        ];
    }
}