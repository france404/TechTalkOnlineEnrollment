<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="TechTalk Applicant Portal — Track your enrollment application, payments, and training schedule.">

    <title>{{ isset($title) ? $title.' — TechTalk Portal' : 'TechTalk Applicant Portal' }}</title>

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
                <div class="flex h-[72px] items-center justify-between border-b border-tech-border px-5 sm:px-6">
                    <a href="{{ route('applicant.dashboard') }}" class="flex min-w-0 items-center gap-3">
                        <x-logo class="h-9 w-9 shrink-0 rounded-lg border border-mint/40 shadow-mint" />
                        <span class="font-display text-xl font-bold tracking-tight">
                            <span class="text-starlight">Tech</span><span class="text-mint">Talk</span>
                        </span>
                    </a>
                    <button @click="open = false" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-tech-border text-mist lg:hidden" aria-label="Close menu">
                        <x-icon name="x" class="h-4 w-4" />
                    </button>
                </div>

                {{-- Navigation --}}
                <nav class="min-h-0 flex-1 space-y-1 overflow-y-auto px-4 py-6">
                    <p class="tech-label px-2 pb-2 text-mist/60">Portal</p>

                    <a href="{{ route('applicant.dashboard') }}" class="sidebar-link {{ request()->routeIs('applicant.dashboard') ? 'active' : '' }}">
                        <x-icon name="layout-dashboard" class="h-4.5 w-4.5 shrink-0" />
                        Dashboard
                    </a>
                    <a href="{{ route('applicant.enrollments.index') }}" class="sidebar-link {{ request()->routeIs('applicant.enrollments.*') ? 'active' : '' }}">
                        <x-icon name="file-text" class="h-4.5 w-4.5 shrink-0" />
                        My Enrollment
                    </a>

                    <p class="tech-label px-2 pb-2 pt-5 text-mist/60">Training</p>

                    <a href="{{ route('applicant.programs') }}" class="sidebar-link {{ request()->routeIs('applicant.programs') ? 'active' : '' }}">
                        <x-icon name="wrench" class="h-4.5 w-4.5 shrink-0" />
                        Training Programs
                    </a>
                    <a href="{{ route('applicant.schedules') }}" class="sidebar-link {{ request()->routeIs('applicant.schedules') ? 'active' : '' }}">
                        <x-icon name="calendar-days" class="h-4.5 w-4.5 shrink-0" />
                        My Schedule
                    </a>
                    <a href="{{ route('applicant.certificates') }}" class="sidebar-link {{ request()->routeIs('applicant.certificates*') ? 'active' : '' }}">
                        <x-icon name="award" class="h-4.5 w-4.5 shrink-0" />
                        Certificates
                    </a>
                    <a href="{{ route('applicant.testimonial') }}" class="sidebar-link {{ request()->routeIs('applicant.testimonial*') ? 'active' : '' }}">
                        <x-icon name="star" class="h-4.5 w-4.5 shrink-0" />
                        Testimonial
                    </a>

                    <p class="tech-label px-2 pb-2 pt-5 text-mist/60">Account</p>

                    <a href="{{ route('applicant.notifications') }}" class="sidebar-link {{ request()->routeIs('applicant.notifications') ? 'active' : '' }}">
                        <x-icon name="bell" class="h-4.5 w-4.5 shrink-0" />
                        Notifications
                        @if ($unreadCount > 0)
                            <span class="ml-auto rounded-full bg-mint px-2 py-0.5 text-[10px] font-bold text-void">{{ $unreadCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('applicant.profile') }}" class="sidebar-link {{ request()->routeIs('applicant.profile') ? 'active' : '' }}">
                        <x-icon name="user" class="h-4.5 w-4.5 shrink-0" />
                        Profile
                    </a>
                    <a href="{{ route('applicant.password') }}" class="sidebar-link {{ request()->routeIs('applicant.password') ? 'active' : '' }}">
                        <x-icon name="key-round" class="h-4.5 w-4.5 shrink-0" />
                        Password
                    </a>

                    <p class="tech-label px-2 pb-2 pt-5 text-mist/60">Actions</p>

                    <a href="{{ route('applicant.enrollment.start') }}" class="btn-primary mt-1 w-full !px-4 !py-2.5 !text-sm">
                        <x-icon name="zap" class="h-4 w-4" />
                        New Enrollment
                    </a>
                </nav>

                {{-- User footer --}}
                <div class="shrink-0 border-t border-tech-border px-4 py-4 pb-[max(1rem,env(safe-area-inset-bottom))]">
                    <div class="flex items-center gap-3 rounded-xl bg-carbon/60 px-3 py-3">
                        @if (auth()->user()->avatar_url)
                            <img src="{{ auth()->user()->avatar_url }}"
                                 alt="{{ auth()->user()->full_name }}"
                                 class="h-10 w-10 shrink-0 rounded-full border border-mint/40 object-cover" />
                        @else
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-mint/40 bg-mint/10 font-display text-sm font-bold text-mint">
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
                        <p class="tech-label text-mint max-[360px]:hidden">Applicant Portal</p>
                        <h1 class="break-words font-display text-base font-bold text-starlight sm:truncate sm:text-lg">{{ $pageTitle ?? 'Dashboard' }}</h1>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                    <a href="{{ route('applicant.notifications') }}" class="relative flex h-10 w-10 items-center justify-center rounded-lg border border-tech-border text-mist transition-all hover:border-mint/50 hover:text-mint" aria-label="Notifications">
                        <x-icon name="bell" class="h-4.5 w-4.5" />
                        @if ($unreadCount ?? 0)
                            <span class="absolute -right-1 -top-1 flex h-4.5 min-w-[18px] items-center justify-center rounded-full bg-mint px-1 text-[10px] font-bold text-void">{{ $unreadCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('applicant.enrollment.start') }}" class="btn-primary hidden !px-5 !py-2.5 !text-sm sm:inline-flex">
                        <x-icon name="zap" class="h-4 w-4" />
                        NEW ENROLLMENT
                    </a>
                </div>
            </header>

            <main class="flex-1 px-4 py-6 pb-28 sm:px-6 sm:py-8 lg:px-8 lg:py-10 lg:pb-10">
                <x-ui.breadcrumb :items="$breadcrumbs ?? []" accent="mint" class="mb-4 sm:mb-5" />
                {{ $slot }}
            </main>

            <footer class="hidden border-t border-tech-border px-4 py-5 text-xs text-mist/60 sm:px-6 lg:block lg:px-8">
                &copy; {{ now()->year }} TechTalk Training Center · Applicant Portal
            </footer>
        </div>
    </div>

    {{-- Sticky mobile bottom nav — primary destinations only; full menu stays in sidebar --}}
    <nav class="fixed inset-x-0 bottom-0 z-30 border-t border-tech-border bg-abyss/95 backdrop-blur-xl lg:hidden"
         style="padding-bottom: max(0.5rem, env(safe-area-inset-bottom));"
         aria-label="Portal bottom navigation">
        <div class="mx-auto flex max-w-lg items-stretch justify-between gap-0.5 px-2 pt-1.5">
            @php
                $bottomLinks = [
                    ['route' => 'applicant.dashboard', 'match' => 'applicant.dashboard', 'icon' => 'layout-dashboard', 'label' => 'Home'],
                    ['route' => 'applicant.enrollments.index', 'match' => 'applicant.enrollments.*', 'icon' => 'file-text', 'label' => 'Enroll'],
                    ['route' => 'applicant.schedules', 'match' => 'applicant.schedules', 'icon' => 'calendar-days', 'label' => 'Sched'],
                    ['route' => 'applicant.profile', 'match' => 'applicant.profile', 'icon' => 'user', 'label' => 'Profile'],
                ];
            @endphp

            @foreach ($bottomLinks as $link)
                <a href="{{ route($link['route']) }}"
                   class="flex min-h-12 min-w-0 flex-1 touch-manipulation flex-col items-center justify-center gap-0.5 rounded-lg px-1 py-1.5 transition-colors {{ request()->routeIs($link['match']) ? 'text-mint' : 'text-mist hover:text-starlight' }}">
                    <x-icon :name="$link['icon']" class="h-5 w-5" />
                    <span class="max-w-full truncate text-[10px] font-semibold leading-none">{{ $link['label'] }}</span>
                </a>
            @endforeach
        </div>
        <p class="px-4 pb-1 pt-0.5 text-center text-[10px] text-mist/50">
            &copy; {{ now()->year }} TechTalk
        </p>
    </nav>

    <x-support-chat accent="mint" offset="portal" role="{{ auth()->user()?->isAdmin() ? 'admin' : 'applicant' }}" />
</body>
</html>
