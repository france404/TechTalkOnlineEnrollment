<x-layouts.auth title="Forgot Password">
    <div class="w-full max-w-md">
        <div class="glass-panel ambient-glow rounded-2xl p-5 sm:p-10">
            <div class="mb-8 text-center">
                <span class="tech-label text-mint">Account Recovery</span>
                <h1 class="display-heading mt-3 text-3xl">Reset <span class="gradient-text">Password</span></h1>
                <p class="mt-2 text-sm text-mist">Enter your email address and we will send you a password reset link.</p>
            </div>

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf

                <x-ui.input
                    label="Email Address"
                    name="email"
                    type="email"
                    :value="old('email')"
                    placeholder="you@example.com"
                    required
                    autocomplete="email"
                />

                <button type="submit" class="btn-primary w-full !py-3.5 tracking-wide">
                    <x-icon name="mail" class="h-4.5 w-4.5" />
                    SEND RESET LINK
                </button>
            </form>

            <div class="mt-7 border-t border-tech-border pt-6 text-center">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-sm font-medium text-mist transition-colors hover:text-mint">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Back to Login
                </a>
            </div>
        </div>
    </div>
</x-layouts.auth>
