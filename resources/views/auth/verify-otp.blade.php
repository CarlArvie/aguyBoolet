<x-layouts.auth title="Verify OTP" heading="Verify OTP" subheading="Enter the 6-digit code sent to your email.">
    @if(session('error'))
        <p class="mb-5 text-sm font-medium text-red-500">{{ session('error') }}</p>
    @endif

    @if(session('status'))
        <p class="mb-5 text-sm font-medium text-green-500">{{ session('status') }}</p>
    @endif

    <form action="{{ session('login_user_id') ? route('otp.login.check') : route('otp.register.check') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label for="otp" class="mb-1.5 block text-center text-sm font-medium text-zinc-300">OTP Code</label>
            <input
                id="otp"
                type="text"
                name="otp"
                inputmode="numeric"
                pattern="[0-9]*"
                maxlength="6"
                placeholder="••••••"
                required
                class="block w-full rounded-lg border border-orange-500/30 bg-black/20 px-4 py-3 text-center text-2xl tracking-[0.35em] text-white focus:border-orange-500 focus:bg-zinc-900/80 focus:outline-none focus:ring-1 focus:ring-orange-500 transition-colors placeholder:text-zinc-600"
            >
            @error('otp')
                <p class="mt-1.5 text-center text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col gap-3 pt-2">
            <button
                type="submit"
                class="w-full rounded-lg bg-gradient-to-r from-orange-600 to-amber-500 px-4 py-3 text-sm font-semibold text-white shadow-[0_0_15px_rgba(249,115,22,0.3)] transition-all hover:scale-[1.02] hover:shadow-[0_0_20px_rgba(249,115,22,0.5)] active:scale-[0.98]"
            >
                Verify Code
            </button>
            <button type="button" onclick="history.back()" class="w-full rounded-lg border border-white/10 bg-transparent px-4 py-3 text-sm font-semibold text-zinc-300 transition-colors hover:bg-white/5 hover:text-white">
                Back to previous step
            </button>
        </div>
    </form>

    <div class="mt-8 text-center text-sm text-zinc-400">
        Didn't receive a code? <br class="sm:hidden" />
        <form id="resend-form" action="{{ route('otp.resend') }}" method="POST" class="inline">
            @csrf
            <button id="resend-btn" type="submit" class="font-medium text-orange-500 hover:underline disabled:text-zinc-600 disabled:no-underline transition-colors">
                Resend Code
            </button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const resendBtn = document.getElementById('resend-btn');
            const cooldownKey = 'otp_resend_timestamp';
            
            const updateTimer = () => {
                const now = Math.floor(Date.now() / 1000);
                const expiry = parseInt(localStorage.getItem(cooldownKey) || 0);
                const remaining = expiry - now;

                if (remaining > 0) {
                    resendBtn.disabled = true;
                    resendBtn.textContent = `Resend Code (${remaining}s)`;
                    setTimeout(updateTimer, 1000);
                } else {
                    resendBtn.disabled = false;
                    resendBtn.textContent = 'Resend Code';
                }
            };

            resendBtn.addEventListener('click', function() {
                // Set cooldown in localStorage immediately on click
                const expiry = Math.floor(Date.now() / 1000) + 60;
                localStorage.setItem(cooldownKey, expiry);
                // The form will submit naturally
            });

            // Initial check
            updateTimer();

            // If there's a status message (new OTP sent), ensure the timer is active
            @if(session('status'))
                const expiry = Math.floor(Date.now() / 1000) + 60;
                localStorage.setItem(cooldownKey, expiry);
                updateTimer();
            @endif
        });
    </script>
</x-layouts.auth>
