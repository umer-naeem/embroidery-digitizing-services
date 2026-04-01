<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold leading-tight text-slate-900">Order Management</h2>
            <p class="mt-1 text-sm text-slate-500">Review submitted orders, update status, and send automatic status emails.</p>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-6 px-6 lg:px-8">
            @foreach ($orders as $order)
                <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/60">
                    <div class="grid gap-6 lg:grid-cols-[1fr_.9fr]">
                        <div>
                            <div class="flex flex-wrap items-center gap-3">
                                <h3 class="text-2xl font-semibold text-slate-900">{{ $order->reference }}</h3>
                                <span class="rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.25em] text-amber-700">{{ ucfirst($order->status) }}</span>
                            </div>
                            <div class="mt-5 grid gap-3 text-sm text-slate-600 md:grid-cols-2">
                                <p><span class="font-semibold text-slate-900">Customer:</span> {{ $order->customer_name }}</p>
                                <p><span class="font-semibold text-slate-900">Email:</span> {{ $order->email }}</p>
                                <p><span class="font-semibold text-slate-900">Service:</span> {{ config("embroidery.services.{$order->service}.name", $order->service) }}</p>
                                <p><span class="font-semibold text-slate-900">Turnaround:</span> {{ ucfirst($order->turnaround) }}</p>
                            </div>
                            @if ($order->instructions)
                                <div class="mt-5 rounded-3xl border border-slate-200 bg-slate-50 p-5 text-sm leading-7 text-slate-600">
                                    {{ $order->instructions }}
                                </div>
                            @endif
                        </div>

                        <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
                            @csrf
                            @method('PATCH')
                            <div class="space-y-5">
                                <div>
                                    <label class="text-sm font-semibold text-slate-900" for="status-{{ $order->id }}">Status</label>
                                    <select id="status-{{ $order->id }}" name="status" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-amber-400 focus:outline-none">
                                        @foreach (['pending', 'in-progress', 'completed', 'delivered'] as $status)
                                            <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="text-sm font-semibold text-slate-900" for="quoted_price-{{ $order->id }}">Quoted Price</label>
                                    <input id="quoted_price-{{ $order->id }}" name="quoted_price" type="number" step="0.01" min="0" value="{{ $order->quoted_price }}" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-amber-400 focus:outline-none">
                                </div>
                                <div>
                                    <label class="text-sm font-semibold text-slate-900" for="admin_notes-{{ $order->id }}">Admin Notes</label>
                                    <textarea id="admin_notes-{{ $order->id }}" name="admin_notes" rows="4" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-amber-400 focus:outline-none">{{ $order->admin_notes }}</textarea>
                                </div>
                                <button type="submit" class="w-full rounded-full bg-slate-900 px-6 py-3 font-semibold text-white transition hover:bg-slate-800">Save Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
