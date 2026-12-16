<?php

namespace App\Http\Requests;

use App\Models\House;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSettlementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $amount = $this->input('amount');

        $this->merge([
            'amount' => is_string($amount) ? (preg_replace('/[^0-9]/', '', $amount) ?: null) : $amount,
        ]);
    }

    public function rules(): array
    {
        $memberIds = $this->house()->members()->pluck('users.id')->all();

        return [
            'to_user_id' => ['required', Rule::in($memberIds), Rule::notIn([$this->user()->id])],
            'amount' => ['required', 'integer', 'min:500', 'max:100000000'],
            'paid_at' => ['required', 'date', 'before_or_equal:today'],
            'proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'to_user_id.required' => 'Pilih anggota yang menerima transfer.',
            'to_user_id.in' => 'Penerima harus anggota kos ini.',
            'to_user_id.not_in' => 'Pilih anggota lain, bukan dirimu sendiri.',
            'amount.min' => 'Nominal minimal Rp500.',
            'paid_at.before_or_equal' => 'Tanggal transfer tidak boleh melewati hari ini.',
        ];
    }

    public function house(): House
    {
        return $this->route('house');
    }
}
