@extends('layouts.app')

@section('title', 'Conhecimento | '.$sector->name)
@section('eyebrow', 'Conhecimento')
@section('page-title', 'Base de conhecimento')
@section('page-description', 'Artigos pesquisáveis por título e conteúdo para reduzir chamados repetitivos.')

@section('content')
    <section class="grid gap-6 xl:grid-cols-[1.15fr_0.85fr]">
        <div class="space-y-6">
            <form method="GET" class="glass-panel rounded-[2rem] p-6">
                <input name="search" value="{{ request('search') }}" class="input-dark" placeholder="Buscar por título, resumo ou conteúdo">
            </form>

            <div class="grid gap-4 lg:grid-cols-2">
                @foreach ($articles as $article)
                    <a href="{{ route('sectors.knowledge.show', [$sector, $article]) }}" class="glass-panel block rounded-[2rem] p-6 transition hover:border-blue-400/30">
                        <div class="flex items-center gap-2">
                            <span class="badge {{ $article->status === \App\Enums\KnowledgeArticleStatus::PUBLISHED ? 'bg-emerald-500/15 text-emerald-200' : 'bg-slate-500/15 text-slate-200' }}">
                                {{ $article->status->label() }}
                            </span>
                            @if ($article->is_featured)
                                <span class="badge bg-blue-500/15 text-blue-200">Destaque</span>
                            @endif
                        </div>
                        <h3 class="mt-4 text-xl font-semibold text-white">{{ $article->title }}</h3>
                        <p class="mt-2 text-sm text-slate-400">{{ $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->body), 120) }}</p>
                        <p class="mt-4 text-xs text-slate-500">{{ $article->category?->name }} · {{ $article->author?->name }}</p>
                    </a>
                @endforeach
            </div>

            <div>{{ $articles->links() }}</div>
        </div>

        @can('create', [\App\Models\KnowledgeArticle::class, $sector])
            <form method="POST" action="{{ route('sectors.knowledge.store', $sector) }}" class="glass-panel rounded-[2rem] p-6 space-y-4">
                @csrf
                <p class="section-title">Novo artigo</p>
                <select name="knowledge_category_id" class="input-dark">
                    @foreach ($sector->knowledgeCategories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                <input name="title" class="input-dark" placeholder="Título do artigo" required>
                <input name="excerpt" class="input-dark" placeholder="Resumo curto">
                <textarea name="body" class="input-dark min-h-48" placeholder="Conteúdo do artigo" required></textarea>
                <select name="status" class="input-dark">
                    @foreach (\App\Enums\KnowledgeArticleStatus::cases() as $status)
                        <option value="{{ $status->value }}">{{ $status->label() }}</option>
                    @endforeach
                </select>
                <label class="flex items-center gap-3 text-sm text-slate-400">
                    <input type="checkbox" name="is_featured" value="1">
                    Marcar como destaque
                </label>
                <button class="button-primary">Publicar artigo</button>
            </form>
        @endcan
    </section>
@endsection
