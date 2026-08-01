<x-layouts.app title="Profile">
    <div class="mx-auto max-w-2xl rounded-2xl border border-white/5 bg-zinc-900/70 p-8 shadow-xl fade-up text-zinc-300">
        <h1 class="text-2xl font-bold tracking-tight text-white">Profile</h1>
        <p class="mt-1 text-sm text-zinc-400">Update your name, target hours, and password.</p>

        @if (session('status'))
            <div class="mt-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('status') }}
            </div>
        @endif

        @if (session('reset_status'))
            <div class="mt-4 rounded-md border border-red-500/20 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                {{ session('reset_status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium text-zinc-300">Name</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name', $user->name) }}"
                    required
                    class="block w-full rounded-lg border border-white/10 bg-black/20 px-4 py-2.5 text-sm text-zinc-200 focus:border-orange-500 focus:bg-zinc-900/80 focus:outline-none focus:ring-1 focus:ring-orange-500 transition-colors"
                >
                @error('name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2">
                <label for="username" class="mb-1.5 block text-sm font-medium text-zinc-300">Username</label>
                <input
                    id="username"
                    name="username"
                    type="text"
                    value="{{ old('username', $user->username) }}"
                    required
                    class="block w-full rounded-lg border border-white/10 bg-black/20 px-4 py-2.5 text-sm text-zinc-200 focus:border-orange-500 focus:bg-zinc-900/80 focus:outline-none focus:ring-1 focus:ring-orange-500 transition-colors"
                >
                @error('username')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2">
                <label for="target_hours" class="mb-1.5 block text-sm font-medium text-zinc-300">Target Hours</label>
                <input
                    id="target_hours"
                    name="target_hours"
                    type="number"
                    step="0.01"
                    min="0.01"
                    value="{{ old('target_hours', number_format((float) ($user->target_hours ?? 486), 2, '.', '')) }}"
                    required
                    class="block w-full rounded-lg border border-white/10 bg-black/20 px-4 py-2.5 text-sm text-zinc-200 focus:border-orange-500 focus:bg-zinc-900/80 focus:outline-none focus:ring-1 focus:ring-orange-500 transition-colors"
                >
                @error('target_hours')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-8 border-t border-white/5 pt-6">
                <h2 class="mb-5 text-lg font-semibold text-white">Change Password <span class="ml-1 text-sm font-normal text-zinc-500">(optional)</span></h2>

                <div class="space-y-5">
                    <div>
                        <label for="current_password" class="mb-1.5 block text-sm font-medium text-zinc-300">Current Password</label>
                        <input
                            id="current_password"
                            name="current_password"
                            type="password"
                            class="block w-full rounded-lg border border-white/10 bg-black/20 px-4 py-2.5 text-sm text-zinc-200 focus:border-orange-500 focus:bg-zinc-900/80 focus:outline-none focus:ring-1 focus:ring-orange-500 transition-colors"
                        >
                        @error('current_password')
                            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="new_password" class="mb-1.5 block text-sm font-medium text-zinc-300">New Password</label>
                        <input
                            id="new_password"
                            name="new_password"
                            type="password"
                            class="block w-full rounded-lg border border-white/10 bg-black/20 px-4 py-2.5 text-sm text-zinc-200 focus:border-orange-500 focus:bg-zinc-900/80 focus:outline-none focus:ring-1 focus:ring-orange-500 transition-colors"
                        >
                        @error('new_password')
                            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="new_password_confirmation" class="mb-1.5 block text-sm font-medium text-zinc-300">Confirm New Password</label>
                        <input
                            id="new_password_confirmation"
                            name="new_password_confirmation"
                            type="password"
                            class="block w-full rounded-lg border border-white/10 bg-black/20 px-4 py-2.5 text-sm text-zinc-200 focus:border-orange-500 focus:bg-zinc-900/80 focus:outline-none focus:ring-1 focus:ring-orange-500 transition-colors"
                        >
                    </div>
                </div>
            </div>

            <div class="mt-8 flex items-center justify-end border-t border-white/5 pt-6">
                <button
                    type="submit"
                    class="rounded-lg bg-gradient-to-r from-orange-600 to-amber-500 px-6 py-2.5 text-sm font-medium text-white shadow-[0_0_15px_rgba(249,115,22,0.3)] transition-all hover:opacity-90 hover:shadow-[0_0_20px_rgba(249,115,22,0.5)] active:scale-[0.98]"
                >
                    Save Changes
                </button>
            </div>
        </form>

        <div class="mt-8 rounded-2xl border border-red-500/20 bg-red-500/5 p-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold text-red-300">Reset Data</h2>
                    <p class="mt-1 text-sm text-zinc-400">
                        This will permanently delete all {{ $timeEntryCount }} saved time entr{{ $timeEntryCount === 1 ? 'y' : 'ies' }}.
                    </p>
                </div>
                <span class="rounded-full border border-red-500/30 bg-red-500/10 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-red-300">
                    Dangerous
                </span>
            </div>

            <p class="mt-4 text-sm text-zinc-400">
                To continue, type <span class="font-semibold text-red-300">DELETE</span> exactly in the field below.
            </p>

            <form method="POST" action="{{ route('profile.reset-data') }}" class="mt-4 space-y-4">
                @csrf
                @method('DELETE')

                <div>
                    <label for="reset_confirmation" class="mb-1.5 block text-sm font-medium text-zinc-300">Confirmation</label>
                    <input
                        id="reset_confirmation"
                        name="reset_confirmation"
                        type="text"
                        value="{{ old('reset_confirmation') }}"
                        placeholder="Type DELETE"
                        autocomplete="off"
                        class="block w-full rounded-lg border border-red-500/20 bg-black/20 px-4 py-2.5 text-sm text-zinc-200 focus:border-red-500 focus:bg-zinc-900/80 focus:outline-none focus:ring-1 focus:ring-red-500 transition-colors"
                    >
                    @if ($errors->resetData->has('reset_confirmation'))
                        <p class="mt-1.5 text-xs text-red-400">{{ $errors->resetData->first('reset_confirmation') }}</p>
                    @endif
                </div>

                <div class="flex items-center justify-end border-t border-red-500/10 pt-4">
                    <button
                        type="submit"
                        class="rounded-lg bg-red-600 px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 focus:ring-offset-zinc-900"
                    >
                        Delete All Time Entries
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
