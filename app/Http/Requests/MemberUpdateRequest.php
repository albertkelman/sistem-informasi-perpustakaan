<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MemberUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $memberId = $this->route('member');

        return [
            'name'  => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('members', 'email')->ignore($memberId),
            ],
            'phone'   => 'required|string|regex:/^[0-9+\-\s()]{8,20}$/',
            'address' => 'required|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'    => 'Nama member wajib diisi',
            'name.max'         => 'Nama maksimal 255 karakter',
            'email.required'   => 'Email wajib diisi',
            'email.email'      => 'Format email tidak valid',
            'email.unique'     => 'Email sudah terdaftar sebagai member lain',
            'phone.required'   => 'Nomor telepon wajib diisi',
            'phone.regex'      => 'Format nomor telepon tidak valid (8-20 digit angka)',
            'address.required' => 'Alamat wajib diisi',
            'address.max'      => 'Alamat maksimal 500 karakter',
        ];
    }
}