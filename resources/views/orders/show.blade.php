<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">{{ $order->reference }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $order->design_name }} · {{ $order->serviceTypeLabel() }}</p>
            </div>
            <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-amber-700">Back to dashboard</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-5xl space-y-8 px-6 lg:px-8">
            <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/60">
                <h3 class="text-lg font-semibold text-slate-900">Order tracking</h3>
                <ol class="mt-6 space-y-4">
                    @foreach ($order->trackingTimeline() as $step)
                        <li class="flex items-start gap-4">
                            <span class="mt-1 h-3 w-3 shrink-0 rounded-full {{ $step['current'] ? 'bg-amber-500 ring-4 ring-amber-100' : ($step['done'] ? 'bg-emerald-500' : 'bg-slate-200') }}"></span>
                            <div>
                                <p class="font-semibold text-slate-900">{{ $step['label'] }}</p>
                                @if ($step['current'])
                                    <p class="text-xs text-amber-700">Current stage</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
                <div class="mt-6 flex flex-wrap gap-4 text-sm text-slate-600">
                    <p><span class="font-semibold text-slate-900">Status:</span> {{ $order->statusLabel() }}</p>
                    <p><span class="font-semibold text-slate-900">Fabric:</span> {{ $order->fabricTypeLabel() }}</p>
                    <p><span class="font-semibold text-slate-900">Delivery:</span> {{ $order->deliveryLabel() }}</p>
                    <p><span class="font-semibold text-slate-900">Size:</span> {{ $order->width }} × {{ $order->height }}</p>
                </div>
            </div>

            @if ($order->instructions)
                <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/60">
                    <h3 class="text-lg font-semibold text-slate-900">Your instructions</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-600">{{ $order->instructions }}</p>
                </div>
            @endif

            <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/60">
                <h3 class="text-lg font-semibold text-slate-900">Downloads</h3>
                <p class="mt-2 text-sm text-slate-500">Production files appear here after quality review.</p>
                <ul class="mt-4 space-y-2 text-sm">
                    @forelse ($order->files->filter(fn ($f) => $f->isDelivery()) as $file)
                        <li class="flex items-center justify-between rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3">
                            <span class="font-medium text-slate-800">{{ strtoupper(str_replace('delivery_', '', $file->kind)) }} · {{ $file->original_name }}</span>
                            <a class="font-semibold text-amber-700" href="{{ route('orders.files.download', [$order, $file]) }}">Download</a>
                        </li>
                    @empty
                        <li class="text-slate-500">No delivery files yet.</li>
                    @endforelse
                </ul>
            </div>

            <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/60">
                <h3 class="text-lg font-semibold text-slate-900">Invoices</h3>
                <ul class="mt-4 space-y-2 text-sm text-slate-600">
                    @forelse ($order->invoices as $invoice)
                        <li class="flex items-center justify-between rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3">
                            <span>{{ $invoice->reference }} · {{ strtoupper($invoice->status) }}</span>
                            <a class="font-semibold text-amber-700" href="{{ route('invoices.show', $invoice) }}">View</a>
                        </li>
                    @empty
                        <li class="text-slate-500">No invoices linked to this order.</li>
                    @endforelse
                </ul>
            </div>

            <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/60">
                <h3 class="text-lg font-semibold text-slate-900">Messages</h3>
                <div class="mt-4 space-y-4">
                    @foreach ($order->messages as $message)
                        <div class="rounded-2xl border px-4 py-3 {{ $message->is_from_admin ? 'border-amber-200 bg-amber-50/70' : 'border-slate-200 bg-slate-50' }}">
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">{{ $message->is_from_admin ? 'Digitizing team' : ($message->user->name ?? 'You') }} · {{ $message->created_at->format('M j, g:i a') }}</p>
                            <p class="mt-2 text-sm text-slate-700">{{ $message->body }}</p>
                        </div>
                    @endforeach
                </div>

                <form method="POST" action="{{ route('orders.messages.store', $order) }}" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label for="body" class="text-sm font-semibold text-slate-900">Send a message</label>
                        <textarea id="body" name="body" rows="4" class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm text-slate-800 focus:border-amber-400 focus:outline-none" required>{{ old('body') }}</textarea>
                        <x-input-error :messages="$errors->get('body')" class="mt-2" />
                    </div>
                    <button type="submit" class="rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white hover:bg-slate-800">Send message</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
