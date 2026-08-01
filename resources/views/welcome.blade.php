<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome to Booklet</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-zinc-950 text-zinc-300 antialiased selection:bg-orange-500/30 selection:text-orange-50 overflow-x-hidden min-h-screen flex flex-col items-center justify-center relative">

    <div class="pointer-events-none fixed inset-0 z-[-1] sm:h-[800px]" style="background: radial-gradient(circle at 50% 20%, rgba(234, 88, 12, 0.15) 0%, transparent 60%);"></div>

    <div class="relative z-10 w-full max-w-3xl px-6 text-center">
        <div class="mb-8 flex justify-center fade-up" style="animation-delay: 100ms">
            <div class="flex h-24 w-24 items-center justify-center rounded-3xl border border-white/10 bg-zinc-900/60 shadow-2xl backdrop-blur-xl">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-16 w-16 drop-shadow-lg">
            </div>
        </div>
        
        <h1 class="text-5xl font-extrabold tracking-tight text-white sm:text-7xl fade-up" style="animation-delay: 200ms">
            Welcome to <span class="bg-gradient-to-r from-orange-500 to-amber-300 bg-clip-text text-transparent">booklet</span>
        </h1>
        
        <p class="mx-auto mt-6 max-w-xl text-lg text-zinc-400 fade-up" style="animation-delay: 300ms">
            Track your time, manage your productivity, and stay perfectly synced with a beautifully fast experience.
        </p>

        <div class="mt-10 flex flex-wrap items-center justify-center gap-4 fade-up" style="animation-delay: 400ms">
            @auth
                <a href="{{ url('/dashboard') }}" class="rounded-xl px-8 py-3.5 text-base font-semibold text-white bg-gradient-to-r from-orange-600 to-amber-500 shadow-[0_0_20px_rgba(249,115,22,0.4)] transition-all hover:scale-105 hover:shadow-[0_0_30px_rgba(249,115,22,0.6)] active:scale-95">
                    Go to Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="rounded-xl px-8 py-3.5 text-base font-semibold text-white bg-gradient-to-r from-orange-600 to-amber-500 shadow-[0_0_20px_rgba(249,115,22,0.4)] transition-all hover:scale-105 hover:shadow-[0_0_30px_rgba(249,115,22,0.6)] active:scale-95">
                    Log in
                </a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="rounded-xl px-8 py-3.5 text-base font-semibold text-zinc-300 border border-white/10 bg-zinc-900/40 backdrop-blur-md transition-all hover:bg-white/10 hover:text-white active:scale-95">
                        Register
                    </a>
                @endif
            @endauth
        </div>
    </div>

</body>
</html>
