@if (session('status'))
    <div class="glass-panel mb-6 rounded-3xl border border-emerald-400/20 px-5 py-4 text-sm text-emerald-100">
        {{ session('status') }}
    </div>
@endif

@if ($errors->any())
    <div class="glass-panel mb-6 rounded-3xl border border-rose-400/20 px-5 py-4 text-sm text-rose-100">
        <p class="font-semibold">Alguns dados precisam de ajuste:</p>
        <ul class="mt-2 space-y-1 text-rose-200">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
