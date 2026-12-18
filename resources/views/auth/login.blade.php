<x-layouts.auth title="Sign In">
    <div class="w-full max-w-md">
        <div class="glass-panel ambient-glow rounded-2xl p-5 sm:p-10">
            <div class="mb-8 text-center">
                <span class="tech-label text-mint">Secure Access Portal</span>
                <h1 class="display-heading mt-3 text-3xl">Welcome <span class="gradient-text">Back</span></h1>
                <p class="mt-2 text-sm text-mist">Sign in to continue your enrollment journey.</p>
            </div>

            @if (session('status'))
                <div class="mb-5 rounded-xl border border-mint/30 bg-mint/10 px-4 py-3 text-sm text-mint">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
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

                <x-ui.password
                    label="Password"
                    name="password"
                    placeholder="Enter your password"
                    required
                />

                <div>
                    <label for="captcha" class="mb-2 flex items-center gap-1.5 text-sm font-medium text-mist">
                        I'm not a robot
                        <span class="text-mint">*</span>
                    </label>
                    <div class="flex items-center gap-3">
                        <span class="inline-flex min-w-[5.5rem] items-center justify-center rounded-lg border border-tech-border bg-void px-3 py-2.5 font-mono text-sm tracking-wide text-mint">
                            {{ $captchaA ?? session('login_captcha_a') }} + {{ $captchaB ?? session('login_captcha_b') }}
                        </span>
                        <input
                            id="captcha"
                            type="number"
                            name="captcha"
                            inputmode="numeric"
                            placeholder="="
                            required
                            class="form-input flex-1 @error('captcha') border-red-500/60 @enderror"
                        />
                    </div>
                    @error('captcha')
                        <p class="mt-1.5 flex items-center gap-1.5 text-xs text-red-400">
                            <x-icon name="alert-circle" class="h-3.5 w-3.5" />
                            {{ $message }}
                        </p>
                    @enderror
                    <p class="mt-1.5 text-xs text-mist/70">Solve the math challenge to prove you are human.</p>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <label class="flex cursor-pointer items-center gap-2.5 text-sm text-mist">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                               class="h-4 w-4 cursor-pointer appearance-none rounded border border-tech-border bg-void checked:border-mint checked:bg-mint focus:outline-none focus:ring-2 focus:ring-mint/30" />
                        Remember Me
                    </label>

                    <a href="{{ route('password.request') }}" class="text-sm font-medium text-mint transition-colors hover:text-lime-pop">
                        Forgot Password?
                    </a>
                </div>

                <button type="submit" class="btn-primary mt-2 w-full !py-3.5 tracking-wide">
                    <x-icon name="log-in" class="h-4.5 w-4.5" />
                    LOGIN
                </button>
            </form>

            <div class="my-7 flex items-center gap-4">
                <span class="h-px flex-1 bg-tech-border"></span>
                <span class="tech-label text-mist/60">New Applicant</span>
                <span class="h-px flex-1 bg-tech-border"></span>
            </div>

            <a href="{{ route('register') }}" class="btn-outline w-full !py-3.5 tracking-wide">
                <x-icon name="user-plus" class="h-4.5 w-4.5" />
                CREATE ACCOUNT
            </a>
        </div>

        <p class="mt-6 text-center text-xs leading-relaxed text-mist/60">
            Protected by TechTalk Security · All sign-in attempts are logged.
        </p>
    </div>
</x-layouts.auth>
