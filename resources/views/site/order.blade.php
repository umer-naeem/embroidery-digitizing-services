<x-layouts.marketing title="Place Order">
    <section class="mx-auto max-w-5xl px-6 py-20 lg:px-8">
        <div class="mb-10">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-amber-600">Place Order</p>
            <h1 class="mt-4 text-5xl font-black tracking-tight text-slate-900">Upload your design and submit your order</h1>
            <p class="mt-6 max-w-3xl text-lg leading-8 text-slate-600">Secure file upload, built-in validation, account login, CSRF protection, and email notifications are included.</p>
        </div>

        <form id="design-upload" method="POST" action="{{ route('order.store') }}" enctype="multipart/form-data" class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/70">
            @csrf
            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label for="customer_name" class="text-sm font-semibold text-slate-900">Name</label>
                    <input id="customer_name" name="customer_name" type="text" value="{{ old('customer_name', auth()->user()->name ?? '') }}" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-amber-400 focus:outline-none" required>
                    <x-input-error :messages="$errors->get('customer_name')" class="mt-2" />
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
                    <label for="service" class="text-sm font-semibold text-slate-900">Service</label>
                    <select id="service" name="service" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-amber-400 focus:outline-none" required>
                        @foreach ($services as $slug => $service)
                            <option value="{{ $slug }}" @selected(old('service', $selectedService) === $slug)>{{ $service['name'] }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('service')" class="mt-2" />
                </div>
                <div>
                    <label for="turnaround" class="text-sm font-semibold text-slate-900">Turnaround</label>
                    <select id="turnaround" name="turnaround" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-amber-400 focus:outline-none" required>
                        <option value="standard" @selected(old('turnaround') === 'standard')>Standard</option>
                        <option value="rush" @selected(old('turnaround') === 'rush')>Rush</option>
                        <option value="same-day" @selected(old('turnaround') === 'same-day')>Same Day</option>
                    </select>
                    <x-input-error :messages="$errors->get('turnaround')" class="mt-2" />
                </div>
                <div>
                    <label for="design_file" class="text-sm font-semibold text-slate-900">Design File</label>
                    <input id="design_file" name="design_file" type="file" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 file:mr-4 file:rounded-full file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:font-semibold file:text-white" required>
                    <p class="mt-2 text-xs text-slate-500">Allowed: JPG, PNG, PDF, AI, EPS, DST, EMB, PES. Max size: 10MB.</p>
                    <x-input-error :messages="$errors->get('design_file')" class="mt-2" />
                </div>
            </div>

            <div class="mt-6">
                <label for="instructions" class="text-sm font-semibold text-slate-900">Instructions</label>
                <textarea id="instructions" name="instructions" rows="6" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-amber-400 focus:outline-none">{{ old('instructions') }}</textarea>
                <x-input-error :messages="$errors->get('instructions')" class="mt-2" />
            </div>

            <div class="mt-8 flex flex-wrap items-center justify-between gap-4">
                <p class="text-sm text-slate-500">Order confirmation and future status update emails will be sent automatically.</p>
                <button type="submit" class="rounded-full bg-slate-900 px-6 py-3 font-semibold text-white transition hover:bg-slate-800">Submit Order</button>
            </div>
        </form>
    </section>
</x-layouts.marketing>
