<?php

namespace App\Http\Requests;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class UpdateTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('ticket')) ?? false;
    }

    public function rules(): array
    {
        $sector = $this->route('sector');

        return [
            'ticket_category_id' => ['nullable', Rule::exists('ticket_categories', 'id')->where('sector_id', $sector->id)],
            'assigned_to_id' => ['nullable', 'exists:users,id'],
            'priority' => ['nullable', new Enum(TicketPriority::class)],
            'status' => ['nullable', new Enum(TicketStatus::class)],
        ];
    }
}
