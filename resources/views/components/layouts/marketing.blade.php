<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ ($title ?? config('app.name')) . ' | ' . config('app.name', 'Embroidery Digitizing Services') }}</title>
        <meta name="description" content="{{ $metaDescription ?? 'Professional embroidery digitizing services with fast delivery, affordable pricing, and reliable support.' }}">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[linear-gradient(180deg,#fffaf3_0%,#f8fafc_32%,#eef4ff_100%)] text-slate-800 antialiased">
        <div class="relative overflow-hidden">
            <div class="absolute inset-x-0 top-0 -z-10 h-[34rem] bg-[radial-gradient(circle_at_top_left,_rgba(37,99,235,0.18),_transparent_30%),radial-gradient(circle_at_top_right,_rgba(212,160,23,0.18),_transparent_26%),radial-gradient(circle_at_center,_rgba(15,23,42,0.08),_transparent_38%)]"></div>

            <header class="border-b border-slate-200 bg-white/95 backdrop-blur">
                <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-8">
                    <a href="{{ route('home') }}" class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-900 text-lg font-bold text-amber-400">ED</div>
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-[0.35em] text-slate-900">Embroidery</p>
                            <p class="text-sm text-slate-500">Digitizing Services</p>
                        </div>
                    </a>

                    <nav class="hidden items-center gap-6 text-sm text-slate-600 lg:flex">
                        <a href="{{ route('home') }}" class="transition hover:text-amber-600">Home</a>
                        <a href="{{ route('services.index') }}" class="transition hover:text-amber-600">Services</a>
                        <a href="{{ route('portfolio.index') }}" class="transition hover:text-amber-600">Portfolio</a>
                        <a href="{{ route('contact.index') }}" class="transition hover:text-amber-600">Contact</a>
                        <a href="{{ route('faq') }}" class="transition hover:text-amber-600">FAQ</a>
                    </nav>

                    <div class="flex items-center gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="rounded-full border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-amber-400 hover:text-amber-700">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="rounded-full border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-amber-400 hover:text-amber-700">Login</a>
                        @endauth
                        <a href="{{ route('order.create') }}" class="rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">Place Order</a>
                    </div>
                </div>
            </header>

            @if (session('status'))
                <div class="mx-auto max-w-7xl px-6 pt-6 lg:px-8">
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                        {{ session('status') }}
                    </div>
                </div>
            @endif

            <main>
                {{ $slot }}
            </main>

            <footer class="mt-16 border-t border-slate-200 bg-[linear-gradient(180deg,#ffffff_0%,#f8fafc_100%)]">
                <div class="mx-auto grid max-w-7xl gap-10 px-6 py-12 lg:grid-cols-4 lg:px-8">
                    <div class="lg:col-span-2">
                        <h2 class="text-xl font-semibold text-slate-900">Professional Embroidery Digitizing Services</h2>
                        <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-500">Reliable embroidery digitizing, vector conversion, and production-ready files for apparel brands, embroidery shops, and promotional product businesses.</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold uppercase tracking-[0.25em] text-amber-600">Company</h3>
                        <div class="mt-4 space-y-3 text-sm text-slate-500">
                            <a class="block hover:text-amber-700" href="{{ route('about') }}">About</a>
                            <a class="block hover:text-amber-700" href="{{ route('faq') }}">FAQ</a>
                            <a class="block hover:text-amber-700" href="{{ route('contact.index') }}">Contact</a>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold uppercase tracking-[0.25em] text-amber-600">Legal</h3>
                        <div class="mt-4 space-y-3 text-sm text-slate-500">
                            <a class="block hover:text-amber-700" href="{{ route('privacy') }}">Privacy Policy</a>
                            <a class="block hover:text-amber-700" href="{{ route('terms') }}">Terms</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
