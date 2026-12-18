<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="TechTalk Online Enrollment System — Professional Mobile Phone Repair Training. Apple & Android Masterclass, Board Level Repair Training.">

    <title>{{ isset($title) ? $title.' — TechTalk' : 'TechTalk — Mobile Phone Repair Expert Training' }}</title>

    @fonts

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-void text-starlight antialiased overflow-x-hidden">

    {{-- Flash message modal --}}
    <x-flash />

    {{-- Navigation --}}
    <nav class="fixed top-0 inset-x-0 z-50 border-b border-tech-border/60 bg-void/80 pt-[env(safe-area-inset-top)] backdrop-blur-xl">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:h-[72px] sm:px-5 lg:px-8">
            <a href="{{ route('public.home') }}" class="group flex min-w-0 items-center gap-2.5 sm:gap-3">
                <x-logo class="h-8 w-8 shrink-0 rounded-lg border border-mint/40 shadow-mint sm:h-9 sm:w-9" />
                <span class="font-display text-lg font-bold tracking-tight sm:text-2xl">
                    <span class="text-starlight">Tech</span><span class="text-mint glow-text">Talk</span>
                </span>
            </a>

            <div class="hidden items-center gap-4 lg:flex xl:gap-6">
                <a href="{{ route('public.home') }}" class="nav-link {{ request()->routeIs('public.home') ? 'active' : '' }}">HOME</a>
                <a href="{{ route('public.tools') }}" class="nav-link {{ request()->routeIs('public.tools') ? 'active' : '' }}">TOOLS</a>
                <a href="{{ route('public.about') }}" class="nav-link {{ request()->routeIs('public.about') ? 'active' : '' }}">ABOUT</a>
                <a href="{{ route('public.training') }}" class="nav-link {{ request()->routeIs('public.training') ? 'active' : '' }}">TRAINING</a>
                <a href="{{ route('public.how-to-enroll') }}" class="nav-link {{ request()->routeIs('public.how-to-enroll') ? 'active' : '' }}">HOW TO ENROLL</a>
                <a href="{{ route('public.achievements') }}" class="nav-link {{ request()->routeIs('public.achievements') ? 'active' : '' }}">ACHIEVEMENTS</a>
                <a href="{{ route('public.contact') }}" class="nav-link {{ request()->routeIs('public.contact') ? 'active' : '' }}">CONTACT</a>
                <a href="{{ route('public.branches') }}" class="nav-link {{ request()->routeIs('public.branches') ? 'active' : '' }}">TECHTALK BRANCH</a>
            </div>

            <div class="hidden lg:block">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('applicant.dashboard') }}"
                       class="inline-flex items-center gap-2 rounded-lg border border-mint/40 bg-mint/10 px-5 py-2.5 text-sm font-semibold text-mint transition-all duration-300 hover:bg-mint/20 hover:shadow-mint">
                        <x-icon name="layout-dashboard" class="h-4 w-4" />
                        MY DASHBOARD
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-2 rounded-lg border border-mint/40 bg-mint/10 px-5 py-2.5 text-sm font-semibold text-mint transition-all duration-300 hover:bg-mint/20 hover:shadow-mint">
                        <x-icon name="log-in" class="h-4 w-4" />
                        LOGIN
                    </a>
                @endauth
            </div>

            {{-- Mobile menu button --}}
            <button x-data @click="$dispatch('open-mobile-nav')"
                    class="flex h-10 w-10 items-center justify-center rounded-lg border border-tech-border text-mist transition-colors hover:text-starlight lg:hidden"
                    aria-label="Open menu">
                <x-icon name="menu" class="h-5 w-5" />
            </button>
        </div>

        {{-- Mobile navigation drawer --}}
        @include('partials.mobile-nav')
    </nav>

    <main class="min-w-0 pt-[calc(4rem+env(safe-area-inset-top))] sm:pt-[calc(72px+env(safe-area-inset-top))]">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="border-t border-tech-border bg-abyss">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-5 sm:py-14 lg:px-8">
            <div @class([
                'grid gap-10 md:grid-cols-2',
                'lg:grid-cols-5' => $footerSponsors->isNotEmpty(),
                'lg:grid-cols-4' => $footerSponsors->isEmpty(),
            ])>
                <div>
                    <a href="{{ route('public.home') }}" class="flex items-center gap-3">
                        <x-logo class="h-9 w-9 rounded-lg border border-mint/40" />
                        <span class="font-display text-xl font-bold">
                            <span class="text-starlight">Tech</span><span class="text-mint">Talk</span>
                        </span>
                    </a>
                    <p class="mt-4 max-w-xs text-sm leading-relaxed text-mist">
                        Professional mobile phone repair training. Apple & Android masterclass with board level repair training.
                    </p>
                    @php
                        $facebookUrl = setting('facebook_url');
                        $contactEmail = setting('contact_email');
                        $contactPhone = setting('contact_phone');
                    @endphp
                    <div class="mt-5 flex gap-3">
                        @if (filled($facebookUrl))
                            <a href="{{ $facebookUrl }}" target="_blank" rel="noopener"
                               class="flex h-9 w-9 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-mint/50 hover:text-mint" aria-label="Facebook">
                                <x-icon name="facebook" class="h-4 w-4" />
                            </a>
                        @endif
                        @if (filled($contactEmail))
                            <a href="{{ route('public.home') }}#contact"
                               class="flex h-9 w-9 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-mint/50 hover:text-mint" aria-label="Email — Contact Us">
                                <x-icon name="mail" class="h-4 w-4" />
                            </a>
                        @endif
                        @if (filled($contactPhone))
                            <a href="{{ route('public.home') }}#contact"
                               class="flex h-9 w-9 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-mint/50 hover:text-mint" aria-label="Phone — Contact Us">
                                <x-icon name="phone" class="h-4 w-4" />
                            </a>
                        @endif
                    </div>
                </div>

                <div>
                    <h4 class="tech-label text-mint">Navigate</h4>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="{{ route('public.home') }}" class="text-mist transition-colors hover:text-starlight">Home</a></li>
                        <li><a href="{{ route('public.tools') }}" class="text-mist transition-colors hover:text-starlight">Tools</a></li>
                        <li><a href="{{ route('public.about') }}" class="text-mist transition-colors hover:text-starlight">About TechTalk</a></li>
                        <li><a href="{{ route('public.training') }}" class="text-mist transition-colors hover:text-starlight">Training Program</a></li>
                        <li><a href="{{ route('public.how-to-enroll') }}" class="text-mist transition-colors hover:text-starlight">How to Enroll</a></li>
                        <li><a href="{{ route('public.achievements') }}" class="text-mist transition-colors hover:text-starlight">Achievements</a></li>
                        <li><a href="{{ route('public.contact') }}" class="text-mist transition-colors hover:text-starlight">Contact</a></li>
                        <li><a href="{{ route('public.branches') }}" class="text-mist transition-colors hover:text-starlight">Techtalk Branch</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="tech-label text-mint">Training</h4>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        @foreach ($footerPrograms as $footerProgramTitle)
                            <li><a href="{{ route('public.training') }}" class="text-mist transition-colors hover:text-starlight">{{ $footerProgramTitle }}</a></li>
                        @endforeach
                        <li><a href="{{ route('register') }}" class="text-mist transition-colors hover:text-starlight">Create Account</a></li>
                    </ul>
                </div>

                <div class="min-w-0">
                    <h4 class="tech-label text-mint">Get in Touch</h4>
                    <ul class="mt-4 space-y-3 text-sm text-mist">
                        <li class="flex items-start gap-3">
                            <x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-mint" />
                            <span class="min-w-0 break-words">{{ setting('contact_address') }}</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <x-icon name="phone" class="mt-0.5 h-4 w-4 shrink-0 text-mint" />
                            <span class="min-w-0 break-words">{{ $contactPhone }}</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <x-icon name="mail" class="mt-0.5 h-4 w-4 shrink-0 text-mint" />
                            <span class="min-w-0 break-all">{{ $contactEmail }}</span>
                        </li>
                    </ul>
                </div>

                @if ($footerSponsors->isNotEmpty())
                    <div class="min-w-0">
                        <h4 class="tech-label text-mint">Sponsored by</h4>
                        <ul class="mt-4 grid grid-cols-2 gap-3">
                            @foreach ($footerSponsors as $sponsor)
                                <li class="flex min-w-0 flex-col items-center gap-2">
                                    <div class="flex h-14 w-full max-w-full items-center justify-center overflow-hidden">
                                        <img src="{{ $sponsor->logo_url }}" alt="" class="h-full w-full object-contain" />
                                    </div>
                                    <span class="w-full truncate text-center text-xs leading-tight text-mist">{{ $sponsor->name }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-tech-border pt-6 text-xs text-mist/70 sm:flex-row">
                <p>&copy; {{ now()->year }} TechTalk Training Center. All rights reserved.</p>
                <p class="flex items-center gap-2">
                    <span class="pulse-dot inline-block h-1.5 w-1.5 rounded-full bg-mint"></span>
                    System Status: Online
                </p>
            </div>
        </div>
    </footer>

    <x-support-chat accent="mint" role="{{ auth()->user()?->isAdmin() ? 'admin' : (auth()->check() ? 'applicant' : 'guest') }}" />
</body>
</html>
