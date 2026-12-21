@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-4xl px-5 sm:px-8 py-12 sm:py-16">
    <div class="mb-8">
        <a href="{{ url()->previous() === url()->current() ? route('home') : url()->previous() }}" class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-gold-300 transition mb-5">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            Back
        </a>
        <div class="flex flex-wrap items-center gap-3 mb-4">
            @if ($isUnlocked)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-300 border border-emerald-500/20">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    Unlocked
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-gold-500/10 text-gold-300 border border-gold-500/20">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                    Sealed
                </span>
            @endif
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/5 text-slate-300 border border-white/10">{{ $capsule->mood_tag }}</span>
            @if ($capsule->is_public)
                <span class="text-xs text-slate-400">Public capsule</span>
            @endif
        </div>
        <h1 class="font-serif text-3xl sm:text-5xl text-gold-50 mb-3 leading-tight">{{ $capsule->title }}</h1>
        <p class="text-slate-400">
            To <span class="text-slate-200">{{ $capsule->recipient_name }}</span>
            <span class="text-slate-600 mx-2">·</span>
            Sealed by <span class="text-slate-200">{{ $capsule->user->name }}</span>
            <span class="text-slate-600 mx-2">·</span>
            <span class="font-mono text-xs text-slate-500">{{ $capsule->share_code }}</span>
        </p>
    </div>

    @if (! $isUnlocked)
        <!-- LOCKED STATE -->
        <div class="card-glass rounded-3xl p-8 sm:p-12 text-center relative overflow-hidden">
            <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-80 h-80 rounded-full bg-gold-500/5 blur-3xl"></div>
            </div>
            <div class="relative">
                <div class="mx-auto w-24 h-24 rounded-full seal-ring p-[3px] shadow-glow-lg mb-8 float">
                    <div class="w-full h-full rounded-full bg-midnight-900 flex items-center justify-center">
                        <svg class="w-10 h-10 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                        </svg>
                    </div>
                </div>

                <p class="text-xs font-semibold tracking-[0.25em] uppercase text-gold-400/90 mb-3">This capsule is sealed</p>
                <h2 class="font-serif text-3xl sm:text-4xl text-gold-50 mb-3">The message is waiting for its moment</h2>
                <p class="text-slate-400 max-w-xl mx-auto mb-10">
                    This letter was locked with intention. Its words will be revealed when the countdown reaches zero — not a second sooner.
                </p>

                <div class="max-w-lg mx-auto bg-midnight-950/60 rounded-2xl p-6 sm:p-8 border border-gold-500/15 mb-8">
                    <p class="text-[10px] tracking-[0.25em] uppercase text-slate-400 mb-5 text-center">Time remaining</p>
                    <div class="countdown grid grid-cols-4 gap-3 sm:gap-6 text-center" data-unlock-at="{{ $capsule->unlock_at->toIso8601String() }}">
                        <div class="bg-midnight-900/60 rounded-xl py-4 border border-gold-500/10">
                            <p class="countdown-num font-serif text-3xl sm:text-4xl text-gold-300" data-unit="days">--</p>
                            <p class="text-[10px] uppercase tracking-wider text-slate-500 mt-2">Days</p>
                        </div>
                        <div class="bg-midnight-900/60 rounded-xl py-4 border border-gold-500/10">
                            <p class="countdown-num font-serif text-3xl sm:text-4xl text-gold-300" data-unit="hours">--</p>
                            <p class="text-[10px] uppercase tracking-wider text-slate-500 mt-2">Hours</p>
                        </div>
                        <div class="bg-midnight-900/60 rounded-xl py-4 border border-gold-500/10">
                            <p class="countdown-num font-serif text-3xl sm:text-4xl text-gold-300" data-unit="minutes">--</p>
                            <p class="text-[10px] uppercase tracking-wider text-slate-500 mt-2">Mins</p>
                        </div>
                        <div class="bg-midnight-900/60 rounded-xl py-4 border border-gold-500/10">
                            <p class="countdown-num font-serif text-3xl sm:text-4xl text-gold-300" data-unit="seconds">--</p>
                            <p class="text-[10px] uppercase tracking-wider text-slate-500 mt-2">Secs</p>
                        </div>
                    </div>
                    <p class="countdown-status text-center text-sm text-slate-400 mt-6">
                        Unlocks on <span class="text-gold-200">{{ $capsule->unlock_at->format('l, F j, Y \a\t g:i A') }}</span>
                        <span class="text-slate-500">({{ $capsule->unlock_at->timezone(config('app.timezone'))->format('T') }})</span>
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 text-sm">
                    <button type="button" id="copy-share-link" data-link="{{ url('/capsule/' . $capsule->share_code) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md border border-gold-500/30 text-gold-200 hover:bg-gold-500/10 transition">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m9.86-2.54a4.5 4.5 0 00-1.242-7.244l-4.5-4.5a4.5 4.5 0 00-6.364 6.364L4.34 8.374"/></svg>
                        Copy share link
                    </button>
                    <p class="text-slate-500">Share this link so the recipient can watch the countdown.</p>
                </div>
            </div>
        </div>

        <div class="mt-8 card-glass rounded-2xl p-6 flex items-start gap-4">
            <div class="w-10 h-10 rounded-full bg-gold-500/10 border border-gold-500/20 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
            </div>
            <div>
                <p class="text-slate-200 font-medium mb-1">The contents are hidden until unlock time</p>
                <p class="text-slate-400 text-sm">To protect the promise of this capsule, the message and any attached photo cannot be viewed by anyone — not even the author — until the unlock moment arrives.</p>
            </div>
        </div>
    @else
        <!-- UNLOCKED STATE -->
        <div class="card-glass rounded-3xl overflow-hidden">
            <div class="px-6 sm:px-10 py-6 border-b border-gold-500/10 bg-gold-500/5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center">
                        <svg class="w-5 h-5 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5V6.75a4.5 4.5 0 119 0v3.75M3.75 21.75h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H3.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                    </div>
                    <div>
                        <p class="text-emerald-300 font-medium text-sm">This capsule is now open</p>
                        <p class="text-slate-400 text-xs">Unlocked on {{ $capsule->unlock_at->format('l, F j, Y \a\t g:i A') }}</p>
                    </div>
                </div>
                <button type="button" id="copy-share-link" data-link="{{ url('/capsule/' . $capsule->share_code) }}" class="inline-flex items-center gap-2 text-sm text-gold-300 hover:text-gold-200 transition self-start">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m9.86-2.54a4.5 4.5 0 00-1.242-7.244l-4.5-4.5a4.5 4.5 0 00-6.364 6.364L4.34 8.374"/></svg>
                    Copy share link
                </button>
            </div>

            <div class="p-6 sm:p-10">
                @if ($capsule->image_path)
                    <div class="mb-8 rounded-xl overflow-hidden border border-gold-500/10 bg-midnight-950/40">
                        <img src="{{ asset('storage/' . $capsule->image_path) }}" alt="Photo attached to {{ $capsule->title }}" class="w-full max-h-[32rem] object-contain bg-midnight-950/60">
                    </div>
                @endif

                <p class="text-[10px] tracking-[0.25em] uppercase text-gold-400/70 mb-5">The message</p>
                <div class="prose prose-invert max-w-none">
                    <div class="text-slate-100 leading-8 whitespace-pre-line font-serif text-lg sm:text-xl">{{ $capsule->message_body }}</div>
                </div>

                <div class="mt-10 pt-6 border-t border-gold-500/10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="text-sm text-slate-400">
                        <p>Sealed on <span class="text-slate-200">{{ $capsule->created_at->format('F j, Y') }}</span></p>
                        <p class="mt-1">Written by <span class="text-slate-200">{{ $capsule->user->name }}</span> for <span class="text-slate-200">{{ $capsule->recipient_name }}</span></p>
                    </div>
                    <div class="text-gold-400/60 font-serif italic text-lg">— delivered by time</div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function pad(n) { return String(n).padStart(2, '0'); }
    function tickCountdowns() {
        document.querySelectorAll('.countdown').forEach(el => {
            const unlockAt = new Date(el.dataset.unlockAt).getTime();
            const now = Date.now();
            let diff = unlockAt - now;
            const status = el.parentElement.querySelector('.countdown-status');

            if (diff <= 0) {
                ['days','hours','minutes','seconds'].forEach(u => {
                    const n = el.querySelector('[data-unit="'+u+'"]');
                    if (n) n.textContent = '00';
                });
                if (status) status.innerHTML = '<span class="text-emerald-300 font-semibold">This capsule is now unlocked. Refresh the page to read it.</span>';
                if (!el.dataset.reloaded) {
                    el.dataset.reloaded = '1';
                    setTimeout(() => window.location.reload(), 1500);
                }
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

    const copyBtn = document.getElementById('copy-share-link');
    if (copyBtn) {
        copyBtn.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(copyBtn.dataset.link);
                const original = copyBtn.innerHTML;
                copyBtn.innerHTML = '<span class="text-emerald-300">Link copied!</span>';
                setTimeout(() => copyBtn.innerHTML = original, 1800);
            } catch (e) {
                prompt('Copy this link:', copyBtn.dataset.link);
            }
        });
    }
</script>
@endpush
