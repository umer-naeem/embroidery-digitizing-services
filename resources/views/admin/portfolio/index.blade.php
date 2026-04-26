<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Portfolio items</h2>
            <p class="mt-1 text-sm text-slate-500">Update copy and ordering for the public portfolio grid.</p>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-5xl space-y-4 px-6 lg:px-8">
            @foreach ($items as $item)
                <div class="flex flex-wrap items-center justify-between gap-4 rounded-[2rem] border border-slate-200 bg-white p-5 shadow-lg shadow-slate-200/60">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.25em] text-amber-600">{{ $item->category }}</p>
                        <h3 class="mt-2 text-lg font-semibold text-slate-900">{{ $item->title }}</h3>
                        <p class="text-xs text-slate-500">Sort #{{ $item->sort_order }} · {{ $item->is_featured ? 'Featured' : 'Standard' }}</p>
                    </div>
                    <a href="{{ route('admin.portfolio.edit', $item) }}" class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Edit</a>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
