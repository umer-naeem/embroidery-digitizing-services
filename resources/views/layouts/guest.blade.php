<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Embroidery Digitizing Services') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-stone-50 font-sans text-slate-800 antialiased">
        <div class="flex min-h-screen flex-col items-center justify-center px-6 py-10">
            <a href="/" class="mb-8 flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-900 text-lg font-bold text-amber-400">ED</div>
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.35em] text-slate-900">Embroidery</p>
                    <p class="text-sm text-slate-500">Digitizing Services</p>
                </div>
            </a>

            <div class="w-full max-w-md rounded-[2rem] border border-slate-200 bg-white px-6 py-6 shadow-xl shadow-slate-200/70">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
