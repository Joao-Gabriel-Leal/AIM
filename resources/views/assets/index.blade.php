@extends('layouts.app')

@section('title', 'Patrimônio | '.$sector->name)
@section('eyebrow', 'Ativos')
@section('page-title', 'Patrimônio do setor')
@section('page-description', 'Inventário, responsáveis, movimentações e identificação por QR Code.')

@section('content')
    <section class="grid gap-6 xl:grid-cols-[0.8fr_1.2fr]">
        <form method="POST" action="{{ route('sectors.assets.store', $sector) }}" class="glass-panel rounded-[2rem] p-6 space-y-4">
            @csrf
            <p class="section-title">Novo ativo</p>
            <select name="asset_category_id" class="input-dark">
                <option value="">Categoria</option>
                @foreach ($sector->assetCategories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            <input name="name" class="input-dark" placeholder="Nome do ativo" required>
            <div class="grid gap-4 md:grid-cols-2">
                <input name="brand" class="input-dark" placeholder="Marca">
                <input name="model" class="input-dark" placeholder="Modelo">
                <input name="serial_number" class="input-dark" placeholder="Número de série">
                <input name="patrimony_number" class="input-dark" placeholder="Número de patrimônio" required>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <select name="status" class="input-dark" required>
                    @foreach (\App\Enums\AssetStatus::cases() as $status)
                        <option value="{{ $status->value }}">{{ $status->label() }}</option>
                    @endforeach
                </select>
                <select name="responsible_user_id" class="input-dark">
                    <option value="">Usuário responsável</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <input type="date" name="delivered_at" class="input-dark">
            <textarea name="notes" class="input-dark min-h-24" placeholder="Observações"></textarea>
            <button class="button-primary">Cadastrar ativo</button>
        </form>

        <div class="space-y-4">
            @foreach ($assets as $asset)
                <article class="glass-panel rounded-[2rem] p-6">
                    <div class="flex flex-col gap-5 lg:flex-row lg:justify-between">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="badge {{ $asset->status->badgeClasses() }}">{{ $asset->status->label() }}</span>
                                <span class="badge bg-white/5 text-slate-200">{{ $asset->category?->name ?? 'Sem categoria' }}</span>
                            </div>
                            <h3 class="mt-4 text-xl font-semibold text-white">{{ $asset->name }}</h3>
                            <p class="mt-2 text-sm text-slate-400">{{ $asset->brand }} {{ $asset->model }}</p>
                            <div class="mt-4 grid gap-2 text-sm text-slate-300">
                                <p>Patrimônio: {{ $asset->patrimony_number }}</p>
                                <p>Série: {{ $asset->serial_number ?? '—' }}</p>
                                <p>Responsável: {{ $asset->responsibleUser?->name ?? 'Não atribuído' }}</p>
                            </div>
                        </div>

                        <div class="flex flex-col items-center gap-3">
                            <canvas data-qr-code="{{ $asset->qr_code_value }}" class="rounded-2xl border border-white/10 bg-slate-950 p-2"></canvas>
                            <span class="text-xs text-slate-500">QR do ativo</span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('sectors.assets.movements.store', [$sector, $asset]) }}" class="mt-6 grid gap-4 md:grid-cols-4">
                        @csrf
                        <select name="sector_id" class="input-dark md:col-span-1">
                            @foreach ($availableSectors as $availableSector)
                                <option value="{{ $availableSector->id }}" @selected($asset->sector_id === $availableSector->id)>{{ $availableSector->name }}</option>
                            @endforeach
                        </select>
                        <select name="responsible_user_id" class="input-dark md:col-span-1">
                            <option value="">Responsável</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" @selected($asset->responsible_user_id === $user->id)>{{ $user->name }}</option>
                            @endforeach
                        </select>
                        <select name="status" class="input-dark">
                            @foreach (\App\Enums\AssetStatus::cases() as $status)
                                <option value="{{ $status->value }}" @selected($asset->status === $status)>{{ $status->label() }}</option>
                            @endforeach
                        </select>
                        <input name="movement_notes" class="input-dark md:col-span-2" placeholder="Motivo da movimentação ou observação">
                        <button class="button-secondary md:col-span-4">Registrar movimentação</button>
                    </form>
                </article>
            @endforeach
        </div>
    </section>

    <div class="mt-6">{{ $assets->links() }}</div>
@endsection
