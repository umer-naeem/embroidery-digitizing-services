<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">{{ $order->reference }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $order->customer_name }} · {{ $order->email }}</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-amber-700">All orders</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-6xl space-y-8 px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-2">
                <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/60">
                    <h3 class="text-lg font-semibold text-slate-900">Order details</h3>
                    <dl class="mt-4 space-y-3 text-sm text-slate-600">
                        <div class="flex justify-between gap-4"><dt class="font-semibold text-slate-800">Design</dt><dd>{{ $order->design_name ?? '—' }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="font-semibold text-slate-800">Size</dt><dd>{{ $order->width }} × {{ $order->height }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="font-semibold text-slate-800">Fabric</dt><dd>{{ $order->fabricTypeLabel() }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="font-semibold text-slate-800">Service</dt><dd>{{ $order->serviceTypeLabel() }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="font-semibold text-slate-800">Delivery</dt><dd>{{ $order->deliveryLabel() }}</dd></div>
                    </dl>
                    @if ($order->instructions)
                        <div class="mt-4 rounded-2xl border border-slate-100 bg-slate-50 p-4 text-sm text-slate-700">{{ $order->instructions }}</div>
                    @endif
                </div>

                <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/60">
                    @csrf
                    @method('PATCH')
                    <h3 class="text-lg font-semibold text-slate-900">Status &amp; tracking</h3>
                    <div class="mt-4 space-y-4">
                        <div>
                            <label class="text-sm font-semibold text-slate-900" for="status">Order status</label>
                            <select id="status" name="status" class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm">
                                @foreach (['pending', 'in-progress', 'completed', 'delivered'] as $status)
                                    <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst(str_replace('-', ' ', $status)) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-slate-900" for="tracking_step">Tracking step</label>
                            <select id="tracking_step" name="tracking_step" class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm">
                                @foreach (config('embroidery.tracking_steps') as $key => $meta)
                                    <option value="{{ $key }}" @selected($order->tracking_step === $key)>{{ $meta['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-slate-900" for="quoted_price">Quoted price</label>
                            <input id="quoted_price" name="quoted_price" type="number" step="0.01" min="0" value="{{ old('quoted_price', $order->quoted_price) }}" class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm">
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-slate-900" for="admin_notes">Admin notes</label>
                            <textarea id="admin_notes" name="admin_notes" rows="4" class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm">{{ old('admin_notes', $order->admin_notes) }}</textarea>
                        </div>
                        <button class="w-full rounded-full bg-slate-900 px-4 py-3 text-sm font-semibold text-white hover:bg-slate-800">Save changes</button>
                    </div>
                </form>
            </div>

            <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/60">
                <h3 class="text-lg font-semibold text-slate-900">Upload delivery files</h3>
                <p class="mt-2 text-sm text-slate-500">DST, PES, EMB, EXP, and PDF preview.</p>
                <form method="POST" action="{{ route('admin.orders.files.store', $order) }}" enctype="multipart/form-data" class="mt-4 grid gap-4 md:grid-cols-2">
                    @csrf
                    @foreach ([
                        'delivery_dst' => 'DST',
                        'delivery_pes' => 'PES',
                        'delivery_emb' => 'EMB',
                        'delivery_exp' => 'EXP',
                        'delivery_pdf' => 'PDF preview',
                    ] as $field => $label)
                        <div>
                            <label class="text-sm font-semibold text-slate-900" for="{{ $field }}">{{ $label }}</label>
                            <input id="{{ $field }}" name="{{ $field }}" type="file" class="mt-2 w-full rounded-2xl border border-slate-300 px-3 py-2 text-sm file:mr-3 file:rounded-full file:border-0 file:bg-slate-900 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-white">
                        </div>
                    @endforeach
                    <div class="md:col-span-2">
                        <button class="rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white hover:bg-slate-800">Upload selected files</button>
                    </div>
                </form>
            </div>

            <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/60">
                <h3 class="text-lg font-semibold text-slate-900">Create invoice</h3>
                <form method="POST" action="{{ route('admin.orders.invoices.store', $order) }}" class="mt-4 flex flex-wrap items-end gap-4">
                    @csrf
                    <div>
                        <label class="text-sm font-semibold text-slate-900" for="amount">Amount (USD)</label>
                        <input id="amount" name="amount" type="number" min="1" step="0.01" class="mt-2 w-40 rounded-2xl border border-slate-300 px-4 py-2 text-sm" required>
                    </div>
                    <label class="flex items-center gap-2 text-sm text-slate-700">
                        <input type="hidden" name="send_email" value="0">
                        <input type="checkbox" name="send_email" value="1" class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                        Email customer
                    </label>
                    <button class="rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white hover:bg-slate-800">Create invoice</button>
                </form>

                <div class="mt-6 space-y-3">
                    @foreach ($order->invoices as $invoice)
                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3 text-sm">
                            <div>
                                <p class="font-semibold text-slate-900">{{ $invoice->reference }}</p>
                                <p class="text-xs text-slate-500">{{ strtoupper($invoice->status) }} · ${{ number_format($invoice->amount, 2) }}</p>
                            </div>
                            @if ($invoice->status !== 'paid')
                                <form method="POST" action="{{ route('admin.invoices.update', $invoice) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="paid">
                                    <button class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-800 hover:border-emerald-400">Mark paid</button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/60">
                <h3 class="text-lg font-semibold text-slate-900">Customer messages</h3>
                <div class="mt-4 space-y-3">
                    @foreach ($order->messages as $message)
                        <div class="rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3 text-sm">
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">{{ $message->is_from_admin ? 'Team' : 'Customer' }} · {{ $message->created_at->format('M j, g:i a') }}</p>
                            <p class="mt-2 text-slate-700">{{ $message->body }}</p>
                        </div>
                    @endforeach
                </div>
                <form method="POST" action="{{ route('admin.orders.messages.store', $order) }}" class="mt-6 space-y-3">
                    @csrf
                    <label class="text-sm font-semibold text-slate-900" for="body">Reply to customer</label>
                    <textarea id="body" name="body" rows="3" class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm" required></textarea>
                    <button class="rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white hover:bg-slate-800">Send message</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
