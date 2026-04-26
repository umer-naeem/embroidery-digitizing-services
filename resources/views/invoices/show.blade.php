<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">{{ $invoice->reference }}</h2>
                <p class="mt-1 text-sm text-slate-500">Order {{ $invoice->order->reference ?? '' }}</p>
            </div>
            <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-amber-700">Dashboard</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-3xl space-y-6 px-6 lg:px-8">
            <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-lg shadow-slate-200/60">
                <p class="text-sm uppercase tracking-[0.25em] text-amber-600">Amount due</p>
                <p class="mt-3 text-4xl font-black text-slate-900">${{ number_format($invoice->amount, 2) }} <span class="text-lg font-semibold text-slate-500">{{ $invoice->currency }}</span></p>
                <p class="mt-4 text-sm text-slate-600">Status: <span class="font-semibold text-slate-900">{{ strtoupper($invoice->status) }}</span></p>
                @if ($invoice->paid_at)
                    <p class="mt-2 text-sm text-emerald-700">Paid on {{ $invoice->paid_at->format('M j, Y g:i a') }}</p>
                @endif
            </div>

            <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/60">
                <h3 class="text-lg font-semibold text-slate-900">Payment options</h3>
                <p class="mt-2 text-sm text-slate-600">PayPal and card checkout can be enabled in production by adding API keys to your environment file. Manual payments (bank transfer, Zelle, etc.) are always available—reference your invoice number when you pay.</p>

                <div class="mt-6 space-y-4 text-sm">
                    <div class="rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3">
                        <p class="font-semibold text-slate-900">Manual payment</p>
                        <p class="mt-1 text-slate-600">Send payment for <strong>{{ $invoice->reference }}</strong> and email your receipt to {{ config('embroidery.admin_email') }}.</p>
                    </div>

                    @if (! empty($payments['stripe_key']))
                        <div class="rounded-2xl border border-emerald-100 bg-emerald-50/70 px-4 py-3 text-emerald-900">
                            <p class="font-semibold">Stripe</p>
                            <p class="mt-1 text-sm">Stripe publishable key is configured. Connect Checkout or the Payment Element in a follow-up deployment.</p>
                        </div>
                    @else
                        <div class="rounded-2xl border border-dashed border-slate-200 px-4 py-3 text-slate-500">
                            Stripe is optional — set <code class="rounded bg-slate-100 px-1">STRIPE_KEY</code> / <code class="rounded bg-slate-100 px-1">STRIPE_SECRET</code> to enable card payments.
                        </div>
                    @endif

                    @if (! empty($payments['paypal_client_id']))
                        <div class="rounded-2xl border border-sky-100 bg-sky-50/70 px-4 py-3 text-sky-900">
                            <p class="font-semibold">PayPal</p>
                            <p class="mt-1 text-sm">PayPal client id detected. Wire the JavaScript SDK or server-side Orders API when you are ready to go live.</p>
                        </div>
                    @else
                        <div class="rounded-2xl border border-dashed border-slate-200 px-4 py-3 text-slate-500">
                            PayPal integration — configure <code class="rounded bg-slate-100 px-1">PAYPAL_CLIENT_ID</code> and <code class="rounded bg-slate-100 px-1">PAYPAL_SECRET</code>.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
