<?php

namespace App\Http\Requests;

use App\Enums\TicketPriority;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSectorSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manageSettings', $this->route('sector')) ?? false;
    }

    public function rules(): array
    {
        $rules = [];

        foreach (TicketPriority::cases() as $priority) {
            $rules["sla.{$priority->value}.first_response_minutes"] = ['required', 'integer', 'min:0'];
            $rules["sla.{$priority->value}.resolution_minutes"] = ['required', 'integer', 'min:0'];
        }

        return $rules;
    }
}
