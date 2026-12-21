@extends('layouts.app')

@section('content')
    <!-- HERO -->
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
            <div class="absolute top-16 left-1/2 -translate-x-1/2 w-[700px] h-[700px] rounded-full border border-gold-500/10"></div>
            <div class="absolute top-28 left-1/2 -translate-x-1/2 w-[500px] h-[500px] rounded-full border border-gold-500/10"></div>
            <div class="absolute top-40 left-1/2 -translate-x-1/2 w-[300px] h-[300px] rounded-full border border-gold-500/15"></div>
            <div class="absolute top-10 right-[10%] w-2 h-2 rounded-full bg-gold-400/40 pulse-soft"></div>
            <div class="absolute top-40 left-[15%] w-1.5 h-1.5 rounded-full bg-gold-300/30 pulse-soft" style="animation-delay:1s"></div>
            <div class="absolute bottom-20 right-[20%] w-1 h-1 rounded-full bg-gold-200/40 pulse-soft" style="animation-delay:2s"></div>
        </div>

        <div class="mx-auto max-w-7xl px-5 sm:px-8 pt-20 pb-16 sm:pt-28 sm:pb-24">
            <div class="grid lg:grid-cols-2 gap-14 items-center">
                <div>
                    <p class="inline-flex items-center gap-2 text-xs font-semibold tracking-[0.25em] uppercase text-gold-400/90 mb-6">
                        <span class="w-8 h-px bg-gold-400/60"></span>
                        A letter to tomorrow
                    </p>
                    <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl leading-[1.1] text-gold-50 mb-6">
                        Seal a message.
                        <span class="block text-gold-gradient italic">Let time deliver it.</span>
                    </h1>
                    <p class="text-lg text-slate-300/90 leading-relaxed max-w-xl mb-10">
                        Write to your future self, a loved one, or the world. Lock it away until the moment is right.
                        When the clock runs out, your words arrive exactly when they were meant to.
                    </p>
                    <div class="flex flex-wrap items-center gap-4">
                        <a href="{{ auth()->check() ? route('capsules.create') : route('register') }}" class="btn-gold inline-flex items-center gap-2 px-7 py-3.5 rounded-md font-semibold transition">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                            Seal a Capsule
                        </a>
                        <a href="#public-wall" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-md font-semibold text-gold-200 border border-gold-500/30 hover:bg-gold-500/10 transition">
                            Explore the Public Wall
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3"/></svg>
                        </a>
                    </div>

                    <div class="mt-12 flex flex-wrap gap-8 text-sm">
                        <div>
                            <p class="font-serif text-2xl text-gold-300">{{ $stats['total'] }}</p>
                            <p class="text-slate-400 mt-1">Capsules sealed</p>
                        </div>
                        <div class="w-px bg-gold-500/20 hidden sm:block"></div>
                        <div>
                            <p class="font-serif text-2xl text-gold-300">{{ $stats['sealed'] }}</p>
                            <p class="text-slate-400 mt-1">Waiting to open</p>
                        </div>
                        <div class="w-px bg-gold-500/20 hidden sm:block"></div>
                        <div>
                            <p class="font-serif text-2xl text-gold-300">{{ $stats['unlocked'] }}</p>
                            <p class="text-slate-400 mt-1">Stories revealed</p>
                        </div>
                    </div>
                </div>

                <!-- Hero visual: a floating capsule card -->
                <div class="relative flex justify-center lg:justify-end">
                    <div class="float relative w-full max-w-md">
                        <div class="absolute -inset-4 bg-gold-500/5 rounded-3xl blur-2xl"></div>
                        <div class="card-glass rounded-2xl p-8 shadow-glow-lg relative">
                            <div class="flex items-center justify-between mb-6">
                                <span class="inline-flex items-center gap-2 text-xs font-semibold tracking-wider uppercase text-gold-400">
                                    <span class="w-2 h-2 rounded-full bg-gold-400 pulse-soft"></span>
                                    Sealed
                                </span>
                                <span class="text-xs text-slate-400 font-mono">#TC-2042</span>
                            </div>
                            <p class="font-serif text-2xl text-gold-50 mb-2">"Dear Future Me..."</p>
                            <p class="text-slate-400 text-sm leading-relaxed mb-8">
                                A message written today, waiting patiently for the person you're becoming.
                            </p>

                            <div class="bg-midnight-950/60 rounded-xl p-5 border border-gold-500/10">
                                <p class="text-[10px] tracking-[0.2em] uppercase text-slate-400 mb-4 text-center">Unlocks in</p>
                                <div class="grid grid-cols-4 gap-3 text-center">
                                    <div>
                                        <p class="countdown-num font-serif text-2xl text-gold-300" id="hero-days">847</p>
                                        <p class="text-[10px] uppercase tracking-wider text-slate-500 mt-1">Days</p>
                                    </div>
                                    <div>
                                        <p class="countdown-num font-serif text-2xl text-gold-300" id="hero-hours">12</p>
                                        <p class="text-[10px] uppercase tracking-wider text-slate-500 mt-1">Hours</p>
                                    </div>
                                    <div>
                                        <p class="countdown-num font-serif text-2xl text-gold-300" id="hero-mins">34</p>
                                        <p class="text-[10px] uppercase tracking-wider text-slate-500 mt-1">Mins</p>
                                    </div>
                                    <div>
                                        <p class="countdown-num font-serif text-2xl text-gold-300" id="hero-secs">08</p>
                                        <p class="text-[10px] uppercase tracking-wider text-slate-500 mt-1">Secs</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 flex items-center justify-between text-xs text-slate-500">
                                <span class="flex items-center gap-2">
                                    <span class="inline-block w-6 h-6 rounded-full bg-gold-500/20 border border-gold-500/30"></span>
                                    Written with hope
                                </span>
                                <span class="flex items-center gap-1 text-gold-400/70">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                    Locked
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- HOW IT WORKS -->
    <section class="border-y border-gold-500/10 bg-midnight-950/40">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 py-16 sm:py-20">
            <div class="text-center mb-12">
                <p class="text-xs font-semibold tracking-[0.25em] uppercase text-gold-400/90 mb-3">How it works</p>
                <h2 class="font-serif text-3xl sm:text-4xl text-gold-50">Three steps to the future</h2>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center px-4">
                    <div class="w-14 h-14 mx-auto rounded-full border border-gold-500/30 bg-gold-500/10 flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                    </div>
                    <p class="font-serif text-xl text-gold-100 mb-2">1. Write</p>
                    <p class="text-slate-400 text-sm leading-relaxed">Pour your heart into a message. Add a photo, pick a mood, and choose who it's for.</p>
                </div>
                <div class="text-center px-4">
                    <div class="w-14 h-14 mx-auto rounded-full border border-gold-500/30 bg-gold-500/10 flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                    </div>
                    <p class="font-serif text-xl text-gold-100 mb-2">2. Seal</p>
                    <p class="text-slate-400 text-sm leading-relaxed">Pick an unlock date — a week, a year, a decade. Your words are locked until then.</p>
                </div>
                <div class="text-center px-4">
                    <div class="w-14 h-14 mx-auto rounded-full border border-gold-500/30 bg-gold-500/10 flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 9v.906a2.25 2.25 0 01-1.183 1.981l-6.478 3.488M2.25 9v.906a2.25 2.25 0 001.183 1.981l6.478 3.488m8.839 2.51l-4.66-2.51m0 0l-1.023-.55a2.25 2.25 0 00-2.134 0l-1.022.55m0 0l-4.661 2.51m16.5 1.615a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V8.844a2.25 2.25 0 011.183-1.981l7.5-4.039a2.25 2.25 0 012.134 0l7.5 4.039a2.25 2.25 0 011.183 1.98V19.5z"/></svg>
                    </div>
                    <p class="font-serif text-xl text-gold-100 mb-2">3. Reveal</p>
                    <p class="text-slate-400 text-sm leading-relaxed">When the time comes, the vault opens. Share the moment with a private link.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- PUBLIC WALL -->
    <section id="public-wall" class="mx-auto max-w-7xl px-5 sm:px-8 py-16 sm:py-24">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-6 mb-10">
            <div>
                <p class="text-xs font-semibold tracking-[0.25em] uppercase text-gold-400/90 mb-3">The Public Wall</p>
                <h2 class="font-serif text-3xl sm:text-4xl text-gold-50 mb-3">Messages the world can now read</h2>
                <p class="text-slate-400 max-w-2xl">These capsules were sealed with a promise to be shared. Their time has come.</p>
            </div>
            <a href="{{ auth()->check() ? route('capsules.create') : route('register') }}" class="inline-flex items-center gap-2 text-gold-300 hover:text-gold-200 font-medium text-sm transition self-start">
                Add yours to the wall
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3"/></svg>
            </a>
        </div>

        @if ($publicCapsules->isEmpty())
            <div class="card-glass rounded-2xl p-12 text-center">
                <div class="w-16 h-16 mx-auto rounded-full bg-gold-500/10 border border-gold-500/20 flex items-center justify-center mb-5">
                    <svg class="w-7 h-7 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <p class="font-serif text-2xl text-gold-100 mb-2">The wall is waiting for its first story</p>
                <p class="text-slate-400 mb-6">Be the first to share a message with the future — and the world.</p>
                <a href="{{ route('register') }}" class="btn-gold inline-flex px-6 py-3 rounded-md font-semibold transition">Seal the first capsule</a>
            </div>
        @else
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($publicCapsules as $capsule)
                    <a href="{{ route('capsules.shared', $capsule->share_code) }}" class="card-glass rounded-2xl p-6 block group transition hover:-translate-y-1">
                        <div class="flex items-center justify-between mb-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold tracking-wide bg-gold-500/10 text-gold-300 border border-gold-500/20">
                                {{ $capsule->mood_tag }}
                            </span>
                            <span class="text-xs text-slate-500">Unlocked {{ $capsule->unlock_at->diffForHumans() }}</span>
                        </div>
                        <h3 class="font-serif text-xl text-gold-50 mb-2 group-hover:text-gold-200 transition line-clamp-2">{{ $capsule->title }}</h3>
                        <p class="text-slate-400 text-sm leading-relaxed line-clamp-3 mb-5">{{ \Illuminate\Support\Str::limit(strip_tags($capsule->message_body), 140) }}</p>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-500">To: <span class="text-slate-300">{{ $capsule->recipient_name }}</span></span>
                            <span class="text-gold-400/80 group-hover:text-gold-300 inline-flex items-center gap-1 transition">
                                Read
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3"/></svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    <!-- BOTTOM CTA -->
    <section class="mx-auto max-w-7xl px-5 sm:px-8 pb-8">
        <div class="relative rounded-3xl overflow-hidden border border-gold-500/20 bg-gradient-to-br from-midnight-800 to-midnight-950 p-10 sm:p-14 text-center">
            <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
                <div class="absolute -top-24 left-1/2 -translate-x-1/2 w-96 h-96 rounded-full bg-gold-500/10 blur-3xl"></div>
            </div>
            <div class="relative">
                <p class="font-serif text-3xl sm:text-4xl text-gold-50 mb-4">What would you tell your future self?</p>
                <p class="text-slate-400 max-w-xl mx-auto mb-8">A goal. A promise. A memory you never want to forget. Seal it today — and let time do the rest.</p>
                <a href="{{ auth()->check() ? route('capsules.create') : route('register') }}" class="btn-gold inline-flex items-center gap-2 px-8 py-3.5 rounded-md font-semibold transition">
                    Create your free capsule
                </a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    // Hero decorative countdown (counts to a fixed future date for visual flair)
    (function () {
        const target = new Date();
        target.setDate(target.getDate() + 847);
        target.setHours(target.getHours() + 12, 34, 8, 0);
        function tick() {
            const now = new Date();
            let diff = Math.max(0, target - now);
            const d = Math.floor(diff / 86400000); diff %= 86400000;
            const h = Math.floor(diff / 3600000); diff %= 3600000;
            const m = Math.floor(diff / 60000); diff %= 60000;
            const s = Math.floor(diff / 1000);
            const pad = n => String(n).padStart(2, '0');
            const set = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
            set('hero-days', d);
            set('hero-hours', pad(h));
            set('hero-mins', pad(m));
            set('hero-secs', pad(s));
        }
        tick();
        setInterval(tick, 1000);
    })();
</script>
@endpush
