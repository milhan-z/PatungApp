<?php

namespace App\Http\Requests;

use App\Models\House;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class JoinHouseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'invite_code' => strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $this->input('invite_code'))),
        ]);
    }

    public function rules(): array
    {
        return [
            'invite_code' => ['required', 'string', 'size:6', 'exists:houses,invite_code'],
        ];
    }

    public function messages(): array
    {
        return [
            'invite_code.size' => 'Kode undangan terdiri dari 6 karakter.',
            'invite_code.exists' => 'Kode undangan tidak ditemukan. Cek lagi ke bendahara kos.',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                if ($this->user()->isMemberOf($this->house())) {
                    $validator->errors()->add('invite_code', 'Kamu sudah jadi anggota kos ini.');
                }
            },
        ];
    }

    public function house(): House
    {
        return House::where('invite_code', $this->input('invite_code'))->firstOrFail();
    }
}
