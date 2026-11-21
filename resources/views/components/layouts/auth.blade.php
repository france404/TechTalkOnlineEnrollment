<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title.' — TechTalk' : 'TechTalk — Sign In' }}</title>

    @fonts

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-void text-starlight antialiased">

    <x-flash />

    {{-- Decorative background --}}
    <div class="fixed inset-0 circuit-bg"></div>
    <div class="fixed inset-0 tech-grid opacity-60"></div>
    <div class="fixed -left-40 top-1/4 h-[480px] w-[480px] rounded-full bg-mint/10 blur-[140px]"></div>
    <div class="fixed -right-32 bottom-0 h-[380px] w-[380px] rounded-full bg-cyan-glow/5 blur-[120px]"></div>

    <div class="relative flex min-h-screen flex-col items-center justify-center px-5 py-12">
        <a href="{{ route('public.home') }}" class="group mb-10 flex items-center gap-3">
            <x-logo class="h-11 w-11 rounded-xl border border-mint/40 shadow-mint transition-transform duration-300 group-hover:scale-105" />
            <span class="font-display text-3xl font-bold tracking-tight">
                <span class="text-starlight">Tech</span><span class="text-mint glow-text">Talk</span>
            </span>
        </a>

        {{ $slot }}

        <p class="mt-10 text-center text-xs text-mist/60">
            &copy; {{ now()->year }} TechTalk Training Center ·
            <a href="{{ route('public.home') }}" class="text-mist transition-colors hover:text-mint">Back to Website</a>
        </p>
    </div>
</body>
</html>
