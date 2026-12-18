<x-layouts.admin :pageTitle="'Profile'">
    <div class="mx-auto max-w-3xl space-y-6">
        <section class="rounded-2xl border border-tech-border bg-abyss px-4 py-6 sm:px-8 sm:py-8">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-center">
                @if ($user->avatar_url)
                    <img src="{{ $user->avatar_url }}"
                         alt="{{ $user->full_name }} profile photo"
                         class="h-20 w-20 shrink-0 rounded-2xl border border-cyan-glow/40 object-cover" />
                @else
                    <span class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl border border-cyan-glow/40 bg-cyan-glow/10 font-display text-2xl font-bold text-cyan-glow">
                        {{ $user->initials }}
                    </span>
                @endif
                <div class="min-w-0 flex-1">
                    <p class="tech-label text-cyan-glow">Account</p>
                    <h2 class="mt-2 font-display text-2xl font-bold uppercase text-starlight">{{ $user->full_name }}</h2>
                    <p class="mt-1 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-mist">
                        <span class="inline-flex min-w-0 items-center gap-1.5">
                            <x-icon name="mail" class="h-3.5 w-3.5 shrink-0 text-cyan-glow" />
                            <span class="break-email">{{ $user->email }}</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <x-icon name="phone" class="h-3.5 w-3.5 text-cyan-glow" />
                            {{ $user->contact_number }}
                        </span>
                    </p>
                </div>
            </div>
        </section>

        <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data"
              class="rounded-2xl border border-tech-border bg-abyss px-4 py-6 sm:px-8 sm:py-8">
            @csrf
            @method('PUT')

            <fieldset>
                <legend class="tech-label text-mint">Account Information</legend>
                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <x-ui.input label="First Name" name="first_name" required
                                :value="$user->first_name" autocomplete="given-name" />
                    <x-ui.input label="Middle Name" name="middle_name"
                                :value="$user->middle_name" autocomplete="additional-name" hint="Leave blank if none." />
                    <x-ui.input label="Last Name" name="last_name" required
                                :value="$user->last_name" autocomplete="family-name" />
                    <x-ui.input label="Suffix" name="suffix"
                                :value="$user->suffix" hint="Jr., Sr., III — leave blank if none." />
                    <x-ui.input label="Contact Number" name="contact_number" required
                                :value="$user->contact_number" autocomplete="tel" />
                    <div class="sm:col-span-2">
                        <x-ui.file-upload
                            name="avatar"
                            label="Profile Photo"
                            accept=".jpg,.jpeg,.png,.webp"
                            hint="JPG, PNG, or WebP — max 4MB."
                            :existing="$user->avatar ? 'Current photo on file' : null"
                        />
                    </div>
                </div>
            </fieldset>

            <p class="mt-6 flex items-start gap-3 rounded-xl border border-tech-border bg-void/50 px-4 py-3.5 text-xs leading-relaxed text-mist">
                <x-icon name="lock" class="mt-0.5 h-4 w-4 shrink-0 text-cyan-glow" />
                <span class="min-w-0 flex-1 break-words">
                    Your email address (<span class="break-email">{{ $user->email }}</span>) stays the login address for this admin account.
                </span>
            </p>

            <div class="mt-8 flex items-center justify-end border-t border-tech-border pt-7">
                <button type="submit" class="btn-primary">
                    <x-icon name="save" class="h-4.5 w-4.5" />
                    SAVE CHANGES
                </button>
            </div>
        </form>

        <form method="POST" action="{{ route('admin.profile.password') }}" class="rounded-2xl border border-tech-border bg-abyss px-4 py-6 sm:px-8 sm:py-8">
            @csrf
            @method('PUT')

            <div class="flex items-center gap-4">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-cyan-glow/30 bg-cyan-glow/10">
                    <x-icon name="key-round" class="h-6 w-6 text-cyan-glow" />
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

            <div class="mt-8 flex items-center justify-end border-t border-tech-border pt-7">
                <button type="submit" class="btn-primary">
                    <x-icon name="save" class="h-4.5 w-4.5" />
                    UPDATE PASSWORD
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
