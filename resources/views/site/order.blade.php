<x-layouts.marketing title="Place Order">
    <section class="mx-auto max-w-5xl px-6 py-20 lg:px-8">
        <div class="mb-10">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-amber-600">Place Order</p>
            <h1 class="mt-4 text-5xl font-black tracking-tight text-slate-900">Submit your digitizing order</h1>
            <p class="mt-6 max-w-3xl text-lg leading-8 text-slate-600">Signed-in customers can upload multiple reference files, choose fabric and delivery speed, and track progress from the dashboard.</p>
        </div>

        <form method="POST" action="{{ route('order.store') }}" enctype="multipart/form-data" class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/70">
            @csrf
            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label for="customer_name" class="text-sm font-semibold text-slate-900">Customer name</label>
                    <input id="customer_name" name="customer_name" type="text" value="{{ old('customer_name', auth()->user()->name) }}" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-amber-400 focus:outline-none" required>
                    <x-input-error :messages="$errors->get('customer_name')" class="mt-2" />
                </div>
                <div>
                    <label for="email" class="text-sm font-semibold text-slate-900">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', auth()->user()->email) }}" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-amber-400 focus:outline-none" required>
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>
                <div>
                    <label for="phone" class="text-sm font-semibold text-slate-900">Phone</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone') }}" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-amber-400 focus:outline-none">
                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                </div>
                <div>
                    <label for="design_name" class="text-sm font-semibold text-slate-900">Design name</label>
                    <input id="design_name" name="design_name" type="text" value="{{ old('design_name') }}" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-amber-400 focus:outline-none" required>
                    <x-input-error :messages="$errors->get('design_name')" class="mt-2" />
                </div>
                <div>
                    <label for="width" class="text-sm font-semibold text-slate-900">Width</label>
                    <input id="width" name="width" type="text" value="{{ old('width') }}" placeholder="e.g. 4 in" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-amber-400 focus:outline-none" required>
                    <x-input-error :messages="$errors->get('width')" class="mt-2" />
                </div>
                <div>
                    <label for="height" class="text-sm font-semibold text-slate-900">Height</label>
                    <input id="height" name="height" type="text" value="{{ old('height') }}" placeholder="e.g. 2 in" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-amber-400 focus:outline-none" required>
                    <x-input-error :messages="$errors->get('height')" class="mt-2" />
                </div>
                <div>
                    <label for="fabric_type" class="text-sm font-semibold text-slate-900">Fabric type</label>
                    <select id="fabric_type" name="fabric_type" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-amber-400 focus:outline-none" required>
                        @foreach (config('embroidery.fabric_types') as $value => $meta)
                            <option value="{{ $value }}" @selected(old('fabric_type') === $value)>{{ $meta['label'] }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('fabric_type')" class="mt-2" />
                </div>
                <div>
                    <label for="service_type" class="text-sm font-semibold text-slate-900">Service type</label>
                    @php
                        $defaultServiceType = ($selectedService ?? '') === 'vector-conversion' ? 'vector' : 'digitizing';
                    @endphp
                    <select id="service_type" name="service_type" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-amber-400 focus:outline-none" required>
                        @foreach (config('embroidery.order_service_types') as $value => $meta)
                            <option value="{{ $value }}" @selected(old('service_type', $defaultServiceType) === $value)>{{ $meta['label'] }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('service_type')" class="mt-2" />
                </div>
                <div>
                    <label for="delivery_time" class="text-sm font-semibold text-slate-900">Delivery time</label>
                    <select id="delivery_time" name="delivery_time" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-amber-400 focus:outline-none" required>
                        @foreach (config('embroidery.delivery_options') as $value => $meta)
                            <option value="{{ $value }}" @selected(old('delivery_time') === $value)>{{ $meta['label'] }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('delivery_time')" class="mt-2" />
                </div>
                <div class="md:col-span-2">
                    <label for="design_files" class="text-sm font-semibold text-slate-900">Design files (multiple)</label>
                    <input id="design_files" name="design_files[]" type="file" multiple class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 file:mr-4 file:rounded-full file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:font-semibold file:text-white" required>
                    <p class="mt-2 text-xs text-slate-500">Accepted: PNG, JPG, PDF, AI, EPS, ZIP. Max 20MB per file.</p>
                    <x-input-error :messages="$errors->get('design_files') ?? $errors->get('design_files.0')" class="mt-2" />
                </div>
            </div>

            <div class="mt-6">
                <label for="instructions" class="text-sm font-semibold text-slate-900">Instructions</label>
                <textarea id="instructions" name="instructions" rows="6" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-amber-400 focus:outline-none">{{ old('instructions') }}</textarea>
                <x-input-error :messages="$errors->get('instructions')" class="mt-2" />
            </div>

            <div class="mt-8 flex flex-wrap items-center justify-between gap-4">
                <p class="text-sm text-slate-500">You can track status, messages, invoices, and downloads from your dashboard.</p>
                <button type="submit" class="rounded-full bg-slate-900 px-6 py-3 font-semibold text-white transition hover:bg-slate-800">Submit order</button>
            </div>
        </form>
    </section>
</x-layouts.marketing>
