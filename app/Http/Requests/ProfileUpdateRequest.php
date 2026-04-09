<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'username'     => ['required', 'string', 'max:50', Rule::unique(User::class, 'username')->ignore($this->user()->id_user, 'id_user')],
            'nis'          => ['nullable', 'string', 'max:20', Rule::unique(User::class, 'nis')->ignore($this->user()->id_user, 'id_user')],
            'kelas'        => ['nullable', 'string', 'max:20'],
            'alamat'       => ['nullable', 'string', 'max:500'],
        ];
    }
}