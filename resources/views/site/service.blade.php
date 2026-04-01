<x-layouts.marketing :title="$service['name']" :meta-description="$service['summary']">
    <section class="mx-auto max-w-7xl px-6 py-20 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-[1.1fr_.9fr]">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-amber-600">Service Details</p>
                <h1 class="mt-4 text-5xl font-black tracking-tight text-slate-900">{{ $service['name'] }}</h1>
                <p class="mt-6 max-w-3xl text-lg leading-8 text-slate-600">{{ $service['description'] }}</p>

                <div class="mt-10 rounded-3xl border border-slate-200 bg-white p-8 shadow-lg shadow-slate-200/60">
                    <h2 class="text-2xl font-semibold text-slate-900">Features</h2>
                    <ul class="mt-6 space-y-4 text-sm text-slate-600">
                        @foreach ($service['features'] as $feature)
                            <li class="flex gap-3">
                                <span class="mt-2 h-2 w-2 rounded-full bg-amber-500"></span>
                                <span>{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="space-y-6">
                <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-lg shadow-slate-200/60">
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-amber-600">Pricing</p>
                    <p class="mt-4 text-5xl font-black text-slate-900">${{ $service['price'] }}</p>
                    <p class="mt-2 text-sm text-slate-500">Starting price. Final quote depends on complexity, size, and turnaround.</p>
                    <a href="{{ route('order.create', ['service' => $serviceSlug]) }}" class="mt-8 inline-flex rounded-full bg-slate-900 px-6 py-3 font-semibold text-white transition hover:bg-slate-800">Place Order</a>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-lg shadow-slate-200/60">
                    <h2 class="text-2xl font-semibold text-slate-900">Sample Images</h2>
                    <div class="mt-6 grid gap-4 sm:grid-cols-3">
                        @foreach ($service['samples'] as $sample)
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <div class="flex h-32 items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-white text-center text-sm font-medium text-slate-600">{{ $sample }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.marketing>
