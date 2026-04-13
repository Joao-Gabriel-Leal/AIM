@php($canViewInternal = auth()->user()->hasSectorRole($ticket->sector_id, [\App\Enums\SectorRole::ADMIN, \App\Enums\SectorRole::TECHNICIAN]))

@if (! $message->is_internal || $canViewInternal)
    @php($isOwn = $message->user_id === auth()->id())
    <article data-message-id="{{ $message->id }}" class="max-w-3xl rounded-3xl border px-4 py-3 {{ $isOwn ? 'ml-auto border-blue-400/30 bg-blue-500/20' : 'mr-auto border-white/10 bg-white/5' }}">
        <div class="flex items-center justify-between gap-3">
            <div>
                <p class="text-sm font-semibold text-white">{{ $message->user->name }}</p>
                <p class="text-xs text-slate-400">
                    {{ $message->user->roleInSector($ticket->sector_id)?->label() ?? 'Participante' }}
                    @if ($message->is_internal)
                        · Nota interna
                    @endif
                    @if ($message->is_system)
                        · Sistema
                    @endif
                </p>
            </div>
            <time class="text-xs text-slate-500">{{ $message->created_at->format('d/m/Y H:i') }}</time>
        </div>
        @if ($message->body)
            <div class="mt-3 whitespace-pre-line text-sm leading-6 text-slate-200">{{ $message->body }}</div>
        @endif
        @if ($message->attachments->isNotEmpty())
            <div class="mt-3 flex flex-wrap gap-2">
                @foreach ($message->attachments as $attachment)
                    <a href="{{ $attachment->url }}" target="_blank" class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-xs text-blue-200 transition hover:bg-white/10">
                        <span>{{ $attachment->original_name }}</span>
                        <span class="text-slate-400">{{ $attachment->human_size }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </article>
@endif
