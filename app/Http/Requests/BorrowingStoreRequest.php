<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BorrowingStoreRequest extends FormRequest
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
        return [
             'member_id' => 'required|exists:members,id', 
            'book_id' => 'required|exists:books,id', 
            'jumlah' => 'required|integer|min:1|max:10', 
        ];
    }
     public function messages(): array 
    { 
        return [ 
            'member_id.required' => 'Member wajib dipilih', 
            'member_id.exists' => 'Member tidak ditemukan', 
            'book_id.required' => 'Buku wajib dipilih', 
            'book_id.exists' => 'Buku tidak ditemukan', 
            'jumlah.required' => 'Jumlah wajib diisi', 
            'jumlah.integer' => 'Jumlah harus angka', 
            'jumlah.min' => 'Jumlah minimal 1', 
            'jumlah.max' => 'Jumlah maksimal 10 buku per peminjaman', 
        ]; 
    } 
}
