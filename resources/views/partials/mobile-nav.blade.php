<div x-data="{ open: false }"
     x-show="open"
     x-cloak
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0 -translate-y-2"
     x-transition:enter-end="opacity-100 translate-y-0"
     @open-mobile-nav.window="open = true"
     @keydown.escape.window="open = false"
     class="fixed inset-0 z-[60] lg:hidden">
    <div class="absolute inset-0 bg-void/80 backdrop-blur-sm" @click="open = false"></div>

    <div class="glass-panel absolute inset-x-0 top-0 border-b border-mint/20 px-5 pb-6 pt-5">
        <div class="flex items-center justify-between">
            <span class="font-display text-xl font-bold">
                <span class="text-starlight">Tech</span><span class="text-mint">Talk</span>
            </span>
            <button @click="open = false" class="flex h-10 w-10 items-center justify-center rounded-lg border border-tech-border text-mist" aria-label="Close menu">
                <x-icon name="x" class="h-5 w-5" />
            </button>
        </div>

        <nav class="mt-6 flex flex-col gap-1">
            <a href="{{ route('public.home') }}" class="sidebar-link {{ request()->routeIs('public.home') ? 'active' : '' }}">
                <x-icon name="home" class="h-4.5 w-4.5" />
                Home
            </a>
            <a href="{{ route('public.tools') }}" class="sidebar-link {{ request()->routeIs('public.tools') ? 'active' : '' }}">
                <x-icon name="tool-case" class="h-4.5 w-4.5" />
                Tools
            </a>
            <a href="{{ route('public.about') }}" class="sidebar-link {{ request()->routeIs('public.about') ? 'active' : '' }}">
                <x-icon name="info" class="h-4.5 w-4.5" />
                About
            </a>
            <a href="{{ route('public.training') }}" class="sidebar-link {{ request()->routeIs('public.training') ? 'active' : '' }}">
                <x-icon name="wrench" class="h-4.5 w-4.5" />
                Training
            </a>
            <a href="{{ route('public.how-to-enroll') }}" class="sidebar-link {{ request()->routeIs('public.how-to-enroll') ? 'active' : '' }}">
                <x-icon name="clipboard-list" class="h-4.5 w-4.5" />
                How to Enroll
            </a>
            <a href="{{ route('public.achievements') }}" class="sidebar-link {{ request()->routeIs('public.achievements') ? 'active' : '' }}">
                <x-icon name="trophy" class="h-4.5 w-4.5" />
                Achievements
            </a>
            <a href="{{ route('public.contact') }}" class="sidebar-link {{ request()->routeIs('public.contact') ? 'active' : '' }}">
                <x-icon name="phone" class="h-4.5 w-4.5" />
                Contact
            </a>
            <a href="{{ route('public.branches') }}" class="sidebar-link {{ request()->routeIs('public.branches') ? 'active' : '' }}">
                <x-icon name="map-pin" class="h-4.5 w-4.5" />
                Techtalk Branch
            </a>

            <div class="my-3 h-px bg-tech-border"></div>

            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('applicant.dashboard') }}" class="btn-primary mt-1 w-full !py-2.5 text-sm">
                    <x-icon name="layout-dashboard" class="h-4 w-4" />
                    My Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="btn-primary mt-1 w-full !py-2.5 text-sm">
                    <x-icon name="log-in" class="h-4 w-4" />
                    Login
                </a>
                <a href="{{ route('register') }}" class="btn-outline mt-2 w-full !py-2.5 text-sm">
                    <x-icon name="user-plus" class="h-4 w-4" />
                    Create Account
                </a>
            @endauth
        </nav>
    </div>
</div>
