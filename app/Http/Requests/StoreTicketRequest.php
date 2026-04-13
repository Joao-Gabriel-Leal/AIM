<?php

namespace App\Http\Requests;

use App\Enums\TicketPriority;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class StoreTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', [\App\Models\Ticket::class, $this->route('sector')]) ?? false;
    }

    public function rules(): array
    {
        $sector = $this->route('sector');

        return [
            'ticket_category_id' => ['required', Rule::exists('ticket_categories', 'id')->where('sector_id', $sector->id)],
            'title' => ['required', 'string', 'max:140'],
            'description' => ['required', 'string', 'max:5000'],
            'priority' => ['required', new Enum(TicketPriority::class)],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['file', 'max:10240'],
        ];
    }
}
