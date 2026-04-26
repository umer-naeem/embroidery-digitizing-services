<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function show(Request $request, Invoice $invoice): View
    {
        $this->authorize('view', $invoice);

        $invoice->load('order');

        return view('invoices.show', [
            'invoice' => $invoice,
            'payments' => config('embroidery.payments'),
        ]);
    }
}
