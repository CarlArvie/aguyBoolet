<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Auth' }}</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        #auth-loading-overlay[hidden] {
            display: none;
        }
    </style>
</head>
<body class="bg-zinc-950 text-zinc-300 antialiased selection:bg-orange-500/30 selection:text-orange-50 min-h-screen relative flex items-center justify-center overflow-x-hidden p-4">

    <!-- Ambient Background (Optimized for performance) -->
    <div class="pointer-events-none fixed inset-0 z-[-1]" style="background: radial-gradient(circle at 50% 50%, rgba(234, 88, 12, 0.15) 0%, transparent 60%);"></div>

    <div class="w-full max-w-md">
        <!-- Optional Logo Placeholder -->
        <div class="mb-6 flex justify-center fade-up" style="animation-delay: 100ms">
            <div class="flex h-16 w-16 items-center justify-center rounded-2xl border border-white/10 bg-zinc-900/60 shadow-2xl backdrop-blur-xl">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10 w-10 drop-shadow-lg" onerror="this.style.display='none'">
            </div>
        </div>

        <div class="w-full rounded-2xl border border-white/5 bg-zinc-900/70 p-8 shadow-xl fade-up" style="animation-delay: 200ms">
            <div class="mb-8 text-center">
                <h1 class="text-2xl font-bold tracking-tight text-white">{{ $heading ?? 'Welcome' }}</h1>
                @isset($subheading)
                    <p class="mt-2 text-sm text-zinc-400">{{ $subheading }}</p>
                @endisset
            </div>

            @if (session('status'))
                <div class="mb-4 rounded-md bg-green-50 px-3 py-2 text-sm text-green-700">
                    {{ session('status') }}
                </div>
            @endif

            {{ $slot }}
        </div>
    </div>

    <div id="auth-loading-overlay" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/40 backdrop-blur-sm transition-all" hidden>
        <div class="flex items-center gap-3 rounded-full border border-white/10 bg-zinc-900/80 px-6 py-3 text-sm font-medium text-orange-400 shadow-2xl">
            <span class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-orange-500 border-t-transparent"></span>
            Processing, please wait...
        </div>
    </div>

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
