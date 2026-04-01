<x-layouts.marketing title="Contact">
    <section class="mx-auto max-w-7xl px-6 py-20 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-[1fr_.85fr]">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-amber-600">Contact Us</p>
                <h1 class="mt-4 text-5xl font-black tracking-tight text-slate-900">Get a quote or send us your project details</h1>
                <p class="mt-6 max-w-3xl text-lg leading-8 text-slate-600">Use the contact form for project questions, quote requests, and file review. Uploads are validated with size and file type restrictions for security.</p>

                <div class="mt-10 rounded-[2rem] border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/70">
                    <h2 class="text-2xl font-semibold text-slate-900">Live Chat</h2>
                    <p class="mt-3 text-sm leading-7 text-slate-500">Live chat placeholder. Connect your preferred chat provider here later, such as Tawk.to, Crisp, or LiveChat.</p>
                    <div class="mt-6 rounded-3xl border border-dashed border-amber-300 bg-amber-50 p-6 text-sm text-amber-800">Chat widget placeholder area</div>
                </div>
            </div>

            <form method="POST" action="{{ route('contact.store') }}" enctype="multipart/form-data" class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/70">
                @csrf
                <div class="space-y-6">
                    <div>
                        <label for="name" class="text-sm font-semibold text-slate-900">Name</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-amber-400 focus:outline-none" required>
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>
                    <div>
                        <label for="email" class="text-sm font-semibold text-slate-900">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-amber-400 focus:outline-none" required>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>
                    <div>
                        <label for="message" class="text-sm font-semibold text-slate-900">Message</label>
                        <textarea id="message" name="message" rows="7" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-amber-400 focus:outline-none" required>{{ old('message') }}</textarea>
                        <x-input-error :messages="$errors->get('message')" class="mt-2" />
                    </div>
                    <div>
                        <label for="attachment" class="text-sm font-semibold text-slate-900">File Upload (optional)</label>
                        <input id="attachment" name="attachment" type="file" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 file:mr-4 file:rounded-full file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:font-semibold file:text-white">
                        <p class="mt-2 text-xs text-slate-500">Allowed: JPG, PNG, PDF, AI, EPS. Max size: 10MB.</p>
                        <x-input-error :messages="$errors->get('attachment')" class="mt-2" />
                    </div>
                    <button type="submit" class="w-full rounded-full bg-slate-900 px-6 py-3 font-semibold text-white transition hover:bg-slate-800">Send Message</button>
                </div>
            </form>
        </div>
    </section>
</x-layouts.marketing>
