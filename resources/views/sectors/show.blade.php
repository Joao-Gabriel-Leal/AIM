@extends('layouts.app')

@section('title', $sector->name.' | FAKEGLPI')
@section('eyebrow', 'Setor')
@section('page-title', $sector->name)
@section('page-description', $sector->description ?: 'Visão operacional do setor.')

@section('content')
    @php($summary = $overview['executive'])

    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <article class="metric-card">
            <p class="section-title">Chamados</p>
            <p class="mt-3 text-3xl font-semibold text-white">{{ $summary['tickets_total'] }}</p>
            <p class="mt-2 text-sm text-slate-400">Volume total do setor.</p>
        </article>
        <article class="metric-card">
            <p class="section-title">Abertos</p>
            <p class="mt-3 text-3xl font-semibold text-white">{{ $summary['tickets_open'] }}</p>
            <p class="mt-2 text-sm text-slate-400">Fila atual aguardando tratamento.</p>
        </article>
        <article class="metric-card">
            <p class="section-title">SLA</p>
            <p class="mt-3 text-3xl font-semibold text-white">{{ $summary['sla_compliance'] }}%</p>
            <p class="mt-2 text-sm text-slate-400">Conformidade global do setor.</p>
        </article>
        <article class="metric-card">
            <p class="section-title">Satisfação</p>
            <p class="mt-3 text-3xl font-semibold text-white">{{ $summary['satisfaction'] ?? '—' }}</p>
            <p class="mt-2 text-sm text-slate-400">Média das avaliações recebidas.</p>
        </article>
    </section>

    <section class="grid gap-6 xl:grid-cols-[0.9fr_1.1fr]">
        <div class="space-y-6">
            <div class="glass-panel rounded-[2rem] p-6">
                <p class="section-title">Atalhos</p>
                <div class="mt-5 grid gap-3">
                    <a href="{{ route('sectors.tickets.create', $sector) }}" class="button-primary">Abrir novo chamado</a>
                    <a href="{{ route('sectors.assets.index', $sector) }}" class="button-secondary">Patrimônio</a>
                    <a href="{{ route('sectors.licenses.index', $sector) }}" class="button-secondary">Licenças</a>
                    <a href="{{ route('sectors.knowledge.index', $sector) }}" class="button-secondary">Base de conhecimento</a>
                </div>
            </div>

            <div class="glass-panel rounded-[2rem] p-6">
                <p class="section-title">Ranking</p>
                <h3 class="mt-2 text-2xl font-semibold text-white">Técnicos do período</h3>
                <div class="mt-5 space-y-4">
                    @forelse ($overview['technicianRanking'] as $tech)
                        <div class="rounded-3xl border border-white/10 bg-white/5 px-4 py-4">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <p class="font-semibold text-white">{{ $tech['name'] }}</p>
                                    <p class="mt-1 text-xs text-slate-400">Chamados resolvidos: {{ $tech['resolved'] }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-slate-500">Satisfação</p>
                                    <p class="mt-1 text-lg font-semibold text-white">{{ $tech['avg_score'] ?? '—' }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">Ainda não há técnicos ranqueados neste setor.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="glass-panel rounded-[2rem] p-6">
            <p class="section-title">Operação</p>
            <h3 class="mt-2 text-2xl font-semibold text-white">Últimos chamados do setor</h3>

            <div class="mt-6 space-y-4">
                @foreach ($overview['recentTickets'] as $ticket)
                    <a href="{{ route('sectors.tickets.show', [$sector, $ticket]) }}" class="block rounded-[1.5rem] border border-white/10 bg-white/5 px-5 py-5 transition hover:border-blue-400/30 hover:bg-white/10">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="badge {{ $ticket->priority->badgeClasses() }}">{{ $ticket->priority->label() }}</span>
                                    <span class="badge {{ $ticket->status->badgeClasses() }}">{{ $ticket->status->label() }}</span>
                                </div>
                                <h4 class="mt-3 text-lg font-semibold text-white">{{ $ticket->code }} · {{ $ticket->title }}</h4>
                                <p class="mt-2 text-sm leading-6 text-slate-400">{{ \Illuminate\Support\Str::limit($ticket->description, 150) }}</p>
                            </div>
                            <div class="text-sm text-slate-400">
                                <p>Solicitante: {{ $ticket->requester?->name }}</p>
                                <p class="mt-1">Técnico: {{ $ticket->assignee?->name ?? 'Não atribuído' }}</p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
