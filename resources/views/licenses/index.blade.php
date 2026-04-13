@extends('layouts.app')

@section('title', 'Licenças | '.$sector->name)
@section('eyebrow', 'Licenciamento')
@section('page-title', 'Controle de licenças')
@section('page-description', 'Pools de software, validade, disponibilidade e histórico de atribuição.')

@section('content')
    <section class="grid gap-6 xl:grid-cols-[0.85fr_1.15fr]">
        <form method="POST" action="{{ route('sectors.licenses.store', $sector) }}" class="glass-panel rounded-[2rem] p-6 space-y-4">
            @csrf
            <p class="section-title">Nova licença</p>
            <input name="product_name" class="input-dark" placeholder="Produto" required>
            <input name="vendor" class="input-dark" placeholder="Fornecedor">
            <div class="grid gap-4 md:grid-cols-2">
                <input type="number" min="1" name="seats_total" class="input-dark" placeholder="Quantidade" required>
                <input type="date" name="expires_at" class="input-dark">
            </div>
            <input name="license_key" class="input-dark" placeholder="Chave ou identificador">
            <input name="status" class="input-dark" placeholder="Status (active, renewal, suspended)">
            <textarea name="notes" class="input-dark min-h-24" placeholder="Observações"></textarea>
            <button class="button-primary">Cadastrar licença</button>
        </form>

        <div class="space-y-4">
            @foreach ($licenses as $license)
                <article class="glass-panel rounded-[2rem] p-6">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                        <div>
                            <h3 class="text-xl font-semibold text-white">{{ $license->product_name }}</h3>
                            <p class="mt-2 text-sm text-slate-400">{{ $license->vendor ?: 'Fornecedor não informado' }}</p>
                            <div class="mt-4 flex flex-wrap gap-2">
                                <span class="badge bg-blue-500/15 text-blue-200">{{ $license->seats_in_use }}/{{ $license->seats_total }} em uso</span>
                                <span class="badge bg-emerald-500/15 text-emerald-200">{{ $license->seats_available }} disponíveis</span>
                                @if ($license->expires_at)
                                    <span class="badge bg-amber-500/15 text-amber-200">Vence em {{ $license->expires_at->format('d/m/Y') }}</span>
                                @endif
                            </div>
                        </div>

                        <form method="POST" action="{{ route('sectors.licenses.update', [$sector, $license]) }}" class="grid gap-3 lg:min-w-80">
                            @csrf
                            @method('PATCH')
                            <input name="product_name" class="input-dark" value="{{ $license->product_name }}">
                            <input name="vendor" class="input-dark" value="{{ $license->vendor }}">
                            <div class="grid gap-3 md:grid-cols-2">
                                <input type="number" min="1" name="seats_total" class="input-dark" value="{{ $license->seats_total }}">
                                <input type="date" name="expires_at" class="input-dark" value="{{ $license->expires_at?->format('Y-m-d') }}">
                            </div>
                            <button class="button-secondary">Salvar pool</button>
                        </form>
                    </div>

                    <div class="mt-6 grid gap-6 xl:grid-cols-[1fr_0.9fr]">
                        <div>
                            <p class="section-title">Atribuições ativas</p>
                            <div class="mt-4 space-y-3">
                                @forelse ($license->assignments->whereNull('ended_at') as $assignment)
                                    <div class="rounded-3xl border border-white/10 bg-white/5 px-4 py-4">
                                        <div class="flex items-center justify-between gap-4">
                                            <div class="text-sm text-slate-300">
                                                <p>{{ $assignment->user?->name ?? $assignment->asset?->name ?? 'Destino não informado' }}</p>
                                                <p class="mt-1 text-xs text-slate-500">Desde {{ $assignment->started_at->format('d/m/Y H:i') }}</p>
                                            </div>
                                            <form method="POST" action="{{ route('sectors.licenses.assignments.destroy', [$sector, $assignment]) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-xs text-rose-300">Liberar</button>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-sm text-slate-400">Nenhuma atribuição ativa.</p>
                                @endforelse
                            </div>
                        </div>

                        <form method="POST" action="{{ route('sectors.licenses.assignments.store', [$sector, $license]) }}" class="rounded-[1.5rem] border border-white/10 bg-white/5 p-5 space-y-4">
                            @csrf
                            <p class="section-title">Nova atribuição</p>
                            <select name="user_id" class="input-dark">
                                <option value="">Usuário</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                            <select name="asset_id" class="input-dark">
                                <option value="">Máquina</option>
                                @foreach ($assets as $asset)
                                    <option value="{{ $asset->id }}">{{ $asset->name }} · {{ $asset->patrimony_number }}</option>
                                @endforeach
                            </select>
                            <textarea name="notes" class="input-dark min-h-24" placeholder="Observações"></textarea>
                            <button class="button-primary w-full">Atribuir licença</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <div class="mt-6">{{ $licenses->links() }}</div>
@endsection
