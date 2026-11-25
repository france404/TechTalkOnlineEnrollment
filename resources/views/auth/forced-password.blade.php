<x-layouts.auth title="Set New Password">
    <div class="w-full max-w-md">
        <div class="glass-panel ambient-glow rounded-2xl p-8 sm:p-10">
            <div class="mb-8 text-center">
                <span class="tech-label text-mint">Security Check</span>
                <h1 class="display-heading mt-3 text-3xl">Set Your <span class="gradient-text">Password</span></h1>
                <p class="mt-2 text-sm text-mist">Replace your temporary password before accessing the portal.</p>
            </div>

            @if (session('status'))
                <div class="mb-5 rounded-xl border border-mint/30 bg-mint/10 px-4 py-3 text-sm text-mint">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.forced.update') }}" class="space-y-5">
                @csrf
                @method('PUT')

                <x-ui.password
                    label="New Password"
                    name="password"
                    placeholder="Create a strong password"
                    required
                    autocomplete="new-password"
                />
                <x-ui.password
                    label="Confirm New Password"
                    name="password_confirmation"
                    placeholder="Repeat your password"
                    required
                    autocomplete="new-password"
                />

                <div class="rounded-xl border border-tech-border bg-void/50 px-4 py-3.5">
                    <p class="flex items-start gap-3 text-xs leading-relaxed text-mist">
                        <x-icon name="shield-check" class="mt-0.5 h-4 w-4 shrink-0 text-mint" />
                        Minimum 8 characters with at least one uppercase letter, one lowercase letter, and one number.
                    </p>
                </div>

                <button type="submit" class="btn-primary w-full !py-3.5 tracking-wide">
                    <x-icon name="key-round" class="h-4.5 w-4.5" />
                    SAVE NEW PASSWORD
                </button>
            </form>
        </div>
    </div>
</x-layouts.auth>
