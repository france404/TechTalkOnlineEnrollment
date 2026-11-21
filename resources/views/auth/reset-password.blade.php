<x-layouts.auth title="Reset Password">
    <div class="w-full max-w-md">
        <div class="glass-panel ambient-glow rounded-2xl p-8 sm:p-10">
            <div class="mb-8 text-center">
                <span class="tech-label text-mint">Account Recovery</span>
                <h1 class="display-heading mt-3 text-3xl">Set New <span class="gradient-text">Password</span></h1>
                <p class="mt-2 text-sm text-mist">Choose a strong new password for your account.</p>
            </div>

            <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <x-ui.input
                    label="Email Address"
                    name="email"
                    type="email"
                    :value="old('email', $email)"
                    required
                    autocomplete="email"
                />

                <x-ui.password
                    label="New Password"
                    name="password"
                    required
                    autocomplete="new-password"
                />

                <x-ui.password
                    label="Confirm New Password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                />

                <button type="submit" class="btn-primary w-full !py-3.5 tracking-wide">
                    <x-icon name="key-round" class="h-4.5 w-4.5" />
                    RESET PASSWORD
                </button>
            </form>
        </div>
    </div>
</x-layouts.auth>
