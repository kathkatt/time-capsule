@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-6xl px-5 sm:px-8 py-14 sm:py-20">
    <div class="max-w-md mx-auto">
        <div class="text-center mb-8">
            <p class="text-xs font-semibold tracking-[0.25em] uppercase text-gold-400/90 mb-3">Welcome back</p>
            <h1 class="font-serif text-3xl sm:text-4xl text-gold-50 mb-2">Open your vault</h1>
            <p class="text-slate-400">Log in to see your sealed and unlocked capsules.</p>
        </div>

        <div class="card-glass rounded-2xl p-8">
            <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-200 mb-2">Email address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                           class="input-dark w-full rounded-lg px-4 py-3 text-sm" placeholder="you@example.com">
                    @error('email') <p class="mt-2 text-sm text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-200 mb-2">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                           class="input-dark w-full rounded-lg px-4 py-3 text-sm" placeholder="Your password">
                    @error('password') <p class="mt-2 text-sm text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="inline-flex items-center gap-2 text-slate-300 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-gold-500/30 bg-midnight-900 text-gold-500 focus:ring-gold-500/30">
                        <span>Remember me</span>
                    </label>
                </div>

                <button type="submit" class="btn-gold w-full py-3 rounded-lg font-semibold transition">
                    Log in to my vault
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-400">
                New here?
                <a href="{{ route('register') }}" class="text-gold-300 hover:text-gold-200 font-medium">Create an account</a>
            </p>
        </div>

        <p class="mt-6 text-center text-xs text-slate-500">
            Demo account: <span class="text-slate-300 font-mono">demo@example.com</span> / <span class="text-slate-300 font-mono">password</span>
        </p>
    </div>
</div>
@endsection
