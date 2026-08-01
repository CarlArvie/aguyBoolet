<x-layouts.auth title="Register" heading="Create Account" subheading="Sign up to get started.">
    <form method="POST" action="{{ route('register.submit') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="mb-1.5 block text-sm font-medium text-zinc-300">Name</label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name') }}"
                required
                autofocus
                class="block w-full rounded-lg border border-white/10 bg-black/20 px-4 py-2.5 text-sm text-white focus:border-orange-500 focus:bg-zinc-900/80 focus:outline-none focus:ring-1 focus:ring-orange-500 transition-colors placeholder:text-zinc-600"
                placeholder="John Doe"
            >
            @error('name')
                <p class="mt-1.5 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="username" class="mb-1.5 block text-sm font-medium text-zinc-300">Username</label>
            <input
                id="username"
                name="username"
                type="text"
                value="{{ old('username') }}"
                required
                class="block w-full rounded-lg border border-white/10 bg-black/20 px-4 py-2.5 text-sm text-white focus:border-orange-500 focus:bg-zinc-900/80 focus:outline-none focus:ring-1 focus:ring-orange-500 transition-colors placeholder:text-zinc-600"
                placeholder="johndoe"
            >
            @error('username')
                <p class="mt-1.5 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-zinc-300">Email Address</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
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

        <div>
            <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-zinc-300">Confirm Password</label>
            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                required
                class="block w-full rounded-lg border border-white/10 bg-black/20 px-4 py-2.5 text-sm text-white focus:border-orange-500 focus:bg-zinc-900/80 focus:outline-none focus:ring-1 focus:ring-orange-500 transition-colors"
                placeholder="••••••••"
            >
        </div>

        <button
            type="submit"
            class="mt-6 w-full rounded-lg bg-gradient-to-r from-orange-600 to-amber-500 px-4 py-3 text-sm font-semibold text-white shadow-[0_0_15px_rgba(249,115,22,0.3)] transition-all hover:scale-[1.02] hover:shadow-[0_0_20px_rgba(249,115,22,0.5)] active:scale-[0.98]"
        >
            Create Account
        </button>
    </form>

    <div class="mt-6 text-center text-sm text-zinc-400">
        Already have an account?
        <a href="{{ route('login') }}" class="font-medium text-orange-400 transition-colors hover:text-orange-300" data-show-loader="true">Log in</a>
    </div>
</x-layouts.auth>
