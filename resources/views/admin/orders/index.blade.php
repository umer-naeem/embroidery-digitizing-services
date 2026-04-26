<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Orders</h2>
                <p class="mt-1 text-sm text-slate-500">Open an order to change status, upload finals, invoice, and message the customer.</p>
            </div>
            <div class="flex flex-wrap gap-3 text-sm font-semibold">
                <a class="rounded-full border border-slate-300 px-4 py-2 text-slate-700 hover:border-amber-400 hover:text-amber-700" href="{{ route('admin.quotes.index') }}">Quotes</a>
                <a class="rounded-full border border-slate-300 px-4 py-2 text-slate-700 hover:border-amber-400 hover:text-amber-700" href="{{ route('admin.users.index') }}">Users</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-lg shadow-slate-200/60">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-[0.2em] text-slate-500">
                        <tr>
                            <th class="px-6 py-4">Reference</th>
                            <th class="px-6 py-4">Customer</th>
                            <th class="px-6 py-4">Design</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Files</th>
                            <th class="px-6 py-4"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse ($orders as $order)
                            <tr>
                                <td class="px-6 py-4 font-semibold text-slate-900">{{ $order->reference }}</td>
                                <td class="px-6 py-4">
                                    <div>{{ $order->customer_name }}</div>
                                    <div class="text-xs text-slate-500">{{ $order->email }}</div>
                                </td>
                                <td class="px-6 py-4">{{ $order->design_name ?? '—' }}</td>
                                <td class="px-6 py-4">{{ $order->statusLabel() }}</td>
                                <td class="px-6 py-4">{{ $order->files_count }} uploads</td>
                                <td class="px-6 py-4 text-right">
                                    <a class="font-semibold text-amber-700 hover:text-amber-800" href="{{ route('admin.orders.show', $order) }}">Manage</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-slate-500">No orders yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
