<x-layouts.auth title="Verify Email">
    <div class="w-full max-w-md">
        <div class="glass-panel ambient-glow rounded-2xl p-5 sm:p-10">
            <div class="mb-8 text-center">
                <span class="tech-label text-mint">Account Security</span>
                <h1 class="display-heading mt-3 text-3xl">Verify Your <span class="gradient-text">Email</span></h1>
                <p class="mt-2 text-sm text-mist">Confirm your email address to secure your TechTalk account.</p>
            </div>

            <div class="rounded-xl border border-cyan-glow/25 bg-cyan-glow/5 px-5 py-5 text-center">
                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl border border-mint/40 bg-mint/10 shadow-mint">
                    <x-icon name="mail-check" class="h-6 w-6 text-mint" />
                </span>
                <p class="mt-4 text-sm leading-relaxed text-mist">
                    Before proceeding, please check your inbox for the verification link we sent to
                    <span class="break-email font-semibold text-starlight">{{ $user->email }}</span>.
                    If you did not receive the email, you may request a new one below.
                </p>

            </div>

            <form method="POST" action="{{ route('verification.resend') }}" class="mt-7">
                @csrf

                <button type="submit" class="btn-primary w-full !py-3.5 tracking-wide">
                    <x-icon name="send" class="h-4.5 w-4.5" />
                    RESEND VERIFICATION EMAIL
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <x-ui.confirm
                    title="Log out of TechTalk?"
                    message="You will need to sign in again to continue. You can verify your email after you sign back in."
                    confirm-label="LOG OUT"
                    cancel-label="STAY"
                >
                    <x-slot:trigger>
                        <button type="button" class="btn-ghost w-full !py-3 tracking-wide !text-sm">
                            <x-icon name="log-out" class="h-4 w-4" />
                            LOG OUT
                        </button>
                    </x-slot:trigger>
                </x-ui.confirm>
            </form>

            <p class="mt-6 text-center text-xs leading-relaxed text-mist/60">
                Trouble verifying? Contact us at
                <a href="mailto:{{ setting('contact_email') }}" class="break-email text-mint transition-colors hover:text-lime-pop">{{ setting('contact_email') }}</a>.
            </p>
        </div>
    </div>
</x-layouts.auth>
