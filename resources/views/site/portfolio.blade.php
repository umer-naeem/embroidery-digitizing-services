<x-layouts.marketing title="Portfolio">
    <section class="mx-auto max-w-7xl px-6 py-20 lg:px-8">
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-amber-600">Portfolio</p>
        <h1 class="mt-4 text-5xl font-black tracking-tight text-slate-900">Before and after embroidery samples</h1>
        <p class="mt-6 max-w-3xl text-lg leading-8 text-slate-600">Browse sample transformations across logos, caps, patches, and 3D puff embroidery projects.</p>

        <div class="mt-8 flex flex-wrap gap-3">
            @foreach ($categories as $category)
                <span class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm text-slate-600">{{ $category }}</span>
            @endforeach
        </div>

        <div class="mt-10 grid gap-6 lg:grid-cols-2">
            @foreach ($portfolioItems as $item)
                <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/60">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 class="text-2xl font-semibold text-slate-900">{{ $item->title }}</h2>
                            <p class="mt-2 text-sm text-slate-500">{{ $item->category }}</p>
                        </div>
                    </div>
                    <p class="mt-4 text-sm leading-7 text-slate-500">{{ $item->description }}</p>
                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-rose-500">Before</p>
                            <div class="mt-4 flex h-44 items-center justify-center rounded-2xl bg-white text-center text-sm font-medium text-slate-500">{{ $item->before_image_label }}</div>
                        </div>
                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-emerald-500">After</p>
                            <div class="mt-4 flex h-44 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-50 to-stone-100 text-center text-sm font-medium text-slate-700">{{ $item->after_image_label }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</x-layouts.marketing>
