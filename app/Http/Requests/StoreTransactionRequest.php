<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // sudah dibatasi middleware auth
    }

    public function rules(): array
    {
        return [
            'item_id' => ['required', Rule::exists('items', 'id')->where('is_active', true)],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'transaction_date' => ['required', 'date', 'before_or_equal:today'],
            'party' => ['required', 'string', 'max:150'],
            'note' => ['nullable', 'string', 'max:500'],
            'idempotency_key' => ['required', 'uuid'],
        ];
    }

    public function attributes(): array
    {
        return [
            'item_id' => 'barang',
            'quantity' => 'jumlah',
            'transaction_date' => 'tanggal',
            'party' => $this->route('type') === 'in' ? 'nama supplier' : 'tujuan',
            'note' => 'keterangan',
        ];
    }

    public function messages(): array
    {
        return [
            'transaction_date.before_or_equal' => 'Tanggal tidak boleh di masa depan.',
            'quantity.min' => 'Jumlah minimal 1.',
            'item_id.exists' => 'Barang tidak ditemukan atau sudah dinonaktifkan.',
        ];
    }
}