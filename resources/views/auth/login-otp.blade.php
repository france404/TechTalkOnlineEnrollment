<x-layouts.auth title="Verify Login">
    <div class="w-full max-w-md">
        <div class="glass-panel ambient-glow rounded-2xl p-5 sm:p-10">
            <div class="mb-8 text-center">
                <span class="tech-label text-mint">Two-Factor Check</span>
                <h1 class="display-heading mt-3 text-3xl">Enter <span class="gradient-text">OTP</span></h1>
                <p class="mt-2 text-sm text-mist">
                    We sent a 6-digit code to
                    <span class="font-medium text-mint">{{ $maskedEmail }}</span>.
                </p>
            </div>

            <form method="POST" action="{{ route('login.otp.verify') }}" class="space-y-5">
                @csrf

                <x-ui.input
                    label="Verification Code"
                    name="otp"
                    type="text"
                    :value="old('otp')"
                    placeholder="6-digit code"
                    required
                    autocomplete="one-time-code"
                />

                <button type="submit" class="btn-primary mt-2 w-full !py-3.5 tracking-wide">
                    <x-icon name="shield-check" class="h-4.5 w-4.5" />
                    VERIFY & CONTINUE
                </button>
            </form>

            <form method="POST" action="{{ route('login.otp.resend') }}" class="mt-4">
                @csrf
                <button type="submit" class="btn-outline w-full !py-3 tracking-wide">
                    <x-icon name="refresh-cw" class="h-4.5 w-4.5" />
                    RESEND CODE
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-mist">
                <a href="{{ route('login') }}" class="font-medium text-mint transition-colors hover:text-lime-pop">
                    Back to login
                </a>
            </p>
        </div>

        <p class="mt-6 text-center text-xs leading-relaxed text-mist/60">
            Codes expire in 10 minutes · Sent from TechTalk Security
        </p>
    </div>
</x-layouts.auth>
