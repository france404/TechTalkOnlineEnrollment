<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="TechTalk Admin Console — Manage applicants, enrollments, payments, training programs, and reports.">

    <title>{{ isset($title) ? $title.' — TechTalk Admin' : 'TechTalk Admin Console' }}</title>

    @fonts

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-void text-starlight antialiased overflow-x-hidden">

    {{-- Flash message modal --}}
    <x-flash />

    <div class="flex min-h-dvh" x-data="{ open: false }" @open-sidebar.window="open = true" @keydown.escape.window="open = false">
        {{-- Sidebar stays viewport-height so it does not scroll away from the page content. --}}
        <aside class="fixed inset-y-0 left-0 z-40 flex h-dvh w-[min(18rem,85vw)] flex-col border-r border-tech-border bg-abyss transition-transform duration-300"
               :class="open ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
            <div class="flex min-h-0 flex-1 flex-col">
                {{-- Brand --}}
                <div class="flex h-[72px] items-center justify-between border-b border-tech-border px-6">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        <x-logo class="h-9 w-9 rounded-lg border border-cyan-glow/40 shadow-[0_0_24px_rgba(0,229,255,0.2)]" />
                        <span class="font-display text-xl font-bold tracking-tight">
                            <span class="text-starlight">Tech</span><span class="text-cyan-glow">Talk</span>
                            <span class="tech-label ml-1.5 text-[10px] text-mist">ADMIN</span>
                        </span>
                    </a>
                    <button @click="open = false" class="flex h-9 w-9 items-center justify-center rounded-lg border border-tech-border text-mist lg:hidden" aria-label="Close menu">
                        <x-icon name="x" class="h-4 w-4" />
                    </button>
                </div>

                {{-- Navigation --}}
                <nav class="min-h-0 flex-1 space-y-1 overflow-y-auto px-4 py-6">
                    <p class="tech-label px-2 pb-2 text-mist/60">Overview</p>
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <x-icon name="layout-dashboard" class="h-4.5 w-4.5" />
                        Dashboard
                    </a>
                    <a href="{{ route('admin.notifications') }}" class="sidebar-link {{ request()->routeIs('admin.notifications*') ? 'active' : '' }}">
                        <x-icon name="bell" class="h-4.5 w-4.5" />
                        Notifications
                        @if ($unreadCount > 0)
                            <span class="ml-auto rounded-full bg-cyan-glow px-2 py-0.5 text-[10px] font-bold text-void">{{ $unreadCount }}</span>
                        @endif
                    </a>

                    <p class="tech-label px-2 pb-2 pt-5 text-mist/60">People</p>
                    <a href="{{ route('admin.applicants.index') }}" class="sidebar-link {{ request()->routeIs('admin.applicants.*') ? 'active' : '' }}">
                        <x-icon name="users" class="h-4.5 w-4.5" />
                        Applicants
                    </a>
                    <a href="{{ route('admin.enrollments.index') }}" class="sidebar-link {{ request()->routeIs('admin.enrollments.*') ? 'active' : '' }}">
                        <x-icon name="file-text" class="h-4.5 w-4.5" />
                        Enrollments
                    </a>

                    <p class="tech-label px-2 pb-2 pt-5 text-mist/60">Training</p>
                    <a href="{{ route('admin.programs.index') }}" class="sidebar-link {{ request()->routeIs('admin.programs.*') ? 'active' : '' }}">
                        <x-icon name="wrench" class="h-4.5 w-4.5" />
                        Training Programs
                    </a>
                    <a href="{{ route('admin.batches.index') }}" class="sidebar-link {{ request()->routeIs('admin.batches.*', 'admin.schedules.*') ? 'active' : '' }}">
                        <x-icon name="calendar-days" class="h-4.5 w-4.5" />
                        Batches & Schedules
                    </a>
                    <div x-data="{ open: {{ request()->routeIs('admin.batches-location.*') ? 'true' : 'false' }} }">
                        <button type="button"
                                @click="open = !open"
                                class="sidebar-link w-full {{ request()->routeIs('admin.batches-location.*') ? 'active' : '' }}"
                                :aria-expanded="open.toString()">
                            <x-icon name="map" class="h-4.5 w-4.5" />
                            <span class="flex-1 text-left">Batches & Location</span>
                            <span class="inline-flex transition-transform duration-200" :class="open ? 'rotate-180' : ''">
                                <x-icon name="chevron-down" class="h-4 w-4" />
                            </span>
                        </button>
                        <div x-show="open" x-cloak class="mt-1 space-y-1 pl-4">
                            <a href="{{ route('admin.batches-location.enrolled-students') }}"
                               class="sidebar-link {{ request()->routeIs('admin.batches-location.enrolled-students') ? 'active' : '' }}">
                                <x-icon name="graduation-cap" class="h-4.5 w-4.5" />
                                Enrolled Students
                            </a>
                            <a href="{{ route('admin.batches-location.locations.index') }}"
                               class="sidebar-link {{ request()->routeIs('admin.batches-location.locations.*') ? 'active' : '' }}">
                                <x-icon name="map-pin" class="h-4.5 w-4.5" />
                                Location
                            </a>
                        </div>
                    </div>
                    <a href="{{ route('admin.certificates.index') }}" class="sidebar-link {{ request()->routeIs('admin.certificates.*') ? 'active' : '' }}">
                        <x-icon name="award" class="h-4.5 w-4.5" />
                        Certificates Training
                    </a>
                    <a href="{{ route('admin.testimonials.index') }}" class="sidebar-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                        <x-icon name="star" class="h-4.5 w-4.5" />
                        Testimonials
                    </a>
                    <a href="{{ route('admin.announcements.index') }}" class="sidebar-link {{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}">
                        <x-icon name="megaphone" class="h-4.5 w-4.5" />
                        Announcements
                    </a>

                    <p class="tech-label px-2 pb-2 pt-5 text-mist/60">System</p>
                    <a href="{{ route('admin.reports.index') }}" class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                        <x-icon name="bar-chart-3" class="h-4.5 w-4.5" />
                        Reports
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <x-icon name="shield-user" class="h-4.5 w-4.5" />
                        Users
                    </a>
                    @php
                        $activeSettingsSection = request()->routeIs('admin.settings')
                            ? request()->query('section', 'home')
                            : null;
                        $websiteSettingsOpen = request()->routeIs('admin.settings', 'admin.tools.*', 'admin.achievements.*');
                    @endphp
                    <div x-data="{ open: {{ $websiteSettingsOpen ? 'true' : 'false' }} }">
                        <button type="button"
                                @click="open = !open"
                                class="sidebar-link w-full {{ $websiteSettingsOpen ? 'active' : '' }}"
                                :aria-expanded="open.toString()">
                            <x-icon name="settings" class="h-4.5 w-4.5" />
                            <span class="flex-1 text-left">Website Settings</span>
                            <span class="inline-flex transition-transform duration-200" :class="open ? 'rotate-180' : ''">
                                <x-icon name="chevron-down" class="h-4 w-4" />
                            </span>
                        </button>
                        <div x-show="open" x-cloak class="mt-1 space-y-1 pl-4">
                            <a href="{{ route('admin.settings', ['section' => 'home']) }}"
                               class="sidebar-link {{ $activeSettingsSection === 'home' ? 'active' : '' }}">
                                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-current opacity-50"></span>
                                Home
                            </a>
                            <a href="{{ route('admin.tools.index') }}"
                               class="sidebar-link {{ request()->routeIs('admin.tools.*') ? 'active' : '' }}">
                                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-current opacity-50"></span>
                                Tools
                            </a>
                            <a href="{{ route('admin.settings', ['section' => 'about']) }}"
                               class="sidebar-link {{ $activeSettingsSection === 'about' ? 'active' : '' }}">
                                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-current opacity-50"></span>
                                About
                            </a>
                            <a href="{{ route('admin.programs.index') }}"
                               class="sidebar-link {{ request()->routeIs('admin.programs.*') ? 'active' : '' }}">
                                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-current opacity-50"></span>
                                Training
                            </a>
                            <a href="{{ route('admin.settings', ['section' => 'how-to-enroll']) }}"
                               class="sidebar-link {{ $activeSettingsSection === 'how-to-enroll' ? 'active' : '' }}">
                                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-current opacity-50"></span>
                                How to Enroll
                            </a>
                            <a href="{{ route('admin.achievements.index') }}"
                               class="sidebar-link {{ request()->routeIs('admin.achievements.*') ? 'active' : '' }}">
                                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-current opacity-50"></span>
                                Achievements
                            </a>
                            <a href="{{ route('admin.settings', ['section' => 'contact']) }}"
                               class="sidebar-link {{ $activeSettingsSection === 'contact' ? 'active' : '' }}">
                                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-current opacity-50"></span>
                                Contact
                            </a>
                            <a href="{{ route('admin.settings', ['section' => 'techtalk-branch']) }}"
                               class="sidebar-link {{ $activeSettingsSection === 'techtalk-branch' ? 'active' : '' }}">
                                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-current opacity-50"></span>
                                TechTalk Branch
                            </a>
                        </div>
                    </div>
                    <a href="{{ route('admin.logs.index') }}" class="sidebar-link {{ request()->routeIs('admin.logs.*') ? 'active' : '' }}">
                        <x-icon name="scroll-text" class="h-4.5 w-4.5" />
                        Activity Logs
                    </a>
                    <a href="{{ route('admin.qr-codes.index') }}" class="sidebar-link {{ request()->routeIs('admin.qr-codes.*') ? 'active' : '' }}">
                        <x-icon name="qr-code" class="h-4.5 w-4.5" />
                        QR Code Generator
                    </a>
                    <a href="{{ route('admin.profile') }}" class="sidebar-link {{ request()->routeIs('admin.profile*') ? 'active' : '' }}">
                        <x-icon name="user-round" class="h-4.5 w-4.5" />
                        Profile
                    </a>

                    <a href="{{ route('public.home') }}" class="sidebar-link mt-5">
                        <x-icon name="globe" class="h-4.5 w-4.5" />
                        View Public Website
                    </a>
                </nav>

                {{-- User footer --}}
                <div class="shrink-0 border-t border-tech-border px-4 py-4">
                    <div class="flex items-center gap-3 rounded-xl bg-carbon/60 px-3 py-3">
                        @if (auth()->user()->avatar_url)
                            <img src="{{ auth()->user()->avatar_url }}"
                                 alt="{{ auth()->user()->full_name }}"
                                 class="h-10 w-10 shrink-0 rounded-full border border-cyan-glow/40 object-cover" />
                        @else
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-cyan-glow/40 bg-cyan-glow/10 font-display text-sm font-bold text-cyan-glow">
                                {{ auth()->user()->initials }}
                            </span>
                        @endif
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-starlight">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</p>
                            <p class="break-email text-xs text-mist">{{ auth()->user()->email }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-ui.confirm
                                title="Log out of TechTalk?"
                                message="You will need to sign in again to continue."
                                confirm-label="LOG OUT"
                                cancel-label="STAY"
                            >
                                <x-slot:trigger>
                                    <button type="button" class="flex h-9 w-9 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-red-500/50 hover:text-red-400" aria-label="Log out">
                                        <x-icon name="log-out" class="h-4 w-4" />
                                    </button>
                                </x-slot:trigger>
                            </x-ui.confirm>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Mobile sidebar backdrop --}}
        <div x-show="open" x-cloak x-transition.opacity @click="open = false" class="fixed inset-0 z-30 bg-void/80 backdrop-blur-sm lg:hidden"></div>

        {{-- Main content --}}
        <div class="flex min-h-dvh min-w-0 flex-1 flex-col lg:pl-72">
            {{-- Topbar --}}
            <header class="sticky top-0 z-20 flex min-h-16 items-center justify-between gap-2 border-b border-tech-border bg-void/80 px-4 pt-[env(safe-area-inset-top)] backdrop-blur-xl sm:min-h-[72px] sm:gap-4 sm:px-6 md:px-8">
                <div class="flex min-w-0 items-center gap-3 sm:gap-4">
                    <button x-data @click="$dispatch('open-sidebar')" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-tech-border text-mist transition-colors hover:text-starlight lg:hidden" aria-label="Open menu">
                        <x-icon name="menu" class="h-5 w-5" />
                    </button>
                    <div class="min-w-0">
                        <p class="tech-label text-cyan-glow max-[360px]:hidden">Admin Console</p>
                        <h1 class="break-words font-display text-base font-bold text-starlight sm:truncate sm:text-lg">{{ $pageTitle ?? 'Dashboard' }}</h1>
                    </div>
                </div>

                <div class="flex min-w-0 shrink-0 items-center gap-2 sm:gap-3">
                    <a href="{{ route('admin.notifications') }}" class="relative flex h-10 w-10 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-cyan-glow/50 hover:text-cyan-glow" aria-label="Notifications">
                        <x-icon name="bell" class="h-4.5 w-4.5" />
                        @if ($unreadCount > 0)
                            <span class="absolute -right-1 -top-1 flex h-4.5 min-w-[18px] items-center justify-center rounded-full bg-cyan-glow px-1 text-[10px] font-bold text-void">{{ $unreadCount }}</span>
                        @endif
                    </a>
                </div>
            </header>

            <main class="flex-1 px-4 py-6 sm:px-6 sm:py-8 lg:px-8 lg:py-10">
                <x-ui.breadcrumb :items="$breadcrumbs ?? []" accent="cyan" class="mb-4 sm:mb-5" />
                {{ $slot }}
            </main>

            <footer class="border-t border-tech-border px-4 py-5 text-xs text-mist/60 sm:px-6 lg:px-8">
                &copy; {{ now()->year }} TechTalk Training Center · Admin Console · All actions are logged
            </footer>
        </div>
    </div>

    <x-support-chat accent="cyan" role="admin" />
</body>
</html>
