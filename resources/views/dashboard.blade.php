@php
    $orders = \App\Models\Order::query()
        ->when(! auth()->user()->is_admin, fn ($query) => $query->where('user_id', auth()->id()))
        ->latest()
        ->get();
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold leading-tight text-slate-900">{{ __('Dashboard') }}</h2>
                <p class="mt-1 text-sm text-slate-500">Track orders, review account details, and monitor project status updates.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('order.create') }}" class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">New Order</a>
                @if (auth()->user()->is_admin)
                    <a href="{{ route('admin.orders.index') }}" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-amber-400 hover:text-amber-700">Manage Orders</a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="grid gap-6 md:grid-cols-3">
                @foreach ([
                    ['Orders', $orders->count()],
                    ['Pending', $orders->where('status', 'pending')->count()],
                    ['Completed', $orders->where('status', 'completed')->count() + $orders->where('status', 'delivered')->count()],
                ] as [$label, $value])
                    <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/60">
                        <p class="text-sm uppercase tracking-[0.25em] text-amber-600">{{ $label }}</p>
                        <p class="mt-4 text-4xl font-black text-slate-900">{{ $value }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-8 rounded-[2rem] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/60">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-semibold text-slate-900">{{ auth()->user()->is_admin ? 'Recent Orders' : 'Your Orders' }}</h3>
                    <a href="{{ route('profile.edit') }}" class="text-sm font-semibold text-amber-700">Profile</a>
                </div>

                <div class="mt-6 overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left">
                        <thead>
                            <tr class="text-xs uppercase tracking-[0.25em] text-slate-500">
                                <th class="pb-3 pr-6">Reference</th>
                                <th class="pb-3 pr-6">Service</th>
                                <th class="pb-3 pr-6">Status</th>
                                <th class="pb-3 pr-6">Submitted</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                            @forelse ($orders as $order)
                                <tr>
                                    <td class="py-4 pr-6 font-semibold text-slate-900">{{ $order->reference }}</td>
                                    <td class="py-4 pr-6">{{ config("embroidery.services.{$order->service}.name", $order->service) }}</td>
                                    <td class="py-4 pr-6">{{ ucfirst($order->status) }}</td>
                                    <td class="py-4 pr-6">{{ $order->created_at->format('M d, Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-slate-500">No orders yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
