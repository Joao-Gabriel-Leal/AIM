@extends('layouts.app')

@section('title', 'Novo chamado | '.$sector->name)
@section('eyebrow', 'Abertura')
@section('page-title', 'Abrir chamado')
@section('page-description', 'Descreva a solicitação com detalhes. A base de conhecimento sugere artigos relacionados automaticamente.')

@section('content')
    <section class="grid gap-6 xl:grid-cols-[1.05fr_0.95fr]">
        <form method="POST" action="{{ route('sectors.tickets.store', $sector) }}" enctype="multipart/form-data" class="glass-panel rounded-[2rem] p-6 space-y-5">
            @csrf
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm text-slate-300">Categoria</label>
                    <select name="ticket_category_id" class="input-dark" required>
                        @foreach ($sector->ticketCategories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm text-slate-300">Prioridade</label>
                    <select name="priority" class="input-dark" required>
                        @foreach (\App\Enums\TicketPriority::cases() as $priority)
                            <option value="{{ $priority->value }}">{{ $priority->label() }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm text-slate-300">Título</label>
                <input id="ticket-title" name="title" class="input-dark" placeholder="Resumo do problema ou solicitação" required>
            </div>

            <div>
                <label class="mb-2 block text-sm text-slate-300">Descrição completa</label>
                <textarea id="ticket-description" name="description" class="input-dark min-h-48" placeholder="Contexto, impacto, prints, passos para reproduzir..." required></textarea>
            </div>

            <div>
                <label class="mb-2 block text-sm text-slate-300">Anexos</label>
                <input name="attachments[]" type="file" multiple class="input-dark">
            </div>

            <button type="submit" class="button-primary">Criar chamado</button>
        </form>

        <aside class="glass-panel rounded-[2rem] p-6">
            <p class="section-title">Sugestões automáticas</p>
            <h3 class="mt-2 text-2xl font-semibold text-white">Base de conhecimento relacionada</h3>
            <p class="mt-2 text-sm leading-6 text-slate-400">
                Enquanto você descreve o atendimento, o sistema procura artigos do setor que possam resolver o problema imediatamente.
            </p>

            <div
                class="mt-6 space-y-3"
                data-knowledge-suggestions
                data-endpoint="{{ route('sectors.knowledge.suggestions', $sector) }}"
                data-title-target="#ticket-title"
                data-body-target="#ticket-description"
            >
                @foreach ($suggestedArticles as $article)
                    <a href="{{ route('sectors.knowledge.show', [$sector, $article]) }}" class="block rounded-3xl border border-white/10 bg-white/5 px-4 py-4 transition hover:bg-white/10">
                        <p class="font-semibold text-white">{{ $article->title }}</p>
                        <p class="mt-2 text-sm text-slate-400">{{ $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->body), 120) }}</p>
                    </a>
                @endforeach
            </div>
        </aside>
    </section>
@endsection
