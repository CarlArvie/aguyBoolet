<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <title>{{ $title ?? 'App' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .nav-link {
            position: relative;
            transition: color 200ms ease;
        }

        .nav-link::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -2px;
            height: 2px;
            width: 0;
            background: #f97316;
            transition: width 200ms ease;
        }

        .nav-link:hover::after,
        .nav-link:focus-visible::after {
            width: 100%;
        }

        .nav-link:focus-visible {
            outline: 2px solid #f97316;
            outline-offset: 4px;
        }

        .nav-link.is-active {
            color: #fb923c;
        }

        .nav-link.is-active::after {
            width: 100%;
        }

        .fade-up {
            animation: fade-up 500ms ease both;
        }

        @keyframes fade-up {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

                #auth-loading-overlay[hidden] {
            display: none;
        }
    </style>
</head>
<body class="min-h-screen bg-zinc-950 text-zinc-300 antialiased selection:bg-orange-500/30 selection:text-orange-50 relative">

    <!-- Ambient Background (Optimized for performance) -->
    <div class="pointer-events-none fixed inset-0 z-[-1]" style="background: radial-gradient(circle at 50% 50%, rgba(234, 88, 12, 0.15) 0%, transparent 50%);"></div>

    <header class="sticky top-4 z-40 mx-auto mt-4 max-w-5xl px-4 transform-gpu">
        <div class="flex items-center justify-between rounded-2xl border border-white/10 bg-zinc-900/40 p-3 shadow-lg backdrop-blur-sm">
            <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-1" wire:navigate.hover>
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="mr-3 h-8 w-8 drop-shadow-md transition-transform hover:scale-110">
                <span class="self-center text-xl font-bold tracking-tight text-white">booklet</span>
            </a>
            <nav class="hidden md:flex items-center gap-1">
                <a href="{{ route('dashboard') }}" class="nav-link rounded-lg px-4 py-2 text-sm font-medium text-zinc-400 hover:bg-white/5 hover:text-orange-500 {{ request()->routeIs('dashboard') ? 'is-active text-orange-500 bg-white/5' : '' }}" wire:navigate.hover>Home</a>
                <a href="{{ route('time-entries.create') }}" class="nav-link rounded-lg px-4 py-2 text-sm font-medium text-zinc-400 hover:bg-white/5 hover:text-orange-500 {{ request()->routeIs('time-entries.*') ? 'is-active text-orange-500 bg-white/5' : '' }}" wire:navigate.hover>Time Entry</a>
                <a href="{{ route('about') }}" class="nav-link rounded-lg px-4 py-2 text-sm font-medium text-zinc-400 hover:bg-white/5 hover:text-orange-500 {{ request()->routeIs('about') ? 'is-active text-orange-500 bg-white/5' : '' }}" wire:navigate.hover>About</a>
            </nav>
            <nav class="hidden md:flex items-center gap-2">
                <a href="{{ route('profile') }}" class="flex h-9 w-9 items-center justify-center rounded-full border border-white/10 bg-white/5 text-zinc-400 transition-colors hover:border-orange-500/50 hover:bg-orange-500/10 hover:text-orange-500 {{ request()->routeIs('profile') ? 'border-orange-500/50 text-orange-500 bg-orange-500/10' : '' }}" title="Profile" wire:navigate.hover>
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="flex h-9 items-center justify-center rounded-full border border-white/10 bg-white/5 px-4 text-sm font-medium text-zinc-400 transition-colors hover:border-red-500/50 hover:bg-red-500/10 hover:text-red-500" title="Logout">
                        Logout
                    </button>
                </form>
            </nav>
        </div>
    </header>
    <div id="auth-loading-overlay" class="fixed inset-0 z-50 flex items-center justify-center bg-black/45 backdrop-blur-sm" hidden>
        <div class="flex items-center gap-3 rounded-lg bg-white px-5 py-3 text-sm font-medium text-orange-600 shadow-lg">
            <span class="h-5 w-5 animate-spin rounded-full border-2 border-orange-600 border-t-transparent"></span>
            Processing, please wait...
        </div>
    </div>

    <main class="mx-auto max-w-3xl px-4 py-8 mb-20 md:mb-8">
        {{ $slot }}
    </main>

    <!-- Mobile Bottom Navigation -->
    <nav class="fixed bottom-0 left-0 right-0 z-50 flex items-center justify-around border-t border-white/10 bg-zinc-900/80 p-2 pb-safe backdrop-blur-lg md:hidden">
        <a href="{{ route('dashboard') }}" class="flex flex-col items-center gap-1 p-2 {{ request()->routeIs('dashboard') ? 'text-orange-500' : 'text-zinc-400' }}" wire:navigate.hover>
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            <span class="text-[10px] font-bold">Home</span>
        </a>
        <a href="{{ route('time-entries.create') }}" class="flex flex-col items-center gap-1 p-2 {{ request()->routeIs('time-entries.*') ? 'text-orange-500' : 'text-zinc-400' }}" wire:navigate.hover>
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
            <span class="text-[10px] font-bold">Add Entry</span>
        </a>
        <a href="{{ route('profile') }}" class="flex flex-col items-center gap-1 p-2 {{ request()->routeIs('profile') ? 'text-orange-500' : 'text-zinc-400' }}" wire:navigate.hover>
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <span class="text-[10px] font-bold">Profile</span>
        </a>
        <form method="POST" action="{{ route('logout') }}" class="m-0">
            @csrf
            <button type="submit" class="flex flex-col items-center gap-1 p-2 text-zinc-400">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                <span class="text-[10px] font-bold">Logout</span>
            </button>
        </form>
    </nav>



        <script>
        (function () {
            const overlay = document.getElementById('auth-loading-overlay');
            if (!overlay) return;

            const showOverlay = () => {
                overlay.hidden = false;
                document.body.classList.add('overflow-hidden');
            };

            const hideOverlay = () => {
                overlay.hidden = true;
                document.body.classList.remove('overflow-hidden');
            };

            document.addEventListener('submit', function (event) {
                const form = event.target;
                if (!(form instanceof HTMLFormElement)) return;
                if (form.dataset.noLoader === 'true') return;
                showOverlay();
            });

            window.addEventListener('pageshow', hideOverlay);
        })();
    </script>
    
</body>
</html>
