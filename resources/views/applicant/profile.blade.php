<x-layouts.portal :pageTitle="'My Profile'">
    <div class="mx-auto max-w-3xl">
        {{-- Account overview --}}
        <section class="rounded-2xl border border-tech-border bg-abyss tech-grid px-4 py-6 sm:px-8 sm:py-8">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-center">
                @if ($user->avatar_url)
                    <img src="{{ $user->avatar_url }}"
                         alt="{{ $user->full_name }} profile photo"
                         class="h-20 w-20 shrink-0 rounded-2xl border border-mint/40 object-cover shadow-mint" />
                @else
                    <span class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl border border-mint/40 bg-mint/10 font-display text-2xl font-bold text-mint shadow-mint">
                        {{ $user->initials }}
                    </span>
                @endif
                <div class="min-w-0 flex-1">
                    <h2 class="font-display text-xl font-bold uppercase text-starlight sm:text-2xl">{{ $user->full_name }}</h2>
                    <p class="mt-1 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-mist">
                        <span class="inline-flex min-w-0 items-center gap-1.5">
                            <x-icon name="mail" class="h-3.5 w-3.5 shrink-0 text-mint" />
                            <span class="break-all">{{ $user->email }}</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <x-icon name="phone" class="h-3.5 w-3.5 text-mint" />
                            {{ $user->contact_number }}
                        </span>
                    </p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <span class="badge border border-cyan-glow/30 bg-cyan-glow/10 text-cyan-glow">
                            <x-icon name="user" class="h-3 w-3" />
                            {{ ucfirst($user->role) }}
                        </span>
                        <span class="badge border {{ $user->isActive() ? 'border-mint/30 bg-mint/10 text-mint' : 'border-red-500/30 bg-red-500/10 text-red-400' }}">
                            <x-icon name="{{ $user->isActive() ? 'check-circle-2' : 'x-circle' }}" class="h-3 w-3" />
                            {{ ucfirst($user->status) }}
                        </span>
                        @if ($user->email_verified_at)
                            <span class="badge border border-mint/30 bg-mint/10 text-mint">
                                <x-icon name="badge-check" class="h-3 w-3" />
                                Email verified
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        {{-- Edit form --}}
        <form method="POST" action="{{ route('applicant.profile.update') }}" enctype="multipart/form-data"
              class="mt-6 rounded-2xl border border-tech-border bg-abyss px-4 py-6 sm:px-8 sm:py-8">
            @csrf
            @method('PUT')

            <fieldset>
                <legend class="tech-label text-mint">Account Information</legend>
                <p class="mt-2 text-xs text-mist/70">
                    These details pre-fill your enrollment application. Changing them here will be reflected the next time you apply.
                </p>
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
                                :value="$user->contact_number" autocomplete="tel"
                                hint="Used by the admissions team to reach you." />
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
                <x-icon name="lock" class="mt-0.5 h-4 w-4 shrink-0 text-mint" />
                <span class="min-w-0 flex-1 break-words">
                    Your email address (<span class="break-email">{{ $user->email }}</span>) cannot be changed here. Contact the administrator at <span class="break-email">{{ setting('contact_email') }}</span> if you need to update it.
                </span>
            </p>

            <div class="mt-8 flex items-center justify-end border-t border-tech-border pt-7">
                <button type="submit" class="btn-primary">
                    <x-icon name="save" class="h-4.5 w-4.5" />
                    SAVE CHANGES
                </button>
            </div>
        </form>
    </div>
</x-layouts.portal>
