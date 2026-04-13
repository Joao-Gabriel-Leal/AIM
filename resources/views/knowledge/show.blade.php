@extends('layouts.app')

@section('title', $article->title.' | '.$sector->name)
@section('eyebrow', 'Artigo')
@section('page-title', $article->title)
@section('page-description', $article->excerpt ?: 'Artigo da base de conhecimento do setor.')

@section('content')
    <section class="grid gap-6 xl:grid-cols-[1.1fr_0.9fr]">
        <article class="glass-panel rounded-[2rem] p-6">
            <div class="flex flex-wrap gap-2">
                <span class="badge bg-white/5 text-slate-200">{{ $article->category?->name }}</span>
                <span class="badge {{ $article->status === \App\Enums\KnowledgeArticleStatus::PUBLISHED ? 'bg-emerald-500/15 text-emerald-200' : 'bg-slate-500/15 text-slate-200' }}">
                    {{ $article->status->label() }}
                </span>
            </div>
            <div class="mt-5 whitespace-pre-line text-sm leading-7 text-slate-200">{{ $article->body }}</div>
            <p class="mt-6 text-xs text-slate-500">Autor: {{ $article->author?->name }} · {{ $article->updated_at->format('d/m/Y H:i') }}</p>
        </article>

        @can('update', $article)
            <form method="POST" action="{{ route('sectors.knowledge.update', [$sector, $article]) }}" class="glass-panel rounded-[2rem] p-6 space-y-4">
                @csrf
                @method('PATCH')
                <p class="section-title">Editar artigo</p>
                <select name="knowledge_category_id" class="input-dark">
                    @foreach ($sector->knowledgeCategories as $category)
                        <option value="{{ $category->id }}" @selected($article->knowledge_category_id === $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <input name="title" class="input-dark" value="{{ $article->title }}">
                <input name="excerpt" class="input-dark" value="{{ $article->excerpt }}">
                <textarea name="body" class="input-dark min-h-48">{{ $article->body }}</textarea>
                <select name="status" class="input-dark">
                    @foreach (\App\Enums\KnowledgeArticleStatus::cases() as $status)
                        <option value="{{ $status->value }}" @selected($article->status === $status)>{{ $status->label() }}</option>
                    @endforeach
                </select>
                <label class="flex items-center gap-3 text-sm text-slate-400">
                    <input type="checkbox" name="is_featured" value="1" @checked($article->is_featured)>
                    Manter em destaque
                </label>
                <button class="button-primary">Salvar alterações</button>
            </form>
        @endcan
    </section>
@endsection
