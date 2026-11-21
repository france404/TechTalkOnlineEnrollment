<x-layouts.portal :pageTitle="'Change Password'">
    <div class="mx-auto max-w-xl">
        <form method="POST" action="{{ route('applicant.password.update') }}" class="rounded-2xl border border-tech-border bg-abyss px-8 py-8">
            @csrf
            @method('PUT')

            <div class="flex items-center gap-4">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-mint/30 bg-mint/10">
                    <x-icon name="key-round" class="h-6 w-6 text-mint" />
                </span>
                <div>
                    <h2 class="font-display text-xl font-bold uppercase text-starlight">Change Password</h2>
                    <p class="mt-0.5 text-xs text-mist">Use a strong password you don't use anywhere else.</p>
                </div>
            </div>

            <div class="mt-8 space-y-5">
                <x-ui.password label="Current Password" name="current_password" required autocomplete="current-password" />
                <x-ui.password label="New Password" name="password" required autocomplete="new-password" />
                <x-ui.password label="Confirm New Password" name="password_confirmation" required autocomplete="new-password" />
            </div>

            <div class="mt-6 rounded-xl border border-tech-border bg-void/50 px-4 py-3.5">
                <p class="flex items-start gap-3 text-xs leading-relaxed text-mist">
                    <x-icon name="shield-check" class="mt-0.5 h-4 w-4 shrink-0 text-mint" />
                    Minimum 8 characters with at least one uppercase letter, one lowercase letter, and one number.
                </p>
            </div>

            <div class="mt-8 flex items-center justify-between border-t border-tech-border pt-7">
                <a href="{{ route('applicant.profile') }}" class="btn-ghost !px-5 !py-2.5 !text-sm">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    BACK TO PROFILE
                </a>
                <button type="submit" class="btn-primary">
                    <x-icon name="save" class="h-4.5 w-4.5" />
                    UPDATE PASSWORD
                </button>
            </div>
        </form>
    </div>
</x-layouts.portal>
