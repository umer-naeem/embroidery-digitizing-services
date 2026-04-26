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
    <body class="bg-[linear-gradient(180deg,#f1f5f9_0%,#e8e4df_35%,#f8fafc_70%,#eef2f7_100%)] text-slate-800 antialiased">
        <div class="relative overflow-x-hidden">
            <div class="pointer-events-none absolute inset-x-0 top-0 -z-10 min-h-screen bg-[radial-gradient(ellipse_90%_50%_at_50%_-5%,rgba(251,191,36,0.09),transparent_50%),radial-gradient(ellipse_70%_45%_at_100%_15%,rgba(99,102,241,0.1),transparent_45%),radial-gradient(ellipse_60%_50%_at_0%_40%,rgba(148,163,184,0.2),transparent_50%)]"></div>

            <header class="sticky top-0 z-40 border-b border-amber-500/20 bg-gradient-to-r from-slate-900 via-slate-900 to-slate-950 shadow-lg shadow-slate-950/40 backdrop-blur-xl">
                <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_70%_120%_at_0%_0%,rgba(251,191,36,0.08),transparent_45%),radial-gradient(ellipse_50%_100%_at_100%_0%,rgba(99,102,241,0.08),transparent_40%)]"></div>
                <div class="pointer-events-none absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-transparent via-amber-400/35 to-transparent"></div>

                <div class="relative mx-auto flex max-w-7xl items-center justify-between gap-4 px-6 py-3.5 lg:px-8 lg:py-4">
                    <a href="{{ route('home') }}" class="group flex shrink-0 items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-400 to-amber-600 text-lg font-black text-slate-900 shadow-md shadow-amber-900/40 ring-1 ring-amber-300/30 transition group-hover:shadow-lg group-hover:shadow-amber-500/25">ED</span>
                        <span class="hidden min-[380px]:block">
                            <span class="block text-[10px] font-bold uppercase tracking-[0.32em] text-amber-400/95">Embroidery</span>
                            <span class="block text-xs font-semibold leading-tight text-white">Digitizing Services</span>
                        </span>
                    </a>

                    <nav class="hidden items-center gap-0.5 rounded-full border border-white/10 bg-black/20 px-1 py-1 text-sm font-semibold text-slate-300 backdrop-blur-sm lg:flex" aria-label="Main">
                        <a href="{{ route('home') }}" class="rounded-full px-3.5 py-2 transition hover:bg-white/10 hover:text-amber-200">Home</a>
                        <a href="{{ route('services.index') }}" class="rounded-full px-3.5 py-2 transition hover:bg-white/10 hover:text-amber-200">Services</a>
                        <a href="{{ route('portfolio.index') }}" class="rounded-full px-3.5 py-2 transition hover:bg-white/10 hover:text-amber-200">Portfolio</a>
                        <a href="{{ route('quote.create') }}" class="rounded-full px-3.5 py-2 transition hover:bg-white/10 hover:text-amber-200">Get a quote</a>
                        <a href="{{ route('contact.index') }}" class="rounded-full px-3.5 py-2 transition hover:bg-white/10 hover:text-amber-200">Contact</a>
                        <a href="{{ route('faq') }}" class="rounded-full px-3.5 py-2 transition hover:bg-white/10 hover:text-amber-200">FAQ</a>
                    </nav>

                    <div class="flex max-w-[100vw-5rem] shrink-0 flex-wrap items-center justify-end gap-2 sm:max-w-none sm:gap-2.5">
                        @auth
                            <a href="{{ route('dashboard') }}" class="rounded-full border border-white/20 bg-white/5 px-3 py-2 text-xs font-bold text-white shadow-sm backdrop-blur transition hover:border-amber-400/40 hover:bg-white/10 sm:px-4 sm:text-sm">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="rounded-full border border-white/20 bg-white/5 px-3 py-2 text-xs font-bold text-white backdrop-blur transition hover:border-amber-400/40 hover:bg-white/10 sm:px-4 sm:text-sm">Login</a>
                            <a href="{{ route('register') }}" class="inline-flex rounded-full border border-white/20 bg-white/5 px-3 py-2 text-xs font-bold text-white backdrop-blur transition hover:border-amber-400/40 hover:bg-white/10 sm:px-4 sm:text-sm">Register</a>
                        @endauth
                        <a href="{{ route('order.create') }}" class="rounded-full bg-gradient-to-r from-amber-500 to-amber-600 px-3 py-2 text-xs font-black text-slate-900 shadow-md shadow-amber-900/30 ring-1 ring-amber-300/40 transition hover:from-amber-400 hover:to-amber-500 sm:px-5 sm:text-sm">Place Order</a>
                    </div>
                </div>
            </header>

            @if (session('status'))
                <div class="mx-auto max-w-7xl px-6 pt-6 lg:px-8">
                    <div class="rounded-2xl border border-emerald-700/20 bg-emerald-100/70 px-4 py-3 text-sm text-emerald-900">
                        {{ session('status') }}
                    </div>
                </div>
            @endif

            <main>
                {{ $slot }}
            </main>

            <footer class="relative mt-24 overflow-hidden border-t border-amber-500/25 bg-gradient-to-b from-slate-900 via-slate-900 to-slate-950 text-slate-300">
                <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_80%_60%_at_20%_0%,rgba(251,191,36,0.12),transparent_50%),radial-gradient(ellipse_60%_50%_at_100%_100%,rgba(99,102,241,0.1),transparent_45%)]"></div>
                <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-amber-400/40 to-transparent"></div>

                <div class="relative mx-auto max-w-7xl px-6 py-14 lg:px-8 lg:py-16">
                    <div class="grid gap-12 lg:grid-cols-12 lg:gap-10">
                        <div class="lg:col-span-5">
                            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-400 to-amber-600 text-lg font-black text-slate-900 shadow-lg shadow-amber-900/30">ED</span>
                                <span>
                                    <span class="block text-xs font-bold uppercase tracking-[0.35em] text-amber-400/95">Embroidery</span>
                                    <span class="block text-sm font-semibold text-white">Digitizing Services</span>
                                </span>
                            </a>
                            <p class="mt-6 text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Professional Embroidery Digitizing Services</p>
                            <h2 class="mt-2 text-2xl font-black leading-tight tracking-tight text-white sm:text-3xl">Production-ready files. Human digitizing. Fast turnaround.</h2>
                            <p class="mt-4 max-w-md text-sm leading-relaxed text-slate-400">DST, PES, EMB, EXP, and more—tuned for your fabric, frame, and machine so your shop can sew with confidence.</p>
                            <div class="mt-8 flex flex-wrap gap-3">
                                <a href="{{ route('order.create') }}" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-amber-500 to-amber-600 px-6 py-2.5 text-sm font-bold text-slate-900 shadow-lg shadow-amber-900/25 transition hover:from-amber-400 hover:to-amber-500">Place order</a>
                                <a href="{{ route('quote.create') }}" class="inline-flex items-center justify-center rounded-full border border-white/20 bg-white/5 px-6 py-2.5 text-sm font-bold text-white backdrop-blur transition hover:border-amber-400/40 hover:bg-white/10">Get a quote</a>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-10 sm:grid-cols-3 lg:col-span-7 lg:grid-cols-3">
                            <div>
                                <h3 class="text-[11px] font-bold uppercase tracking-[0.28em] text-amber-400/90">Services</h3>
                                <ul class="mt-5 space-y-3 text-sm font-medium">
                                    <li><a class="text-slate-400 transition hover:text-amber-300" href="{{ route('services.index') }}">All services</a></li>
                                    <li><a class="text-slate-400 transition hover:text-amber-300" href="{{ route('portfolio.index') }}">Portfolio</a></li>
                                    <li><a class="text-slate-400 transition hover:text-amber-300" href="{{ route('quote.create') }}">Request quote</a></li>
                                </ul>
                            </div>
                            <div>
                                <h3 class="text-[11px] font-bold uppercase tracking-[0.28em] text-amber-400/90">Company</h3>
                                <ul class="mt-5 space-y-3 text-sm font-medium">
                                    <li><a class="text-slate-400 transition hover:text-amber-300" href="{{ route('about') }}">About</a></li>
                                    <li><a class="text-slate-400 transition hover:text-amber-300" href="{{ route('faq') }}">FAQ</a></li>
                                    <li><a class="text-slate-400 transition hover:text-amber-300" href="{{ route('contact.index') }}">Contact</a></li>
                                </ul>
                            </div>
                            <div class="col-span-2 sm:col-span-1">
                                <h3 class="text-[11px] font-bold uppercase tracking-[0.28em] text-amber-400/90">Legal</h3>
                                <ul class="mt-5 space-y-3 text-sm font-medium">
                                    <li><a class="text-slate-400 transition hover:text-amber-300" href="{{ route('privacy') }}">Privacy Policy</a></li>
                                    <li><a class="text-slate-400 transition hover:text-amber-300" href="{{ route('terms') }}">Terms of service</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative border-t border-white/10 bg-black/25">
                    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-6 py-6 text-xs text-slate-500 sm:flex-row lg:px-8">
                        <p>&copy; {{ date('Y') }} {{ config('app.name', 'Embroidery Digitizing Services') }}. All rights reserved.</p>
                        <p class="text-center text-slate-600 sm:text-end">Crafted for embroidery shops &amp; apparel brands worldwide.</p>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
