@extends('layouts.app')

@section('title', 'Configurações | '.$sector->name)
@section('eyebrow', 'Administração')
@section('page-title', 'Configurações do setor')
@section('page-description', 'SLA, membros e taxonomias configuráveis para operação do setor.')

@section('content')
    <section class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        <div class="glass-panel rounded-[2rem] p-6">
            <p class="section-title">SLA por prioridade</p>
            <form method="POST" action="{{ route('sectors.settings.update', $sector) }}" class="mt-6 space-y-4">
                @csrf
                @method('PUT')

                @foreach ($priorities as $priority)
                    @php($sla = $sector->slas->first(fn ($item) => $item->priority === $priority))
                    <div class="rounded-[1.5rem] border border-white/10 bg-white/5 p-5">
                        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                            <div>
                                <p class="text-lg font-semibold text-white">{{ $priority->label() }}</p>
                                <p class="mt-1 text-sm text-slate-400">Configure metas de atendimento específicas.</p>
                            </div>
                            <span class="badge {{ $priority->badgeClasses() }}">{{ $priority->label() }}</span>
                        </div>
                        <div class="mt-5 grid gap-4 md:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm text-slate-300">Primeira resposta (min)</label>
                                <input type="number" min="0" name="sla[{{ $priority->value }}][first_response_minutes]" class="input-dark" value="{{ old("sla.{$priority->value}.first_response_minutes", $sla?->first_response_minutes ?? 60) }}">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm text-slate-300">Resolução (min)</label>
                                <input type="number" min="0" name="sla[{{ $priority->value }}][resolution_minutes]" class="input-dark" value="{{ old("sla.{$priority->value}.resolution_minutes", $sla?->resolution_minutes ?? 480) }}">
                            </div>
                        </div>
                    </div>
                @endforeach

                <button type="submit" class="button-primary">Salvar SLA</button>
            </form>
        </div>

        <div class="glass-panel rounded-[2rem] p-6">
            <p class="section-title">Membros</p>
            <form method="POST" action="{{ route('sectors.members.store', $sector) }}" class="mt-5 space-y-4">
                @csrf
                <select name="user_id" class="input-dark" required>
                    <option value="">Selecione um usuário</option>
                    @foreach ($allUsers as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} · {{ $user->email }}</option>
                    @endforeach
                </select>
                <select name="role" class="input-dark" required>
                    @foreach (\App\Enums\SectorRole::cases() as $role)
                        <option value="{{ $role->value }}">{{ $role->label() }}</option>
                    @endforeach
                </select>
                <button type="submit" class="button-primary w-full">Adicionar membro</button>
            </form>

            <div class="mt-6 space-y-4">
                @foreach ($sector->memberships as $membership)
                    <div class="rounded-[1.5rem] border border-white/10 bg-white/5 p-4">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="font-semibold text-white">{{ $membership->user->name }}</p>
                                <p class="mt-1 text-xs text-slate-400">{{ $membership->user->email }}</p>
                            </div>
                            <form method="POST" action="{{ route('sectors.members.destroy', [$sector, $membership]) }}">
                                @csrf
                                @method('DELETE')
                                <button class="text-xs text-rose-300 transition hover:text-rose-200">Remover</button>
                            </form>
                        </div>
                        <form method="POST" action="{{ route('sectors.members.update', [$sector, $membership]) }}" class="mt-4 flex gap-3">
                            @csrf
                            @method('PATCH')
                            <select name="role" class="input-dark">
                                @foreach (\App\Enums\SectorRole::cases() as $role)
                                    <option value="{{ $role->value }}" @selected($membership->role === $role)>{{ $role->label() }}</option>
                                @endforeach
                            </select>
                            <input type="hidden" name="user_id" value="{{ $membership->user_id }}">
                            <button class="button-secondary">Atualizar</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="glass-panel rounded-[2rem] p-6">
            <p class="section-title">Categorias de chamados</p>
            <form method="POST" action="{{ route('sectors.ticket-categories.store', $sector) }}" class="mt-5 space-y-3">
                @csrf
                <input name="name" class="input-dark" placeholder="Nome da categoria" required>
                <input name="description" class="input-dark" placeholder="Descrição">
                <input name="color" class="input-dark" placeholder="#2563eb">
                <button class="button-primary w-full">Criar categoria</button>
            </form>
            <div class="mt-5 space-y-3">
                @foreach ($sector->ticketCategories as $category)
                    <form method="POST" action="{{ route('sectors.ticket-categories.update', [$sector, $category]) }}" class="rounded-3xl border border-white/10 bg-white/5 p-4 space-y-3">
                        @csrf
                        @method('PATCH')
                        <input name="name" value="{{ $category->name }}" class="input-dark">
                        <input name="description" value="{{ $category->description }}" class="input-dark">
                        <input name="color" value="{{ $category->color }}" class="input-dark">
                        <button class="button-secondary">Salvar</button>
                    </form>
                @endforeach
            </div>
        </div>

        <div class="glass-panel rounded-[2rem] p-6">
            <p class="section-title">Categorias de patrimônio</p>
            <form method="POST" action="{{ route('sectors.asset-categories.store', $sector) }}" class="mt-5 space-y-3">
                @csrf
                <input name="name" class="input-dark" placeholder="Nome da categoria" required>
                <input name="description" class="input-dark" placeholder="Descrição">
                <button class="button-primary w-full">Criar categoria</button>
            </form>
            <div class="mt-5 space-y-3">
                @foreach ($sector->assetCategories as $category)
                    <form method="POST" action="{{ route('sectors.asset-categories.update', [$sector, $category]) }}" class="rounded-3xl border border-white/10 bg-white/5 p-4 space-y-3">
                        @csrf
                        @method('PATCH')
                        <input name="name" value="{{ $category->name }}" class="input-dark">
                        <input name="description" value="{{ $category->description }}" class="input-dark">
                        <button class="button-secondary">Salvar</button>
                    </form>
                @endforeach
            </div>
        </div>

        <div class="glass-panel rounded-[2rem] p-6">
            <p class="section-title">Categorias de conhecimento</p>
            <form method="POST" action="{{ route('sectors.knowledge-categories.store', $sector) }}" class="mt-5 space-y-3">
                @csrf
                <input name="name" class="input-dark" placeholder="Nome da categoria" required>
                <input name="description" class="input-dark" placeholder="Descrição">
                <button class="button-primary w-full">Criar categoria</button>
            </form>
            <div class="mt-5 space-y-3">
                @foreach ($sector->knowledgeCategories as $category)
                    <form method="POST" action="{{ route('sectors.knowledge-categories.update', [$sector, $category]) }}" class="rounded-3xl border border-white/10 bg-white/5 p-4 space-y-3">
                        @csrf
                        @method('PATCH')
                        <input name="name" value="{{ $category->name }}" class="input-dark">
                        <input name="description" value="{{ $category->description }}" class="input-dark">
                        <button class="button-secondary">Salvar</button>
                    </form>
                @endforeach
            </div>
        </div>
    </section>
@endsection
