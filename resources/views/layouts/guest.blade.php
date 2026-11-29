<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Service Request System') }}</title>

        {{-- Guest pages use the same typography and compiled assets as the app. --}}
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="relative flex min-h-screen flex-col items-center justify-center overflow-hidden bg-slate-950 px-4 py-10">
            {{-- Decorative background stays out of the accessibility tree. --}}
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_15%_10%,rgba(34,211,238,.12),transparent_35%),radial-gradient(ellipse_at_90%_85%,rgba(99,102,241,.14),transparent_35%)]"></div>
            <div class="relative mb-7 text-center">
                <a href="/" class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-300 to-blue-500 text-xl font-black text-slate-950 shadow-lg shadow-cyan-950/40 transition duration-300 hover:-rotate-3 hover:scale-105">S</a>
                <p class="mt-3 text-lg font-bold tracking-tight text-white">Service Request System</p>
                <p class="mt-1 text-xs text-slate-500">A clearer way to get things moving</p>
            </div>

            {{-- Each auth page injects its own form into this shared card. --}}
            <div class="relative w-full rounded-3xl border border-white/10 bg-slate-900/80 px-6 py-8 shadow-2xl shadow-black/40 backdrop-blur-xl motion-safe:animate-[rise-in_550ms_both] sm:max-w-md sm:px-8">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
