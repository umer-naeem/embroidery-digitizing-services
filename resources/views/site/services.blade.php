<x-layouts.marketing title="Services">
    <section class="mx-auto max-w-7xl px-6 py-20 lg:px-8">
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-amber-600">Embroidery Services</p>
        <h1 class="mt-4 text-5xl font-black tracking-tight text-slate-900">Professional digitizing solutions for every embroidery job</h1>
        <p class="mt-6 max-w-3xl text-lg leading-8 text-slate-600">Explore our specialized services for logos, caps, 3D puff, patches, jacket backs, left chest embroidery, and vector conversion.</p>

        <div class="mt-12 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($services as $slug => $service)
                <div class="rounded-3xl border border-slate-200 bg-[linear-gradient(180deg,#ffffff_0%,#f8fafc_100%)] p-8 shadow-lg shadow-slate-200/60">
                    <p class="text-2xl font-semibold text-slate-900">{{ $service['name'] }}</p>
                    <p class="mt-4 text-sm leading-7 text-slate-500">{{ $service['description'] }}</p>
                    <ul class="mt-6 space-y-3 text-sm text-slate-600">
                        @foreach ($service['features'] as $feature)
                            <li class="flex gap-3">
                                <span class="mt-2 h-2 w-2 rounded-full bg-amber-500"></span>
                                <span>{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-8 flex items-center justify-between">
                        <span class="text-sm font-semibold text-amber-700">Starting at ${{ $service['price'] }}</span>
                        <a href="{{ route('services.show', $slug) }}" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-amber-400 hover:text-amber-700">View Details</a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</x-layouts.marketing>
