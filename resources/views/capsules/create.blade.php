@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-3xl px-5 sm:px-8 py-12 sm:py-16">
    <div class="mb-8">
        <a href="{{ route('vault') }}" class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-gold-300 transition mb-5">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            Back to my vault
        </a>
        <p class="text-xs font-semibold tracking-[0.25em] uppercase text-gold-400/90 mb-3">New time capsule</p>
        <h1 class="font-serif text-3xl sm:text-4xl text-gold-50 mb-2">Seal a message for the future</h1>
        <p class="text-slate-400">Write something worth waiting for. Once sealed, it stays locked until the moment you choose.</p>
    </div>

    <div class="card-glass rounded-2xl p-6 sm:p-8">
        <form method="POST" action="{{ route('capsules.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label for="title" class="block text-sm font-medium text-slate-200 mb-2">Capsule title <span class="text-gold-400">*</span></label>
                <input id="title" name="title" type="text" value="{{ old('title') }}" required maxlength="120"
                       class="input-dark w-full rounded-lg px-4 py-3 text-sm" placeholder="e.g., A letter to my future self">
                @error('title') <p class="mt-2 text-sm text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label for="recipient_name" class="block text-sm font-medium text-slate-200 mb-2">Recipient name <span class="text-gold-400">*</span></label>
                    <input id="recipient_name" name="recipient_name" type="text" value="{{ old('recipient_name') }}" required maxlength="120"
                           class="input-dark w-full rounded-lg px-4 py-3 text-sm" placeholder="Who is this for?">
                    @error('recipient_name') <p class="mt-2 text-sm text-rose-400">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="recipient_email" class="block text-sm font-medium text-slate-200 mb-2">Recipient email <span class="text-slate-500">(optional)</span></label>
                    <input id="recipient_email" name="recipient_email" type="email" value="{{ old('recipient_email') }}" maxlength="255"
                           class="input-dark w-full rounded-lg px-4 py-3 text-sm" placeholder="their@email.com">
                    @error('recipient_email') <p class="mt-2 text-sm text-rose-400">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="message_body" class="block text-sm font-medium text-slate-200 mb-2">Your message <span class="text-gold-400">*</span></label>
                <textarea id="message_body" name="message_body" rows="9" required maxlength="10000"
                          class="input-dark w-full rounded-lg px-4 py-3 text-sm leading-relaxed resize-y"
                          placeholder="Write from the heart. What do you want them to know, remember, or feel when this opens?">{{ old('message_body') }}</textarea>
                <div class="mt-2 flex items-center justify-between text-xs text-slate-500">
                    <span>Plain text is preserved. Write freely.</span>
                    <span id="char-count">0 / 10000</span>
                </div>
                @error('message_body') <p class="mt-2 text-sm text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label for="mood_tag" class="block text-sm font-medium text-slate-200 mb-2">Mood / intention <span class="text-gold-400">*</span></label>
                    <select id="mood_tag" name="mood_tag" required class="input-dark w-full rounded-lg px-4 py-3 text-sm">
                        @php $moods = ['Hopeful', 'Grateful', 'Advice', 'Goal', 'Love', 'Reflection', 'Celebration', 'Courage']; @endphp
                        <option value="" disabled {{ old('mood_tag') ? '' : 'selected' }}>Choose a mood...</option>
                        @foreach ($moods as $mood)
                            <option value="{{ $mood }}" {{ old('mood_tag') === $mood ? 'selected' : '' }}>{{ $mood }}</option>
                        @endforeach
                    </select>
                    @error('mood_tag') <p class="mt-2 text-sm text-rose-400">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="unlock_at" class="block text-sm font-medium text-slate-200 mb-2">Unlock date & time <span class="text-gold-400">*</span></label>
                    <input id="unlock_at" name="unlock_at" type="datetime-local" value="{{ old('unlock_at') }}" required
                           class="input-dark w-full rounded-lg px-4 py-3 text-sm">
                    <p class="mt-2 text-xs text-slate-500">Must be in the future. For testing, pick 1 minute from now.</p>
                    @error('unlock_at') <p class="mt-2 text-sm text-rose-400">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="image" class="block text-sm font-medium text-slate-200 mb-2">Attach a photo <span class="text-slate-500">(optional)</span></label>
                <input id="image" name="image" type="file" accept="image/png,image/jpeg,image/webp,image/gif"
                       class="input-dark w-full rounded-lg px-4 py-2.5 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-gold-500/15 file:text-gold-200 hover:file:bg-gold-500/25">
                <p class="mt-2 text-xs text-slate-500">JPG, PNG, WEBP or GIF. Max 4 MB. Stored securely and revealed only on unlock.</p>
                @error('image') <p class="mt-2 text-sm text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="rounded-xl border border-gold-500/15 bg-midnight-950/40 p-5">
                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="checkbox" name="is_public" value="1" {{ old('is_public') ? 'checked' : '' }}
                           class="mt-1 rounded border-gold-500/30 bg-midnight-900 text-gold-500 focus:ring-gold-500/30">
                    <div>
                        <span class="block text-sm font-medium text-slate-200">Show on the Public Wall after unlock</span>
                        <span class="block text-xs text-slate-400 mt-1">If enabled, your message becomes visible on the public wall once it's unlocked. Anyone with the link can also view it. Keep it off for a private capsule.</span>
                    </div>
                </label>
                @error('is_public') <p class="mt-2 text-sm text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col sm:flex-row items-center gap-4 pt-2">
                <button type="submit" class="btn-gold w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-lg font-semibold transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                    Seal this capsule
                </button>
                <p class="text-xs text-slate-500 text-center sm:text-left">Once sealed, the message stays hidden until unlock time. No peeking.</p>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Default unlock time to 1 minute from now (handy for testing) if empty
    (function () {
        const input = document.getElementById('unlock_at');
        if (input && !input.value) {
            const d = new Date(Date.now() + 60000);
            d.setMinutes(d.getMinutes() - d.getTimezoneOffset());
            input.value = d.toISOString().slice(0, 16);
        }
        // Set min to now+1min
        const minD = new Date(Date.now() + 60000);
        minD.setMinutes(minD.getMinutes() - minD.getTimezoneOffset());
        if (input) input.min = minD.toISOString().slice(0, 16);
    })();

    // Char counter
    const msg = document.getElementById('message_body');
    const counter = document.getElementById('char-count');
    function updateCount() { counter.textContent = msg.value.length + ' / 10000'; }
    msg.addEventListener('input', updateCount);
    updateCount();
</script>
@endpush
