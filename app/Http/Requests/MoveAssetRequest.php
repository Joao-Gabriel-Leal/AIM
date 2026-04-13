<?php

namespace App\Http\Requests;

use App\Enums\AssetStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class MoveAssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('move', $this->route('asset')) ?? false;
    }

    public function rules(): array
    {
        return [
            'sector_id' => ['nullable', 'exists:sectors,id'],
            'responsible_user_id' => ['nullable', 'exists:users,id'],
            'status' => ['nullable', new Enum(AssetStatus::class)],
            'delivered_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'movement_notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}
