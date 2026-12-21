@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl px-5 sm:px-8 py-12 sm:py-16">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-10">
        <div>
            <p class="text-xs font-semibold tracking-[0.25em] uppercase text-gold-400/90 mb-3">Your personal vault</p>
            <h1 class="font-serif text-3xl sm:text-4xl text-gold-50 mb-2">Welcome, {{ auth()->user()->name }}</h1>
            <p class="text-slate-400">Your messages, sealed by time. Some are waiting. Some are ready to be read.</p>
        </div>
        <a href="{{ route('capsules.create') }}" class="btn-gold inline-flex items-center gap-2 px-6 py-3 rounded-md font-semibold transition self-start">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Seal a new capsule
        </a>
    </div>

    <!-- Summary -->
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mb-10">
        <div class="card-glass rounded-xl p-5">
            <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Sealed</p>
            <p class="font-serif text-3xl text-gold-300">{{ $sealedCapsules->count() }}</p>
        </div>
        <div class="card-glass rounded-xl p-5">
            <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Unlocked</p>
            <p class="font-serif text-3xl text-gold-300">{{ $unlockedCapsules->count() }}</p>
        </div>
        <div class="card-glass rounded-xl p-5 col-span-2 sm:col-span-1">
            <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Total</p>
            <p class="font-serif text-3xl text-gold-300">{{ $sealedCapsules->count() + $unlockedCapsules->count() }}</p>
        </div>
    </div>

    <!-- Tabs -->
    <div class="mb-6 border-b border-gold-500/15">
        <div class="flex gap-6" role="tablist">
            <button type="button" data-tab="sealed" class="tab-btn pb-3 text-sm font-semibold border-b-2 border-gold-400 text-gold-200 transition">
                Sealed Capsules <span class="ml-1 text-xs px-2 py-0.5 rounded-full bg-gold-500/15 text-gold-300">{{ $sealedCapsules->count() }}</span>
            </button>
            <button type="button" data-tab="unlocked" class="tab-btn pb-3 text-sm font-semibold border-b-2 border-transparent text-slate-400 hover:text-slate-200 transition">
                Unlocked Capsules <span class="ml-1 text-xs px-2 py-0.5 rounded-full bg-white/5 text-slate-400">{{ $unlockedCapsules->count() }}</span>
            </button>
        </div>
    </div>

    <!-- Sealed -->
    <div id="tab-sealed" class="tab-panel">
        @if ($sealedCapsules->isEmpty())
            <div class="card-glass rounded-2xl p-12 text-center">
                <div class="w-16 h-16 mx-auto rounded-full bg-gold-500/10 border border-gold-500/20 flex items-center justify-center mb-5">
                    <svg class="w-7 h-7 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                </div>
                <p class="font-serif text-2xl text-gold-100 mb-2">No sealed capsules yet</p>
                <p class="text-slate-400 mb-6">Write a message to the future and lock it away.</p>
                <a href="{{ route('capsules.create') }}" class="btn-gold inline-flex px-6 py-3 rounded-md font-semibold transition">Seal your first capsule</a>
            </div>
        @else
            <div class="grid md:grid-cols-2 gap-6">
                @foreach ($sealedCapsules as $capsule)
                    <div class="card-glass rounded-2xl p-6 relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gold-500/5 rounded-full blur-2xl -mr-10 -mt-10 pointer-events-none"></div>
                        <div class="flex items-start justify-between gap-4 mb-4">
                            <div>
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold tracking-wide uppercase text-gold-400">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                        Sealed
                                    </span>
                                    <span class="text-slate-600">·</span>
                                    <span class="text-[11px] text-slate-400">{{ $capsule->mood_tag }}</span>
                                </div>
                                <h3 class="font-serif text-xl text-gold-50">{{ $capsule->title }}</h3>
                                <p class="text-sm text-slate-400 mt-1">To: {{ $capsule->recipient_name }}</p>
                            </div>
                            @if($capsule->is_public)
                                <span class="text-[10px] uppercase tracking-wider px-2 py-1 rounded border border-gold-500/20 text-gold-400/80">Public</span>
                            @else
                                <span class="text-[10px] uppercase tracking-wider px-2 py-1 rounded border border-slate-600/40 text-slate-400">Private</span>
                            @endif
                        </div>

                        <div class="bg-midnight-950/60 rounded-xl p-5 border border-gold-500/10 mb-4">
                            <p class="text-[10px] tracking-[0.2em] uppercase text-slate-400 mb-3 text-center">Unlocks in</p>
                            <div class="countdown grid grid-cols-4 gap-2 text-center" data-unlock-at="{{ $capsule->unlock_at->toIso8601String() }}" data-capsule-id="{{ $capsule->id }}">
                                <div>
                                    <p class="countdown-num font-serif text-2xl text-gold-300" data-unit="days">--</p>
                                    <p class="text-[10px] uppercase tracking-wider text-slate-500 mt-1">Days</p>
                                </div>
                                <div>
                                    <p class="countdown-num font-serif text-2xl text-gold-300" data-unit="hours">--</p>
                                    <p class="text-[10px] uppercase tracking-wider text-slate-500 mt-1">Hours</p>
                                </div>
                                <div>
                                    <p class="countdown-num font-serif text-2xl text-gold-300" data-unit="minutes">--</p>
                                    <p class="text-[10px] uppercase tracking-wider text-slate-500 mt-1">Mins</p>
                                </div>
                                <div>
                                    <p class="countdown-num font-serif text-2xl text-gold-300" data-unit="seconds">--</p>
                                    <p class="text-[10px] uppercase tracking-wider text-slate-500 mt-1">Secs</p>
                                </div>
                            </div>
                            <p class="countdown-status text-center text-xs text-slate-500 mt-4">Unlocks on {{ $capsule->unlock_at->format('F j, Y \a\t g:i A') }}</p>
                        </div>

                        <div class="flex items-center justify-between gap-3 text-xs">
                            <span class="text-slate-500 truncate">Share code: <span class="font-mono text-slate-300">{{ $capsule->share_code }}</span></span>
                            <button type="button" class="copy-link text-gold-400/90 hover:text-gold-300 transition flex-shrink-0" data-link="{{ url('/capsule/' . $capsule->share_code) }}">Copy link</button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Unlocked -->
    <div id="tab-unlocked" class="tab-panel hidden">
        @if ($unlockedCapsules->isEmpty())
            <div class="card-glass rounded-2xl p-12 text-center">
                <div class="w-16 h-16 mx-auto rounded-full bg-gold-500/10 border border-gold-500/20 flex items-center justify-center mb-5">
                    <svg class="w-7 h-7 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 9v.906a2.25 2.25 0 01-1.183 1.981l-6.478 3.488M2.25 9v.906a2.25 2.25 0 001.183 1.981l6.478 3.488m8.839 2.51l-4.66-2.51m0 0l-1.023-.55a2.25 2.25 0 00-2.134 0l-1.022.55m0 0l-4.661 2.51m16.5 1.615a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V8.844a2.25 2.25 0 011.183-1.981l7.5-4.039a2.25 2.25 0 012.134 0l7.5 4.039a2.25 2.25 0 011.183 1.98V19.5z"/></svg>
                </div>
                <p class="font-serif text-2xl text-gold-100 mb-2">Nothing unlocked yet</p>
                <p class="text-slate-400">When the time comes, your sealed messages will appear here.</p>
            </div>
        @else
            <div class="space-y-6">
                @foreach ($unlockedCapsules as $capsule)
                    <article class="card-glass rounded-2xl p-6 sm:p-8">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-5">
                            <div>
                                <div class="flex flex-wrap items-center gap-2 mb-2">
                                    <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold tracking-wide uppercase text-emerald-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                        Unlocked
                                    </span>
                                    <span class="text-slate-600">·</span>
                                    <span class="text-[11px] text-slate-400">{{ $capsule->mood_tag }}</span>
                                    @if($capsule->is_public)
                                        <span class="text-[10px] uppercase tracking-wider px-2 py-0.5 rounded border border-gold-500/20 text-gold-400/80 ml-1">Public</span>
                                    @endif
                                </div>
                                <h3 class="font-serif text-2xl text-gold-50">{{ $capsule->title }}</h3>
                                <p class="text-sm text-slate-400 mt-1">To: <span class="text-slate-200">{{ $capsule->recipient_name }}</span> <span class="text-slate-600">·</span> Unlocked {{ $capsule->unlock_at->format('F j, Y \a\t g:i A') }}</p>
                            </div>
                            <a href="{{ route('capsules.shared', $capsule->share_code) }}" class="inline-flex items-center gap-2 text-sm text-gold-300 hover:text-gold-200 transition self-start">
                                Open share page
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                            </a>
                        </div>

                        @if ($capsule->image_path)
                            <div class="mb-5 rounded-xl overflow-hidden border border-gold-500/10 bg-midnight-950/40">
                                <img src="{{ asset('storage/' . $capsule->image_path) }}" alt="Capsule image for {{ $capsule->title }}" class="w-full max-h-96 object-contain bg-midnight-950/60">
                            </div>
                        @endif

                        <div class="bg-midnight-950/40 rounded-xl p-6 border border-gold-500/10">
                            <p class="text-[10px] tracking-[0.2em] uppercase text-gold-400/70 mb-4">The message</p>
                            <div class="text-slate-200 leading-relaxed whitespace-pre-line font-serif text-[17px]">{{ $capsule->message_body }}</div>
                        </div>

                        <div class="mt-4 flex items-center justify-between gap-3 text-xs text-slate-500">
                            <span>Share code: <span class="font-mono text-slate-300">{{ $capsule->share_code }}</span></span>
                            <button type="button" class="copy-link text-gold-400/90 hover:text-gold-300 transition" data-link="{{ url('/capsule/' . $capsule->share_code) }}">Copy share link</button>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Tabs
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.tab;
            document.querySelectorAll('.tab-btn').forEach(b => {
                b.classList.remove('border-gold-400', 'text-gold-200');
                b.classList.add('border-transparent', 'text-slate-400');
            });
            btn.classList.add('border-gold-400', 'text-gold-200');
            btn.classList.remove('border-transparent', 'text-slate-400');
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.add('hidden'));
            document.getElementById('tab-' + target).classList.remove('hidden');
        });
    });

    // Countdowns
    function pad(n) { return String(n).padStart(2, '0'); }
    function tickCountdowns() {
        document.querySelectorAll('.countdown').forEach(el => {
            const unlockAt = new Date(el.dataset.unlockAt).getTime();
            const now = Date.now();
            let diff = unlockAt - now;
            const status = el.parentElement.querySelector('.countdown-status');

            if (diff <= 0) {
                el.querySelector('[data-unit="days"]').textContent = '00';
                el.querySelector('[data-unit="hours"]').textContent = '00';
                el.querySelector('[data-unit="minutes"]').textContent = '00';
                el.querySelector('[data-unit="seconds"]').textContent = '00';
                if (status) {
                    status.innerHTML = '<span class="text-emerald-300 font-medium">Unlocked! Refresh to read your message.</span>';
                }
                el.dataset.done = '1';
                return;
            }

            const days = Math.floor(diff / 86400000); diff %= 86400000;
            const hours = Math.floor(diff / 3600000); diff %= 3600000;
            const minutes = Math.floor(diff / 60000); diff %= 60000;
            const seconds = Math.floor(diff / 1000);
            el.querySelector('[data-unit="days"]').textContent = pad(days);
            el.querySelector('[data-unit="hours"]').textContent = pad(hours);
            el.querySelector('[data-unit="minutes"]').textContent = pad(minutes);
            el.querySelector('[data-unit="seconds"]').textContent = pad(seconds);
        });
    }
    tickCountdowns();
    setInterval(tickCountdowns, 1000);

    // Copy link
    document.querySelectorAll('.copy-link').forEach(btn => {
        btn.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(btn.dataset.link);
                const original = btn.textContent;
                btn.textContent = 'Copied!';
                setTimeout(() => btn.textContent = original, 1800);
            } catch (e) {
                prompt('Copy this link:', btn.dataset.link);
            }
        });
    });
</script>
@endpush
