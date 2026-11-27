<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BorrowingStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'member_id' => 'required|exists:members,id',
            'items' => 'required|array|min:1',
            'items.*.book_id' => 'nullable|exists:books,id|distinct',
            'items.*.jumlah' => 'nullable|required_with:items.*.book_id|integer|min:1|max:10',
        ];
    }

    public function messages(): array
    {
        return [
            'member_id.required' => 'Anggota wajib dipilih',
            'member_id.exists' => 'Anggota tidak ditemukan',
            'items.required' => 'Pilih minimal satu buku',
            'items.*.book_id.exists' => 'Buku tidak ditemukan',
            'items.*.book_id.distinct' => 'Buku yang sama tidak boleh dipilih dua kali',
            'items.*.jumlah.required_with' => 'Jumlah wajib diisi untuk buku yang dipilih',
            'items.*.jumlah.integer' => 'Jumlah harus angka',
            'items.*.jumlah.min' => 'Jumlah minimal 1',
            'items.*.jumlah.max' => 'Jumlah maksimal 10 per buku',
        ];
    }
}
