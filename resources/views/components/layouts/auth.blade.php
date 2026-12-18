<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="overflow-x-hidden">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title.' — TechTalk' : 'TechTalk — Sign In' }}</title>

    @fonts

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen overflow-x-hidden bg-void text-starlight antialiased">

    <x-flash />

    {{-- Decorative background --}}
    <div class="fixed inset-0 circuit-bg"></div>
    <div class="fixed inset-0 tech-grid opacity-60"></div>
    <div class="pointer-events-none fixed -left-40 top-1/4 h-[480px] w-[480px] rounded-full bg-mint/10 blur-[140px]"></div>
    <div class="pointer-events-none fixed -right-32 bottom-0 h-[380px] w-[380px] rounded-full bg-cyan-glow/5 blur-[120px]"></div>

    <div class="relative flex min-h-screen flex-col items-center justify-center px-4 py-10 sm:px-5 sm:py-12">
        <a href="{{ route('public.home') }}" class="group mb-8 flex items-center gap-3 sm:mb-10">
            <x-logo class="h-10 w-10 rounded-xl border border-mint/40 shadow-mint transition-transform duration-300 group-hover:scale-105 sm:h-11 sm:w-11" />
            <span class="font-display text-2xl font-bold tracking-tight sm:text-3xl">
                <span class="text-starlight">Tech</span><span class="text-mint glow-text">Talk</span>
            </span>
        </a>

        {{ $slot }}

        <p class="mt-10 text-center text-xs text-mist/60">
            &copy; {{ now()->year }} TechTalk Training Center ·
            <a href="{{ route('public.home') }}" class="text-mist transition-colors hover:text-mint">Back to Website</a>
        </p>
    </div>

    <x-support-chat accent="mint" role="{{ auth()->user()?->isAdmin() ? 'admin' : (auth()->check() ? 'applicant' : 'guest') }}" />
</body>
</html>
