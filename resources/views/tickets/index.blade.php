@extends('layouts.app')

@section('title', 'Chamados | '.$sector->name)
@section('eyebrow', 'Help Desk')
@section('page-title', 'Chamados do setor')
@section('page-description', 'Acompanhe fila, prioridades, SLA e andamento operacional.')

@section('content')
    <section class="glass-panel rounded-[2rem] p-6">
        <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
            <form method="GET" class="grid flex-1 gap-4 md:grid-cols-4">
                <input name="search" value="{{ $filters['search'] ?? '' }}" class="input-dark md:col-span-2" placeholder="Buscar por código, título ou descrição">
                <select name="status" class="input-dark">
                    <option value="">Todos os status</option>
                    @foreach (\App\Enums\TicketStatus::cases() as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? null) === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
                <select name="priority" class="input-dark">
                    <option value="">Todas as prioridades</option>
                    @foreach (\App\Enums\TicketPriority::cases() as $priority)
                        <option value="{{ $priority->value }}" @selected(($filters['priority'] ?? null) === $priority->value)>{{ $priority->label() }}</option>
                    @endforeach
                </select>
                <button class="button-secondary md:col-span-4 xl:col-span-1">Filtrar</button>
            </form>
            <a href="{{ route('sectors.tickets.create', $sector) }}" class="button-primary">Novo chamado</a>
        </div>
    </section>

    <section class="mt-6 space-y-4">
        @forelse ($tickets as $ticket)
            <a href="{{ route('sectors.tickets.show', [$sector, $ticket]) }}" class="glass-panel block rounded-[2rem] px-6 py-5 transition hover:border-blue-400/30">
                <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                    <div>
                        <div class="flex flex-wrap gap-2">
                            <span class="badge {{ $ticket->priority->badgeClasses() }}">{{ $ticket->priority->label() }}</span>
                            <span class="badge {{ $ticket->status->badgeClasses() }}">{{ $ticket->status->label() }}</span>
                            @if ($ticket->first_response_breached || $ticket->resolution_breached)
                                <span class="badge bg-rose-500/15 text-rose-200">SLA em risco</span>
                            @endif
                        </div>
                        <h3 class="mt-4 text-xl font-semibold text-white">{{ $ticket->code }} · {{ $ticket->title }}</h3>
                        <p class="mt-2 max-w-3xl text-sm leading-6 text-slate-400">{{ \Illuminate\Support\Str::limit($ticket->description, 180) }}</p>
                    </div>
                    <div class="grid gap-3 text-sm text-slate-400 lg:min-w-72">
                        <p><span class="text-slate-500">Solicitante:</span> {{ $ticket->requester?->name }}</p>
                        <p><span class="text-slate-500">Técnico:</span> {{ $ticket->assignee?->name ?? 'Não atribuído' }}</p>
                        <p><span class="text-slate-500">Categoria:</span> {{ $ticket->category?->name ?? 'Sem categoria' }}</p>
                        <p><span class="text-slate-500">Atualizado:</span> {{ $ticket->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </a>
        @empty
            <div class="glass-panel rounded-[2rem] px-6 py-10 text-center text-slate-400">
                Nenhum chamado encontrado com os filtros atuais.
            </div>
        @endforelse
    </section>

    <div class="mt-6">{{ $tickets->links() }}</div>
@endsection
