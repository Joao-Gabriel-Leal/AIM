<?php

namespace App\Http\Requests;

use App\Enums\AssetStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class StoreAssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', [\App\Models\Asset::class, $this->route('sector')]) ?? false;
    }

    public function rules(): array
    {
        $sector = $this->route('sector');

        return [
            'asset_category_id' => ['nullable', Rule::exists('asset_categories', 'id')->where('sector_id', $sector->id)],
            'responsible_user_id' => ['nullable', 'exists:users,id'],
            'name' => ['required', 'string', 'max:120'],
            'brand' => ['nullable', 'string', 'max:80'],
            'model' => ['nullable', 'string', 'max:80'],
            'serial_number' => ['nullable', 'string', 'max:120'],
            'patrimony_number' => ['required', 'string', 'max:120'],
            'status' => ['required', new Enum(AssetStatus::class)],
            'delivered_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
