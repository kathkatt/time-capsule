@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-6xl px-5 sm:px-8 py-14 sm:py-20">
    <div class="max-w-md mx-auto">
        <div class="text-center mb-8">
            <p class="text-xs font-semibold tracking-[0.25em] uppercase text-gold-400/90 mb-3">Begin your vault</p>
            <h1 class="font-serif text-3xl sm:text-4xl text-gold-50 mb-2">Create your account</h1>
            <p class="text-slate-400">Start sealing messages for the future.</p>
        </div>

        <div class="card-glass rounded-2xl p-8">
            <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-200 mb-2">Your name</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name"
                           class="input-dark w-full rounded-lg px-4 py-3 text-sm" placeholder="How should we call you?">
                    @error('name') <p class="mt-2 text-sm text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-200 mb-2">Email address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                           class="input-dark w-full rounded-lg px-4 py-3 text-sm" placeholder="you@example.com">
                    @error('email') <p class="mt-2 text-sm text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-200 mb-2">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                           class="input-dark w-full rounded-lg px-4 py-3 text-sm" placeholder="At least 8 characters">
                    @error('password') <p class="mt-2 text-sm text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-200 mb-2">Confirm password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                           class="input-dark w-full rounded-lg px-4 py-3 text-sm" placeholder="Type it once more">
                </div>

                <button type="submit" class="btn-gold w-full py-3 rounded-lg font-semibold transition">
                    Create my vault
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-400">
                Already have an account?
                <a href="{{ route('login') }}" class="text-gold-300 hover:text-gold-200 font-medium">Log in</a>
            </p>
        </div>
    </div>
</div>
@endsection
