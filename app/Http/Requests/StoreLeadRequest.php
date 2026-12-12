<?php

namespace App\Http\Requests;

use App\Models\Plan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('domain') && is_string($this->domain)) {
            $trimmed = strtolower(trim($this->domain));
            $this->merge([
                'domain' => $trimmed === '' ? null : $trimmed,
            ]);
        }
    }

    public function rules(): array
    {
        $planSlugs = array_keys(Plan::getActiveCatalog());
        $cycles = array_keys(config('hosting.billing_cycles', []));

        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'plan_slug' => ['required', 'string', Rule::in($planSlugs)],
            'billing_cycle' => ['required', 'string', Rule::in($cycles)],
            'domain' => [
                'nullable',
                'string',
                'max:253',
                'regex:/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,15}$/',
            ],
            'consent' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal 2 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'plan_slug.required' => 'Pilih paket hosting terlebih dahulu.',
            'plan_slug.in' => 'Paket hosting yang dipilih tidak tersedia di katalog.',
            'billing_cycle.required' => 'Pilih periode penagihan terlebih dahulu.',
            'billing_cycle.in' => 'Periode penagihan harus bulanan atau tahunan.',
            'domain.regex' => 'Format domain tidak valid (contoh: usahaku.id).',
            'consent.accepted' => 'Anda harus menyetujui pemberitahuan privasi sebelum mengirim.',
        ];
    }
}
