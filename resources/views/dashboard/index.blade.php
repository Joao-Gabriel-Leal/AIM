@extends('layouts.app')

@section('title', 'Dashboard | FAKEGLPI')
@section('eyebrow', 'Executivo')
@section('page-title', 'Dashboard global')
@section('page-description', 'Panorama consolidado dos setores, chamados e qualidade de atendimento.')

@section('content')
    @php($summary = $overview['executive'])

    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <article class="metric-card">
            <p class="section-title">Chamados</p>
            <p class="mt-3 text-3xl font-semibold text-white">{{ $summary['tickets_total'] }}</p>
            <p class="mt-2 text-sm text-slate-400">Total monitorado no ambiente.</p>
        </article>
        <article class="metric-card">
            <p class="section-title">Em aberto</p>
            <p class="mt-3 text-3xl font-semibold text-white">{{ $summary['tickets_open'] }}</p>
            <p class="mt-2 text-sm text-slate-400">Demandas que ainda exigem ação.</p>
        </article>
        <article class="metric-card">
            <p class="section-title">SLA</p>
            <p class="mt-3 text-3xl font-semibold text-white">{{ $summary['sla_compliance'] }}%</p>
            <p class="mt-2 text-sm text-slate-400">Conformidade atual considerando primeira resposta e resolução.</p>
        </article>
        <article class="metric-card">
            <p class="section-title">Satisfação</p>
            <p class="mt-3 text-3xl font-semibold text-white">{{ $summary['satisfaction'] ?? '—' }}</p>
            <p class="mt-2 text-sm text-slate-400">Média de avaliação dos usuários.</p>
        </article>
    </section>

    <section class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        <div class="glass-panel rounded-[2rem] p-6">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="section-title">Setores</p>
                    <h3 class="mt-2 text-2xl font-semibold text-white">Acessos disponíveis</h3>
                </div>
            </div>

            <div class="mt-6 grid gap-4 md:grid-cols-2">
                @foreach ($overview['sectorRanking'] as $sector)
                    <a href="{{ route('sectors.show', $sector) }}" class="rounded-[1.5rem] border border-white/10 bg-white/5 p-5 transition hover:border-blue-400/30 hover:bg-white/10">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h4 class="text-lg font-semibold text-white">{{ $sector->name }}</h4>
                                <p class="mt-2 text-sm text-slate-400">{{ $sector->description }}</p>
                            </div>
                            <span class="mt-1 h-3 w-3 rounded-full" style="background-color: {{ $sector->accent_color }}"></span>
                        </div>
                        <div class="mt-5 flex items-center justify-between text-sm">
                            <span class="text-slate-400">Chamados cadastrados</span>
                            <span class="font-semibold text-white">{{ $sector->tickets_count }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="space-y-6">
            @if (auth()->user()->is_super_admin)
                <div class="glass-panel rounded-[2rem] p-6">
                    <p class="section-title">Novo setor</p>
                    <h3 class="mt-2 text-xl font-semibold text-white">Criar setor operacional</h3>
                    <form method="POST" action="{{ route('sectors.store') }}" class="mt-5 space-y-4">
                        @csrf
                        <input name="name" class="input-dark" placeholder="Nome do setor" required>
                        <textarea name="description" class="input-dark min-h-24" placeholder="Descreva a fila e escopo do setor"></textarea>
                        <input name="accent_color" class="input-dark" value="#2563eb" placeholder="#2563eb">
                        <button type="submit" class="button-primary w-full">Criar setor</button>
                    </form>
                </div>
            @endif

            <div class="glass-panel rounded-[2rem] p-6">
                <p class="section-title">Tempo médio</p>
                <div class="mt-5 grid gap-4 md:grid-cols-2">
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-4">
                        <p class="text-sm text-slate-400">Primeira resposta</p>
                        <p class="mt-2 text-2xl font-semibold text-white">{{ $summary['avg_first_response_minutes'] ? number_format($summary['avg_first_response_minutes'], 0, ',', '.') : '—' }} min</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-4">
                        <p class="text-sm text-slate-400">Resolução</p>
                        <p class="mt-2 text-2xl font-semibold text-white">{{ $summary['avg_resolution_minutes'] ? number_format($summary['avg_resolution_minutes'], 0, ',', '.') : '—' }} min</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="glass-panel rounded-[2rem] p-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="section-title">Operacional</p>
                <h3 class="mt-2 text-2xl font-semibold text-white">Últimos chamados movimentados</h3>
            </div>
        </div>

        <div class="mt-6 overflow-hidden rounded-[1.5rem] border border-white/10">
            <table class="min-w-full divide-y divide-white/10 text-sm">
                <thead class="bg-white/5 text-slate-400">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium">Chamado</th>
                        <th class="px-4 py-3 text-left font-medium">Setor</th>
                        <th class="px-4 py-3 text-left font-medium">Responsável</th>
                        <th class="px-4 py-3 text-left font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse ($overview['recentTickets'] as $ticket)
                        <tr class="bg-transparent">
                            <td class="px-4 py-3">
                                <a href="{{ route('sectors.tickets.show', [$ticket->sector, $ticket]) }}" class="font-medium text-white transition hover:text-blue-200">
                                    {{ $ticket->code }} · {{ $ticket->title }}
                                </a>
                            </td>
                            <td class="px-4 py-3 text-slate-300">{{ $ticket->sector->name }}</td>
                            <td class="px-4 py-3 text-slate-300">{{ $ticket->assignee?->name ?? 'Não atribuído' }}</td>
                            <td class="px-4 py-3">
                                <span class="badge {{ $ticket->status->badgeClasses() }}">{{ $ticket->status->label() }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-slate-400">Nenhum chamado recente encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
