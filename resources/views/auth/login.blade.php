@extends('layouts.app')

@section('title', 'Login | FAKEGLPI')

@section('content')
    <div class="flex min-h-screen items-center justify-center px-4 py-10">
        <div class="grid w-full max-w-6xl gap-6 lg:grid-cols-[1.15fr_0.85fr]">
            <section class="glass-panel rounded-[2rem] p-8 lg:p-10">
                <p class="section-title">FAKEGLPI</p>
                <h1 class="mt-4 max-w-xl text-4xl font-semibold leading-tight text-white lg:text-5xl">
                    Gestão interna de atendimentos, patrimônio e conhecimento em uma única operação.
                </h1>
                <p class="mt-5 max-w-2xl text-base leading-7 text-slate-300">
                    Inspirado no GLPI, mas redesenhado para fluxo corporativo moderno: tickets com chat em tempo real, ativos, licenças, SLA por setor e dashboards executivos.
                </p>

                <div class="mt-8 grid gap-4 md:grid-cols-3">
                    <div class="metric-card">
                        <p class="section-title">Multi-setor</p>
                        <p class="mt-3 text-sm text-slate-300">Papéis diferentes por setor, filas próprias e governança contextual.</p>
                    </div>
                    <div class="metric-card">
                        <p class="section-title">Tempo real</p>
                        <p class="mt-3 text-sm text-slate-300">Chat com atualização imediata para acelerar resolução e alinhamento.</p>
                    </div>
                    <div class="metric-card">
                        <p class="section-title">Operação</p>
                        <p class="mt-3 text-sm text-slate-300">Patrimônio, licenças, base de conhecimento e indicadores no mesmo lugar.</p>
                    </div>
                </div>
            </section>

            <section class="glass-panel rounded-[2rem] p-8 lg:p-10">
                <p class="section-title">Acesso</p>
                <h2 class="mt-3 text-2xl font-semibold text-white">Entrar no sistema</h2>
                <p class="mt-2 text-sm text-slate-400">Use seu e-mail corporativo para acessar o portal interno.</p>

                <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium text-slate-300">E-mail</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" class="input-dark" placeholder="voce@empresa.com.br" required autofocus>
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-medium text-slate-300">Senha</label>
                        <input id="password" name="password" type="password" class="input-dark" placeholder="Sua senha" required>
                    </div>

                    <label class="flex items-center gap-3 text-sm text-slate-400">
                        <input name="remember" type="checkbox" value="1" class="rounded border-white/10 bg-white/5">
                        Manter sessão conectada
                    </label>

                    <button type="submit" class="button-primary w-full">Entrar</button>
                </form>

                <div class="mt-8 rounded-3xl border border-white/10 bg-white/5 p-4 text-sm text-slate-300">
                    <p class="font-semibold text-white">Conta seed padrão</p>
                    <p class="mt-2"><code>dev@admin.com.br</code> / <code>password</code></p>
                </div>
            </section>
        </div>
    </div>
@endsection
