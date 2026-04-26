<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Quote requests</h2>
                <p class="mt-1 text-sm text-slate-500">Review uploads, set a formal price, and email the customer.</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-amber-700">Orders</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-6xl space-y-6 px-6 lg:px-8">
            @foreach ($quotes as $quote)
                <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/60">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="text-xl font-semibold text-slate-900">{{ $quote->name }}</h3>
                            <p class="text-sm text-slate-500">{{ $quote->email }} @if($quote->phone) · {{ $quote->phone }} @endif</p>
                        </div>
                        <span class="rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-amber-800">{{ $quote->status }}</span>
                    </div>
                    <div class="mt-4 grid gap-4 text-sm text-slate-600 md:grid-cols-3">
                        <p><span class="font-semibold text-slate-900">Stitches:</span> {{ $quote->stitch_estimate ?? '—' }}</p>
                        <p><span class="font-semibold text-slate-900">Size tier:</span> {{ $quote->size ? ucfirst($quote->size) : '—' }}</p>
                        <p><span class="font-semibold text-slate-900">Complexity:</span> {{ ucfirst($quote->complexity) }}</p>
                        <p><span class="font-semibold text-slate-900">Auto estimate:</span> @if($quote->estimated_price) ${{ number_format($quote->estimated_price, 2) }} @else — @endif</p>
                    </div>

                    <form method="POST" action="{{ route('admin.quotes.update', $quote) }}" class="mt-6 space-y-4 rounded-2xl border border-slate-100 bg-slate-50/80 p-4">
                        @csrf
                        @method('PATCH')
                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <label class="text-sm font-semibold text-slate-900" for="quoted_price-{{ $quote->id }}">Quoted price</label>
                                <input id="quoted_price-{{ $quote->id }}" name="quoted_price" type="number" step="0.01" min="0" value="{{ old('quoted_price', $quote->quoted_price) }}" class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-2 text-sm">
                            </div>
                            <div>
                                <label class="text-sm font-semibold text-slate-900" for="status-{{ $quote->id }}">Status</label>
                                <select id="status-{{ $quote->id }}" name="status" class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-2 text-sm">
                                    @foreach (['pending', 'quoted', 'accepted', 'declined'] as $status)
                                        <option value="{{ $status }}" @selected($quote->status === $status)>{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-slate-900" for="admin_note-{{ $quote->id }}">Admin note</label>
                            <textarea id="admin_note-{{ $quote->id }}" name="admin_note" rows="3" class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-2 text-sm">{{ old('admin_note', $quote->admin_note) }}</textarea>
                        </div>
                        <label class="flex items-center gap-2 text-sm text-slate-700">
                            <input type="hidden" name="send_email" value="0">
                            <input type="checkbox" name="send_email" value="1" class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                            Email quote to customer (requires quoted price)
                        </label>
                        <button class="rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white hover:bg-slate-800">Save quote</button>
                    </form>
                </div>
            @endforeach

            @if ($quotes->isEmpty())
                <p class="text-center text-slate-500">No quote requests yet.</p>
            @endif
        </div>
    </div>
</x-app-layout>
