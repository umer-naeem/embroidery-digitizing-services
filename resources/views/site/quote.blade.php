<x-layouts.marketing title="Request a Quote">
    <section class="mx-auto max-w-4xl px-6 py-20 lg:px-8">
        <div class="mb-10">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-amber-600">Sample &amp; quote</p>
            <h1 class="mt-4 text-4xl font-black tracking-tight text-slate-900">Upload a sample for an estimated price</h1>
            <p class="mt-6 text-lg leading-8 text-slate-600">We combine stitch count, size tier, and complexity to generate an instant estimate. Our team can follow up with a formal quote by email.</p>
        </div>

        <form method="POST" action="{{ route('quote.store') }}" enctype="multipart/form-data" class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/70">
            @csrf
            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label for="name" class="text-sm font-semibold text-slate-900">Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name', auth()->user()->name ?? '') }}" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-amber-400 focus:outline-none" required>
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>
                <div>
                    <label for="email" class="text-sm font-semibold text-slate-900">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', auth()->user()->email ?? '') }}" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-amber-400 focus:outline-none" required>
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>
                <div>
                    <label for="phone" class="text-sm font-semibold text-slate-900">Phone</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone') }}" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-amber-400 focus:outline-none">
                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                </div>
                <div>
                    <label for="stitch_estimate" class="text-sm font-semibold text-slate-900">Stitch estimate (optional)</label>
                    <input id="stitch_estimate" name="stitch_estimate" type="number" min="0" value="{{ old('stitch_estimate') }}" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-amber-400 focus:outline-none">
                    <x-input-error :messages="$errors->get('stitch_estimate')" class="mt-2" />
                </div>
                <div>
                    <label for="size" class="text-sm font-semibold text-slate-900">Size tier</label>
                    <select id="size" name="size" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-amber-400 focus:outline-none">
                        <option value="">Select (optional)</option>
                        @foreach (array_keys(config('embroidery.quote_pricing.size_bumps')) as $sizeKey)
                            <option value="{{ $sizeKey }}" @selected(old('size') === $sizeKey)>{{ ucfirst($sizeKey) }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('size')" class="mt-2" />
                </div>
                <div>
                    <label for="complexity" class="text-sm font-semibold text-slate-900">Complexity</label>
                    <select id="complexity" name="complexity" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-amber-400 focus:outline-none" required>
                        @foreach (['simple' => 'Simple', 'medium' => 'Medium', 'complex' => 'Complex'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('complexity') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('complexity')" class="mt-2" />
                </div>
                <div class="md:col-span-2">
                    <label for="design_files" class="text-sm font-semibold text-slate-900">Upload design (optional)</label>
                    <input id="design_files" name="design_files[]" type="file" multiple class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 file:mr-4 file:rounded-full file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:font-semibold file:text-white">
                    <p class="mt-2 text-xs text-slate-500">PNG, JPG, PDF, AI, EPS, ZIP — up to 6 files, 20MB each.</p>
                    <x-input-error :messages="$errors->get('design_files') ?? $errors->get('design_files.0')" class="mt-2" />
                </div>
            </div>

            <div class="mt-8 flex flex-wrap items-center justify-between gap-4">
                <p class="text-sm text-slate-500">Estimates are non-binding until we confirm artwork.</p>
                <button type="submit" class="rounded-full bg-slate-900 px-6 py-3 font-semibold text-white transition hover:bg-slate-800">Get estimate</button>
            </div>
        </form>
    </section>
</x-layouts.marketing>
