<x-layouts.marketing title="Home">
    {{-- Hero --}}
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -left-32 top-0 h-[42rem] w-[42rem] rounded-full bg-[radial-gradient(circle,rgba(251,191,36,0.22)_0%,transparent_65%)] blur-2xl"></div>
            <div class="absolute -right-20 top-24 h-[36rem] w-[36rem] rounded-full bg-[radial-gradient(circle,rgba(99,102,241,0.2)_0%,transparent_60%)] blur-2xl"></div>
            <div class="absolute bottom-0 left-1/2 h-64 w-[120%] -translate-x-1/2 bg-[radial-gradient(ellipse_at_center,rgba(15,23,42,0.06)_0%,transparent_70%)]"></div>
            <svg class="absolute inset-0 mx-auto h-full w-full max-w-7xl opacity-[0.35]" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <defs>
                    <pattern id="home-grid" width="48" height="48" patternUnits="userSpaceOnUse">
                        <path d="M48 0H0V48" fill="none" stroke="currentColor" stroke-width="0.5" class="text-slate-400/25" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#home-grid)" />
            </svg>
        </div>

        <div class="relative mx-auto max-w-7xl px-6 pb-20 pt-16 lg:px-8 lg:pb-28 lg:pt-24">
            <div class="grid items-center gap-16 lg:grid-cols-[1.15fr_0.85fr]">
                <div class="rounded-[2rem] border border-slate-200/90 bg-gradient-to-br from-white via-stone-50 to-slate-100/90 p-8 shadow-lg shadow-slate-300/40 ring-1 ring-white/60 lg:p-10">
                    <div class="inline-flex items-center gap-3 rounded-full border border-slate-200 bg-gradient-to-r from-slate-100 to-stone-100 px-4 py-2 shadow-sm">
                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-amber-400 opacity-60"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-amber-500"></span>
                        </span>
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-slate-800">Digitizing · Vector · Rush ready</span>
                    </div>

                    <h1 class="mt-8 max-w-[18ch] text-5xl font-black leading-[1.05] tracking-tight text-slate-900 sm:text-6xl lg:text-7xl">
                        Stitch-perfect
                        <span class="bg-gradient-to-r from-amber-600 via-amber-500 to-amber-600 bg-clip-text text-transparent">embroidery</span>
                        files for your brand
                    </h1>
                    <p class="mt-8 max-w-xl text-lg leading-relaxed text-slate-600 lg:text-xl">
                        Production-ready digitizing for logos, caps, patches, 3D puff, and jacket backs—crafted manually so your machines run clean, every time.
                    </p>

                    <div class="mt-10 flex flex-wrap items-center gap-4">
                        <a href="{{ route('order.create') }}" class="group inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-slate-900 to-slate-800 px-8 py-4 text-sm font-bold text-white shadow-xl shadow-slate-900/25 ring-1 ring-white/10 transition hover:from-slate-800 hover:to-slate-900 hover:shadow-2xl hover:shadow-amber-900/20">
                            Start an order
                            <svg class="h-4 w-4 transition group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                        <a href="{{ route('quote.create') }}" class="inline-flex items-center justify-center rounded-full border-2 border-slate-300 bg-white px-7 py-3.5 text-sm font-bold text-slate-800 shadow-md shadow-slate-200/60 transition hover:border-amber-400/70 hover:text-amber-900">
                            Free quote
                        </a>
                        <a href="{{ route('portfolio.index') }}" class="text-sm font-semibold text-slate-600 underline-offset-4 transition hover:text-amber-700 hover:underline">
                            View portfolio
                        </a>
                    </div>

                    <dl class="mt-14 grid grid-cols-2 gap-6 border-t border-slate-200/90 pt-10 sm:grid-cols-4 sm:gap-8">
                        @foreach ([['24h', 'Typical delivery'], ['DST +', 'Machine formats'], ['∞', 'Workable revisions'], ['100%', 'Human digitizing']] as [$k, $v])
                            <div>
                                <dt class="text-2xl font-black tabular-nums text-slate-900 sm:text-3xl">{{ $k }}</dt>
                                <dd class="mt-1 text-xs font-medium uppercase tracking-wider text-stone-600">{{ $v }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                <div class="relative">
                    <div class="absolute -inset-4 rounded-[2rem] bg-gradient-to-br from-indigo-400/15 via-slate-400/10 to-amber-400/10 blur-2xl lg:-inset-6"></div>
                    <div class="relative overflow-hidden rounded-[2rem] border border-white/60 bg-gradient-to-br from-slate-900 via-slate-900 to-indigo-950 p-1 shadow-2xl shadow-slate-900/40 ring-1 ring-slate-900/5">
                        <div class="rounded-[1.85rem] bg-[linear-gradient(145deg,rgba(255,255,255,0.08)_0%,transparent_45%)] p-8 sm:p-10">
                            <p class="text-xs font-bold uppercase tracking-[0.35em] text-amber-400/90">Why studios choose us</p>
                            <ul class="mt-8 space-y-4">
                                @foreach ([
                                    'Manual pathing—not auto-traced noise',
                                    'Density tuned for fabric & garment type',
                                    'Clear sequencing for fewer thread breaks',
                                    'Formats: DST, PES, EMB, EXP & more',
                                ] as $line)
                                    <li class="flex gap-3 text-sm font-medium leading-relaxed text-white/95">
                                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-amber-500/20 text-amber-300">
                                            <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                        </span>
                                        {{ $line }}
                                    </li>
                                @endforeach
                            </ul>
                            <div class="mt-10 grid grid-cols-3 gap-3 rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur-sm">
                                @foreach ([['12h', 'Avg. turn'], ['3k+', 'Files'], ['98%', 'Return']] as [$n, $l])
                                    <div class="text-center">
                                        <p class="text-xl font-black text-white sm:text-2xl">{{ $n }}</p>
                                        <p class="mt-1 text-[10px] font-semibold uppercase tracking-wider text-white/50">{{ $l }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Services --}}
    <section class="relative py-16 lg:py-24">
        <div class="absolute inset-0 -z-0 bg-gradient-to-b from-slate-100/95 via-stone-50 to-slate-100/90"></div>
        <div class="relative mx-auto max-w-7xl px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
            <div class="max-w-2xl">
                <p class="text-xs font-bold uppercase tracking-[0.35em] text-amber-700">Services</p>
                <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">Built for real production floors</h2>
                <p class="mt-4 text-base leading-relaxed text-slate-600">Every package is optimized for the garment, frame, and machine you run—not generic one-size-fits-all fills.</p>
            </div>
            <a href="{{ route('services.index') }}" class="inline-flex shrink-0 items-center gap-2 self-start rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-bold text-slate-800 shadow-sm transition hover:border-amber-400/50 hover:text-amber-800 sm:self-auto">
                All services
                <svg class="h-4 w-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="mt-12 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($services as $slug => $service)
                <a href="{{ route('services.show', $slug) }}" class="group relative flex flex-col overflow-hidden rounded-3xl border border-slate-200/90 bg-white p-6 shadow-md shadow-slate-200/50 transition duration-300 hover:-translate-y-1 hover:border-amber-400/50 hover:shadow-lg hover:shadow-slate-300/60">
                    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-amber-500 to-amber-600 opacity-0 transition group-hover:opacity-100"></div>
                    <p class="text-lg font-bold text-slate-900 group-hover:text-slate-950">{{ $service['name'] }}</p>
                    <p class="mt-3 flex-1 text-sm leading-relaxed text-slate-600">{{ $service['summary'] }}</p>
                    <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4">
                        <span class="text-sm font-black text-amber-700">From ${{ $service['price'] }}</span>
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400 transition group-hover:text-amber-700">Explore →</span>
                    </div>
                </a>
            @endforeach
        </div>
        </div>
    </section>

    {{-- How it works --}}
    <section class="relative overflow-hidden bg-gradient-to-b from-slate-900 via-slate-900 to-indigo-950 py-20 text-white lg:py-28">
        <div class="pointer-events-none absolute inset-0 opacity-40">
            <div class="absolute left-1/4 top-0 h-96 w-96 rounded-full bg-amber-500/12 blur-3xl"></div>
            <div class="absolute bottom-0 right-0 h-80 w-80 rounded-full bg-indigo-500/25 blur-3xl"></div>
        </div>
        <div class="relative mx-auto max-w-7xl px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-xs font-bold uppercase tracking-[0.35em] text-amber-400">How it works</p>
                <h2 class="mt-3 text-3xl font-black tracking-tight sm:text-4xl">From artwork to needle-ready file</h2>
                <p class="mt-4 text-base leading-relaxed text-white/70">A straightforward flow so you always know where your project stands.</p>
            </div>

            <div class="mt-14 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['01', 'Upload', 'Artwork, photo, sketch, or existing stitch file—we review what you send.'],
                    ['02', 'Quote', 'Clear pricing and turnaround based on complexity and garment.'],
                    ['03', 'Digitize', 'Manual digitizing with underlay, pull, and sequencing tuned for your run.'],
                    ['04', 'Deliver', 'Native formats plus previews so your team can sew with confidence.'],
                ] as [$num, $title, $text])
                    <div class="relative rounded-3xl border border-white/10 bg-white/[0.06] p-7 backdrop-blur-md transition hover:border-sky-400/25 hover:bg-white/[0.1]">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-slate-100 to-slate-300 text-lg font-black text-slate-900 shadow-lg shadow-slate-900/20">{{ $num }}</span>
                        <h3 class="mt-5 text-lg font-bold">{{ $title }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-white/75">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Pricing preview --}}
    <section class="relative py-16 lg:py-24">
        <div class="absolute inset-0 -z-0 bg-gradient-to-b from-white via-slate-50 to-slate-100/95"></div>
        <div class="relative mx-auto max-w-7xl px-6 lg:px-8">
        <div class="text-center">
            <p class="text-xs font-bold uppercase tracking-[0.35em] text-amber-700">Pricing</p>
            <h2 class="mx-auto mt-3 max-w-2xl text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">Honest tiers. No surprise fees.</h2>
        </div>
        <div class="mt-12 grid gap-6 lg:grid-cols-3">
            @foreach ([
                ['Starter', 'From $10', 'Simple left chest & light vector prep.', false],
                ['Studio favorite', 'From $15', 'Logo digitizing for uniforms, polos, and merch.', true],
                ['Complex work', 'From $20', '3D puff, caps, patches, jacket backs.', false],
            ] as [$title, $price, $copy, $featured])
                <div @class([
                    'relative flex flex-col rounded-3xl border p-8 shadow-lg transition hover:-translate-y-0.5',
                    'border-amber-400/50 bg-white ring-2 ring-amber-400/20 shadow-amber-900/10' => $featured,
                    'border-slate-200/90 bg-white shadow-slate-200/50 hover:border-slate-300' => ! $featured,
                ])>
                    @if ($featured)
                        <span class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-gradient-to-r from-amber-500 to-amber-600 px-4 py-1 text-[10px] font-black uppercase tracking-widest text-white shadow-md">Most popular</span>
                    @endif
                    <p class="text-xs font-bold uppercase tracking-[0.25em] text-amber-700">{{ $title }}</p>
                    <p class="mt-4 text-4xl font-black text-slate-900">{{ $price }}</p>
                    <p class="mt-4 flex-1 text-sm leading-relaxed text-slate-600">{{ $copy }}</p>
                    <a href="{{ route('quote.create') }}" class="mt-8 inline-flex w-full items-center justify-center rounded-2xl bg-slate-900 py-3.5 text-sm font-bold text-white transition hover:bg-slate-800">Get a quote</a>
                </div>
            @endforeach
        </div>
        </div>
    </section>

    {{-- Testimonials --}}
    <section class="relative py-16 lg:py-20">
        <div class="absolute inset-0 -z-0 bg-gradient-to-b from-slate-100 via-slate-50 to-stone-100"></div>
        <div class="relative mx-auto max-w-7xl px-6 lg:px-8">
        <p class="text-xs font-bold uppercase tracking-[0.35em] text-amber-700">Testimonials</p>
        <h2 class="mt-3 max-w-xl text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">Trusted by shops & brands</h2>
        <div class="mt-12 grid gap-6 lg:grid-cols-3">
            @foreach ($testimonials as $testimonial)
                <blockquote class="relative overflow-hidden rounded-3xl border border-slate-200/90 bg-white p-8 shadow-md shadow-slate-200/40">
                    <div class="text-amber-500" aria-hidden="true">
                        <svg class="h-8 w-8 opacity-80" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                    </div>
                    <p class="mt-4 text-base leading-relaxed text-stone-800">“{{ $testimonial['quote'] }}”</p>
                    <footer class="mt-8 border-t border-slate-100 pt-6">
                        <p class="font-bold text-slate-900">{{ $testimonial['name'] }}</p>
                        <p class="text-sm text-slate-500">{{ $testimonial['role'] }}</p>
                    </footer>
                </blockquote>
            @endforeach
        </div>
        </div>
    </section>

    {{-- Portfolio --}}
    <section class="relative py-16 lg:py-24">
        <div class="absolute inset-0 -z-0 bg-gradient-to-b from-slate-200/70 via-slate-100 to-slate-50"></div>
        <div class="relative mx-auto max-w-7xl px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.35em] text-amber-700">Portfolio</p>
                <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">Before & after highlights</h2>
            </div>
            <a href="{{ route('portfolio.index') }}" class="inline-flex shrink-0 items-center gap-2 self-start rounded-full bg-slate-900 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800 sm:self-auto">
                Full gallery
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        <div class="mt-10 flex snap-x snap-mandatory gap-6 overflow-x-auto pb-4 [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
            @foreach ($featuredPortfolio as $item)
                <article class="min-w-[min(100%,22rem)] shrink-0 snap-center overflow-hidden rounded-3xl border border-slate-200/90 bg-white shadow-lg shadow-slate-300/30 transition hover:shadow-xl hover:shadow-slate-400/25 sm:min-w-[24rem]">
                    <div class="border-b border-slate-100 bg-gradient-to-r from-slate-50 to-slate-100/80 px-6 py-4">
                        <h3 class="text-lg font-bold text-slate-900">{{ $item->title }}</h3>
                        <p class="text-sm font-medium text-amber-700">{{ $item->category }}</p>
                    </div>
                    <div class="grid gap-0 sm:grid-cols-2">
                        <div class="border-b border-slate-100 p-5 sm:border-b-0 sm:border-e sm:border-slate-200">
                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-rose-600">Before</p>
                            <div class="mt-3 flex min-h-[8.5rem] items-center justify-center rounded-2xl border border-dashed border-stone-400/50 bg-stone-300/60 px-3 text-center text-sm font-medium text-stone-700">{{ $item->before_image_label }}</div>
                        </div>
                        <div class="p-5">
                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-emerald-700">After</p>
                            <div class="mt-3 flex min-h-[8.5rem] items-center justify-center rounded-2xl border border-slate-200 bg-gradient-to-br from-slate-50 via-white to-indigo-50/40 px-3 text-center text-sm font-semibold text-slate-800">{{ $item->after_image_label }}</div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="mx-auto max-w-7xl px-6 pb-24 lg:px-8">
        <div class="relative overflow-hidden rounded-[2rem] border border-slate-800/50 bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950 px-8 py-14 shadow-2xl shadow-slate-900/50 lg:px-14 lg:py-16">
            <div class="pointer-events-none absolute -right-20 top-1/2 h-80 w-80 -translate-y-1/2 rounded-full bg-amber-500/25 blur-3xl"></div>
            <div class="pointer-events-none absolute -left-10 bottom-0 h-64 w-64 rounded-full bg-indigo-500/20 blur-3xl"></div>
            <div class="relative flex flex-col gap-10 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-xl">
                    <p class="text-xs font-bold uppercase tracking-[0.35em] text-amber-400">Ready when you are</p>
                    <h2 class="mt-4 text-3xl font-black tracking-tight text-white sm:text-4xl">Let’s turn your artwork into sew-ready files</h2>
                    <p class="mt-4 text-base leading-relaxed text-white/75">Upload today—get a clear quote, realistic timeline, and files your operators will thank you for.</p>
                </div>
                <div class="flex flex-shrink-0 flex-wrap gap-4">
                    <a href="{{ route('contact.index') }}" class="inline-flex items-center justify-center rounded-full bg-white px-8 py-4 text-sm font-bold text-slate-900 shadow-lg transition hover:bg-slate-100">Contact us</a>
                    <a href="{{ route('order.create') }}" class="inline-flex items-center justify-center rounded-full border-2 border-white/25 bg-white/5 px-8 py-4 text-sm font-bold text-white backdrop-blur transition hover:border-amber-400/50 hover:bg-white/10">Place order</a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.marketing>
