<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\InvoiceSentMail;
use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class InvoiceManagementController extends Controller
{
    public function store(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'send_email' => ['sometimes', 'boolean'],
        ]);

        $invoice = Invoice::create([
            'order_id' => $order->id,
            'reference' => 'INV-'.strtoupper(Str::random(10)),
            'amount' => $validated['amount'],
            'currency' => 'USD',
            'status' => $request->boolean('send_email') ? 'sent' : 'draft',
            'payment_method' => 'manual',
        ]);

        if ($request->boolean('send_email')) {
            Mail::to($order->email)->send(new InvoiceSentMail($invoice->loadMissing('order')));
        }

        return back()->with('status', "Invoice {$invoice->reference} created.");
    }

    public function update(Request $request, Invoice $invoice): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:draft,sent,paid'],
        ]);

        $invoice->update($validated);

        if ($validated['status'] === 'paid' && ! $invoice->paid_at) {
            $invoice->update(['paid_at' => now()]);
        }

        return back()->with('status', 'Invoice updated.');
    }
}
