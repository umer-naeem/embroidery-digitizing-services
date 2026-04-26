<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CustomerOrderController extends Controller
{
    public function show(Request $request, Order $order): View
    {
        $this->authorize('view', $order);

        $order->load(['files', 'messages.user', 'invoices']);

        return view('orders.show', compact('order'));
    }

    public function storeMessage(Request $request, Order $order): RedirectResponse
    {
        $this->authorize('message', $order);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:8000'],
        ]);

        OrderMessage::create([
            'order_id' => $order->id,
            'user_id' => $request->user()->id,
            'is_from_admin' => false,
            'body' => $validated['body'],
        ]);

        return back()->with('status', 'Your message was sent.');
    }
}
