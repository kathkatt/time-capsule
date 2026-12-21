<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Time Capsule' }} — Time Capsule</title>
    <meta name="description" content="Seal a message for the future. A digital time capsule and future message vault.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,700;1,500&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        midnight: {
                            950: '#070b14',
                            900: '#0b1220',
                            800: '#111a2e',
                            700: '#18243f',
                            600: '#223055',
                        },
                        gold: {
                            50: '#fbf7ed',
                            100: '#f5eccf',
                            200: '#ead89f',
                            300: '#ddc06a',
                            400: '#d4af5a',
                            500: '#c49a3a',
                            600: '#a77a2c',
                            700: '#875c25',
                        }
                    },
                    boxShadow: {
                        'glow': '0 0 40px rgba(212, 175, 90, 0.12)',
                        'glow-lg': '0 0 80px rgba(212, 175, 90, 0.18)',
                    }
                }
            }
        }
    </script>
    <style>
        body { background-color: #0b1220; }
        .text-gold-gradient {
            background: linear-gradient(135deg, #f5eccf 0%, #d4af5a 40%, #f0dca0 60%, #c49a3a 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .bg-vault {
            background:
                radial-gradient(ellipse 800px 400px at 50% -10%, rgba(212,175,90,0.13), transparent 70%),
                radial-gradient(ellipse 600px 300px at 80% 20%, rgba(99, 130, 200, 0.08), transparent 70%),
                #0b1220;
        }
        .grain::before {
            content: '';
            position: fixed;
            inset: 0;
            pointer-events: none;
            opacity: 0.035;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
            mix-blend-mode: overlay;
            z-index: 0;
        }
        .card-glass {
            background: linear-gradient(180deg, rgba(24, 36, 63, 0.8) 0%, rgba(17, 26, 46, 0.9) 100%);
            border: 1px solid rgba(212, 175, 90, 0.18);
            backdrop-filter: blur(6px);
        }
        .card-glass:hover { border-color: rgba(212, 175, 90, 0.38); }
        .btn-gold {
            background: linear-gradient(135deg, #d4af5a 0%, #c49a3a 100%);
            color: #0b1220;
        }
        .btn-gold:hover {
            background: linear-gradient(135deg, #e0c06f 0%, #d4af5a 100%);
            box-shadow: 0 0 30px rgba(212, 175, 90, 0.25);
        }
        .input-dark {
            background-color: #0f1830;
            border: 1px solid rgba(212, 175, 90, 0.2);
            color: #f5f1e8;
        }
        .input-dark:focus {
            outline: none;
            border-color: #d4af5a;
            box-shadow: 0 0 0 3px rgba(212, 175, 90, 0.12);
        }
        .input-dark::placeholder { color: #7c869e; }
        .seal-ring {
            background: conic-gradient(from 180deg, #a77a2c, #f0dca0, #c49a3a, #875c25, #d4af5a, #a77a2c);
        }
        @keyframes float { 0%,100%{ transform: translateY(0px);} 50%{ transform: translateY(-8px);} }
        .float { animation: float 6s ease-in-out infinite; }
        @keyframes pulse-soft { 0%,100%{ opacity: .5;} 50%{ opacity: 1;} }
        .pulse-soft { animation: pulse-soft 3s ease-in-out infinite; }
        .countdown-num { font-variant-numeric: tabular-nums; }
    </style>
</head>
<body class="font-sans text-slate-200 antialiased bg-vault grain min-h-screen flex flex-col">
    <!-- Nav -->
    <header class="relative z-20 border-b border-gold-500/10 bg-midnight-900/70 backdrop-blur-md sticky top-0">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <div class="flex h-18 items-center justify-between py-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-full seal-ring p-[2px] shadow-glow group-hover:shadow-glow-lg transition">
                        <div class="w-full h-full rounded-full bg-midnight-900 flex items-center justify-center">
                            <svg class="w-5 h-5 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <span class="font-serif text-xl tracking-wide text-gold-100">Time Capsule</span>
                        <span class="hidden sm:block text-[10px] tracking-[0.25em] uppercase text-gold-400/70 -mt-0.5">Future Message Vault</span>
                    </div>
                </a>

                <nav class="flex items-center gap-2 sm:gap-5">
                    <a href="{{ route('home') }}#public-wall" class="hidden md:inline text-sm text-slate-300 hover:text-gold-300 transition">Public Wall</a>
                    @auth
                        <a href="{{ route('vault') }}" class="text-sm text-slate-300 hover:text-gold-300 transition">My Vault</a>
                        <a href="{{ route('capsules.create') }}" class="hidden sm:inline-flex btn-gold px-4 py-2 rounded-md text-sm font-semibold transition">+ Seal a Capsule</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-sm text-slate-400 hover:text-gold-300 transition ml-1">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm text-slate-300 hover:text-gold-300 transition">Log in</a>
                        <a href="{{ route('register') }}" class="btn-gold px-4 py-2 rounded-md text-sm font-semibold transition">Get Started</a>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <!-- Flash -->
    @if (session('status'))
        <div class="relative z-20 mx-auto max-w-7xl px-5 sm:px-8 mt-4 w-full">
            <div class="rounded-lg border border-gold-500/30 bg-gold-500/10 px-5 py-3 text-gold-100 text-sm flex items-start gap-3">
                <svg class="w-5 h-5 text-gold-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('status') }}</span>
            </div>
        </div>
    @endif

    <!-- Content -->
    <main class="relative z-10 flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="relative z-10 border-t border-gold-500/10 mt-20">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 py-10 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-400">
            <div class="flex items-center gap-2">
                <span class="font-serif text-gold-200/80">Time Capsule</span>
                <span class="text-slate-600">·</span>
                <span>Messages that wait for the right moment.</span>
            </div>
            <p class="text-slate-500">&copy; {{ date('Y') }} Time Capsule Vault. Crafted with care.</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
