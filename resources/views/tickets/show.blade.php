@extends('layouts.app')

@section('title', $ticket->code.' | '.$sector->name)
@section('eyebrow', 'Ticket')
@section('page-title', $ticket->code.' · '.$ticket->title)
@section('page-description', 'Timeline completa com status, conversa em tempo real, anexos e avaliação do atendimento.')

@section('content')
    <section class="grid gap-6 xl:grid-cols-[0.95fr_1.05fr]">
        <div class="space-y-6">
            <div class="glass-panel rounded-[2rem] p-6">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="badge {{ $ticket->priority->badgeClasses() }}">{{ $ticket->priority->label() }}</span>
                    <span class="badge {{ $ticket->status->badgeClasses() }}" data-ticket-status>{{ $ticket->status->label() }}</span>
                    @if ($ticket->first_response_breached || $ticket->resolution_breached)
                        <span class="badge bg-rose-500/15 text-rose-200">SLA violado</span>
                    @endif
                </div>
                <dl class="mt-5 grid gap-4 text-sm text-slate-300 md:grid-cols-2">
                    <div>
                        <dt class="text-slate-500">Solicitante</dt>
                        <dd class="mt-1 text-white">{{ $ticket->requester?->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Técnico</dt>
                        <dd class="mt-1 text-white">{{ $ticket->assignee?->name ?? 'Não atribuído' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Categoria</dt>
                        <dd class="mt-1 text-white">{{ $ticket->category?->name ?? 'Sem categoria' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Atualização</dt>
                        <dd class="mt-1 text-white">{{ $ticket->updated_at->format('d/m/Y H:i') }}</dd>
                    </div>
                </dl>
                <div class="mt-5 rounded-3xl border border-white/10 bg-white/5 p-4 text-sm leading-6 text-slate-300">
                    {{ $ticket->description }}
                </div>
            </div>

            @can('update', $ticket)
                <form method="POST" action="{{ route('sectors.tickets.update', [$sector, $ticket]) }}" class="glass-panel rounded-[2rem] p-6 space-y-4">
                    @csrf
                    @method('PATCH')
                    <p class="section-title">Gestão operacional</p>
                    <div class="grid gap-4 md:grid-cols-2">
                        <select name="ticket_category_id" class="input-dark">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected($ticket->ticket_category_id === $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <select name="assigned_to_id" class="input-dark">
                            <option value="">Sem atribuição</option>
                            @foreach ($technicians as $technician)
                                <option value="{{ $technician->id }}" @selected($ticket->assigned_to_id === $technician->id)>{{ $technician->name }}</option>
                            @endforeach
                        </select>
                        <select name="priority" class="input-dark">
                            @foreach (\App\Enums\TicketPriority::cases() as $priority)
                                <option value="{{ $priority->value }}" @selected($ticket->priority === $priority)>{{ $priority->label() }}</option>
                            @endforeach
                        </select>
                        <select name="status" class="input-dark">
                            @foreach (\App\Enums\TicketStatus::cases() as $status)
                                <option value="{{ $status->value }}" @selected($ticket->status === $status)>{{ $status->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="button-primary">Salvar workflow</button>
                </form>
            @endcan

            @if ($ticket->canBeRated() && auth()->user()->id === $ticket->requester_id)
                <form method="POST" action="{{ route('sectors.tickets.rating.store', [$sector, $ticket]) }}" class="glass-panel rounded-[2rem] p-6 space-y-4">
                    @csrf
                    <p class="section-title">Avaliação</p>
                    <div class="flex flex-wrap gap-4">
                        <label class="flex items-center gap-2 text-sm text-slate-300">
                            <input type="radio" name="is_approved" value="1" checked>
                            Aprovar atendimento
                        </label>
                        <label class="flex items-center gap-2 text-sm text-slate-300">
                            <input type="radio" name="is_approved" value="0">
                            Reprovar e reabrir
                        </label>
                    </div>
                    <select name="score" class="input-dark">
                        <option value="">Nota</option>
                        @for ($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                    <textarea name="comment" class="input-dark min-h-24" placeholder="Comentário opcional"></textarea>
                    <textarea name="reopen_reason" class="input-dark min-h-24" placeholder="Se reprovar, explique o motivo"></textarea>
                    <button class="button-primary">Enviar avaliação</button>
                </form>
            @endif
        </div>

        <div class="space-y-6">
            <section class="glass-panel rounded-[2rem] p-6">
                <p class="section-title">Chat do chamado</p>
                <div
                    class="mt-5 flex max-h-[34rem] flex-col gap-4 overflow-y-auto pr-1"
                    data-ticket-stream
                    data-ticket-id="{{ $ticket->id }}"
                    data-current-user-id="{{ auth()->id() }}"
                >
                    @foreach ($ticket->messages as $message)
                        @include('tickets.partials.message', ['message' => $message, 'ticket' => $ticket])
                    @endforeach
                </div>
            </section>

            <form method="POST" action="{{ route('sectors.tickets.messages.store', [$sector, $ticket]) }}" enctype="multipart/form-data" class="glass-panel rounded-[2rem] p-6 space-y-4">
                @csrf
                <textarea name="body" class="input-dark min-h-32" placeholder="Responda o chamado, alinhe status ou solicite dados adicionais..."></textarea>
                <input type="file" name="attachments[]" multiple class="input-dark">
                @if (auth()->user()->hasSectorRole($ticket->sector_id, [\App\Enums\SectorRole::ADMIN, \App\Enums\SectorRole::TECHNICIAN]))
                    <label class="flex items-center gap-3 text-sm text-slate-400">
                        <input type="checkbox" name="is_internal" value="1">
                        Registrar como nota interna
                    </label>
                @endif
                <button class="button-primary">Enviar mensagem</button>
            </form>

            @can('reopen', $ticket)
                @if (in_array($ticket->status, [\App\Enums\TicketStatus::RESOLVED, \App\Enums\TicketStatus::CLOSED], true))
                    <form method="POST" action="{{ route('sectors.tickets.reopen', [$sector, $ticket]) }}" class="glass-panel rounded-[2rem] p-6 space-y-4">
                        @csrf
                        <p class="section-title">Reabrir chamado</p>
                        <textarea name="reason" class="input-dark min-h-24" placeholder="Descreva por que o atendimento precisa continuar"></textarea>
                        <button class="button-secondary">Reabrir</button>
                    </form>
                @endif
            @endcan
        </div>
    </section>
@endsection
