<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Edit portfolio item</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $item->title }}</p>
            </div>
            <a href="{{ route('admin.portfolio.index') }}" class="text-sm font-semibold text-amber-700">All items</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-3xl px-6 lg:px-8">
            <form method="POST" action="{{ route('admin.portfolio.update', $item) }}" class="space-y-5 rounded-[2rem] border border-slate-200 bg-white p-8 shadow-lg shadow-slate-200/60">
                @csrf
                @method('PATCH')
                <div>
                    <label class="text-sm font-semibold text-slate-900" for="title">Title</label>
                    <input id="title" name="title" type="text" value="{{ old('title', $item->title) }}" class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm" required>
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-900" for="category">Category</label>
                    <input id="category" name="category" type="text" value="{{ old('category', $item->category) }}" class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm" required>
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-900" for="before_image_label">Before label</label>
                    <input id="before_image_label" name="before_image_label" type="text" value="{{ old('before_image_label', $item->before_image_label) }}" class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm" required>
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-900" for="after_image_label">After label</label>
                    <input id="after_image_label" name="after_image_label" type="text" value="{{ old('after_image_label', $item->after_image_label) }}" class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm" required>
                </div>
                <div>
                    <label class="text-sm font-semibold text-slate-900" for="description">Description</label>
                    <textarea id="description" name="description" rows="5" class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm">{{ old('description', $item->description) }}</textarea>
                </div>
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="text-sm font-semibold text-slate-900" for="sort_order">Sort order</label>
                        <input id="sort_order" name="sort_order" type="number" min="0" max="65535" value="{{ old('sort_order', $item->sort_order) }}" class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm" required>
                    </div>
                    <div class="flex items-end">
                        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                            <input type="hidden" name="is_featured" value="0">
                            <input type="checkbox" name="is_featured" value="1" class="rounded border-slate-300 text-amber-600 focus:ring-amber-500" @checked(old('is_featured', $item->is_featured))>
                            Featured
                        </label>
                    </div>
                </div>
                <button type="submit" class="rounded-full bg-slate-900 px-6 py-3 text-sm font-semibold text-white hover:bg-slate-800">Save portfolio item</button>
            </form>
        </div>
    </div>
</x-app-layout>
