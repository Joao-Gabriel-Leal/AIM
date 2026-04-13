<?php

namespace App\Http\Requests;

use App\Enums\KnowledgeArticleStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class StoreKnowledgeArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->route('knowledgeArticle')
            ? ($this->user()?->can('update', $this->route('knowledgeArticle')) ?? false)
            : ($this->user()?->can('create', [\App\Models\KnowledgeArticle::class, $this->route('sector')]) ?? false);
    }

    public function rules(): array
    {
        $sector = $this->route('sector');

        return [
            'knowledge_category_id' => ['required', Rule::exists('knowledge_categories', 'id')->where('sector_id', $sector->id)],
            'title' => ['required', 'string', 'max:160'],
            'excerpt' => ['nullable', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:12000'],
            'status' => ['required', new Enum(KnowledgeArticleStatus::class)],
            'is_featured' => ['nullable', 'boolean'],
        ];
    }
}
