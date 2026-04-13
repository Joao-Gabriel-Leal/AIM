<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSoftwareLicenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->route('softwareLicense')
            ? ($this->user()?->can('update', $this->route('softwareLicense')) ?? false)
            : ($this->user()?->can('create', [\App\Models\SoftwareLicense::class, $this->route('sector')]) ?? false);
    }

    public function rules(): array
    {
        return [
            'product_name' => ['required', 'string', 'max:120'],
            'vendor' => ['nullable', 'string', 'max:120'],
            'seats_total' => ['required', 'integer', 'min:1'],
            'license_key' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'max:50'],
            'expires_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
