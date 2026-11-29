<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Service Request System') }}</title>

        {{-- Load the shared font and Vite-built application assets. --}}
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-slate-950 bg-[radial-gradient(circle_at_top_right,_rgba(14,165,233,0.12),_transparent_30%),radial-gradient(circle_at_bottom_left,_rgba(99,102,241,0.10),_transparent_35%)]">
            @include('layouts.navigation')

            {{-- Child pages provide a heading through this optional named slot. --}}
            @isset($header)
                <header class="border-b border-white/10 bg-slate-950/40 backdrop-blur">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            {{-- Apply the shared entrance motion to the active authenticated page. --}}
            <main class="page-enter">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
