<?php

namespace App\Http\Requests;

use App\Models\House;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Nominal diketik dengan titik ribuan ("300.000"), jadi titiknya dibuang sebelum divalidasi.
     */
    protected function prepareForValidation(): void
    {
        $shares = collect($this->input('shares', []))
            ->map(fn ($value) => $this->digitsOnly($value))
            ->all();

        $this->merge([
            'amount' => $this->digitsOnly($this->input('amount')),
            'shares' => $shares,
        ]);
    }

    public function rules(): array
    {
        $memberIds = $this->house()->members()->pluck('users.id')->all();

        return [
            'title' => ['required', 'string', 'max:100'],
            'amount' => ['required', 'integer', 'min:500', 'max:100000000'],
            'category_id' => ['required', 'exists:categories,id'],
            'paid_by' => ['required', Rule::in($memberIds)],
            'expense_date' => ['required', 'date', 'before_or_equal:today'],
            'split_type' => ['required', 'in:equal,exact'],
            'participants' => ['required', 'array', 'min:1'],
            'participants.*' => ['distinct', Rule::in($memberIds)],
            'shares' => ['array'],
            'shares.*' => ['nullable', 'integer', 'min:0'],
            'receipt' => ['nullable', 'image', 'max:2048'],
            'note' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'amount.min' => 'Nominal minimal Rp500.',
            'amount.max' => 'Nominal maksimal Rp100.000.000.',
            'paid_by.in' => 'Pembayar harus anggota kos ini.',
            'participants.required' => 'Pilih minimal satu anggota yang ikut patungan.',
            'participants.*.in' => 'Anggota yang dipilih tidak terdaftar di kos ini.',
            'expense_date.before_or_equal' => 'Tanggal tidak boleh melewati hari ini.',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($this->input('split_type') !== 'exact' || $validator->errors()->hasAny(['amount', 'participants'])) {
                    return;
                }

                $total = collect($this->input('participants'))
                    ->sum(fn ($userId) => (int) ($this->input("shares.$userId") ?? 0));
                $amount = (int) $this->input('amount');

                if ($total !== $amount) {
                    $validator->errors()->add('shares', 'Total bagian '.rupiah($total).', harus sama dengan total pengeluaran '.rupiah($amount).'.');
                }
            },
        ];
    }

    public function house(): House
    {
        return $this->route('house');
    }

    private function digitsOnly(mixed $value): mixed
    {
        if (is_string($value)) {
            $digits = preg_replace('/[^0-9]/', '', $value);

            return $digits === '' ? null : $digits;
        }

        return $value;
    }
}
