<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Pricing catalog</h2>
            <p class="mt-1 text-sm text-slate-500">Manage optional add-on services and baseline pricing used for internal estimates.</p>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-6xl space-y-10 px-6 lg:px-8">
            <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/60">
                <h3 class="text-lg font-semibold text-slate-900">Add service</h3>
                <form method="POST" action="{{ route('admin.catalog-services.store') }}" class="mt-4 grid gap-4 md:grid-cols-2">
                    @csrf
                    <div>
                        <label class="text-sm font-semibold text-slate-900" for="name">Name</label>
                        <input id="name" name="name" type="text" class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-2 text-sm" required>
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-slate-900" for="slug">Slug (optional)</label>
                        <input id="slug" name="slug" type="text" class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-2 text-sm" placeholder="auto-generated">
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-slate-900" for="base_price">Base price</label>
                        <input id="base_price" name="base_price" type="number" step="0.01" min="0" class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-2 text-sm" required>
                    </div>
                    <div class="flex items-end">
                        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                            <input type="hidden" name="active" value="0">
                            <input type="checkbox" name="active" value="1" class="rounded border-slate-300 text-amber-600 focus:ring-amber-500" checked>
                            Active
                        </label>
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-semibold text-slate-900" for="description">Description</label>
                        <textarea id="description" name="description" rows="3" class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-2 text-sm"></textarea>
                    </div>
                    <div class="md:col-span-2">
                        <button class="rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white hover:bg-slate-800">Create</button>
                    </div>
                </form>
            </div>

            <div class="space-y-4">
                @foreach ($services as $service)
                    <div class="flex flex-col gap-4 rounded-[2rem] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/60 lg:flex-row lg:items-start lg:justify-between">
                        <form method="POST" action="{{ route('admin.catalog-services.update', $service) }}" class="min-w-0 flex-1 space-y-4">
                            @csrf
                            @method('PATCH')
                            <div class="grid gap-4 md:grid-cols-4">
                                <div>
                                    <label class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Name</label>
                                    <input name="name" type="text" value="{{ $service->name }}" class="mt-2 w-full rounded-2xl border border-slate-300 px-3 py-2 text-sm" required>
                                </div>
                                <div>
                                    <label class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Slug</label>
                                    <input name="slug" type="text" value="{{ $service->slug }}" class="mt-2 w-full rounded-2xl border border-slate-300 px-3 py-2 text-sm" required>
                                </div>
                                <div>
                                    <label class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Base price</label>
                                    <input name="base_price" type="number" step="0.01" min="0" value="{{ $service->base_price }}" class="mt-2 w-full rounded-2xl border border-slate-300 px-3 py-2 text-sm" required>
                                </div>
                                <div class="flex items-end">
                                    <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                                        <input type="hidden" name="active" value="0">
                                        <input type="checkbox" name="active" value="1" class="rounded border-slate-300 text-amber-600 focus:ring-amber-500" @checked($service->active)>
                                        Active
                                    </label>
                                </div>
                                <div class="md:col-span-4">
                                    <label class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Description</label>
                                    <textarea name="description" rows="2" class="mt-2 w-full rounded-2xl border border-slate-300 px-3 py-2 text-sm">{{ $service->description }}</textarea>
                                </div>
                            </div>
                            <button type="submit" class="rounded-full bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800">Save</button>
                        </form>
                        <form method="POST" action="{{ route('admin.catalog-services.destroy', $service) }}" onsubmit="return confirm('Delete this service?');" class="shrink-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-full border border-rose-200 px-4 py-2 text-xs font-semibold text-rose-700 hover:border-rose-400">Delete</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
