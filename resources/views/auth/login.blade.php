<x-layouts.auth title="Login" heading="Login" subheading="Sign in to continue.">
    <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-zinc-300">Email Address</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autofocus
                class="block w-full rounded-lg border border-white/10 bg-black/20 px-4 py-2.5 text-sm text-white focus:border-orange-500 focus:bg-zinc-900/80 focus:outline-none focus:ring-1 focus:ring-orange-500 transition-colors placeholder:text-zinc-600"
                placeholder="you@example.com"
            >
            @error('email')
                <p class="mt-1.5 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-sm font-medium text-zinc-300">Password</label>
            <input
                id="password"
                name="password"
                type="password"
                required
                class="block w-full rounded-lg border border-white/10 bg-black/20 px-4 py-2.5 text-sm text-white focus:border-orange-500 focus:bg-zinc-900/80 focus:outline-none focus:ring-1 focus:ring-orange-500 transition-colors"
                placeholder="••••••••"
            >
            @error('password')
                <p class="mt-1.5 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2.5 text-sm text-zinc-400 cursor-pointer">
                <input type="hidden" name="remember" value="0">
                <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-white/20 bg-black/20 text-orange-500 focus:ring-orange-500 focus:ring-offset-zinc-900" {{ old('remember', 1) ? 'checked' : '' }}>
                Remember me
            </label>
            
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm font-medium text-orange-400 transition-colors hover:text-orange-300">Forgot Password?</a>
            @endif
        </div>

        <button
            type="submit"
            class="mt-6 w-full rounded-lg bg-gradient-to-r from-orange-600 to-amber-500 px-4 py-3 text-sm font-semibold text-white shadow-[0_0_15px_rgba(249,115,22,0.3)] transition-all hover:scale-[1.02] hover:shadow-[0_0_20px_rgba(249,115,22,0.5)] active:scale-[0.98]"
        >
            Log In
        </button>
    </form>

    <div class="mt-6 text-center text-sm text-zinc-400">
        Don't have an account?
        <a href="{{ route('register') }}" class="font-medium text-orange-400 transition-colors hover:text-orange-300" data-show-loader="true">Sign up here</a>
    </div>
</x-layouts.auth>
