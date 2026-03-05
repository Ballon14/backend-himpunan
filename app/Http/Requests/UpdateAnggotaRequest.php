<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAnggotaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['sometimes', 'required', 'string', 'max:255'],
            'nim' => ['sometimes', 'required', 'string', 'max:50', Rule::unique('anggotas', 'nim')->ignore($this->route('anggota'))],
            'jurusan' => ['sometimes', 'required', 'string', 'max:255'],
            'angkatan' => ['sometimes', 'required', 'string', 'max:10'],
            'jabatan' => ['nullable', 'string', 'max:255'],
            'status_aktif' => ['sometimes', 'boolean'],
        ];
    }
}
