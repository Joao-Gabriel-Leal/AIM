@extends('layouts.app')

@section('title', 'Notificações | FAKEGLPI')
@section('eyebrow', 'Inbox')
@section('page-title', 'Notificações')
@section('page-description', 'Atualizações do sistema, chamados e atribuições recentes.')

@section('content')
    <section class="space-y-4">
        @foreach ($notifications as $notification)
            <article class="glass-panel rounded-[2rem] p-6">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <p class="text-lg font-semibold text-white">{{ $notification->data['title'] ?? 'Atualização' }}</p>
                        <p class="mt-2 text-sm text-slate-400">{{ $notification->data['body'] ?? 'Sem descrição.' }}</p>
                        <p class="mt-3 text-xs text-slate-500">{{ $notification->created_at->diffForHumans() }}</p>
                    </div>
                    <div class="flex gap-3">
                        @if (! $notification->read_at)
                            <form method="POST" action="{{ route('notifications.read', $notification) }}">
                                @csrf
                                <button class="button-secondary">Marcar como lida</button>
                            </form>
                        @endif
                        @if (! empty($notification->data['url']))
                            <a href="{{ $notification->data['url'] }}" class="button-primary">Abrir</a>
                        @endif
                    </div>
                </div>
            </article>
        @endforeach
    </section>

    <div class="mt-6">{{ $notifications->links() }}</div>
@endsection
