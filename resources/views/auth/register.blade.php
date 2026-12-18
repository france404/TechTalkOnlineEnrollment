<x-layouts.auth title="Create Account">
    <div class="w-full max-w-xl">
        <div class="glass-panel ambient-glow rounded-2xl p-5 sm:p-10">
            <div class="mb-8 text-center">
                <span class="tech-label text-mint">Applicant Registration</span>
                <h1 class="display-heading mt-3 text-3xl">Create Your <span class="gradient-text">Account</span></h1>
                <p class="mt-2 text-sm text-mist">Start your journey to becoming a mobile phone repair expert.</p>
            </div>

            <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
                @csrf

                <div class="grid gap-5 sm:grid-cols-2">
                    <x-ui.input
                        label="First Name"
                        name="first_name"
                        :value="old('first_name')"
                        placeholder="Juan"
                        required
                        autocomplete="given-name"
                        filter="letters"
                    />
                    <x-ui.input
                        label="Last Name"
                        name="last_name"
                        :value="old('last_name')"
                        placeholder="Dela Cruz"
                        required
                        autocomplete="family-name"
                        filter="letters"
                    />
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <x-ui.input
                        label="Middle Name (Optional)"
                        name="middle_name"
                        :value="old('middle_name')"
                        placeholder="Reyes"
                        autocomplete="additional-name"
                        filter="letters"
                    />
                    <x-ui.select
                        label="Suffix (Optional)"
                        name="suffix"
                        :value="old('suffix')"
                        placeholder="None"
                        :options="['Jr.' => 'Jr.', 'Sr.' => 'Sr.', 'II' => 'II', 'III' => 'III', 'IV' => 'IV']"
                    />
                </div>

                <x-ui.input
                    label="Email Address"
                    name="email"
                    type="email"
                    :value="old('email')"
                    placeholder="you@example.com"
                    required
                    autocomplete="email"
                    hint="This will be your login username and must be unique. A temporary password will be sent here."
                />

                <x-ui.input
                    label="Contact Number"
                    name="contact_number"
                    :value="old('contact_number')"
                    placeholder="09XXXXXXXXX"
                    required
                    autocomplete="tel"
                    inputmode="numeric"
                    maxlength="11"
                    filter="digits"
                    pattern="09[0-9]{9}"
                    hint="Numbers only — use your active 11-digit mobile number (09XXXXXXXXX)."
                />

                <div class="rounded-xl border border-tech-border bg-void/50 px-4 py-3.5">
                    <p class="flex items-start gap-3 text-xs leading-relaxed text-mist">
                        <x-icon name="mail" class="mt-0.5 h-4 w-4 shrink-0 text-mint" />
                        After you create your account, we will email a temporary password to your Gmail. Sign in with it, then set your own password before using the portal.
                    </p>
                </div>

                <button type="submit" class="btn-primary w-full !py-3.5 tracking-wide">
                    <x-icon name="user-plus" class="h-4.5 w-4.5" />
                    CREATE ACCOUNT
                </button>
            </form>

            <div class="my-7 flex items-center gap-4">
                <span class="h-px flex-1 bg-tech-border"></span>
                <span class="tech-label text-mist/60">Already Registered</span>
                <span class="h-px flex-1 bg-tech-border"></span>
            </div>

            <a href="{{ route('login') }}" class="btn-outline w-full !py-3.5 tracking-wide">
                <x-icon name="log-in" class="h-4.5 w-4.5" />
                LOGIN
            </a>
        </div>

        <p class="mt-6 text-center text-xs leading-relaxed text-mist/60">
            By creating an account you agree to TechTalk's Terms and Privacy Policy in accordance with the Philippine Data Privacy Act.
        </p>
    </div>
</x-layouts.auth>
