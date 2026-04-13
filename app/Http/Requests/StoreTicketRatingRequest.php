<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketRatingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('rate', $this->route('ticket')) ?? false;
    }

    public function rules(): array
    {
        return [
            'is_approved' => ['required', 'boolean'],
            'score' => ['nullable', 'required_if:is_approved,1', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:600'],
            'reopen_reason' => ['nullable', 'string', 'max:600'],
        ];
    }
}
