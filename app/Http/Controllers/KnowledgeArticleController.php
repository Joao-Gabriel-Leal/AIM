<?php

namespace App\Http\Controllers;

use App\Enums\KnowledgeArticleStatus;
use App\Http\Requests\StoreKnowledgeArticleRequest;
use App\Models\KnowledgeArticle;
use App\Models\Sector;
use App\Services\KnowledgeBaseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class KnowledgeArticleController extends Controller
{
    public function index(Request $request, Sector $sector): View
    {
        $this->authorize('viewAny', [KnowledgeArticle::class, $sector]);

        $query = $sector->knowledgeArticles()->with(['category', 'author'])->latest('published_at');

        if ($search = $request->string('search')->toString()) {
            $query->where(function ($builder) use ($search): void {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        if (! $request->user()->hasSectorRole($sector, [\App\Enums\SectorRole::ADMIN, \App\Enums\SectorRole::TECHNICIAN])) {
            $query->where('status', KnowledgeArticleStatus::PUBLISHED->value);
        }

        return view('knowledge.index', [
            'sector' => $sector->load('knowledgeCategories'),
            'articles' => $query->paginate(12)->withQueryString(),
        ]);
    }

    public function show(Sector $sector, KnowledgeArticle $knowledgeArticle): View
    {
        $this->authorize('view', $knowledgeArticle);

        return view('knowledge.show', [
            'sector' => $sector,
            'article' => $knowledgeArticle->load(['category', 'author']),
        ]);
    }

    public function store(StoreKnowledgeArticleRequest $request, Sector $sector): RedirectResponse
    {
        $title = $request->string('title')->toString();

        $article = $sector->knowledgeArticles()->create([
            ...$request->validated(),
            'author_id' => $request->user()->id,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(5)),
            'is_featured' => $request->boolean('is_featured'),
            'published_at' => $request->enum('status', KnowledgeArticleStatus::class) === KnowledgeArticleStatus::PUBLISHED ? now() : null,
        ]);

        return redirect()
            ->route('sectors.knowledge.show', [$sector, $article])
            ->with('status', 'Artigo criado com sucesso.');
    }

    public function update(StoreKnowledgeArticleRequest $request, Sector $sector, KnowledgeArticle $knowledgeArticle): RedirectResponse
    {
        $payload = $request->validated();
        $status = $request->enum('status', KnowledgeArticleStatus::class);

        $knowledgeArticle->update([
            ...$payload,
            'is_featured' => $request->boolean('is_featured'),
            'published_at' => $status === KnowledgeArticleStatus::PUBLISHED
                ? ($knowledgeArticle->published_at ?? now())
                : null,
        ]);

        return back()->with('status', 'Artigo atualizado.');
    }

    public function suggestions(Request $request, Sector $sector, KnowledgeBaseService $knowledgeBaseService): JsonResponse
    {
        $this->authorize('viewAny', [KnowledgeArticle::class, $sector]);

        $articles = $knowledgeBaseService->suggest($sector, $request->string('query')->toString());

        return response()->json([
            'data' => $articles->map(fn (KnowledgeArticle $article) => [
                'id' => $article->id,
                'title' => $article->title,
                'excerpt' => $article->excerpt ?: Str::limit(strip_tags($article->body), 110),
                'url' => route('sectors.knowledge.show', [$sector, $article]),
            ])->all(),
        ]);
    }
}
