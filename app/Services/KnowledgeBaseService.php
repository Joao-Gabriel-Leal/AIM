<?php

namespace App\Services;

use App\Enums\KnowledgeArticleStatus;
use App\Models\KnowledgeArticle;
use App\Models\Sector;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class KnowledgeBaseService
{
    public function suggest(Sector $sector, string $query, int $limit = 5): Collection
    {
        $terms = collect(preg_split('/\s+/', Str::lower(trim($query))) ?: [])
            ->filter(fn (?string $item) => filled($item) && Str::length($item) > 2)
            ->unique()
            ->values();

        $builder = KnowledgeArticle::query()
            ->where('sector_id', $sector->id)
            ->where('status', KnowledgeArticleStatus::PUBLISHED->value);

        if ($terms->isNotEmpty()) {
            $builder->where(function ($subQuery) use ($terms): void {
                foreach ($terms as $term) {
                    $subQuery->orWhere('title', 'like', "%{$term}%")
                        ->orWhere('body', 'like', "%{$term}%")
                        ->orWhere('excerpt', 'like', "%{$term}%");
                }
            });
        }

        return $builder
            ->orderByDesc('is_featured')
            ->latest('published_at')
            ->limit($limit)
            ->get();
    }
}
