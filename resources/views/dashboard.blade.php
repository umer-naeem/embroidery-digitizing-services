<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold leading-tight text-slate-900">{{ __('Dashboard') }}</h2>
                <p class="mt-1 text-sm text-slate-500">Orders, quotes, messages, invoices, and production downloads in one place.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('quote.create') }}" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-amber-400 hover:text-amber-700">Request quote</a>
                <a href="{{ route('order.create') }}" class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">New order</a>
                @if (auth()->user()->is_admin)
                    <a href="{{ route('admin.orders.index') }}" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-amber-400 hover:text-amber-700">Admin</a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-10 px-6 lg:px-8">
            @if (auth()->user()->is_admin)
                <div class="rounded-[2rem] border border-amber-200 bg-amber-50/80 p-6 text-sm text-amber-900">
                    <p class="font-semibold">Administrator view</p>
                    <p class="mt-2 text-amber-800/90">You are seeing all orders, quotes, and invoices. Customer accounts only see their own data.</p>
                    <div class="mt-4 flex flex-wrap gap-3 text-sm font-semibold">
                        <a class="rounded-full bg-slate-900 px-4 py-2 text-white hover:bg-slate-800" href="{{ route('admin.orders.index') }}">Orders</a>
                        <a class="rounded-full border border-amber-300 bg-white px-4 py-2 text-amber-900 hover:border-amber-500" href="{{ route('admin.quotes.index') }}">Quotes</a>
                        <a class="rounded-full border border-amber-300 bg-white px-4 py-2 text-amber-900 hover:border-amber-500" href="{{ route('admin.users.index') }}">Users</a>
                        <a class="rounded-full border border-amber-300 bg-white px-4 py-2 text-amber-900 hover:border-amber-500" href="{{ route('admin.catalog-services.index') }}">Pricing catalog</a>
                        <a class="rounded-full border border-amber-300 bg-white px-4 py-2 text-amber-900 hover:border-amber-500" href="{{ route('admin.portfolio.index') }}">Portfolio</a>
                    </div>
                </div>
            @endif

            <div class="grid gap-6 md:grid-cols-3">
                @foreach ([
                    ['Orders', $orders->count()],
                    ['Quotes', $quotes->count()],
                    ['Invoices', $invoices->count()],
                ] as [$label, $value])
                    <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/60">
                        <p class="text-sm uppercase tracking-[0.25em] text-amber-600">{{ $label }}</p>
                        <p class="mt-4 text-4xl font-black text-slate-900">{{ $value }}</p>
                    </div>
                @endforeach
            </div>

            <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/60">
                <div class="flex items-center justify-between gap-4">
                    <h3 class="text-xl font-semibold text-slate-900">My orders</h3>
                    <a href="{{ route('order.create') }}" class="text-sm font-semibold text-amber-700">Start order</a>
                </div>
                <div class="mt-6 overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                        <thead>
                            <tr class="text-xs uppercase tracking-[0.25em] text-slate-500">
                                <th class="pb-3 pr-6">Reference</th>
                                <th class="pb-3 pr-6">Design</th>
                                <th class="pb-3 pr-6">Service</th>
                                <th class="pb-3 pr-6">Status</th>
                                <th class="pb-3 pr-6">Downloads</th>
                                <th class="pb-3 pr-6"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-600">
                            @forelse ($orders as $order)
                                @php($deliveryCount = $order->files->where('kind', 'like', 'delivery_%')->count())
                                <tr>
                                    <td class="py-4 pr-6 font-semibold text-slate-900">{{ $order->reference }}</td>
                                    <td class="py-4 pr-6">{{ $order->design_name ?? '—' }}</td>
                                    <td class="py-4 pr-6">{{ $order->serviceTypeLabel() }}</td>
                                    <td class="py-4 pr-6">{{ $order->statusLabel() }}</td>
                                    <td class="py-4 pr-6">{{ $deliveryCount > 0 ? $deliveryCount.' files' : '—' }}</td>
                                    <td class="py-4 pr-6 text-right">
                                        <a href="{{ route('orders.show', $order) }}" class="font-semibold text-amber-700 hover:text-amber-800">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-6 text-slate-500">No orders yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/60">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-semibold text-slate-900">Quotes</h3>
                        <a href="{{ route('quote.create') }}" class="text-sm font-semibold text-amber-700">New quote</a>
                    </div>
                    <ul class="mt-4 space-y-3 text-sm text-slate-600">
                        @forelse ($quotes as $quote)
                            <li class="rounded-2xl border border-slate-100 bg-slate-50/80 px-4 py-3">
                                <p class="font-semibold text-slate-900">{{ $quote->name }} · {{ $quote->email }}</p>
                                <p class="mt-1 text-xs uppercase tracking-[0.2em] text-slate-500">{{ $quote->status }} · est. @if($quote->estimated_price) ${{ number_format($quote->estimated_price, 2) }} @else — @endif</p>
                                @if($quote->quoted_price)
                                    <p class="mt-1 text-sm text-amber-800">Quoted: ${{ number_format($quote->quoted_price, 2) }}</p>
                                @endif
                            </li>
                        @empty
                            <li class="text-slate-500">No quote requests yet.</li>
                        @endforelse
                    </ul>
                </div>

                <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/60">
                    <h3 class="text-xl font-semibold text-slate-900">Invoices</h3>
                    <ul class="mt-4 space-y-3 text-sm text-slate-600">
                        @forelse ($invoices as $invoice)
                            <li class="flex items-center justify-between rounded-2xl border border-slate-100 bg-slate-50/80 px-4 py-3">
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $invoice->reference }}</p>
                                    <p class="text-xs text-slate-500">{{ $invoice->order->reference ?? 'Order' }} · {{ strtoupper($invoice->status) }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-slate-900">${{ number_format($invoice->amount, 2) }}</p>
                                    <a class="text-xs font-semibold text-amber-700" href="{{ route('invoices.show', $invoice) }}">Open</a>
                                </div>
                            </li>
                        @empty
                            <li class="text-slate-500">No invoices yet.</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/60">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-semibold text-slate-900">Recent messages</h3>
                    <a href="{{ route('profile.edit') }}" class="text-sm font-semibold text-amber-700">Profile</a>
                </div>
                <ul class="mt-4 space-y-3 text-sm text-slate-600">
                    @forelse ($messages as $message)
                        <li class="rounded-2xl border border-slate-100 bg-slate-50/80 px-4 py-3">
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">{{ $message->order->reference ?? 'Order' }} · {{ $message->is_from_admin ? 'Studio' : 'You' }}</p>
                            <p class="mt-2 text-slate-700">{{ \Illuminate\Support\Str::limit($message->body, 160) }}</p>
                            <a class="mt-2 inline-block text-xs font-semibold text-amber-700" href="{{ route('orders.show', $message->order) }}">Open thread</a>
                        </li>
                    @empty
                        <li class="text-slate-500">No messages yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
