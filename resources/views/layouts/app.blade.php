<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FAKEGLPI')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @auth
        @php($activeSector = request()->route('sector'))
        <div class="min-h-screen px-3 py-3 lg:px-5 lg:py-5">
            <div class="grid min-h-[calc(100vh-2rem)] gap-4 lg:grid-cols-[290px_1fr]">
                <aside class="glass-panel rounded-[2rem] p-5">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="section-title">FAKEGLPI</p>
                            <h1 class="mt-2 text-xl font-semibold text-white">Help desk corporativo</h1>
                        </div>
                        <div class="rounded-2xl bg-blue-500/15 px-3 py-2 text-xs font-semibold text-blue-200">
                            {{ auth()->user()->is_super_admin ? 'Super Admin' : 'Portal interno' }}
                        </div>
                    </div>

                    <nav class="mt-8 space-y-2">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'nav-link-active' : '' }}">
                            <span>Dashboard</span>
                        </a>

                        @if ($activeSector)
                            <a href="{{ route('sectors.show', $activeSector) }}" class="nav-link {{ request()->routeIs('sectors.show') ? 'nav-link-active' : '' }}">Resumo do setor</a>
                            <a href="{{ route('sectors.tickets.index', $activeSector) }}" class="nav-link {{ request()->routeIs('sectors.tickets.*') ? 'nav-link-active' : '' }}">Chamados</a>
                            <a href="{{ route('sectors.assets.index', $activeSector) }}" class="nav-link {{ request()->routeIs('sectors.assets.*') ? 'nav-link-active' : '' }}">Patrimônio</a>
                            <a href="{{ route('sectors.licenses.index', $activeSector) }}" class="nav-link {{ request()->routeIs('sectors.licenses.*') ? 'nav-link-active' : '' }}">Licenças</a>
                            <a href="{{ route('sectors.knowledge.index', $activeSector) }}" class="nav-link {{ request()->routeIs('sectors.knowledge.*') ? 'nav-link-active' : '' }}">Conhecimento</a>
                            @can('manageSettings', $activeSector)
                                <a href="{{ route('sectors.settings.show', $activeSector) }}" class="nav-link {{ request()->routeIs('sectors.settings.*') ? 'nav-link-active' : '' }}">Configurações</a>
                            @endcan
                        @endif
                    </nav>

                    <div class="mt-10">
                        <p class="section-title">Setores</p>
                        <div class="mt-4 space-y-3">
                            @forelse ($sidebarSectors as $sector)
                                <a href="{{ route('sectors.show', $sector) }}" class="block rounded-3xl border px-4 py-4 transition hover:border-blue-400/40 hover:bg-white/5 {{ $activeSector && (int) $activeSector->id === (int) $sector->id ? 'border-blue-400/30 bg-blue-500/10' : 'border-white/10 bg-transparent' }}">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <p class="font-semibold text-white">{{ $sector->name }}</p>
                                            <p class="mt-1 text-xs text-slate-400">
                                                {{ $sector->pivot?->role ? \App\Enums\SectorRole::from($sector->pivot->role)->label() : 'Visao global' }}
                                            </p>
                                        </div>
                                        <span class="mt-1 h-3 w-3 rounded-full" style="background-color: {{ $sector->accent_color }}"></span>
                                    </div>
                                </a>
                            @empty
                                <p class="rounded-3xl border border-dashed border-white/10 px-4 py-4 text-sm text-slate-400">
                                    Nenhum setor disponível para este usuário.
                                </p>
                            @endforelse
                        </div>
                    </div>

                    <div class="mt-10 rounded-3xl border border-white/10 bg-white/5 p-4">
                        <p class="text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                        <p class="mt-1 text-xs text-slate-400">{{ auth()->user()->email }}</p>
                        <form method="POST" action="{{ route('logout') }}" class="mt-4">
                            @csrf
                            <button type="submit" class="button-secondary w-full">Sair</button>
                        </form>
                    </div>
                </aside>

                <main class="space-y-6">
                    <header class="glass-panel rounded-[2rem] px-6 py-5">
                        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                            <div>
                                <p class="section-title">@yield('eyebrow', 'Operação')</p>
                                <h2 class="mt-2 text-3xl font-semibold tracking-tight text-white">@yield('page-title', 'Painel')</h2>
                                <p class="mt-2 max-w-3xl text-sm leading-6 text-slate-400">@yield('page-description', 'Visão consolidada da operação interna.')</p>
                            </div>

                            <div class="grid gap-3 sm:grid-cols-2">
                                <a href="{{ route('notifications.index') }}" class="rounded-3xl border border-white/10 bg-white/5 px-5 py-4 transition hover:bg-white/10">
                                    <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Notificações</p>
                                    <p class="mt-2 text-2xl font-semibold text-white">{{ $unreadNotificationsCount }}</p>
                                    <p class="mt-1 text-xs text-slate-400">não lidas</p>
                                </a>

                                <div class="rounded-3xl border border-white/10 bg-white/5 px-5 py-4">
                                    <p class="text-xs uppercase tracking-[0.24em] text-slate-500">Últimas</p>
                                    <div class="mt-3 space-y-2">
                                        @forelse ($latestNotifications as $notification)
                                            <a href="{{ $notification->data['url'] ?? route('notifications.index') }}" class="block text-sm text-slate-200 transition hover:text-white">
                                                {{ $notification->data['body'] ?? 'Atualização disponível' }}
                                            </a>
                                        @empty
                                            <p class="text-sm text-slate-400">Sem notificações recentes.</p>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </header>

                    @include('partials.flash')

                    @yield('content')
                </main>
            </div>
        </div>
    @else
        @yield('content')
    @endauth
</body>
</html>
