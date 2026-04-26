<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\QuoteSentMail;
use App\Models\QuoteRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class QuoteRequestManagementController extends Controller
{
    public function index(): View
    {
        return view('admin.quotes.index', [
            'quotes' => QuoteRequest::query()->latest()->get(),
        ]);
    }

    public function update(Request $request, QuoteRequest $quoteRequest): RedirectResponse
    {
        $validated = $request->validate([
            'quoted_price' => ['nullable', 'numeric', 'min:0'],
            'admin_note' => ['nullable', 'string', 'max:4000'],
            'status' => ['required', 'string', 'in:pending,quoted,accepted,declined'],
            'send_email' => ['sometimes', 'boolean'],
        ]);

        $quoteRequest->update($validated);

        if ($request->boolean('send_email') && $quoteRequest->quoted_price) {
            Mail::to($quoteRequest->email)->send(new QuoteSentMail($quoteRequest));
        }

        return back()->with('status', 'Quote request updated.');
    }
}
