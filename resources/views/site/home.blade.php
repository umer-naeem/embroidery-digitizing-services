<x-layouts.marketing title="Home">
    <section class="mx-auto max-w-7xl px-6 py-20 lg:px-8 lg:py-28">
        <div class="grid gap-14 lg:grid-cols-[1.2fr_.8fr] lg:items-center">
            <div>
                <span class="inline-flex rounded-full border border-amber-200 bg-gradient-to-r from-amber-50 to-orange-50 px-4 py-2 text-xs font-semibold uppercase tracking-[0.3em] text-amber-700">Fast turnaround. Clean files. Reliable support.</span>
                <h1 class="mt-8 max-w-4xl text-5xl font-black tracking-tight text-slate-900 lg:text-7xl">Professional Embroidery Digitizing Services</h1>
                <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-600">Production-ready embroidery digitizing for logos, caps, patches, 3D puff, left chest designs, jacket backs, and vector conversion.</p>
                <div class="mt-10 flex flex-wrap gap-4">
                    <a href="{{ route('contact.index') }}" class="rounded-full bg-slate-900 px-6 py-3 font-semibold text-white transition hover:bg-slate-800">Get Quote</a>
                    <a href="{{ route('order.create') }}" class="rounded-full border border-slate-300 bg-white px-6 py-3 font-semibold text-slate-700 transition hover:border-amber-400 hover:text-amber-700">Place Order</a>
                    <a href="{{ route('order.create') }}#design-upload" class="rounded-full border border-slate-300 bg-white px-6 py-3 font-semibold text-slate-700 transition hover:border-amber-400 hover:text-amber-700">Upload Design</a>
                </div>
            </div>

            <div class="grid gap-5">
                <div class="rounded-3xl border border-slate-200 bg-[linear-gradient(135deg,#0f172a_0%,#1e3a8a_100%)] p-6 shadow-2xl shadow-blue-200/50">
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-amber-600">Why choose us</p>
                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        @foreach ([
                            'Fast delivery',
                            '24/7 support',
                            'Affordable pricing',
                            'Unlimited revisions',
                        ] as $benefit)
                            <div class="rounded-2xl border border-white/10 bg-white/10 p-5 text-sm font-medium text-white backdrop-blur">{{ $benefit }}</div>
                        @endforeach
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-3">
                    @foreach ([['12h', 'Average turnaround'], ['3000+', 'Completed designs'], ['98%', 'Repeat clients']] as [$value, $label])
                        <div class="rounded-3xl border border-slate-200 bg-[linear-gradient(180deg,#ffffff_0%,#f8fafc_100%)] p-6 shadow-lg shadow-slate-200/60">
                            <p class="text-3xl font-bold text-slate-900">{{ $value }}</p>
                            <p class="mt-2 text-sm text-slate-500">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 py-8 lg:px-8">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-amber-600">Services Overview</p>
                <h2 class="mt-3 text-3xl font-bold text-slate-900">Digitizing services built for real production</h2>
            </div>
            <a href="{{ route('services.index') }}" class="hidden text-sm font-semibold text-amber-700 lg:inline">View all services</a>
        </div>

        <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($services as $slug => $service)
                <a href="{{ route('services.show', $slug) }}" class="rounded-3xl border border-slate-200 bg-[linear-gradient(180deg,#ffffff_0%,#fffaf3_100%)] p-6 shadow-lg shadow-slate-200/60 transition hover:-translate-y-1 hover:border-amber-300">
                    <p class="text-xl font-semibold text-slate-900">{{ $service['name'] }}</p>
                    <p class="mt-3 text-sm leading-7 text-slate-500">{{ $service['summary'] }}</p>
                    <p class="mt-4 text-sm font-semibold text-amber-700">Starting at ${{ $service['price'] }}</p>
                </a>
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 py-20 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-[.7fr_1.3fr]">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-amber-600">How It Works</p>
                <h2 class="mt-3 text-3xl font-bold text-slate-900">Simple 4-step workflow</h2>
            </div>
            <div class="grid gap-6 md:grid-cols-2">
                @foreach ([
                    ['01', 'Upload Design', 'Send your artwork, sketch, image, or existing embroidery file.'],
                    ['02', 'Get Quote', 'We review complexity, confirm pricing, and share turnaround.'],
                    ['03', 'Digitizing Process', 'Your file is manually digitized for clean machine output.'],
                    ['04', 'Delivery', 'Receive the final embroidery file in the required machine format.'],
                ] as [$step, $title, $text])
                    <div class="rounded-3xl border border-slate-200 bg-[linear-gradient(180deg,#ffffff_0%,#eff6ff_100%)] p-6 shadow-lg shadow-blue-100/50">
                        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-amber-700">{{ $step }}</p>
                        <h3 class="mt-4 text-xl font-semibold text-slate-900">{{ $title }}</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-500">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 py-8 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-3">
            @foreach ([
                ['Starter Jobs', 'From $10', 'Basic vector conversion and simple left chest designs.'],
                ['Business Logos', 'From $15', 'Professional logo digitizing for uniforms and branded apparel.'],
                ['Complex Embroidery', 'From $20', '3D puff, cap work, patch files, and detailed artwork.'],
            ] as [$title, $price, $copy])
                <div class="rounded-3xl border border-slate-200 bg-[linear-gradient(180deg,#ffffff_0%,#f8fafc_100%)] p-8 shadow-lg shadow-slate-200/60">
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-amber-600">Pricing Preview</p>
                    <h3 class="mt-4 text-2xl font-semibold text-slate-900">{{ $title }}</h3>
                    <p class="mt-3 text-4xl font-black text-slate-900">{{ $price }}</p>
                    <p class="mt-4 text-sm leading-7 text-slate-500">{{ $copy }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 py-20 lg:px-8">
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-amber-600">Customer Testimonials</p>
        <div class="mt-8 grid gap-6 lg:grid-cols-3">
            @foreach ($testimonials as $testimonial)
                <div class="rounded-3xl border border-slate-200 bg-[linear-gradient(180deg,#ffffff_0%,#fffaf3_100%)] p-8 shadow-lg shadow-amber-100/50">
                    <p class="text-base leading-8 text-slate-600">"{{ $testimonial['quote'] }}"</p>
                    <p class="mt-6 font-semibold text-slate-900">{{ $testimonial['name'] }}</p>
                    <p class="text-sm text-slate-500">{{ $testimonial['role'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 py-8 lg:px-8">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-amber-600">Portfolio Slider</p>
                <h2 class="mt-3 text-3xl font-bold text-slate-900">Before and after embroidery samples</h2>
            </div>
            <a href="{{ route('portfolio.index') }}" class="hidden text-sm font-semibold text-amber-700 lg:inline">See full portfolio</a>
        </div>

        <div class="mt-8 flex gap-6 overflow-x-auto pb-3">
            @foreach ($featuredPortfolio as $item)
                <div class="min-w-[20rem] rounded-3xl border border-slate-200 bg-[linear-gradient(180deg,#ffffff_0%,#f8fafc_100%)] p-5 shadow-lg shadow-slate-200/60">
                    <p class="text-lg font-semibold text-slate-900">{{ $item->title }}</p>
                    <p class="mt-1 text-sm text-slate-500">{{ $item->category }}</p>
                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-rose-500">Before</p>
                            <div class="mt-4 flex h-32 items-center justify-center rounded-2xl bg-white text-center text-sm font-medium text-slate-500">{{ $item->before_image_label }}</div>
                        </div>
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-emerald-500">After</p>
                            <div class="mt-4 flex h-32 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-50 to-stone-100 text-center text-sm font-medium text-slate-700">{{ $item->after_image_label }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 py-20 lg:px-8">
        <div class="rounded-[2rem] border border-slate-200 bg-[linear-gradient(135deg,#0f172a_0%,#1d4ed8_55%,#d4a017_140%)] px-8 py-12 lg:flex lg:items-center lg:justify-between shadow-2xl shadow-blue-200/50">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-amber-700">Ready to start?</p>
                <h2 class="mt-4 text-3xl font-bold text-white">Send your design and get a quote today</h2>
                <p class="mt-4 max-w-2xl text-sm leading-7 text-white/90">Whether you need left chest logos, 3D puff caps, patches, or vector conversion, we can help you move from artwork to clean embroidery files quickly.</p>
            </div>
            <div class="mt-8 flex flex-wrap gap-4 lg:mt-0">
                <a href="{{ route('contact.index') }}" class="rounded-full bg-white px-6 py-3 font-semibold text-slate-900 transition hover:bg-amber-50">Get Quote</a>
                <a href="{{ route('order.create') }}" class="rounded-full border border-white/30 bg-white/10 px-6 py-3 font-semibold text-white transition hover:border-amber-300 hover:bg-white/15">Place Order</a>
            </div>
        </div>
    </section>
</x-layouts.marketing>
